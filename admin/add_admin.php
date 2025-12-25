<?php
session_start();
include '../config/database.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($username === '' || $password === '') {
        $message = 'Isi username dan password.';
    } else {
        // Cek apakah username sudah ada
        $check = $conn->prepare("SELECT id FROM admin WHERE username = ?");
        $check->bind_param('s', $username);
        $check->execute();
        $res = $check->get_result();
        if ($res->num_rows > 0) {
            $message = 'Username sudah digunakan.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
            $ins->bind_param('ss', $username, $hash);
            if ($ins->execute()) {
                $message = 'Admin baru berhasil dibuat.';
            } else {
                $message = 'Gagal membuat admin: ' . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tambah Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/tailwind-custom.css">
    <style>body{background:#f4f4f9}</style>
</head>
<body class="min-h-screen flex items-center">
    <div class="max-w-md w-full mx-auto bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-purple-800 mb-4">Tambah Admin</h1>
        <?php if ($message !== ''): ?>
            <p class="text-green-600"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <form method="post" action="" class="space-y-4">
            <input class="w-full border border-gray-300 rounded px-3 py-2" type="text" name="username" placeholder="Username" required>
            <input class="w-full border border-gray-300 rounded px-3 py-2" type="password" name="password" placeholder="Password" required>
            <button class="w-full bg-purple-800 text-white py-2 rounded font-semibold" type="submit">Buat Admin</button>
        </form>
        <p class="mt-4 text-sm"><a class="text-purple-700 hover:underline" href="login.php">Kembali ke login</a></p>
    </div>
</body>
</html>
