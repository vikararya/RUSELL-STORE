<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lupa Password - RUSSEL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font & Tailwind -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .reset-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="bg-cover bg-center min-h-screen flex items-center justify-center" style="background-image: url('/images/oke.jpg');">

    <div class="w-full max-w-md reset-container rounded-xl shadow-2xl p-8">
        <!-- Judul -->
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-4">Reset Password</h2>

        <!-- Deskripsi -->
        <p class="text-sm text-gray-600 text-center mb-6">
            Lupa password? Tidak masalah. Masukkan email Anda dan kami akan kirimkan link untuk mengatur ulang password.
        </p>

        <!-- Session Status -->
        @if (session('status'))
            <div class="mb-4 text-sm text-green-600 text-center">
                {{ session('status') }}
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-green-400 focus:outline-none transition duration-300">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit -->
            <div class="flex justify-center mt-6">
                <button type="submit"
                        class="w-full py-2 px-4 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow-md transform hover:-translate-y-0.5 transition-all duration-300">
                    Kirim Link Reset Password
                </button>
            </div>

            <!-- Kembali ke login -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-700">
                    Ingat passwordmu?
                    <a href="{{ route('login') }}" class="text-green-600 font-semibold hover:underline">
                        Login di sini
                    </a>
                </p>
            </div>
        </form>
    </div>

</body>
</html>
