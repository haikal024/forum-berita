<?php
include '../config/database.php';
include 'header.php';

if (!isset($_GET['id'])) {
    header("Location: berita.php");
    exit();
}

$id = (int)$_GET['id'];
$message = '';

// Fetch existing data
if (!$conn) {
    die("Error: Database connection failed");
}

$stmt = $conn->prepare("SELECT * FROM berita WHERE id_berita = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$berita = $result->fetch_assoc();

if (!$berita) {
    header("Location: berita.php");
    exit();
}

// Initialize variables to prevent undefined key warnings
$judul = $berita['judul'] ?? '';
$konten = $berita['konten'] ?? $berita['isi'] ?? '';
$status = $berita['status'] ?? 'pending';
$gambar = $berita['gambar'] ?? '';
$tanggal = $berita['tanggal'] ?? date('Y-m-d');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $konten = $_POST['konten'];
    $status = $_POST['status'];
    $gambar = $berita['gambar']; // Keep old image by default

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "../uploads/";
        $gambar = basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $gambar;
        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            // File moved successfully
        }
    }

    $sql = "UPDATE berita SET judul = ?, konten = ?, gambar = ?, status = ?, isi = ? WHERE id_berita = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $message = "<p style='color:red; text-align:center; font-weight:bold;'>Error: " . $conn->error . "</p>";
    } else {
        $stmt->bind_param("sssssi", $judul, $konten, $gambar, $status, $konten, $id);

        if ($stmt->execute()) {
            $message = "<div class='bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6' role='alert'><p class='font-bold'>✓ Berita berhasil diperbarui!</p></div>";
            // Refresh data after update
            $refresh_stmt = $conn->prepare("SELECT * FROM berita WHERE id_berita = ?");
            $refresh_stmt->bind_param("i", $id);
            $refresh_stmt->execute();
            $result = $refresh_stmt->get_result();
            $berita = $result->fetch_assoc();
            $judul = $berita['judul'] ?? '';
            $konten = $berita['konten'] ?? $berita['isi'] ?? '';
            $status = $berita['status'] ?? 'pending';
            $gambar = $berita['gambar'] ?? '';
        } else {
            $message = "<div class='bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6' role='alert'><p class='font-bold'>✗ Error: " . $stmt->error . "</p></div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita - Forum Berita Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .animate-slide-in {
            animation: slideInDown 0.6s ease-out;
        }

        .animate-fade {
            animation: fadeIn 0.8s ease-out;
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .preview-image {
            max-width: 300px;
            height: auto;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-input-wrapper input[type=file] {
            position: absolute;
            left: -9999px;
        }

        .file-input-label {
            display: block;
            padding: 12px 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 0.375rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            font-weight: 600;
        }

        .file-input-label:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #667eea;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .back-link:hover {
            transform: translateX(-4px);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-100 to-slate-200 min-h-screen">
    <!-- Header already included -->

    <main class="max-w-3xl mx-auto px-4 py-8">
        <!-- Back Button -->
        <div class="mb-6 animate-slide-in">
            <a href="berita.php" class="back-link">
                ← Kembali ke Daftar Berita
            </a>
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-lg shadow-xl overflow-hidden animate-fade">
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-6 md:px-8 py-8">
                <h1 class="text-3xl font-bold text-white">✏️ Edit Berita</h1>
                <p class="text-purple-100 mt-2">Perbarui informasi berita Anda di sini</p>
            </div>

            <!-- Form Content -->
            <div class="p-6 md:p-8">
                <?= $message ?>

                <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
                    <!-- Judul -->
                    <div class="form-group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            📝 Judul Berita
                        </label>
                        <input 
                            type="text" 
                            name="judul" 
                            class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-lg transition-all"
                            placeholder="Masukkan judul berita..." 
                            value="<?= htmlspecialchars($judul) ?>" 
                            required
                        >
                    </div>

                    <!-- Konten -->
                    <div class="form-group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            📄 Isi Berita
                        </label>
                        <textarea 
                            name="konten" 
                            class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-lg transition-all h-48 md:h-64 resize-none"
                            placeholder="Tulis isi berita di sini..."
                            required
                        ><?= htmlspecialchars($konten) ?></textarea>
                        <p class="text-xs text-gray-500 mt-2">Minimal 10 karakter</p>
                    </div>

                    <!-- Status -->
                    <div class="form-group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            🏷️ Status Publikasi
                        </label>
                        <select 
                            name="status" 
                            class="form-select w-full px-4 py-3 border-2 border-gray-200 rounded-lg transition-all bg-white"
                        >
                            <option value="pending" <?= ($status == 'pending') ? 'selected' : '' ?>>⏳ Pending (Belum Disetujui)</option>
                            <option value="publish" <?= ($status == 'publish') ? 'selected' : '' ?>>✓ Publish (Disetujui)</option>
                        </select>
                    </div>

                    <!-- Gambar -->
                    <div class="form-group">
                        <label class="block text-sm font-semibold text-gray-700 mb-4">
                            🖼️ Gambar Berita
                        </label>

                        <!-- Current Image Preview -->
                        <?php if (!empty($gambar)): ?>
                            <div class="mb-6 p-4 bg-blue-50 rounded-lg border-2 border-blue-200">
                                <p class="text-sm text-gray-600 font-medium mb-3">Gambar Saat Ini:</p>
                                <img 
                                    src="../uploads/<?= htmlspecialchars($gambar) ?>" 
                                    alt="Preview" 
                                    class="preview-image"
                                >
                            </div>
                        <?php endif; ?>

                        <!-- File Input -->
                        <div class="file-input-wrapper">
                            <label for="gambar" class="file-input-label">
                                📤 Pilih Gambar Baru (Opsional)
                            </label>
                            <input 
                                type="file" 
                                name="gambar" 
                                id="gambar" 
                                accept="image/*"
                            >
                        </div>
                        <p class="text-xs text-gray-500 mt-3">Format: JPG, PNG, GIF | Ukuran maksimal: 5MB</p>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4 pt-4">
                        <button 
                            type="submit" 
                            class="submit-btn flex-1 text-white font-bold py-3 px-6 rounded-lg transition-all"
                        >
                            💾 Simpan Perubahan
                        </button>
                        <a 
                            href="berita.php" 
                            class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-6 rounded-lg text-center transition-all"
                        >
                            ❌ Batal
                        </a>
                    </div>
                </form>
            </div>

            <!-- Footer Note -->
            <div class="bg-gray-50 px-6 md:px-8 py-4 border-t border-gray-200">
                <p class="text-xs text-gray-600">
                    💡 <strong>Tips:</strong> Pastikan judul dan isi berita sudah benar sebelum menyimpan. Gambar akan diganti jika Anda memilih gambar baru.
                </p>
            </div>
        </div>

        <!-- Info Box -->
        <div class="mt-8 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-6 border-l-4 border-indigo-500">
            <h3 class="font-bold text-indigo-900 mb-2">ℹ️ Informasi Penting</h3>
            <ul class="text-sm text-indigo-800 space-y-1">
                <li>✓ Berita dengan status "Publish" akan tampil di halaman depan</li>
                <li>✓ Berita dengan status "Pending" hanya bisa dilihat oleh admin</li>
                <li>✓ Perubahan akan langsung diterapkan setelah menyimpan</li>
            </ul>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
