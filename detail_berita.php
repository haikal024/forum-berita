<?php
include 'config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];
$sql = "SELECT * FROM berita WHERE id_berita = ? AND status = 'publish'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result === false) {
    echo "Error: " . htmlspecialchars($conn->error);
    exit();
} elseif ($result->num_rows > 0) {
    $berita = $result->fetch_assoc();
} else {
    echo "Berita tidak ditemukan atau belum disetujui.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $berita['judul']; ?> - Forum Berita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .animate-slide-in-left {
            animation: slideInLeft 0.6s ease-out forwards;
        }

        .article-image {
            transition: transform 0.5s ease-out;
        }

        .article-image:hover {
            transform: scale(1.02);
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }

        .back-button:hover {
            transform: translateX(-4px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .article-meta {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            font-size: 0.875rem;
            color: #6b7280;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .article-content {
            line-height: 1.8;
            color: #1f2937;
            font-size: 1.0625rem;
        }

        .article-content p {
            margin-bottom: 1.5rem;
        }

        .article-content strong {
            color: #111827;
            font-weight: 600;
        }

        .related-articles {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .related-card {
            background: white;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .related-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .related-card-title {
            padding: 1rem;
            font-weight: 600;
            color: #111827;
            font-size: 0.875rem;
            min-height: 3rem;
        }

        .read-more {
            display: inline-block;
            padding: 0.5rem 1rem;
            margin: 1rem 0.5rem 0.5rem 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 0.375rem;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.875rem;
        }

        .read-more:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php include_once('header.php'); ?>

    <!-- Hero Section with Image -->
    <div class="w-full bg-gradient-to-br from-slate-900 to-slate-800 text-white">
        <div class="max-w-4xl mx-auto px-4 py-8 md:py-12">
            <a href="index.php" class="back-button mb-6">
                ← Kembali ke Beranda
            </a>
            <h1 class="text-2xl md:text-4xl lg:text-5xl font-bold mb-4 animate-fade-in-up leading-tight">
                <?php echo htmlspecialchars($berita['judul']); ?>
            </h1>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto px-4 py-8 md:py-12">
        <!-- Article Meta Information -->
        <div class="article-meta mb-8 animate-fade-in-up" style="animation-delay: 0.1s;">
            <div class="meta-item">
                📅 <span><?php echo date('d M Y', strtotime($berita['tanggal'])); ?></span>
            </div>
            <div class="meta-item">
                👤 <span>Redaksi Forum Berita</span>
            </div>
            <div class="meta-item">
                ⏱️ <span>5 min read</span>
            </div>
        </div>

        <!-- Article Image -->
        <?php if (!empty($berita['gambar'])): ?>
            <div class="mb-8 animate-fade-in-up" style="animation-delay: 0.2s;">
                <img 
                    src="uploads/<?php echo htmlspecialchars($berita['gambar']); ?>" 
                    alt="<?php echo htmlspecialchars($berita['judul']); ?>" 
                    class="article-image w-full h-auto max-h-96 object-cover rounded-lg shadow-lg"
                >
            </div>
        <?php endif; ?>

        <!-- Article Content -->
        <div class="bg-white rounded-lg shadow-sm p-6 md:p-8 mb-12 animate-fade-in-up" style="animation-delay: 0.3s;">
            <div class="article-content">
                <?php echo nl2br(htmlspecialchars($berita['konten'] ?? $berita['isi'] ?? '')); ?>
            </div>
        </div>

        <!-- Share & Action Section -->
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-6 md:p-8 mb-12 animate-fade-in-up" style="animation-delay: 0.4s;">
            <h3 class="text-lg font-bold text-gray-800 mb-4">📢 Bagikan Artikel Ini</h3>
            <div class="flex gap-3 flex-wrap">
                <a href="https://wa.me/?text=<?php echo urlencode($berita['judul'] . ' - ' . $_SERVER['HTTP_HOST'] . '/detail_berita.php?id=' . $id); ?>" 
                   target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-colors">
                    📱 WhatsApp
                </a>
                <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode($berita['judul']); ?>" 
                   target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-400 hover:bg-blue-500 text-white rounded-lg transition-colors">
                    🐦 Twitter
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($_SERVER['HTTP_HOST'] . '/detail_berita.php?id=' . $id); ?>" 
                   target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    👍 Facebook
                </a>
            </div>
        </div>

        <!-- Related Articles -->
        <div class="mb-12 animate-fade-in-up" style="animation-delay: 0.5s;">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">📰 Artikel Lainnya</h2>
            <div class="related-articles">
                <?php
                    $stmt2 = $conn->prepare("SELECT id_berita, judul, gambar FROM berita WHERE id_berita != ? AND status = 'publish' LIMIT 3");
                    $stmt2->bind_param("i", $id);
                    $stmt2->execute();
                    $related = $stmt2->get_result();
                    
                    if ($related && $related->num_rows > 0) {
                        while ($rel = $related->fetch_assoc()) {
                            echo '<div class="related-card">';
                            if (!empty($rel['gambar'])) {
                                echo '<img src="uploads/' . htmlspecialchars($rel['gambar']) . '" alt="' . htmlspecialchars($rel['judul']) . '" class="w-full h-40 object-cover">';
                            }
                            echo '<div class="related-card-title">' . htmlspecialchars($rel['judul']) . '</div>';
                            echo '<div style="padding: 0 1rem 1rem 1rem;"><a href="detail_berita.php?id=' . $rel['id_berita'] . '" class="read-more">Baca Selengkapnya →</a></div>';
                            echo '</div>';
                        }
                    } else {
                        echo '<p class="text-gray-500 col-span-full">Belum ada artikel lainnya.</p>';
                    }
                ?>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-lg p-8 md:p-12 text-white text-center mb-12 animate-fade-in-up" style="animation-delay: 0.6s;">
            <h3 class="text-2xl font-bold mb-3">Punya Berita Menarik?</h3>
            <p class="mb-6 text-purple-100">Bagikan cerita Anda dengan komunitas kami</p>
            <a href="lapor.php" class="inline-block px-8 py-3 bg-white text-purple-600 font-bold rounded-lg hover:bg-gray-100 transition-colors">
                📝 Kirim Laporan
            </a>
        </div>
    </div>

    <?php include_once('footer.php'); ?>
</body>
</html>
