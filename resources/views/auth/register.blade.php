<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Luminae</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-4xl rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row-reverse">

        <div class="md:w-1/2 bg-[#4F46E5] p-12 text-white flex flex-col justify-center text-center">
            <h1 class="text-4xl font-bold mb-6">Join Us!</h1>
            <p class="text-blue-100 leading-relaxed mb-8">
                Create an account to manage your game transactions and stock as an admin.
            </p>
            <div class="flex justify-center">
                <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 20 20"><path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z"></path></svg>
            </div>
        </div>

        <div class="md:w-1/2 p-12 bg-white">
            <div class="text-sm text-gray-500 mb-12">
                Already have an account? <a href="/login" class="text-[#4F46E5] font-semibold hover:underline">Log In</a>
            </div>

            <h2 class="text-3xl font-bold text-gray-800 mb-10">Create Account</h2>

            <form id="registerForm" class="space-y-6">
                <div class="border-b border-gray-300 focus-within:border-[#4F46E5]">
                    <input type="text" id="name" placeholder="Full Name" class="w-full py-3 outline-none bg-transparent" required>
                </div>

                <div class="border-b border-gray-300 focus-within:border-[#4F46E5]">
                    <input type="email" id="email" placeholder="Email Address" class="w-full py-3 outline-none bg-transparent" required>
                </div>

                <div class="border-b border-gray-300 focus-within:border-[#4F46E5]">
                    <input type="password" id="password" placeholder="Password" class="w-full py-3 outline-none bg-transparent" required>
                </div>

                <div class="border-b border-gray-300 focus-within:border-[#4F46E5]">
                    <input type="password" id="password_confirmation" placeholder="Confirm Password" class="w-full py-3 outline-none bg-transparent" required>
                </div>

                <button type="submit" class="w-full bg-[#4F46E5] hover:bg-indigo-700 text-white font-bold py-3 rounded-md shadow-lg transition-all mt-6">
                    Create account
                </button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = {
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                password: document.getElementById('password').value,
                password_confirmation: document.getElementById('password_confirmation').value
            };

            const response = await fetch('/api/register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            if (response.ok) {
                alert('Pendaftaran Berhasil!');
                window.location.href = '/login';
            } else {
                alert('Gagal Daftar. Cek kembali data Anda.');
            }
        });
    </script>
</body>
</html>
