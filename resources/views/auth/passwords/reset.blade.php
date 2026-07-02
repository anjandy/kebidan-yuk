<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Reset Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#fff8f8] flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-xl shadow w-full max-w-md">

        <h2 class="text-2xl font-bold mb-6 text-center text-[#b80049]">Reset Password</h2>

        @if($errors->any())
            <div class="mb-4 p-3 rounded bg-red-50 text-red-700">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-4">
                <label>Email</label>
                <input type="email" name="email" value="{{ $email ?? old('email') }}" class="w-full border p-2 rounded mt-1" required>
            </div>

            <div class="mb-4">
                <label>Password Baru</label>
                <input type="password" name="password" class="w-full border p-2 rounded mt-1" required>
            </div>

            <div class="mb-4">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="w-full border p-2 rounded mt-1" required>
            </div>

            <button class="w-full bg-[#b80049] text-white py-2 rounded-full">Reset Password</button>
        </form>

        <p class="text-sm text-center text-gray-600 mt-5">
            <a href="{{ route('login') }}" class="text-[#b80049] font-bold">Kembali ke Login</a>
        </p>

    </div>

</body>
</html>
