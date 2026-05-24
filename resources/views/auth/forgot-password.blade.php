<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password - BIA</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
    body {
        font-family: 'Inter', sans-serif;
    }
</style>
</head>

<body class="bg-gradient-to-br from-orange-50 to-gray-100">

<div class="min-h-screen flex items-center justify-center p-6">

<div class="max-w-lg w-full bg-white rounded-2xl shadow-xl p-8">

<!-- HEADER WITH LOGOS -->
<div class="text-center mb-6">
    <div class="flex items-center justify-center gap-2 mb-4">
        <img src="{{ asset('assets/img/hom.png') }}" alt="HOM Logo" class="h-14 object-contain">
        <img src="{{ asset('assets/img/bia.png') }}" alt="BIA Logo" class="h-14 object-contain">
    </div>
    <h1 class="text-2xl font-bold text-slate-800 text-center">Reset Password</h1>
</div>

<p class="text-gray-600 text-sm mb-6 text-center">
    Masukkan email Anda dan kami akan mengirimkan link untuk mereset password.
</p>

@if (session('status'))
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-xl text-sm">
        {{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">E-Mail</label>
        <input type="email" name="email" placeholder="Masukkan email"
        class="border border-gray-300 p-4 rounded-xl w-full focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all text-base" required
        value="{{ old('email') }}" autofocus>
        @error('email')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit"
    class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white py-3 rounded-xl mt-6 hover:from-orange-600 hover:to-orange-700 font-semibold text-base transition-all shadow-lg hover:shadow-xl">
        <i class="bi bi-envelope-fill mr-2"></i> Kirim Link Reset
    </button>

    <p class="text-center mt-6 text-sm text-gray-600">
        Ingat password?
        <a href="{{ route('login') }}" class="text-orange-500 font-semibold hover:underline">Login disini</a>
    </p>

</form>

</div>
</div>

</body>
</html>
