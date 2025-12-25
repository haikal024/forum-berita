<?php
include __DIR__ . '/../config/database.php';
$user = 'haikal';
$stmt = $conn->prepare('SELECT password FROM admin WHERE username = ? LIMIT 1');
$stmt->bind_param('s', $user);
$stmt->execute();
$res = $stmt->get_result();
if ($row = $res->fetch_assoc()) {
    $hash = $row['password'];
    echo "Stored hash: " . $hash . PHP_EOL;
    var_dump(password_verify('123', $hash));
} else {
    echo "User not found\n";
}
?>