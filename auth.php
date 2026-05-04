<?php
require_once 'config.php';

$conn = getDBConnection();

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? '';
    
    if ($action === 'login') {
        $email = $data['email'] ?? ''; 
        $password = $data['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            echo json_encode([
                'success' => false,
                'message' => 'Please enter email and password.'
            ]);
            exit;
        }
        
        // Check if user exists
        $stmt = $conn->prepare("SELECT email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Email not found. Please register first.'
            ]);
            exit;
        }
        
        $user = $result->fetch_assoc();
        
        // Verify password (in production, use password_hash and password_verify)
        if ($user['password'] !== $password) {
            echo json_encode([
                'success' => false,
                'message' => 'Incorrect password.'
            ]);
            exit;
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Login successful!',
            'email' => $user['email']
        ]);
        
        $stmt->close();
    }
    elseif ($action === 'register') {
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            echo json_encode([
                'success' => false,
                'message' => 'Enter email and password to register.'
            ]);
            exit;
        }
        
        // Check if user already exists
        $stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'An account with this email already exists.'
            ]);
            exit;
        }
        
        // Create new user (in production, use password_hash)
        $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $email, $password);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Account created! You can now log in.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Registration failed. Please try again.'
            ]);
        }
        
        $stmt->close();
    }
}

$conn->close();
?>
