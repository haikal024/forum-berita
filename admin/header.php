<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
include '../config/database.php';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" type="text/css" href="../assets/css/tailwind-custom.css">
</head>
<body>
    <header>
        <nav class="bg-purple-800">
            <div class="container mx-auto px-4 py-3">
                <ul class="flex gap-4 justify-center">
                    <li><a class="text-white px-3 py-1 rounded hover:bg-purple-700" href="index.php">Dashboard</a></li>
                    <li><a class="text-white px-3 py-1 rounded hover:bg-purple-700" href="berita.php">Kelola Berita</a></li>
                    <li><a class="text-white px-3 py-1 rounded hover:bg-purple-700" href="pesan.php">Pesan Masuk</a></li>
                    <li><a class="text-white px-3 py-1 rounded hover:bg-purple-700" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </nav>
    </header>
    <div class="container admin-container">
