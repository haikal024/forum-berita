<?php 
include 'header.php'; 

// Fetch counts for dashboard
$berita_result = $conn->query("SELECT COUNT(*) as count FROM berita WHERE status = 'pending'");
$berita_pending = ($berita_result && $berita_result->num_rows > 0) ? $berita_result->fetch_assoc()['count'] : 0;

// Add read_at column if doesn't exist
$conn->query("ALTER TABLE pesan ADD COLUMN IF NOT EXISTS read_at DATETIME NULL");

// Count unread messages only
$pesan_result = $conn->query("SELECT COUNT(*) as count FROM pesan WHERE read_at IS NULL");
$pesan_baru = ($pesan_result && $pesan_result->num_rows > 0) ? $pesan_result->fetch_assoc()['count'] : 0;

?>

<div class="container mx-auto px-4">
    <h1 class="text-3xl font-bold text-purple-800 mb-2">Dashboard Admin</h1>
    <p class="text-gray-700 mb-6">Selamat datang di panel admin. Dari sini Anda dapat mengelola konten website.</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <a href="berita.php" class="block bg-white border rounded-lg shadow px-6 py-6 hover:shadow-md hover:shadow-purple-300 transition">
            <div class="text-lg font-semibold text-gray-800">Kelola Berita</div>
            <div class="text-sm text-gray-500 mt-2">(<?= $berita_pending ?> laporan menunggu)</div>
        </a>

        <a href="pesan.php" class="block bg-white border rounded-lg shadow px-6 py-6 hover:shadow-md hover:shadow-red-300 transition relative">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-lg font-semibold text-gray-800">Pesan Masuk</div>
                    <div class="text-sm text-gray-500 mt-2"><?= $pesan_baru ?> pesan belum dibaca</div>
                </div>
                <?php if ($pesan_baru > 0): ?>
                <div class="relative">
                    <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-red-500 text-white text-xs font-bold">
                        <?= min($pesan_baru, 9) . ($pesan_baru > 9 ? '+' : '') ?>
                    </span>
                </div>
                <?php endif; ?>
            </div>
        </a>
    </div>

</div>

<?php include 'footer.php'; ?>
