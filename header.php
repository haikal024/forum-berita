<?php
session_start();
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum Berita</title>

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/forum-berita/assets/css/tailwind-custom.css">
    
    <style>
        * {
            scroll-behavior: smooth;
        }
        
        /* Animasi Fade In */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Animasi Slide In */
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        /* Animasi Pulse */
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        .animate-slide-in {
            animation: slideInLeft 0.6s ease-out;
        }
        
        .animate-pulse-light {
            animation: pulse 2s ease-in-out infinite;
        }
        
        /* Hover Effects */
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: #fbbf24;
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        /* Card Hover Effect */
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(139, 92, 246, 0.3);
        }
    </style>
</head>
<body class="bg-gray-50">
    <header>
        <nav class="bg-gradient-to-r from-purple-800 to-purple-900 shadow-lg sticky top-0 z-50">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center py-4">
                    <!-- Logo/Brand -->
                    <div class="flex items-center">
                        <a href="/forum-berita/" class="text-white font-bold text-xl hover:text-yellow-400 transition">
                            📰 Forum Berita
                        </a>
                    </div>
                    
                    <!-- Hamburger Menu (Mobile) -->
                    <button id="mobileMenuBtn" class="md:hidden text-white text-2xl focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    
                    <!-- Desktop Menu -->
                    <ul class="hidden md:flex gap-8 items-center">
                        <li><a class="nav-link text-white font-semibold hover:text-yellow-400" href="/forum-berita/">Beranda</a></li>
                        <li><a class="nav-link text-white font-semibold hover:text-yellow-400" href="/forum-berita/contact.php">Kontak</a></li>
                        <li><a class="nav-link text-white font-semibold hover:text-yellow-400" href="/forum-berita/lapor.php">Lapor</a></li>
                        <li><a class="nav-link text-white font-semibold hover:text-yellow-400" href="/forum-berita/chat.php">💬 Chat</a></li>
                    </ul>
                </div>
                
                <!-- Mobile Menu (Hidden by default) -->
                <ul id="mobileMenu" class="hidden md:hidden pb-4 space-y-3 bg-purple-700 rounded-lg">
                    <li><a class="block text-white font-semibold px-4 py-2 hover:bg-purple-800 rounded transition" href="/forum-berita/">Beranda</a></li>
                    <li><a class="block text-white font-semibold px-4 py-2 hover:bg-purple-800 rounded transition" href="/forum-berita/contact.php">Kontak</a></li>
                    <li><a class="block text-white font-semibold px-4 py-2 hover:bg-purple-800 rounded transition" href="/forum-berita/lapor.php">Lapor</a></li>
                    <li><a class="block text-white font-semibold px-4 py-2 hover:bg-purple-800 rounded transition" href="/forum-berita/chat.php">💬 Chat</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <script>
        // Mobile Menu Toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        });
        
        // Close menu when link is clicked
        document.querySelectorAll('#mobileMenu a').forEach(link => {
            link.addEventListener('click', () => {
                document.getElementById('mobileMenu').classList.add('hidden');
            });
        });
    </script>
    </header>