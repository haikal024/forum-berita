<?php
header('Content-Type: application/json; charset=utf-8');
include '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$id_pesan = isset($_POST['id_pesan']) ? (int)$_POST['id_pesan'] : 0;
$reply = isset($_POST['reply']) ? trim($_POST['reply']) : '';

if (!$id_pesan || !$reply) {
    echo json_encode(['success' => false, 'error' => 'ID pesan atau balasan kosong']);
    exit;
}

// Create replies table if not exists
$create = "CREATE TABLE IF NOT EXISTS replies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pesan INT NOT NULL,
    balasan TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pesan) REFERENCES pesan(id_pesan) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($create);

// Insert reply to replies table
$stmt = $conn->prepare("INSERT INTO replies (id_pesan, balasan) VALUES (?, ?)");
if (!$stmt) {
    echo json_encode(['success' => false, 'error' => 'DB prepare failed: ' . $conn->error]);
    exit;
}

$stmt->bind_param('is', $id_pesan, $reply);
if ($stmt->execute()) {
    $reply_id = $stmt->insert_id;
    $created_at = date('Y-m-d H:i:s');
    
    // Also insert to chat_messages so user can see admin reply in chat
    $admin_name = "🔹 Admin";
    $stmt2 = $conn->prepare("INSERT INTO chat_messages (name, message) VALUES (?, ?)");
    if ($stmt2) {
        $stmt2->bind_param('ss', $admin_name, $reply);
        $stmt2->execute();
        $stmt2->close();
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Balasan berhasil disimpan dan dikirim ke chat',
        'reply' => [
            'id' => $reply_id,
            'balasan' => $reply,
            'created_at' => $created_at
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Gagal menyimpan balasan: ' . $stmt->error]);
}
$stmt->close();
?>
