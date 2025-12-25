<?php
include 'header.php';

// Pastikan koneksi tersedia
if (!isset($conn) || !$conn) {
    die("Koneksi database gagal.");
}

/* ============================
   HANDLE DELETE ACTION
============================ */
if (isset($_GET['delete'])) {
    $id = filter_input(INPUT_GET, 'delete', FILTER_VALIDATE_INT);

    if ($id) {
        $del = $conn->prepare("DELETE FROM berita WHERE id_berita = ?");
        $del->bind_param('i', $id);
        $del->execute();
    }

    header("Location: berita.php");
    exit();
}

/* ============================
   HANDLE STATUS CHANGE
============================ */
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $statusParam = $_GET['status'];

    // Mapping status UI ke database
    $allowedStatus = [
        'disetujui' => 'publish',
        'publish'   => 'publish',
        'pending'   => 'pending',
        'ditolak'   => 'rejected',
        'rejected'  => 'rejected'
    ];

    $status = $allowedStatus[$statusParam] ?? null;

    if ($id && $status) {
        $stmt = $conn->prepare("UPDATE berita SET status = ? WHERE id_berita = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
    }

    header("Location: berita.php");
    exit();
}

/* ============================
   FETCH DATA BERITA
============================ */
$sql = "SELECT * FROM berita ORDER BY tanggal DESC";
$result = $conn->query($sql);

$rows = ($result !== false) ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<div class="container mx-auto px-4 mt-8">
    <div class="flex items-center gap-4 justify-between mb-6">
        <h1 class="text-2xl font-bold text-purple-800">Kelola Berita</h1>
        <a href="tambah_berita.php" class="bg-purple-800 text-white px-4 py-2 rounded whitespace-nowrap">+ Tambah Berita Baru</a>
    </div>

    <?php if (empty($rows)): ?>
        <div class="bg-white p-6 rounded shadow text-center text-gray-600">Belum ada berita</div>
    <?php else: ?>
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <?php foreach ($rows as $row): ?>
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-700"><?= htmlspecialchars($row['judul']) ?></td>
                        <td class="px-6 py-4">
                            <?php
                            $statusMap = [
                                'publish'  => ['Disetujui', 'bg-green-100 text-green-800'],
                                'pending'  => ['Pending', 'bg-yellow-100 text-yellow-800'],
                                'rejected' => ['Ditolak', 'bg-red-100 text-red-800']
                            ];
                            $label = $statusMap[$row['status']][0] ?? $row['status'];
                            $badge = $statusMap[$row['status']][1] ?? 'bg-gray-100 text-gray-800';
                            ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium <?= $badge ?>"><?= $label ?></span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600"><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                        <td class="px-6 py-4 text-sm">
                            <a class="text-purple-700 hover:underline" href="edit_berita.php?id=<?= $row['id_berita'] ?>">Edit</a>
                            <?php if ($row['status'] === 'pending'): ?>
                                <a class="ml-3 text-green-600 hover:underline" href="berita.php?id=<?= $row['id_berita'] ?>&status=disetujui" onclick="return confirm('Setujui berita ini?')">Setujui</a>
                                <a class="ml-3 text-yellow-600 hover:underline" href="berita.php?id=<?= $row['id_berita'] ?>&status=ditolak" onclick="return confirm('Tolak berita ini?')">Tolak</a>
                            <?php elseif ($row['status'] === 'publish'): ?>
                                <a class="ml-3 text-yellow-600 hover:underline" href="berita.php?id=<?= $row['id_berita'] ?>&status=ditolak" onclick="return confirm('Tolak berita ini?')">Tolak</a>
                            <?php elseif ($row['status'] === 'rejected'): ?>
                                <a class="ml-3 text-gray-700 hover:underline" href="berita.php?id=<?= $row['id_berita'] ?>&status=pending" onclick="return confirm('Kembalikan ke pending?')">Kembalikan</a>
                            <?php endif; ?>
                            <a class="ml-3 text-red-600 hover:underline" href="berita.php?delete=<?= $row['id_berita'] ?>" onclick="return confirm('Yakin ingin menghapus berita ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

<?php include 'footer.php'; ?>
