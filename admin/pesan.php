<?php
include 'header.php';

// Handle delete action
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM pesan WHERE id_pesan = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: pesan.php");
    exit();
}

// Handle status update to 'read'
// Ensure read_at column exists
$conn->query("ALTER TABLE pesan ADD COLUMN IF NOT EXISTS read_at DATETIME NULL");

$sql = "SELECT * FROM pesan ORDER BY tanggal DESC";
$result = $conn->query($sql);
if (!$result) {
    $result = false; // Set to false if query fails, untuk menghindari error saat loop
}
?>

<div class="container mx-auto px-4">
    <h1 class="text-2xl font-bold text-purple-800 mb-4">Pesan Masuk</h1>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pesan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): 
                        $is_unread = empty($row['read_at']);
                    ?>
                    <tr class="<?= $is_unread ? 'bg-blue-50 font-semibold' : '' ?>">
                        <td class="px-6 py-4 relative">
                            <?= htmlspecialchars($row['nama']) ?>
                            <?php if ($is_unread): ?>
                                <span class="absolute left-1 top-1/2 transform -translate-y-1/2 inline-block h-3 w-3 rounded-full bg-red-500"></span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4"><?= htmlspecialchars($row['email']) ?></td>
                        <td class="px-6 py-4"><?= substr(htmlspecialchars($row['isi_pesan']), 0, 80) . '...' ?></td>
                        <td class="px-6 py-4"><?php
                            $created = null;
                            if (!empty($row['tanggal'])) $created = $row['tanggal'];
                            echo $created ? date('d M Y', strtotime($created)) : '-';
                        ?></td>
                        <td class="px-6 py-4">
                            <a class="text-purple-700 hover:underline" href="lihat_pesan.php?id=<?= $row['id_pesan'] ?>">Lihat</a>
                            <a class="ml-3 text-red-600 hover:underline" href="pesan.php?delete=<?= $row['id_pesan'] ?>" onclick="return confirm('Yakin ingin menghapus pesan ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada pesan masuk</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<?php include 'footer.php'; ?>
