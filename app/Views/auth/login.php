<!DOCTYPE html>
<html lang="en">
<meta charset="UTF-8">
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<title>Login </title>

<body class="bg-gradient-to-r from-gray-800 via-blue-900 to-gray-800 min-h-screen flex items-center justify-center">
    <div class="shadow-md rounded-lg flex overflow-hidden max-w-4xl w-full">
        <!-- Kiri -->
        <div class="hidden md:flex w-1/2 bg-blue-900 text-white p-10 flex-col justify-center">
            <h1 class="text-4xl font-bold mb-2">Selamat Datang</h1>
            <p class="text-lg"> Sistem Informasi Manajemen Okazakki Farm</p>
        </div>

        <!-- Kanan (Form Login) -->
        <div class="w-full md:w-1/2 p-10" style="background-color: #0b022c;">
            <h2 class="text-2xl font-semibold mb-4 text-white">Masukan Akun Anda</h2>
            <form action="<?= url_to('login') ?>" method="post" class="space-y-4">
                <?= csrf_field() ?>
                <div>
                    <label for="login" class="block text-sm text-white">Email atau Username</label>
                    <input type="text" name="login" id="login"
                        class="border rounded w-full p-3 bg-gray-800 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        required autofocus>
                </div>
                <div>
                    <label for="password" class="block text-sm text-white">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="password"
                            class="border rounded w-full p-3 bg-gray-800 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400"
                            required>
                        <button type="button" onclick="togglePassword()"
                            class="absolute inset-y-0 right-0 px-3 text-white focus:outline-none">
                            👁️
                        </button>
                    </div>
                </div>
                <button type="submit"
                    class="w-full bg-blue-600 text-white rounded py-3 hover:bg-blue-700 transition">Masuk
                    Sekarang</button>
            </form>
        </div>
    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            if (password.type === 'password') {
                password.type = 'text';
            } else {
                password.type = 'password';
            }
        }
    </script>
</body>

</html>