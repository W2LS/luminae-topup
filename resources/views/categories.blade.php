<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Game - Luminae Admin</title>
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
                <a href="/categories" class="flex items-center gap-3 p-3 bg-white/10 rounded-xl font-semibold border border-white/10 transition-all">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    <span class="font-semibold uppercase tracking-widest text-[10px]">Kelola Game</span>
                </a>

                <a href="/dashboard" class="flex items-center gap-3 p-3 hover:bg-white/5 rounded-xl transition-all opacity-70 hover:opacity-100 group">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span class="font-semibold uppercase tracking-widest text-[10px]">Kelola Stok</span>
                </a>

                <a href="/profile" class="flex items-center gap-3 p-3 hover:bg-white/5 rounded-xl transition-all opacity-70 hover:opacity-100 group">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span class="font-semibold uppercase tracking-widest text-[10px]">My Profile</span>
                </a>

                <button type="button" onclick="logout()" class="w-full flex items-center gap-3 p-3 text-red-200 hover:text-white hover:bg-red-500/20 rounded-xl transition-all opacity-70 hover:opacity-100 group">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span class="font-bold uppercase tracking-widest text-[10px]">Sign Out</span>
                </button>
            </nav>
        </aside>

        <main class="flex-1 p-10 overflow-y-auto">
            <div class="flex justify-between items-center mb-10">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Kelola Game Utama</h2>
                    <p class="text-gray-500 text-sm mt-1 uppercase tracking-widest font-medium">Daftar Game yang Tersedia di Luminae</p>
                </div>
                <button onclick="openModal()" class="bg-[#4F46E5] hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition-all">+ Tambah Game Utama</button>
            </div>

            <div class="bg-white rounded-4xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Logo</th>
                            <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Nama Game</th>
                            <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Slug</th>
                            <th class="px-8 py-5 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="category-table-body" class="divide-y divide-gray-50"></tbody>
                </table>
            </div>
        </main>
    </div>

    <div id="categoryModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
        <div class="relative bg-white w-full max-w-md rounded-4xl shadow-2xl p-10">
            <h3 class="text-2xl font-black text-gray-900 mb-6 uppercase italic tracking-tighter">Tambah Game Baru</h3>
            <form id="categoryForm" class="space-y-6">
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 block">Nama Game (Contoh: Mobile Legends)</label>
                    <input type="text" id="catName" required class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none font-semibold">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 block">Link Thumbnail/Logo (Opsional)</label>
                    <input type="text" id="catThumbnail" class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none font-semibold">
                </div>
                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="closeModal()" class="flex-1 py-4 bg-gray-100 text-gray-600 font-bold rounded-2xl">Batal</button>
                    <button type="submit" class="flex-1 py-4 bg-[#4F46E5] text-white font-bold rounded-2xl shadow-lg shadow-indigo-100">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const token = localStorage.getItem('token');
        if (!token) window.location.href = '/login';

        async function loadCategories() {
            try {
                const response = await fetch('/api/categories', {
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                const categories = await response.json();
                const tbody = document.getElementById('category-table-body');
                tbody.innerHTML = '';

                categories.forEach(cat => {
                    tbody.innerHTML += `
                        <tr class="hover:bg-gray-50 transition-all">
                            <td class="px-8 py-6">
                                <img src="${cat.thumbnail || 'https://via.placeholder.com/50'}" class="w-12 h-12 rounded-xl object-cover border border-gray-100">
                            </td>
                            <td class="px-8 py-6 font-bold text-gray-900 uppercase">${cat.name}</td>
                            <td class="px-8 py-6 text-gray-500 text-sm italic">${cat.slug}</td>
                            <td class="px-8 py-6 text-center">
                                <button class="text-red-400 hover:text-red-600 font-bold text-xs uppercase tracking-widest">Delete</button>
                            </td>
                        </tr>`;
                });
            } catch (e) { console.error(e); }
        }

        // Ganti fungsi simpan di categories.blade.php
        document.getElementById('categoryForm').onsubmit = async (e) => {
            e.preventDefault();

            const data = {
                name: document.getElementById('catName').value,
                thumbnail: document.getElementById('catThumbnail').value
            };

            try {
                const response = await fetch('/api/categories', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`, // Pastikan token masih valid
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (response.ok) {
                    alert("Game Utama Berhasil Ditambahkan!");
                    closeModal();
                    loadCategories(); // Refresh tabel kategori
                } else {
                    // Kalau gagal (misal: validasi error atau token abis)
                    alert("Gagal Simpan: " + (result.message || "Periksa kembali inputan Abang"));
                    console.log("Detail Error:", result);
                }
            } catch (error) {
                console.error("Fetch Error:", error);
                alert("Terjadi kesalahan jaringan!");
            }
        };

        function openModal() {
            const modal = document.getElementById('categoryModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            const modal = document.getElementById('categoryModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.getElementById('categoryForm').reset();
        }

        function logout() {
            // 1. Hapus token JWT dari browser (localStorage/sessionStorage)
            localStorage.removeItem('token');

            // 2. Tampilkan alert sukses (Opsional biar keren)
            alert("Berhasil Sign Out. Sampai jumpa kembali, Admin!");

            // 3. Langsung tendang ke halaman welcome.blade.php (route '/')
            window.location.href = '/';
        }

        window.onload = loadCategories;
    </script>
</body>
</html>
