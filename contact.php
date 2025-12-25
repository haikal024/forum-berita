<?php
include 'config/database.php';
include 'header.php';
?>

<main class="container mx-auto px-4">
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-purple-800 mb-2">Hubungi Kami</h1>
            <p class="text-gray-600">Kami siap menjawab pertanyaan Anda </p>
        </div>

        <!-- Contact Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            
            <!-- Email Card -->
            <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition transform hover:scale-105">
                <div class="inline-block bg-red-100 p-4 rounded-full mb-4">
                    <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                    </svg>
                </div>
                <h2 class="text-xl font-semibold text-gray-800 mb-2">Email</h2>
                <p class="text-gray-600 mb-4">Kirim email langsung kepada kami</p>
                <a href="mailto:Hpmm@forumberita.com" class="inline-block bg-red-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-red-700 transition">
                    Hpmm@forumberita.com
                </a>
            </div>

            <!-- WhatsApp Card -->
            <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition transform hover:scale-105">
                <div class="inline-block bg-green-100 p-4 rounded-full mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.272-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-9.746 9.813c0 2.541.675 5.021 1.959 7.218l-2.083 7.61 7.794-2.045a9.82 9.82 0 004.79 1.225h.005c5.368 0 9.748-4.38 9.748-9.746 0-2.605-.675-5.038-1.96-7.18C20.575 7.172 17.197 3.979 12.98 3.979z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-semibold text-gray-800 mb-2">WhatsApp</h2>
                <p class="text-gray-600 mb-4">Chat dengan kami via WhatsApp</p>
                <a href="https://wa.me/6281958371051" target="_blank" class="inline-block bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700 transition">
                     +6281958371051
                </a>
            </div>

            <!-- Instagram Card -->
            <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition transform hover:scale-105">
                <div class="inline-block bg-pink-100 p-4 rounded-full mb-4">
                    <svg class="w-8 h-8 text-pink-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 0C5.373 0 0 5.373 0 12c0 6.627 5.373 12 12 12s12-5.373 12-12c0-6.627-5.373-12-12-12zm0 22c-5.523 0-10-4.477-10-10s4.477-10 10-10 10 4.477 10 10-4.477 10-10 10zm3.5-10.5c0 1.93-1.57 3.5-3.5 3.5s-3.5-1.57-3.5-3.5 1.57-3.5 3.5-3.5 3.5 1.57 3.5 3.5zm3.5-5c0-.552.448-1 1-1s1 .448 1 1-.448 1-1 1-1-.448-1-1zM6 12c0-3.314 2.686-6 6-6s6 2.686 6 6-2.686 6-6 6-6-2.686-6-6z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-semibold text-gray-800 mb-2">Instagram</h2>
                <p class="text-gray-600 mb-4">Follow kami di Instagram</p>
                <a href="https://instagram.com/forumberita" target="_blank" class="inline-block bg-pink-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-pink-700 transition">
                    Hpmm@forumberita
                </a>
            </div>

        </div>

        <!-- Alternative Contact Methods -->
        <div class="bg-gradient-to-r from-purple-50 to-blue-50 rounded-lg shadow p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Informasi Tambahan</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Jam Operasional -->
                <div>
                    <h3 class="text-lg font-semibold text-purple-800 mb-3">⏰ Jam Operasional</h3>
                    <ul class="text-gray-700 space-y-2">
                        <li>• Senin - Jumat: 09:00 - 17:00</li>
                        <li>• Sabtu: 10:00 - 14:00</li>
                        <li>• Minggu: Tutup</li>
                        <li class="text-sm text-gray-500 mt-3">Respon cepat via chat</li>
                    </ul>
                </div>

                <!-- Alamat -->
                <div>
                    <h3 class="text-lg font-semibold text-purple-800 mb-3">📍 Alamat</h3>
                    <p class="text-gray-700">
                        sekretariat Hpmm. Kom. Uinam <br>
                        Gowa Samata<br>
                        Indonesia<br>

                        <a href="https://maps.app.goo.gl/QYVx63PoCttyp1XU7" target="_blank" class="text-blue-600 hover:underline">Klik untuk melihat di Google Maps</a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="bg-white rounded-lg shadow-lg p-8 text-center">
            <h2 class="text-2xl font-bold text-gray-800 mb-3">Pilih Cara Kontak Anda</h2>
            <p class="text-gray-600 mb-6">Hubungi kami melalui channel yang paling nyaman untuk Anda. Tim kami siap membantu!</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="mailto:Hpmm@forumberita.com" class="inline-flex items-center gap-2 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                    📧 Email
                </a>
                <a href="https://wa.me/6281958371051" target="_blank" class="inline-flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                    💬 WhatsApp
                </a>
                <a href="https://instagram.com/hpmm.kom.uinam" target="_blank" class="inline-flex items-center gap-2 bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                    📸 Instagram
                </a>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
