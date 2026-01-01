<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In - Luminae</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-4xl rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row">

        <div class="md:w-1/2 bg-[#4F46E5] p-12 text-white flex flex-col justify-between relative">
            <div>
                <div class="flex items-center gap-2 mb-12">
                    <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center">
                        <span class="text-[#4F46E5] font-bold text-xl">L</span>
                    </div>
                    <span class="text-xl font-bold tracking-wider uppercase">Luminae</span>
                </div>

                <div class="flex justify-center my-10">
                    <svg class="w-48 h-48 opacity-80" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19 3H5C3.89543 3 3 3.89543 3 5V19C3 20.1046 3.89543 21 5 21H19C20.1046 21 21 20.1046 21 19V5C21 3.89543 20.1046 3 19 3Z" stroke="white" stroke-width="2"/>
                        <path d="M7 7H17M7 12H17M7 17H13" stroke="white" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>

                <h1 class="text-4xl font-bold mb-4">Welcome!</h1>
                <p class="text-blue-100 leading-relaxed opacity-90">
                    Get a real-time game top-up experience on top of our secure 24/7 automated server.
                </p>
            </div>

            <div class="flex gap-2 mt-8">
                <div class="w-2 h-2 bg-white rounded-full"></div>
                <div class="w-2 h-2 bg-white/30 rounded-full"></div>
                <div class="w-2 h-2 bg-white/30 rounded-full"></div>
            </div>
        </div>

        <div class="md:w-1/2 p-12 bg-white">
            <div class="text-right text-sm text-gray-500 mb-12">
                Don't have an account? <a href="/register" class="text-[#4F46E5] font-semibold hover:underline">Create an account</a>
            </div>

            <h2 class="text-3xl font-bold text-gray-800 mb-2">Log In</h2>
            <p class="text-gray-400 text-sm mb-10 italic">It will take less than a minute.</p>

            <form id="loginForm" class="space-y-6">
                <div class="relative border-b border-gray-300 focus-within:border-[#4F46E5] transition-all">
                    <input type="email" id="email" placeholder="Email" class="w-full py-3 outline-none text-gray-700 bg-transparent" required>
                    <span class="absolute right-0 top-3 text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </span>
                </div>

                <div class="relative border-b border-gray-300 focus-within:border-[#4F46E5] transition-all">
                    <input type="password" id="password" placeholder="Password" class="w-full py-3 outline-none text-gray-700 bg-transparent" required>
                    <span class="absolute right-0 top-3 text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </span>
                </div>

                <div class="flex items-center justify-between py-2">
                    <label class="flex items-center text-sm text-gray-600 cursor-pointer">
                        <input type="checkbox" class="mr-2 rounded text-[#4F46E5]"> Remember password
                    </label>
                </div>

                <button type="submit" class="w-full bg-[#4F46E5] hover:bg-indigo-700 text-white font-bold py-3 rounded-md shadow-lg transition-all transform active:scale-95">
                    Sign in
                </button>

            </form>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            const response = await fetch('/api/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email, password })
            });

            const result = await response.json();
            if (response.ok) {
                localStorage.setItem('token', result.token);
                alert('Login Berhasil!');
                window.location.href = '/dashboard';
            } else {
                alert('Gagal: ' + (result.error || 'Cek kembali email/password'));
            }
        });
    </script>
</body>
</html>
