<?php
require_once 'config.php';

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

$conn = getDBConnection();

// Helper function to get user ID from email
function getUserId($conn, $email) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user['id'];
    }
    $stmt->close();
    return null;
}

if ($action === 'get_goals') {
    $userEmail = $input['user_email'] ?? '';
    
    if (empty($userEmail)) {
        echo json_encode([
            'success' => false,
            'message' => 'User email is required.'
        ]);
        exit;
    }
    
    $userId = getUserId($conn, $userEmail);
    if (!$userId) {
        echo json_encode([
            'success' => false,
            'message' => 'User not found.'
        ]);
        exit;
    }
    
    // Get all goals for this user
    $stmt = $conn->prepare("SELECT id, name, category, type, progress, checked FROM goals WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $goals = [];
    while ($row = $result->fetch_assoc()) {
        $goals[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'genre' => $row['category'],
            'type' => $row['type'],
            'progress' => (int)$row['progress'],
            'checked' => (bool)$row['checked']
        ];
    }
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'goals' => $goals
    ]);
    
} elseif ($action === 'add_goal') {
    $userEmail = $input['user_email'] ?? '';
    $name = trim($input['name'] ?? '');
    $category = $input['category'] ?? '';
    $type = $input['type'] ?? 'progress';
    $progress = (int)($input['progress'] ?? 0);
    $checked = (bool)($input['checked'] ?? false);
    
    // Validate input
    if (empty($userEmail) || empty($name) || empty($category)) {
        echo json_encode([
            'success' => false,
            'message' => 'Missing required fields.'
        ]);
        exit;
    }
    
    $userId = getUserId($conn, $userEmail);
    if (!$userId) {
        echo json_encode([
            'success' => false,
            'message' => 'User not found.'
        ]);
        exit;
    }
    
    // Insert new goal
    $stmt = $conn->prepare("INSERT INTO goals (user_id, name, category, type, progress, checked) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssii", $userId, $name, $category, $type, $progress, $checked);
    
    if ($stmt->execute()) {
        $goalId = $conn->insert_id;
        echo json_encode([
            'success' => true,
            'message' => 'Goal added successfully!',
            'goal_id' => $goalId
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to add goal.'
        ]);
    }
    $stmt->close();
    
} elseif ($action === 'update_goal') {
    $goalId = (int)($input['goal_id'] ?? 0);
    $userEmail = $input['user_email'] ?? '';
    
    if (!$goalId || empty($userEmail)) {
        echo json_encode([
            'success' => false,
            'message' => 'Goal ID and user email are required.'
        ]);
        exit;
    }
    
    $userId = getUserId($conn, $userEmail);
    if (!$userId) {
        echo json_encode([
            'success' => false,
            'message' => 'User not found.'
        ]);
        exit;
    }
    
    // Build update query dynamically based on provided fields
    $updateFields = [];
    $params = [];
    $types = '';
    
    if (isset($input['name'])) {
        $updateFields[] = "name = ?";
        $params[] = trim($input['name']);
        $types .= 's';
    }
    if (isset($input['category'])) {
        $updateFields[] = "category = ?";
        $params[] = $input['category'];
        $types .= 's';
    }
    if (isset($input['progress'])) {
        $updateFields[] = "progress = ?";
        $params[] = (int)$input['progress'];
        $types .= 'i';
    }
    if (isset($input['checked'])) {
        $updateFields[] = "checked = ?";
        $params[] = (int)(bool)$input['checked'];
        $types .= 'i';
    }
    
    if (empty($updateFields)) {
        echo json_encode([
            'success' => false,
            'message' => 'No fields to update.'
        ]);
        exit;
    }
    
    $sql = "UPDATE goals SET " . implode(', ', $updateFields) . " WHERE id = ? AND user_id = ?";
    $params[] = $goalId;
    $params[] = $userId;
    $types .= 'ii';
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Goal updated successfully!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update goal.'
        ]);
    }
    $stmt->close();
    
} elseif ($action === 'delete_goal') {
    $goalId = (int)($input['goal_id'] ?? 0);
    $userEmail = $input['user_email'] ?? '';
    
    if (!$goalId || empty($userEmail)) {
        echo json_encode([
            'success' => false,
            'message' => 'Goal ID and user email are required.'
        ]);
        exit;
    }
    
    $userId = getUserId($conn, $userEmail);
    if (!$userId) {
        echo json_encode([
            'success' => false,
            'message' => 'User not found.'
        ]);
        exit;
    }
    
    // Delete goal
    $stmt = $conn->prepare("DELETE FROM goals WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $goalId, $userId);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Goal deleted successfully!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to delete goal.'
        ]);
    }
    $stmt->close();
    
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid action.'
    ]);
}

$conn->close();
?>
