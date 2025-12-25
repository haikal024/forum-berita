<?php
include 'header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $konten = $_POST['konten'];
    $status = $_POST['status'];
    $gambar = '';

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "../uploads/";
        $gambar = basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $gambar;
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
    }

    // Gunakan kolom 'isi' sesuai dengan struktur tabel (konsisten dengan `lapor.php`)
    $sql = "INSERT INTO berita (judul, isi, gambar, status) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        $message = "<p style='color:red; text-align:center; font-weight:bold;'>Prepare error: " . htmlspecialchars($conn->error) . "</p>";
    } else {
        $stmt->bind_param("ssss", $judul, $konten, $gambar, $status);

        if ($stmt->execute()) {
            // Setelah berhasil, alihkan ke halaman daftar berita
            header("Location: berita.php");
            exit();
        } else {
            $message = "<p style='color:red; text-align:center; font-weight:bold;'>Error: " . htmlspecialchars($stmt->error) . "</p>";
        }
    }
}
?>

<div class="container mx-auto px-4">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-purple-800 mb-4">Tambah Berita Baru</h1>
        <?= $message ?>
        <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input class="w-full border border-gray-300 rounded px-3 py-2" type="text" name="judul" placeholder="Judul Berita" required>
            <textarea class="w-full border border-gray-300 rounded px-3 py-2 h-40" name="konten" placeholder="Isi Berita" required></textarea>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" for="status">Status</label>
                <select class="w-full border border-gray-300 rounded px-3 py-2" name="status" id="status" required>
                    <option value="pending">Pending</option>
                    <option value="publish">Disetujui</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" for="gambar">Upload Gambar</label>
                <input class="block w-full text-sm text-gray-600" type="file" name="gambar" id="gambar">
            </div>

            <div>
                <button type="submit" class="w-full bg-purple-800 text-white font-semibold py-3 rounded">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
