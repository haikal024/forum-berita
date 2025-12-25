<?php
include 'config/database.php';
include 'header.php';
?>

<main class="container mx-auto px-4 py-8">
    <!-- Hero Section -->
    <section class="mb-12 animate-fade-in">
        <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-2xl p-8 md:p-12 text-white shadow-xl">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">📰 Forum Berita</h1>
            <p class="text-lg md:text-xl mb-6 text-gray-100">Dapatkan informasi terbaru dan terpercaya dari berbagai sumber berita terkini</p>
            <a href="#berita-terbaru" class="inline-block bg-yellow-400 text-purple-900 px-6 py-3 rounded-lg font-semibold hover:bg-yellow-300 transition transform hover:scale-105">
                Lihat Berita Terbaru ↓
            </a>
        </div>
    </section>

    <!-- Berita Terbaru -->
    <section id="berita-terbaru" class="mb-12">
        <div class="flex items-center mb-8">
            <h2 class="text-3xl md:text-4xl font-bold text-purple-800">Berita Terbaru</h2>
            <div class="flex-1 ml-4 h-1 bg-gradient-to-r from-purple-600 to-transparent rounded"></div>
        </div>

        <?php
        $sql = "SELECT * FROM berita WHERE status = 'publish' ORDER BY tanggal DESC";
        $result = $conn->query($sql);

        if ($result === false) {
            echo "<p class='text-red-600 text-center text-lg'>❌ Error: " . htmlspecialchars($conn->error) . "</p>";
        } elseif ($result->num_rows > 0) {
            echo '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">';
            $index = 0;
            while ($row = $result->fetch_assoc()) {
                $index++;
                $delay = ($index * 0.1);
                ?>
                <article class="card-hover bg-white rounded-xl shadow-md overflow-hidden transform transition hover:shadow-2xl" style="animation: fadeIn 0.6s ease-out ${delay}s backwards;">
                    <!-- Image Container -->
                    <div class="relative overflow-hidden h-48 bg-gradient-to-br from-purple-200 to-blue-200">
                        <?php if (!empty($row['gambar'])): ?>
                            <img class="w-full h-full object-cover hover:scale-110 transition-transform duration-500" src="uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-4xl">📰</div>
                        <?php endif; ?>
                        <!-- Category Badge -->
                        <span class="absolute top-3 right-3 bg-purple-600 text-white px-3 py-1 rounded-full text-xs font-semibold">Berita</span>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-5">
                        <h2 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2 hover:text-purple-700 transition"><?= htmlspecialchars($row['judul']) ?></h2>
                        
                        <p class="text-sm text-gray-600 mb-4 line-clamp-2"><?= substr(htmlspecialchars($row['konten'] ?? $row['isi'] ?? ''), 0, 100) ?>...</p>
                        
                        <!-- Meta Info -->
                        <div class="flex justify-between items-center mb-4 text-xs text-gray-500">
                            <span>📅 <?= date('d M Y', strtotime($row['tanggal'] ?? date('Y-m-d'))) ?></span>
                            <span class="text-purple-600 font-semibold">👤 Admin</span>
                        </div>
                        
                        <!-- Read More Button -->
                        <a href="detail_berita.php?id=<?= $row['id_berita'] ?>" class="w-full inline-block text-center bg-gradient-to-r from-purple-600 to-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:from-purple-700 hover:to-blue-700 transition transform hover:scale-105">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </article>
                <?php
            }
            echo '</div>';
        } else {
            echo "<div class='text-center py-12'>";
            echo "<p class='text-6xl mb-4'>📭</p>";
            echo "<p class='text-gray-600 text-lg'>Belum ada berita yang dipublikasikan.</p>";
            echo "</div>";
        }
        ?>
    </section>

    <!-- Quick Links -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <a href="chat.php" class="card-hover bg-gradient-to-br from-blue-500 to-blue-600 text-white p-8 rounded-xl shadow-lg text-center">
            <div class="text-4xl mb-3">💬</div>
            <h3 class="text-xl font-bold mb-2">Chat Publik</h3>
            <p class="text-sm text-blue-100">Diskusi dengan pengguna lain</p>
        </a>
        
        <a href="lapor.php" class="card-hover bg-gradient-to-br from-red-500 to-red-600 text-white p-8 rounded-xl shadow-lg text-center">
            <div class="text-4xl mb-3">🚨</div>
            <h3 class="text-xl font-bold mb-2">Lapor Berita</h3>
            <p class="text-sm text-red-100">Laporkan berita tidak akurat</p>
        </a>
        
        <a href="contact.php" class="card-hover bg-gradient-to-br from-green-500 to-green-600 text-white p-8 rounded-xl shadow-lg text-center">
            <div class="text-4xl mb-3">📞</div>
            <h3 class="text-xl font-bold mb-2">Hubungi Kami</h3>
            <p class="text-sm text-green-100">Info kontak dan sosial media</p>
        </a>
    </section>

</main>

<?php include 'footer.php'; ?>
