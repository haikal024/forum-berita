<?php
session_start();
include '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = isset($_POST['username']) ? $_POST['username'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    $sql = "SELECT * FROM admin WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id_admin'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Password salah";
        }
    } else {
        $error = "Username tidak ditemukan";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/tailwind-custom.css">
</head>
<body class="bg-gray-100 min-h-screen flex items-center">

    <div class="max-w-md w-full mx-auto bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-center text-purple-800 mb-4">Admin Login</h1>
        <form method="POST" action="" class="space-y-4">
            <?php if (isset($error)) { echo "<p class='text-red-600'>".htmlspecialchars($error)."</p>"; } ?>
            <input class="w-full border border-gray-300 rounded px-3 py-2" type="text" name="username" placeholder="Username" required>
            <input class="w-full border border-gray-300 rounded px-3 py-2" type="password" name="password" placeholder="Password" required>
            <button class="w-full bg-purple-800 text-white py-2 rounded font-semibold" type="submit">Login</button>
        </form>
    </div>

</body>
</html>
