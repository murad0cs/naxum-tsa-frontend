<?php
// API Entry Point
// Routes requests to appropriate handlers

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Database configuration
$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbName = getenv('DB_NAME') ?: 'naxum_db';
$dbUser = getenv('DB_USER') ?: 'naxum_user';
$dbPassword = getenv('DB_PASSWORD') ?: 'naxum_password';

// Connect to database
try {
    $pdo = new PDO(
        "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4",
        $dbUser,
        $dbPassword,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $e->getMessage()
    ]);
    exit();
}

// Get endpoint from URL
$endpoint = isset($_GET['endpoint']) ? trim($_GET['endpoint'], '/') : '';
$method = $_SERVER['REQUEST_METHOD'];

// Route requests
switch ($endpoint) {
    case 'contact':
        handleContactSubmission($pdo, $method);
        break;
    
    case 'health':
        echo json_encode(['status' => 'ok', 'message' => 'API is running']);
        break;
    
    default:
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Endpoint not found'
        ]);
        break;
}

// Process contact form submissions
function handleContactSubmission($pdo, $method) {
    if ($method !== 'POST') {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Method not allowed. Use POST.'
        ]);
        return;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid JSON input'
        ]);
        return;
    }

    // Validate fields
    $errors = [];

    if (empty($input['first_name'])) {
        $errors['first_name'] = 'First name is required';
    } elseif (strlen($input['first_name']) > 100) {
        $errors['first_name'] = 'First name must be less than 100 characters';
    }

    if (empty($input['last_name'])) {
        $errors['last_name'] = 'Last name is required';
    } elseif (strlen($input['last_name']) > 100) {
        $errors['last_name'] = 'Last name must be less than 100 characters';
    }

    if (empty($input['email'])) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address';
    }

    if (!empty($input['phone']) && !preg_match('/^[\d\s\-\+\(\)]{7,20}$/', $input['phone'])) {
        $errors['phone'] = 'Please enter a valid phone number';
    }

    if (!empty($errors)) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $errors
        ]);
        return;
    }

    // Sanitize input
    $firstName = htmlspecialchars(trim($input['first_name']), ENT_QUOTES, 'UTF-8');
    $lastName = htmlspecialchars(trim($input['last_name']), ENT_QUOTES, 'UTF-8');
    $email = filter_var(trim($input['email']), FILTER_SANITIZE_EMAIL);
    $phone = isset($input['phone']) ? htmlspecialchars(trim($input['phone']), ENT_QUOTES, 'UTF-8') : null;
    $message = isset($input['message']) ? htmlspecialchars(trim($input['message']), ENT_QUOTES, 'UTF-8') : null;

    try {
        $stmt = $pdo->prepare("
            INSERT INTO contact_submissions (first_name, last_name, email, phone, message)
            VALUES (:first_name, :last_name, :email, :phone, :message)
        ");

        $stmt->execute([
            ':first_name' => $firstName,
            ':last_name' => $lastName,
            ':email' => $email,
            ':phone' => $phone,
            ':message' => $message
        ]);

        $insertId = $pdo->lastInsertId();

        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Contact form submitted successfully',
            'data' => [
                'id' => (int) $insertId,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email
            ]
        ]);

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to save submission: ' . $e->getMessage()
        ]);
    }
}
