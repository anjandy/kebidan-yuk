<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Lupa Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#fff8f8] flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-xl shadow w-full max-w-md">

        <h2 class="text-2xl font-bold mb-6 text-center text-[#b80049]">Lupa Password</h2>

        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-green-50 text-green-700">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 rounded bg-red-50 text-red-700">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-4">
                <label>Email</label>
                <input type="email" name="email" class="w-full border p-2 rounded mt-1" required>
            </div>

            <button class="w-full bg-[#b80049] text-white py-2 rounded-full">Kirim Link Reset</button>
        </form>

        <p class="text-sm text-center text-gray-600 mt-5">
            <a href="{{ route('login') }}" class="text-[#b80049] font-bold">Kembali ke Login</a>
        </p>

    </div>

</body>
</html>
