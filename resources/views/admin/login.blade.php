<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - RUSSEL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Tailwind & Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .admin-login-container {
            background: rgba(105, 105, 105, 0.9);
            backdrop-filter: blur(500px);
        }
    </style>
</head>
<body class="bg-cover bg-center min-h-screen flex items-center justify-center" style="background-image: url('/images/admin.png');">

    <div class="w-full max-w-md admin-login-container rounded-xl shadow-2xl p-8">
        <!-- Judul -->
        <h2 class="text-3xl font-bold text-center text-white mb-6">Login Admin</h2>

        <!-- Error message -->
        @if (session('error'))
            <div class="mb-4 text-sm text-red-600 text-center">
                {{ session('error') }}
            </div>
        @endif

        <!-- Form Login -->
        <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-sm font-semibold text-white mb-1">Email</label>
                <input id="email" name="email" type="email" required autofocus
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-green-400 focus:outline-none transition duration-300">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-6">
                <label for="password" class="block text-sm font-semibold text-white mb-1">Password</label>
                <input id="password" name="password" type="password" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-green-400 focus:outline-none transition duration-300">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol Submit -->
            <div class="flex justify-center">
                <button type="submit"
                        class="w-full py-2 px-4 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow-md transform hover:-translate-y-0.5 transition-all duration-300">
                    Login Admin
                </button>
            </div>
        </form>
    </div>

</body>
</html>
