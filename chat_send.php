<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
include __DIR__ . '/config/database.php';
$user_session = session_id();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$name = trim($_POST['name'] ?? 'Anonim');
$message = trim($_POST['message'] ?? '');

if ($message === '') {
    echo json_encode(['success' => false, 'error' => 'Pesan kosong']);
    exit;
}

// sanitize lengths
$name = substr($name, 0, 100);
$message = substr($message, 0, 2000);

// Ensure table exists with user_session column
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

$stmt = $conn->prepare("INSERT INTO chat_messages (name, message, user_session) VALUES (?, ?, ?)");
if (!$stmt) {
    echo json_encode(['success' => false, 'error' => 'DB prepare failed']);
    exit;
}
$stmt->bind_param('sss', $name, $message, $user_session);
if ($stmt->execute()) {
    $id = $stmt->insert_id;
    // fetch the inserted row to return consistent format
    $res = $conn->query("SELECT id, name, message, user_session, created_at FROM chat_messages WHERE id = " . (int)$id);
    $row = $res ? $res->fetch_assoc() : null;
    // Also insert into `pesan` so admin dapat melihatnya di halaman Pesan Masuk
    // Use correct column names: isi_pesan, tanggal (not pesan, created_at, status)
    if ($row) {
        $p_name = $row['name'];
        $p_message = $row['message'];
        $p_tanggal = $row['created_at'];
        
        $insertedToPesan = false;
        
        // Variant A: use correct column names from actual pesan table schema
        $stmt2 = $conn->prepare("INSERT INTO pesan (nama, email, isi_pesan, tanggal) VALUES (?, ?, ?, ?)");
        if ($stmt2) {
            $emptyEmail = '';
            $stmt2->bind_param('ssss', $p_name, $emptyEmail, $p_message, $p_tanggal);
            if ($stmt2->execute()) $insertedToPesan = true;
            $stmt2->close();
        }

        // Variant B: fallback to contact.php style (nama, email, pesan - no tanggal)
        if (!$insertedToPesan) {
            $stmt3 = $conn->prepare("INSERT INTO pesan (nama, email, pesan) VALUES (?, ?, ?)");
            if ($stmt3) {
                $emptyEmail = '';
                $stmt3->bind_param('sss', $p_name, $emptyEmail, $p_message);
                if ($stmt3->execute()) $insertedToPesan = true;
                $stmt3->close();
            }
        }

        if (!$insertedToPesan) {
            error_log('chat_send: gagal menyimpan ke tabel pesan - schema mismatch or DB error: ' . $conn->error);
        }
    }
    echo json_encode(['success' => true, 'message' => $row]);
} else {
    echo json_encode(['success' => false, 'error' => 'Gagal menyimpan pesan']);
}
