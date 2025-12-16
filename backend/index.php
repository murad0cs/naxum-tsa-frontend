<?php
// Backend API Root
// This file confirms the backend is running

header('Content-Type: application/json');

echo json_encode([
    'status' => 'ok',
    'message' => 'Naxum Backend API is running',
    'endpoints' => [
        'POST /contact.php' => 'Submit contact form',
        'POST /api/contact' => 'Submit contact form (alternative)'
    ]
]);
