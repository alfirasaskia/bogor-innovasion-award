<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login BIA</title>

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
    <h1 class="text-2xl font-bold text-slate-800 text-center">Login Akun</h1>
</div>

<form method="POST" action="{{ route('login') }}">
    @csrf

<!-- FORM -->
<div class="space-y-6">

<div>
    <label class="block text-sm font-medium text-slate-700 mb-2">E-Mail</label>
    <input type="email" name="email" placeholder="Masukkan email"
    class="border border-gray-300 p-4 rounded-xl w-full focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all text-base" required
    value="{{ old('email') }}">
    @error('email')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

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

<div class="flex items-center justify-between">
    <label class="flex items-center">
        <input type="checkbox" name="remember" class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
        <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
    </label>
    <a href="{{ route('password.request') }}" class="text-sm text-orange-500 hover:underline">Lupa password?</a>
</div>

<!-- CAPTCHA -->
<div>
    <label class="block text-sm font-medium text-slate-700 mb-2">Captcha</label>
    <div class="flex items-center gap-4">
        <div class="flex items-center gap-2">
            <img src="{{ url('/captcha') }}" alt="captcha" class="border border-gray-300 rounded-lg h-12">
            <button type="button" onclick="refreshCaptcha()" class="p-2 text-gray-500 hover:text-orange-500">
                <i class="bi bi-arrow-clockwise text-xl"></i>
            </button>
        </div>
        <input type="text" name="captcha" placeholder="Masukkan jawaban captcha"
        class="border border-gray-300 p-4 rounded-xl flex-1 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all text-base" required>
    </div>
    @error('captcha')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

</div>

<!-- BUTTON -->
<button type="submit"
class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white py-3 rounded-xl mt-6 hover:from-orange-600 hover:to-orange-700 font-semibold text-base transition-all shadow-lg hover:shadow-xl">
    <i class="bi bi-box-arrow-in-right mr-2"></i> Login
</button>

<!-- REGISTER -->
<p class="text-center mt-6 text-sm text-gray-600">
    Belum memiliki akun?
    <a href="{{ route('privacy-policy') }}" class="text-orange-500 font-semibold hover:underline">Daftar disini</a>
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

function refreshCaptcha() {
    const captchaImg = document.querySelector('img[alt="captcha"]');
    captchaImg.src = '{{ url('/captcha') }}?' + new Date().getTime();
}
</script>

</body>
</html>
