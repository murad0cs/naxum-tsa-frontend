<?php
// Contact Form API Endpoint
// Handles POST requests for contact form submissions
// CORS headers are configured in .htaccess

header('Content-Type: application/json');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Database configuration from environment variables
$dbHost = getenv('DB_HOST') ?: 'db';
$dbName = getenv('DB_NAME') ?: 'naxum_db';
$dbUser = getenv('DB_USER') ?: 'naxum_user';
$dbPassword = getenv('DB_PASSWORD') ?: 'naxum_password';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed. Use POST.'
    ]);
    exit();
}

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

// Parse JSON request body
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid JSON input'
    ]);
    exit();
}

// Validate required fields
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
    exit();
}

// Sanitize input data
$firstName = htmlspecialchars(trim($input['first_name']), ENT_QUOTES, 'UTF-8');
$lastName = htmlspecialchars(trim($input['last_name']), ENT_QUOTES, 'UTF-8');
$email = filter_var(trim($input['email']), FILTER_SANITIZE_EMAIL);
$phone = isset($input['phone']) ? htmlspecialchars(trim($input['phone']), ENT_QUOTES, 'UTF-8') : null;
$message = isset($input['message']) ? htmlspecialchars(trim($input['message']), ENT_QUOTES, 'UTF-8') : null;

// Check for duplicate submissions
$isRegistration = ($message === 'Registration from video section');

if ($isRegistration) {
    // For "Register to Learn More" form, prevent duplicate email registrations
    $checkStmt = $pdo->prepare("
        SELECT id, first_name, last_name, email, created_at 
        FROM contact_submissions 
        WHERE email = :email AND message = 'Registration from video section'
        ORDER BY created_at DESC
        LIMIT 1
    ");
    
    $checkStmt->execute([':email' => $email]);
    $existingRegistration = $checkStmt->fetch();
    
    if ($existingRegistration) {
        // Email already registered - return friendly message
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'You are already registered! We have your information on file.',
            'is_duplicate' => true,
            'data' => [
                'id' => (int) $existingRegistration['id'],
                'first_name' => $existingRegistration['first_name'],
                'last_name' => $existingRegistration['last_name'],
                'email' => $existingRegistration['email'],
                'registered_at' => $existingRegistration['created_at']
            ]
        ]);
        exit();
    }
} else {
    // For "Connect with Ben" contact form, prevent duplicate submissions within 1 hour
    // This prevents accidental double-submissions while still allowing legitimate follow-ups
    $checkStmt = $pdo->prepare("
        SELECT id, first_name, last_name, email, created_at 
        FROM contact_submissions 
        WHERE email = :email 
        AND (message IS NULL OR message != 'Registration from video section')
        AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)
        ORDER BY created_at DESC
        LIMIT 1
    ");
    
    $checkStmt->execute([':email' => $email]);
    $recentContact = $checkStmt->fetch();
    
    if ($recentContact) {
        // Recent contact submission found - return friendly message
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'We received your message! Our team will get back to you soon.',
            'is_duplicate' => true,
            'data' => [
                'id' => (int) $recentContact['id'],
                'first_name' => $recentContact['first_name'],
                'last_name' => $recentContact['last_name'],
                'email' => $recentContact['email'],
                'submitted_at' => $recentContact['created_at']
            ]
        ]);
        exit();
    }
}

// Insert into database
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
        'message' => $isRegistration ? 'Registration successful!' : 'Contact form submitted successfully',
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
