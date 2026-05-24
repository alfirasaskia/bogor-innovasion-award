<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register BIA</title>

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

<div class="max-w-2xl w-full bg-white rounded-2xl shadow-xl p-8">

<!-- HEADER WITH LOGOS -->
<div class="text-center mb-6">
    <div class="flex items-center justify-center gap-2 mb-4">
        <img src="{{ asset('assets/img/hom.png') }}" alt="HOM Logo" class="h-14 object-contain">
        <img src="{{ asset('assets/img/bia.png') }}" alt="BIA Logo" class="h-14 object-contain">
    </div>
    <h1 class="text-2xl font-bold text-slate-800 text-center">Pendaftaran User</h1>
</div>

<form method="POST" action="{{ route('register') }}">
    @csrf

<!-- FORM -->
<div class="grid md:grid-cols-2 gap-6">

<div>
    <label class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap</label>
    <input type="text" name="name" placeholder="Masukkan nama lengkap"
    class="border border-gray-300 p-4 pr-12 rounded-xl w-full focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all text-base" required
    value="{{ old('name') }}">
    @error('name')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-2">E-Mail</label>
    <input type="email" name="email" placeholder="Masukkan email"
    class="border border-gray-300 p-4 pr-12 rounded-xl w-full focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all text-base" required
    value="{{ old('email') }}">
    @error('email')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="md:col-span-2">
    <label class="block text-sm font-medium text-slate-700 mb-2">No. HP (Whatsapp Aktif)</label>
    <input type="text" name="phone" placeholder="Masukkan nomor WhatsApp aktif"
    class="border border-gray-300 p-4 pr-12 rounded-xl w-full focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all text-base" required
    value="{{ old('phone') }}">
    @error('phone')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

</div>

<!-- PASSWORD NOTE -->
<div class="bg-orange-50 border border-orange-200 rounded-xl p-4 mt-6">
    <div class="flex items-start gap-3">
        <i class="bi bi-info-circle-fill text-orange-500 text-xl mt-0.5"></i>
        <div class="text-sm text-gray-700 flex-1">
            <p class="font-medium text-orange-700 mb-2">Catatan Password:</p>
            <p class="mb-1">• Pastikan Password dan Konfirmasi Password sama</p>
            <p>• Password minimal 8 karakter (huruf besar, huruf kecil, angka, dan simbol)</p>
        </div>
    </div>
</div>

<!-- PASSWORD -->
<div class="grid md:grid-cols-2 gap-6 mt-6">

<div>
    <label class="block text-sm font-medium text-slate-700 mb-2">Password</label>
    <div class="relative">
        <input type="password" name="password" id="password" placeholder="Masukkan password"
        class="border border-gray-300 p-4 pr-12 rounded-xl w-full focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all text-base" required>
        <button type="button" onclick="togglePassword('password')" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-orange-500">
            <i class="bi bi-eye" id="password-icon"></i>
        </button>
    </div>
    @error('password')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-2">Konfirmasi Password</label>
    <div class="relative">
        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Ulangi password"
        class="border border-gray-300 p-4 pr-12 rounded-xl w-full focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all text-base" required>
        <button type="button" onclick="togglePassword('password_confirmation')" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-orange-500">
            <i class="bi bi-eye" id="password_confirmation-icon"></i>
        </button>
    </div>
    @error('password_confirmation')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

</div>

<!-- BUTTON -->
<button type="submit"
class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white py-3 rounded-xl mt-6 hover:from-orange-600 hover:to-orange-700 font-semibold text-base transition-all shadow-lg hover:shadow-xl">
    <i class="bi bi-person-plus-fill mr-2"></i> Daftar
</button>

<!-- LOGIN -->
<p class="text-center mt-6 text-sm text-gray-600">
    Sudah memiliki akun?
    <a href="{{ route('login') }}" class="text-orange-500 font-semibold hover:underline">Login disini</a>
</p>

</form>

</div>
</div>

<script>
function togglePassword(fieldId) {
    const input = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '-icon');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    }
}
</script>

</body>
</html>
