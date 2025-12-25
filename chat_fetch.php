<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
include __DIR__ . '/config/database.php';

$after_id = isset($_GET['after_id']) ? (int)$_GET['after_id'] : 0;
$user_session = session_id();

// Ensure table exists so queries don't fail
$create = "CREATE TABLE IF NOT EXISTS chat_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    user_session VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($create);

// Check if user_session column exists, if not add it
$checkCol = $conn->query("SHOW COLUMNS FROM chat_messages LIKE 'user_session'");
if ($checkCol && $checkCol->num_rows === 0) {
    $conn->query("ALTER TABLE chat_messages ADD COLUMN user_session VARCHAR(100) AFTER name");
}

$limit = 100;
// Show user's own messages + admin messages (admin messages have name containing 'Admin')
$sql = "SELECT id, name, message, user_session, created_at FROM chat_messages " .
       "WHERE " .
       "(user_session = '" . $conn->real_escape_string($user_session) . "' OR name LIKE '%Admin%') " .
       ($after_id > 0 ? "AND id > " . $after_id : "") .
       " ORDER BY id ASC LIMIT " . $limit;

$res = $conn->query($sql);
$messages = [];
if ($res) {
    while ($row = $res->fetch_assoc()) {
        // safe cast
        $messages[] = [
            'id' => (int)$row['id'],
            'name' => $row['name'],
            'message' => $row['message'],
            'user_session' => $row['user_session'],
            'created_at' => $row['created_at']
        ];
    }
}

echo json_encode(['success' => true, 'messages' => $messages]);
