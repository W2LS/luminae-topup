<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luminae - Top Up Instan & Aman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #FFFFFF; color: #1F2937; }
        .glass-header { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); }
    </style>

    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>

    <style>
        /* ... kode yang sudah ada ... */
        @keyframes bounce-slow {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
        }
        .animate-bounce-slow {
        animation: bounce-slow 4s ease-in-out infinite;
        }
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-indigo': '#4F46E5',
                        'light-gray': '#F9FAFB',   
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-white text-gray-800">

    <header class="glass-header fixed top-0 left-0 right-0 z-50 border-b border-gray-100">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center relative">

            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-brand-indigo rounded-lg flex items-center justify-center font-bold text-white shadow-lg">L</div>
                <a href="#" class="text-xl font-bold text-gray-900 tracking-widest uppercase">LUMINAE</a>
            </div>

            <nav class="hidden md:flex items-center space-x-8 absolute left-1/2 -translate-x-1/2">
                <a href="#about" class="text-gray-500 hover:text-brand-indigo font-medium transition-all">Tentang Kami</a>
                <a href="#services" class="text-gray-500 hover:text-brand-indigo font-medium transition-all">Layanan</a>
                <a href="#how-to" class="text-gray-600 hover:text-brand-indigo font-medium transition-all">Cara Top Up</a>
            </nav>

            <div class="flex gap-4 items-center">
                <a href="/login" class="hidden md:block text-gray-500 hover:text-brand-indigo text-sm font-semibold transition-all">Login Admin</a>
                <a href="#services" class="bg-brand-indigo hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-md shadow-lg shadow-indigo-200 transition-all text-sm">
                    Mulai Top Up
                </a>
            </div>

        </div>
    </header>

    <main>
        <section class="relative min-h-screen bg-brand-indigo flex items-center justify-center p-6 overflow-hidden">
            <div class="absolute inset-0 z-10 opacity-25 pointer-events-none flex items-center justify-center overflow-visible">
                <canvas id="circleSpectrum" width="1200" height="1200" class="w-[600px] h-[600px] max-w-none transform scale-100"></canvas>
            </div>

            <script src="{{ asset('spectrum.js') }}"></script>

            <div class="container mx-auto px-6 relative z-20 text-center md:text-left">
                <div class="max-w-3xl">
                    <p class="text-indigo-100 font-semibold tracking-widest uppercase mb-4 text-sm">#1 Automated Gaming Server</p>
                    <h1 class="text-5xl md:text-8xl font-black uppercase tracking-tighter leading-tight text-white mb-8">
                        Transaksi <br> Instan & Aman
                    </h1>
                    <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                        <a href="#services" class="bg-white text-brand-indigo font-bold py-4 px-10 rounded-md text-lg hover:bg-gray-50 transition-all shadow-2xl">
                            Beli Diamond
                        </a>
                        <a href="#about" class="border border-white/40 text-white font-bold py-4 px-10 rounded-md text-lg hover:bg-white/10 transition-all">
                            Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        </section>


        <section id="about" class="py-32 bg-brand-indigo relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <div class="bg-white/95 backdrop-blur-md rounded-[40px] p-10 md:p-16 shadow-2xl border border-white/20">
                <div class="flex flex-col lg:flex-row items-center gap-16 md:gap-20">

                    <div class="w-full lg:w-1/2 flex justify-center">
                        <div class="bg-brand-indigo p-12 md:p-20 rounded-[40px] shadow-2xl shadow-indigo-200 w-full max-w-md flex items-center justify-center transition-transform hover:scale-105 duration-500 animate-bounce-slow">
                            <img src="{{ asset('images/v2.png') }}" alt="Luminae Logo" class="w-full h-auto drop-shadow-2xl">
                        </div>
                    </div>

                    <div class="w-full lg:w-1/2 text-left">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-6 h-1 bg-brand-indigo rounded-full"></div>
                            <p class="text-brand-indigo font-bold uppercase tracking-[0.3em] text-xs">Luminae Official</p>
                        </div>

                        <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-8 leading-tight tracking-tighter uppercase italic">
                            OPEN SINCE 2020
                        </h2>

                        <p class="text-gray-600 text-lg leading-relaxed mb-10">
                            Luminae hadir untuk memberikan kemudahan, kecepatan, dan keamanan dalam setiap transaksi digital Anda.
                            Kami menyediakan ratusan pilihan produk mulai dari top up game hingga voucher digital dengan proses instan 24 jam.
                        </p>

                        <div class="flex flex-wrap gap-8 items-center pt-6 border-t border-gray-100">
                            <a href="#services" class="bg-brand-indigo text-white font-bold py-4 px-10 rounded-xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 text-lg">
                                Lihat Produk
                            </a>

                            <div class="flex items-center gap-3">
                                <div class="flex -space-x-2">
                                    <div class="w-8 h-8 rounded-full bg-gray-200 border-2 border-white"></div>
                                    <div class="w-8 h-8 rounded-full bg-gray-300 border-2 border-white"></div>
                                    <div class="w-8 h-8 rounded-full bg-indigo-100 border-2 border-white flex items-center justify-center text-[10px] font-bold text-brand-indigo">+50k</div>
                                </div>
                                <p class="text-xs text-gray-500 font-medium uppercase tracking-widest">Gamer Terdaftar</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


        <section id="how-to" class="py-24 bg-white">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-5xl font-black text-gray-900 mb-4 tracking-tighter uppercase italic">
                        Cara Top Up
                    </h2>
                    <div class="w-24 h-1.5 bg-brand-indigo mx-auto rounded-full"></div>
                    <p class="text-gray-500 mt-6 font-medium uppercase tracking-widest text-sm">3 Langkah Mudah Transaksi di Luminae</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <div class="relative p-10 bg-gray-50 rounded-[40px] border border-gray-100 transition-all hover:shadow-xl group">
                        <div class="absolute -top-6 left-10 w-12 h-12 bg-brand-indigo text-white flex items-center justify-center rounded-2xl font-black shadow-lg">1</div>
                        <h3 class="text-xl font-bold mb-4 mt-2">Pilih Game</h3>
                        <p class="text-gray-600 leading-relaxed">Cari dan pilih game favorit kamu di bagian layanan populer kami.</p>
                    </div>

                    <div class="relative p-10 bg-gray-50 rounded-[40px] border border-gray-100 transition-all hover:shadow-xl group">
                        <div class="absolute -top-6 left-10 w-12 h-12 bg-brand-indigo text-white flex items-center justify-center rounded-2xl font-black shadow-lg">2</div>
                        <h3 class="text-xl font-bold mb-4 mt-2">Isi Data</h3>
                        <p class="text-gray-600 leading-relaxed">Masukkan User ID game kamu dan pilih nominal top up yang diinginkan.</p>
                    </div>

                    <div class="relative p-10 bg-gray-50 rounded-[40px] border border-gray-100 transition-all hover:shadow-xl group">
                        <div class="absolute -top-6 left-10 w-12 h-12 bg-brand-indigo text-white flex items-center justify-center rounded-2xl font-black shadow-lg">3</div>
                        <h3 class="text-xl font-bold mb-4 mt-2">Bayar Instan</h3>
                        <p class="text-gray-600 leading-relaxed">Pilih metode pembayaran dan produk akan masuk otomatis dalam hitungan detik.</p>
                    </div>
                </div>
            </div>
        </section>


        <section id="services" class="py-24 bg-light-gray border-y border-gray-100">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-4xl font-black text-gray-900 mb-4 uppercase tracking-tighter italic">Layanan Populer</h2>
                <p class="text-gray-400 mb-16 uppercase tracking-widest text-xs font-bold">Pilih game favoritmu dan mulai transaksi</p>

                <div id="category-container" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6 md:gap-8">
                    <p class="col-span-full italic text-gray-400">Menghubungkan ke API server...</p>
                </div>
            </div>
        </section>

        <div id="productModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4">
            <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-md" onclick="closeProductModal()"></div>
            <div class="relative bg-white w-full max-w-4xl rounded-[40px] shadow-2xl overflow-hidden">
                <div class="flex flex-col md:flex-row h-full max-h-[90vh]">
                    <div id="modalSidebar" class="w-full md:w-1/3 bg-brand-indigo p-10 text-white flex flex-col items-center text-center">
                        <img id="modalGameLogo" src="" class="w-32 h-32 rounded-3xl shadow-2xl mb-6 object-cover border-4 border-white/20">
                        <h3 id="modalGameName" class="text-2xl font-black uppercase italic tracking-tighter mb-4">Game Name</h3>
                        <p class="text-indigo-100 text-sm opacity-80 italic">Silakan pilih nominal diamond yang tersedia untuk game ini.</p>
                    </div>
                    <div class="flex-1 p-10 overflow-y-auto bg-gray-50">
                        <div class="flex justify-between items-center mb-8">
                            <h4 class="font-bold text-gray-900 uppercase tracking-widest text-xs">Pilih Nominal Top Up</h4>
                            <button onclick="closeProductModal()" class="text-gray-400 hover:text-gray-900 transition-all font-bold uppercase text-[10px] tracking-widest">Tutup</button>
                        </div>
                        <div id="product-list" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            </div>
                    </div>
                </div>
            </div>
        </div>


        <div id="checkoutModal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4">
            <div class="absolute inset-0 bg-gray-900/90 backdrop-blur-sm" onclick="closeCheckoutModal()"></div>
            <div class="relative bg-white w-full max-w-md rounded-[40px] p-8 shadow-2xl overflow-y-auto max-h-[95vh] animate-in zoom-in duration-300">
                <h3 class="text-2xl font-black uppercase italic tracking-tighter mb-4 text-center">Scan & Bayar</h3>

                <div class="flex flex-col items-center mb-6 p-4 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">
                    <img src="{{ asset('images/qris-asli.jpeg') }}"
                        alt="QRIS Payment"
                        class="w-48 h-48 mb-4 rounded-xl shadow-md border-4 border-white object-contain bg-white">

                    <p class="text-[10px] font-black text-brand-indigo uppercase tracking-[0.2em]">Scan QRIS All Payment</p>
                </div>

                <div id="selectedProductInfo" class="mb-6 p-4 bg-indigo-50 rounded-2xl border border-indigo-100 text-center">
                    </div>

                <form id="checkoutForm" class="space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <input type="text" id="userId" required placeholder="ID (Server)"
                            class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none focus:ring-2 focus:ring-brand-indigo font-bold text-sm">
                        <input type="text" id="userNickname" required placeholder="Nickname"
                            class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none focus:ring-2 focus:ring-brand-indigo font-bold text-sm">
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 block">Nama Pengirim (Sesuai DANA/OVO/Rekening)</label>
                        <input type="text" id="payerName" required placeholder="Contoh: Budi Setiawan"
                            class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none focus:ring-2 focus:ring-brand-indigo font-bold text-sm">
                    </div>

                    <div class="bg-yellow-50 p-4 rounded-2xl border border-yellow-100">
                        <p class="text-[9px] text-yellow-700 font-bold leading-relaxed">
                            ⚠️ <span class="uppercase">Perhatian:</span> Silakan selesaikan pembayaran sebelum klik tombol di bawah. Jangan lupa screenshot bukti bayarnya!
                        </p>
                    </div>

                    <button type="submit" class="w-full py-5 bg-brand-indigo text-white font-black uppercase tracking-widest rounded-2xl shadow-xl hover:scale-[1.02] transition-all">
                        Konfirmasi & Kirim Bukti
                    </button>
                    <button type="button" onclick="closeCheckoutModal()" class="w-full text-gray-400 font-bold text-[10px] uppercase tracking-widest">Batal</button>
                </form>
            </div>
        </div>


        <section id="grow" class="py-24 bg-white">
            <div class="container mx-auto max-w-6xl text-center px-6">
                <h2 class="text-4xl font-bold text-gray-900 mb-16 tracking-tighter uppercase">Ekosistem Digital</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="p-8 rounded-3xl bg-white border border-gray-100 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all group">
                        <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 group-hover:text-white transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">LumiPay</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Sistem pembayaran otomatis yang mendukung semua bank dan e-wallet di Indonesia.</p>
                    </div>
                    <div class="p-8 rounded-3xl bg-white border border-gray-100 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all group">
                        <div class="w-14 h-14 bg-indigo-50 text-brand-indigo rounded-2xl flex items-center justify-center mb-6 group-hover:bg-brand-indigo group-hover:text-white transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4 uppercase">Custom Shop</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Buka toko top up sendiri dengan desain kustom yang sesuai dengan keinginan Anda.</p>
                    </div>
                    <div class="p-8 rounded-3xl bg-white border border-gray-100 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all group">
                        <div class="w-14 h-14 bg-pink-50 text-pink-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-pink-600 group-hover:text-white transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Distribution</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Distribusi produk digital skala besar dengan harga reseller terbaik di pasaran.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="py-32 bg-gray-50">
            <div class="max-w-4xl mx-auto px-4">
                <div class="bg-white rounded-[40px] p-12 shadow-2xl border border-gray-100 relative overflow-hidden">

                    <div class="absolute -top-24 -right-24 w-96 h-96 bg-indigo-50 rounded-full opacity-50 blur-2xl mix-blend-multiply pointer-events-none"></div>

                    <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-blue-50 rounded-full opacity-60 blur-2xl mix-blend-multiply pointer-events-none"></div>
                    <div class="relative z-10">
                        <div class="text-center mb-12">
                            <h2 class="text-4xl font-black text-gray-900 mb-4 uppercase italic tracking-tighter">Butuh Bantuan?</h2>
                            <p class="text-gray-400 font-medium tracking-wide">Customer service kami tersedia 24 jam untuk melayani Anda.</p>
                        </div>

                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <input type="text" id="contactName" placeholder="Nama Anda" required
                                    class="w-full p-5 bg-gray-50/80 backdrop-blur-sm border border-gray-100 rounded-2xl outline-none focus:ring-2 focus:ring-brand-indigo font-semibold transition-all">

                                <input type="email" id="contactEmail" placeholder="Email Anda" required
                                    class="w-full p-5 bg-gray-50/80 backdrop-blur-sm border border-gray-100 rounded-2xl outline-none focus:ring-2 focus:ring-brand-indigo font-semibold transition-all">
                            </div>

                            <textarea id="contactMessage" placeholder="Tulis pesan atau pertanyaan Anda di sini..." required
                                class="w-full p-5 bg-gray-50/80 backdrop-blur-sm border border-gray-100 rounded-2xl outline-none focus:ring-2 focus:ring-brand-indigo font-semibold h-40 resize-none transition-all"></textarea>

                            <button onclick="sendContactMessage()"
                                class="w-full py-6 bg-[#4F46E5] text-white font-black uppercase tracking-[0.3em] rounded-2xl shadow-xl hover:bg-indigo-700 hover:scale-[1.01] active:scale-95 transition-all relative overflow-hidden group">
                                <span class="absolute top-0 left-0 w-full h-full bg-white/20 transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></span>
                                Kirim Pesan Sekarang
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <footer class="relative bg-brand-indigo pt-32 pb-12 overflow-hidden">

        <div class="absolute top-0 left-0 w-full overflow-hidden leading-[0]">
            <svg class="relative block w-[calc(100%+1.3px)] h-[80px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z"
                    class="fill-gray-50"></path>
            </svg>
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-8 mb-12 text-center md:text-left">
                <div>
                    <div class="flex items-center justify-center md:justify-start gap-3 mb-4">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center font-black text-brand-indigo shadow-lg">L</div>
                        <span class="text-2xl font-black text-white tracking-widest uppercase italic">LUMINAE</span>
                    </div>
                    <p class="text-indigo-200 text-sm max-w-xs leading-relaxed">Top up game paling gacor, instan, dan terpercaya di seluruh Cyberia.</p>
                </div>

                <div class="flex gap-12">
                    <div class="flex flex-col gap-3">
                        <p class="text-white font-bold text-[10px] uppercase tracking-widest opacity-50">Navigasi</p>
                        <a href="#about" class="text-indigo-100 hover:text-white text-sm transition-all font-medium">Tentang Kami</a>
                        <a href="#services" class="text-indigo-100 hover:text-white text-sm transition-all font-medium">Layanan</a>
                    </div>
                    <div class="flex flex-col gap-3">
                        <p class="text-white font-bold text-[10px] uppercase tracking-widest opacity-50">Bantuan</p>
                        <a href="#contact" class="text-indigo-100 hover:text-white text-sm transition-all font-medium">Support</a>
                        <a href="#how-to" class="text-indigo-100 hover:text-white text-sm transition-all font-medium">Cara Bayar</a>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-white/10 text-center">
                <p class="text-indigo-300/60 text-[10px] font-black uppercase tracking-[0.4em] italic">
                    &copy; 2025 Luminae Official. Project UAP Pemrograman Web.
                </p>
            </div>
        </div>
    </footer>

    <script>
        let allCategories = [];

        // 1. Ambil Daftar Game Utama (Level 1)
        async function fetchCategories() {
            try {
                const response = await fetch('/api/public-categories'); // Rute publik di api.php
                allCategories = await response.json();
                const container = document.getElementById('category-container');
                container.innerHTML = '';

                allCategories.forEach(cat => {
                    container.innerHTML += `
                        <div onclick="openProductModal(${cat.id})" class="group cursor-pointer">
                            <div class="relative bg-white p-2 rounded-[32px] border border-gray-100 shadow-xl group-hover:border-brand-indigo group-hover:shadow-indigo-100 transition-all duration-500 transform group-hover:-translate-y-2">
                                <img src="${cat.thumbnail || 'https://via.placeholder.com/150'}" class="w-full aspect-square object-cover rounded-[24px]">
                            </div>
                            <h3 class="mt-4 font-bold text-gray-900 uppercase tracking-tighter text-sm group-hover:text-brand-indigo transition-all">${cat.name}</h3>
                        </div>`;
                });
            } catch (e) { console.error("API Error:", e); }
        }

        // 2. Munculkan Modal Produk (Level 2)
        async function openProductModal(categoryId) {
            const category = allCategories.find(c => c.id === categoryId);
            document.getElementById('modalGameName').innerText = category.name;
            document.getElementById('modalGameLogo').src = category.thumbnail;

            const productList = document.getElementById('product-list');
            productList.innerHTML = '<p class="text-gray-400 italic text-xs uppercase tracking-widest">Memuat produk...</p>';

            document.getElementById('productModal').classList.remove('hidden');
            document.getElementById('productModal').classList.add('flex');
            document.body.style.overflow = 'hidden';

            try {
                const response = await fetch('/api/games'); // Ambil stok diamond
                const allGames = await response.json();
                const products = allGames.filter(g => g.category_id === categoryId); // Filter sesuai game yang diklik

                productList.innerHTML = '';
                products.forEach(p => {
                    productList.innerHTML += `
                        <div class="bg-white p-6 rounded-2xl border border-gray-100 hover:border-brand-indigo hover:shadow-lg transition-all group">
                            <h5 class="font-black text-gray-900 italic tracking-tighter uppercase mb-2">${p.name}</h5>
                            <p class="text-2xl font-black text-brand-indigo">Rp ${p.price.toLocaleString('id-ID')}</p>
                            <p class="text-[10px] text-gray-400 font-bold mt-2 italic uppercase">Stok Tersedia: ${p.stock}</p>

                            <button onclick="openCheckoutModal(${p.id}, '${p.name}', ${p.price})"
                                class="mt-6 w-full py-3 bg-gray-900 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-brand-indigo transition-all">
                                Beli Sekarang
                            </button>
                        </div>`;
                });
            } catch (e) { console.error(e); }
        }


        function sendContactMessage() {
            // 1. Ambil data dari input
            const name = document.getElementById('contactName').value;
            const email = document.getElementById('contactEmail').value;
            const message = document.getElementById('contactMessage').value;

            // 2. Validasi sederhana biar nggak kirim pesan kosong
            if (!name || !email || !message) {
                alert("Waduh Bang, isi dulu semua kolomnya ya!");
                return;
            }

            // 3. Format pesan WhatsApp
            const waMessage = `*HALO ADMIN - LUMINAE SUPPORT*
        ----------------------------------------
        *Nama:* ${name}
        *Email:* ${email}
        ----------------------------------------
        *Pesan:*
        ${message}
        ----------------------------------------
        Mohon bantuannya ya Min!`;

            // 4. Redirect ke WhatsApp (Samakan nomornya sama yang tadi ya Bang)
            const waNumber = "6282229060043"; // Ganti dengan nomor WA Abang
            window.location.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(waMessage)}`;
        }


        function closeProductModal() {
            document.getElementById('productModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // 1. Variabel Global untuk menampung data sementara
        let currentProduct = "";
        let currentPrice = 0;
        let currentProductId = null;

        // 2. Fungsi Membuka Modal Konfirmasi ID
        function openCheckoutModal(productId, productName, price) {
            currentProductId = productId; // Sekarang ID-nya benar-benar tersimpan
            currentProduct = productName;
            currentPrice = price;

            document.getElementById('selectedProductInfo').innerHTML = `
                <p class="text-[10px] text-indigo-600 font-bold uppercase tracking-widest mb-1">Item Terpilih:</p>
                <p class="text-xl font-black text-gray-900 leading-tight">${productName}</p>
                <p class="text-2xl font-black text-brand-indigo mt-2">Rp ${price.toLocaleString('id-ID')}</p>
            `;

            document.getElementById('checkoutModal').classList.remove('hidden');
            document.getElementById('checkoutModal').classList.add('flex');
        }

        // 3. Fungsi Menutup Modal Checkout
        function closeCheckoutModal() {
            document.getElementById('checkoutModal').classList.add('hidden');
            document.getElementById('checkoutModal').classList.remove('flex');
        }

        document.getElementById('checkoutForm').onsubmit = async (e) => {
            e.preventDefault();

            try {
                // 1. Kurangi stok dulu
                const response = await fetch(`/api/reduce-stock/${currentProductId}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' }
                });

                if (!response.ok) throw new Error("Gagal potong stok");

                // 2. Ambil data input
                const userId = document.getElementById('userId').value;
                const nickname = document.getElementById('userNickname').value;
                const payerName = document.getElementById('payerName').value;

                // 3. GUNAKAN BACKTICK (`) UNTUK PESAN
                const msg = `*KONFIRMASI PEMBAYARAN QRIS - LUMINAE*
        ----------------------------------------
        *Produk:* ${currentProduct}
        *Harga:* Rp ${currentPrice.toLocaleString('id-ID')}
        ----------------------------------------
        *User ID:* ${userId}
        *Nickname:* ${nickname}
        *Nama Pengirim:* ${payerName}
        ----------------------------------------
        Mohon segera diproses ya Min!
        KIRIM BUKTI PEMBAYARAN DI BAWAH CHAT INI YAA. TERIMA KASIH!`;

                window.location.href = `https://wa.me/6282229060043?text=${encodeURIComponent(msg)}`;

            } catch (error) {
                alert("Waduh, gagal memproses transaksi. Coba lagi ya Bang!");
                console.error(error);
            }
        };

        window.onload = fetchCategories;
    </script>
</body>
</html>
