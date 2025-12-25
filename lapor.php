<?php
include 'config/database.php';
include 'header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = isset($_POST['judul']) ? trim($_POST['judul']) : '';
    $isi = isset($_POST['konten']) ? trim($_POST['konten']) : '';
    $gambar = '';

    if (empty($judul) || empty($isi)) {
        $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg animate-pulse'>⚠️ Judul dan isi berita harus diisi.</div>";
    } else {
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            $target_dir = "uploads/";
            $gambar = basename($_FILES["gambar"]["name"]);
            $target_file = $target_dir . $gambar;
            move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
        }

        $sql = "INSERT INTO berita (judul, isi, gambar, status) VALUES (?, ?, ?, 'pending')";
        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg'>❌ Error: " . htmlspecialchars($conn->error) . "</div>";
        } else {
            $stmt->bind_param("sss", $judul, $isi, $gambar);
            if ($stmt->execute()) {
                $message = "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg animate-pulse'>✅ Laporan berita berhasil dikirim dan sedang menunggu persetujuan.</div>";
            } else {
                $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg'>❌ Error: " . htmlspecialchars($stmt->error) . "</div>";
            }
        }
    }
}
?>

<main class="container mx-auto px-4 py-8">
    <!-- Hero Section -->
    <section class="mb-12 animate-fade-in">
        <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-2xl p-8 md:p-12 text-white shadow-xl">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">🚨 Laporkan Berita</h1>
            <p class="text-lg md:text-xl text-red-100">Bantu kami menjaga kualitas informasi dengan melaporkan berita yang tidak akurat atau menyesatkan</p>
        </div>
    </section>

    <div class="max-w-3xl mx-auto">
        <?= $message ?>

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <!-- Form Header -->
            <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 md:px-8 py-6 text-white">
                <h2 class="text-2xl font-bold">Formulir Laporan Berita</h2>
                <p class="text-red-100 mt-1">Isi data di bawah dengan lengkap dan akurat</p>
            </div>

            <!-- Form Content -->
            <form action="" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 space-y-6">
                
                <!-- Judul Berita -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">📝 Judul Berita</label>
                    <input 
                        class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-red-500 transition text-gray-900" 
                        type="text" 
                        name="judul" 
                        placeholder="Masukkan judul berita..." 
                        required
                    >
                </div>

                <!-- Isi Berita -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">📄 Isi Berita</label>
                    <textarea 
                        class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-red-500 transition text-gray-900 resize-none" 
                        name="konten" 
                        placeholder="Tulis isi berita lengkap di sini..." 
                        rows="8" 
                        required
                    ></textarea>
                    <p class="text-xs text-gray-500 mt-2">Minimal 50 karakter, maksimal 5000 karakter</p>
                </div>

                <!-- Image Upload -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">📸 Unggah Gambar (Opsional)</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-red-500 transition cursor-pointer" id="dropZone">
                        <input 
                            class="hidden" 
                            type="file" 
                            name="gambar" 
                            id="gambar"
                            accept="image/*"
                        >
                        <div class="text-5xl mb-2">📤</div>
                        <p class="text-gray-600 font-semibold">Drag & drop gambar di sini</p>
                        <p class="text-xs text-gray-500 mt-1">atau klik untuk memilih file</p>
                        <p class="text-xs text-gray-500 mt-2">Format: JPG, PNG, GIF (Max 5MB)</p>
                    </div>
                    <p id="fileName" class="text-sm text-green-600 mt-2 hidden">✅ File dipilih</p>
                </div>

                <!-- Warning Box -->
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                    <p class="text-sm text-yellow-800">
                        <strong>⚠️ Perhatian:</strong> Pastikan informasi yang Anda laporkan akurat dan dapat diverifikasi. Laporan palsu dapat mengakibatkan tindakan administratif.
                    </p>
                </div>

                <!-- Submit Button -->
                <button 
                    class="w-full bg-gradient-to-r from-red-600 to-red-700 text-white font-bold py-3 rounded-lg hover:from-red-700 hover:to-red-800 transition transform hover:scale-105 shadow-lg" 
                    type="submit"
                >
                    🚀 Kirim Laporan
                </button>

                <p class="text-xs text-gray-500 text-center">
                    Dengan mengirim laporan, Anda setuju dengan kebijakan kami dan data akan diproses sesuai ketentuan yang berlaku.
                </p>
            </form>
        </div>

        <!-- Tips Section -->
        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-md card-hover text-center">
                <div class="text-4xl mb-3">✅</div>
                <h3 class="font-bold text-gray-800 mb-2">Jelas & Spesifik</h3>
                <p class="text-sm text-gray-600">Jelaskan dengan detail apa yang salah atau menyesatkan</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md card-hover text-center">
                <div class="text-4xl mb-3">📸</div>
                <h3 class="font-bold text-gray-800 mb-2">Bukti Visual</h3>
                <p class="text-sm text-gray-600">Sertakan gambar jika ada untuk memperkuat laporan</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md card-hover text-center">
                <div class="text-4xl mb-3">⏱️</div>
                <h3 class="font-bold text-gray-800 mb-2">Cepat Diproses</h3>
                <p class="text-sm text-gray-600">Tim kami akan meninjau laporan Anda dengan segera</p>
            </div>
        </div>
    </div>
</main>

<script>
    // File upload with drag & drop
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('gambar');
    const fileName = document.getElementById('fileName');

    dropZone.addEventListener('click', () => fileInput.click());

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => {
            dropZone.classList.add('bg-red-100', 'border-red-500');
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => {
            dropZone.classList.remove('bg-red-100', 'border-red-500');
        }, false);
    });

    dropZone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        fileInput.files = files;
        if (files.length > 0) {
            fileName.classList.remove('hidden');
        }
    }, false);

    fileInput.addEventListener('change', () => {
        if (fileInput.files.length > 0) {
            fileName.classList.remove('hidden');
        }
    });
</script>

<?php include 'footer.php'; ?>

<?php include 'footer.php'; ?>
