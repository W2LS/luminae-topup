<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Luminae Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="min-h-screen flex">
        <aside class="w-64 bg-[#4F46E5] text-white p-8 flex flex-col shadow-2xl">
            <div class="flex items-center gap-3 mb-12">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center font-black text-[#4F46E5] text-xl shadow-lg">L</div>
                <span class="text-xl font-bold tracking-widest uppercase">Admin</span>
            </div>
            <nav class="space-y-2">
                <a href="/categories" class="flex items-center gap-3 p-3 hover:bg-white/5 rounded-xl transition-all opacity-70 hover:opacity-100 group">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    <span class="font-semibold uppercase tracking-widest text-[10px]">Kelola Game</span>
                </a>

                <a href="/dashboard" class="flex items-center gap-3 p-3 hover:bg-white/5 rounded-xl transition-all opacity-70 hover:opacity-100 group">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span class="font-semibold uppercase tracking-widest text-[10px]">Kelola Stok</span>
                </a>

                <a href="/profile" class="flex items-center gap-3 p-3 bg-white/10 rounded-xl font-semibold border border-white/10 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span class="font-semibold uppercase tracking-widest text-[10px]">My Profile</span>
                </a>

                <button type="button" onclick="logout()" class="w-full flex items-center gap-3 p-3 text-red-200 hover:text-white hover:bg-red-500/20 rounded-xl transition-all opacity-70 hover:opacity-100 group">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span class="font-bold uppercase tracking-widest text-[10px]">Sign Out</span>
                </button>
            </nav>
        </aside>

        <main class="flex-1 p-10">
            <h2 class="text-3xl font-bold text-gray-900 tracking-tight mb-10">Informasi Akun</h2>

            <div class="max-w-2xl bg-white rounded-4xl shadow-sm border border-gray-100 overflow-hidden relative">

                <div class="absolute top-8 right-8">
                    <span class="inline-flex items-center gap-2 bg-green-50 text-green-700 px-4 py-1.5 rounded-full text-[10px] font-bold border border-green-100 shadow-sm">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                        </span>
                        ACTIVE VERIFIED
                    </span>
                </div>

                <div class="p-10 bg-indigo-50/30 flex items-center gap-8 border-b border-gray-100">
                    <div class="w-24 h-24 bg-white rounded-3xl overflow-hidden shadow-xl shadow-indigo-200 border-4 border-white flex items-center justify-center">
                        <img id="user-avatar" src="" alt="Profile Photo" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h3 class="text-3xl font-black text-gray-900 tracking-tighter pr-32" id="user-name">Memuat Nama...</h3>
                        <p class="text-brand-indigo font-bold text-xs uppercase tracking-[0.2em] mt-1">Administrator System</p>
                    </div>
                </div>

                <div class="p-10">
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em] block">Email Address</label>
                        <div class="flex items-center justify-between bg-gray-50 p-4 rounded-2xl border border-gray-100 mt-2">
                            <p class="text-gray-800 font-semibold text-lg" id="user-email">Memuat Email...</p>
                            <svg class="w-5 h-5 text-brand-indigo" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                            </svg>
                        </div>
                    </div>

                    <p class="mt-8 text-gray-400 text-[10px] uppercase tracking-widest font-medium">
                        Last Login: {{ date('d M Y') }} • Luminae Security System
                    </p>
                </div>
            </div>

            <p class="mt-8 text-gray-400 text-xs text-center max-w-2xl italic">
                Akses dashboard diberikan secara penuh untuk akun terverifikasi.
            </p>
        </main>
    </div>

    <script>
        const token = localStorage.getItem('token');
        if (!token) window.location.href = '/login'; // Proteksi halaman

        async function fetchProfile() {
            try {
                const response = await fetch('/api/user-profile', {
                    headers: {
                        'Authorization': `Bearer ${token}`, // Kirim Token JWT
                        'Accept': 'application/json'
                    }
                });

                if (response.status === 401) logout();

                const user = await response.json();

                // 1. Isi data teks
                document.getElementById('user-name').innerText = user.name;
                document.getElementById('user-email').innerText = user.email;

                // 2. Generate Foto Profil Otomatis (Cara 1)
                const avatarUrl = `https://ui-avatars.com/api/?name=${encodeURIComponent(user.name)}&background=4F46E5&color=fff&size=128&bold=true&rounded=false`;
                document.getElementById('user-avatar').src = avatarUrl;

            } catch (e) {
                console.error("Gagal mengambil profil:", e);
            }
        }

        function logout() {
            // 1. Hapus token JWT dari browser (localStorage/sessionStorage)
            localStorage.removeItem('token');

            // 2. Tampilkan alert sukses (Opsional biar keren)
            alert("Berhasil Sign Out. Sampai jumpa kembali, Admin!");

            // 3. Langsung tendang ke halaman welcome.blade.php (route '/')
            window.location.href = '/';
        }

        window.onload = fetchProfile;
    </script>
</body>
</html>
