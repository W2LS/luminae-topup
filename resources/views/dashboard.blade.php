<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Luminae</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="min-h-screen flex">
        <aside class="w-64 bg-[#4F46E5] text-white p-8 flex flex-col shadow-2xl min-h-screen">
            <div class="flex items-center gap-3 mb-12">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center font-black text-[#4F46E5] text-xl shadow-lg">L</div>
                <span class="text-xl font-bold tracking-widest uppercase">Admin</span>
            </div>

            <nav class="space-y-2">
                <a href="/categories" class="flex items-center gap-3 p-3 hover:bg-white/5 rounded-xl transition-all opacity-70 hover:opacity-100 group">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    <span class="font-semibold uppercase tracking-widest text-[10px]">Kelola Game</span>
                </a>

                <a href="/dashboard" class="flex items-center gap-3 p-3 bg-white/10 rounded-xl font-semibold border border-white/10 transition-all">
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
                    <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Kelola Stok Diamond</h2>
                    <p class="text-gray-500 text-sm mt-1 uppercase tracking-widest font-medium mb-4">Update nominal produk sesuai kategori game</p>

                    <div class="flex items-center gap-3 bg-gray-50 p-2 rounded-xl border border-gray-100 w-fit">
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest ml-2">Filter:</span>
                        <select id="gameFilter" onchange="filterTable()" class="bg-transparent text-xs font-bold text-gray-700 outline-none pr-4 cursor-pointer">
                            <option value="all">Semua Game</option>
                        </select>
                    </div>
                </div>

                <button onclick="openModal('add')"
                    class="bg-[#4F46E5] hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-indigo-100 transition-all hover:scale-[1.02] active:scale-95 flex items-center gap-2">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>

                    <span>Tambah Produk</span>
                </button>
            </div>


            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Server Database</p>
                    <h3 class="text-3xl font-black text-green-500 mt-1 flex items-center gap-2">
                        Online <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></span>
                    </h3>
                </div>
                <div class="bg-[#4F46E5] p-6 rounded-3xl shadow-lg text-white">
                    <p class="text-white/60 text-xs font-bold uppercase tracking-widest">Sistem Relasi</p>
                    <h3 class="text-2xl font-bold mt-1 italic">LUMINAE ACTIVE</h3>
                </div>
            </div>

            <div class="bg-white rounded-4xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Game Utama</th>
                            <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Nama Produk</th>
                            <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Stok</th>
                            <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Harga</th>
                            <th class="px-8 py-5 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="game-table-body" class="divide-y divide-gray-50"></tbody>
                </table>
            </div>
        </main>
    </div>

    <div id="gameModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
        <div class="relative bg-white w-full max-w-md rounded-4xl shadow-2xl p-10">
            <h3 id="modalTitle" class="text-2xl font-black text-gray-900 mb-6 uppercase italic tracking-tighter">Tambah Produk</h3>
            <form id="gameForm" class="space-y-6">
                <input type="hidden" id="gameId">

                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 block">Pilih Game Utama</label>
                    <select id="gameCategoryId" required class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none font-semibold">
                        <option value="">-- Pilih Game --</option>
                    </select>
                </div>

                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 block">Nama Produk (Contoh: 70 Diamonds)</label>
                    <input type="text" id="gameName" required class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none font-semibold">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 block">Stok</label>
                        <input type="number" id="gameStock" required class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none font-semibold">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 block">Harga (Rp)</label>
                        <input type="number" id="gamePrice" required class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none font-semibold">
                    </div>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="closeModal()" class="flex-1 py-4 bg-gray-100 text-gray-600 font-bold rounded-2xl">Batal</button>
                    <button type="submit" class="flex-1 py-4 bg-[#4F46E5] text-white font-bold rounded-2xl shadow-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const token = localStorage.getItem('token');
        if (!token) window.location.href = '/login';

        // 1. LOAD CATEGORIES (MODAL & FILTER OTOMATIS)
        async function loadCategories() {
            try {
                const response = await fetch('/api/categories', {
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                const categories = await response.json();

                // Ambil kedua elemen dropdown
                const modalSelect = document.getElementById('gameCategoryId');
                const filterSelect = document.getElementById('gameFilter');

                // Reset isi awal
                modalSelect.innerHTML = '<option value="">-- Pilih Game --</option>';
                filterSelect.innerHTML = '<option value="all">Semua Game</option>';

                categories.forEach(cat => {
                    // Isi dropdown di Modal Tambah/Edit
                    modalSelect.innerHTML += `<option value="${cat.id}">${cat.name}</option>`;

                    // ISI DROPDOWN FILTER (Ini yang tadi ketinggalan Bang!)
                    filterSelect.innerHTML += `<option value="${cat.name.toUpperCase()}">${cat.name}</option>`;
                });
            } catch (e) {
                console.error("Gagal load kategori:", e);
            }
        }

        // 2. LOAD DATA TABLE
        async function loadData() {
            try {
                const response = await fetch('/api/games', {
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                const games = await response.json();
                const tbody = document.getElementById('game-table-body');
                tbody.innerHTML = '';

                // Ganti bagian ini di dalam loadData()
                games.forEach(game => {
                    const categoryName = game.category ? game.category.name.toUpperCase() : 'UNCATEGORIZED';

                    tbody.innerHTML += `
                        <tr class="product-row hover:bg-gray-50/50 transition-all group" data-game="${categoryName}">
                            <td class="px-8 py-6">
                                <span class="inline-flex items-center px-3 py-1 rounded-lg bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest border border-indigo-100 shadow-sm">
                                    ${game.category ? game.category.name : 'Uncategorized'}
                                </span>
                            </td>
                            <td class="px-8 py-6">
                                <p class="font-bold text-gray-900 leading-none">${game.name}</p>
                                <p class="text-[9px] text-gray-400 mt-1 uppercase tracking-tighter">ID: ${game.uuid.substring(0,8)}...</p>
                            </td>
                            <td class="px-8 py-6">
                                <span class="bg-green-50 text-green-600 px-3 py-1 rounded-full text-xs font-bold border border-green-100 italic">
                                    ${game.stock} Pcs
                                </span>
                            </td>
                            <td class="px-8 py-6 font-semibold text-gray-700">
                                Rp ${game.price.toLocaleString()}
                            </td>
                            <td class="px-8 py-6 text-center space-x-4">
                                <button onclick="openModal('edit', ${game.id}, '${game.name}', ${game.stock}, ${game.price}, ${game.category_id})"
                                        class="text-indigo-600 hover:text-indigo-900 font-bold text-[10px] uppercase tracking-widest transition-colors">
                                    Edit
                                </button>
                                <button onclick="deleteGame(${game.id})"
                                        class="text-red-400 hover:text-red-700 font-bold text-[10px] uppercase tracking-widest transition-colors">
                                    Delete
                                </button>
                            </td>
                        </tr>`;
                });
            } catch (e) { console.error(e); }
        }

        function openModal(mode, id = '', name = '', stock = '', price = '', category_id = '') {
            const modal = document.getElementById('gameModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            document.getElementById('modalTitle').innerText = mode === 'add' ? 'Tambah Produk Baru' : 'Edit Produk';
            document.getElementById('gameId').value = id;
            document.getElementById('gameName').value = name;
            document.getElementById('gameStock').value = stock;
            document.getElementById('gamePrice').value = price;
            document.getElementById('gameCategoryId').value = category_id;
        }

        document.getElementById('gameForm').onsubmit = async (e) => {
            e.preventDefault();
            const id = document.getElementById('gameId').value;
            const data = {
                category_id: document.getElementById('gameCategoryId').value, // Kirim ID Kategori
                name: document.getElementById('gameName').value,
                stock: parseInt(document.getElementById('gameStock').value),
                price: parseInt(document.getElementById('gamePrice').value)
            };

            const method = id ? 'PUT' : 'POST';
            const url = id ? `/api/games/${id}` : '/api/games';

            const response = await fetch(url, {
                method: method,
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });

            if (response.ok) {
                alert("Berhasil!");
                closeModal();
                loadData();
            }
        };

        function closeModal() {
            document.getElementById('gameModal').classList.add('hidden');
            document.getElementById('gameForm').reset();
        }

        async function deleteGame(id) {
            if (confirm("Hapus produk ini?")) {
                await fetch(`/api/games/${id}`, {
                    method: 'DELETE',
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                loadData();
            }
        }

        function filterTable() {
            const selectedGame = document.getElementById('gameFilter').value;
            const rows = document.querySelectorAll('.product-row'); // Mencari tr dengan class ini

            rows.forEach(row => {
                const rowGame = row.getAttribute('data-game');

                // Logika tampil/sembunyi
                if (selectedGame === 'all' || rowGame === selectedGame) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function logout() {
            localStorage.removeItem('token');
            window.location.href = '/login';
        }

        window.onload = () => {
            loadCategories();
            loadData();
        };

        function logout() {
            // 1. Hapus token JWT dari browser (localStorage/sessionStorage)
            // Sesuaikan dengan nama tempat Abang menyimpan token saat login kemarin
            localStorage.removeItem('token');

            // 2. Tampilkan alert sukses (Opsional biar keren)
            alert("Berhasil Sign Out. Sampai jumpa kembali, Admin!");

            // 3. Langsung tendang ke halaman welcome.blade.php (route '/')
            window.location.href = '/';
        }
    </script>
</body>
</html>
