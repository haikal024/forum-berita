<?php
include __DIR__ . '/../config/database.php';
$hash = password_hash('123', PASSWORD_DEFAULT);
$stmt = $conn->prepare('INSERT INTO admin (username,password) VALUES (?, ?)');
$user = 'haikal';
$stmt->bind_param('ss', $user, $hash);
if ($stmt->execute()) {
    echo "Inserted\n";
} else {
    echo "Error: " . $stmt->error . "\n";
}
?>