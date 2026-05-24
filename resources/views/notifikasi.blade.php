<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notifikasi - BIA</title>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body class="bg-gray-100">

<div class="flex">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-blue-700 text-white min-h-screen">

        <div class="bg-orange-500 p-4 text-center font-bold">
            BIA
        </div>

        <div class="text-center py-6 border-b border-blue-600">
            <img src="https://i.pravatar.cc/100" class="mx-auto rounded-full mb-2">
            <h3 class="font-semibold">{{ auth()->user()->name ?? 'User' }}</h3>
            <p class="text-sm text-blue-200">{{ ucfirst(auth()->user()->role ?? 'peserta') }}</p>
        </div>

        <nav class="mt-4">

            <!-- DASHBOARD -->
            <a href="{{ route('dashboard') }}" class="flex items-center px-6 py-3 hover:bg-blue-600">
                <i class="fas fa-home mr-3"></i> Dashboard
            </a>

            <!-- BIA MENU -->
            <div>
                <button id="menu-bia" type="button" onclick="document.getElementById('submenu-bia').classList.toggle('hidden')" class="w-full flex items-center justify-between px-6 py-3 hover:bg-blue-600 cursor-pointer focus:outline-none">
                    <span><i class="fas fa-lightbulb mr-3"></i> BIA</span>
                    <i class="fas fa-chevron-down text-sm"></i>
                </button>

                <!-- SUBMENU -->
                <div id="submenu-bia" class="hidden flex flex-col bg-blue-800 transition-all duration-300">

                    @if(auth()->user()->role == 'admin')
                        <a href="{{ route('administrasi') }}" class="pl-12 py-2 hover:bg-orange-500">
                            Administrasi
                        </a>
                    @endif

                    <a href="{{ route('inovasi') }}" class="pl-12 py-2 hover:bg-orange-500">
                        Data Inovasi
                    </a>

                </div>
            </div>

            <!-- LOGOUT -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center px-6 py-3 hover:bg-blue-600 w-full text-left">
                    <i class="fas fa-sign-out-alt mr-3"></i> Logout
                </button>
            </form>

        </nav>

    </aside>

    <!-- MAIN -->
    <div class="flex-1">

        <!-- TOPBAR -->
        <div class="bg-blue-800 text-white px-6 py-4 flex justify-between">
            <span>Home / Notifikasi</span>

            <div class="flex gap-4">
                <a href="{{ route('notifikasi') }}" class="hover:text-orange-300">
                    <i class="fas fa-bell"></i>
                </a>
                <a href="{{ route('profile') }}" class="hover:text-orange-300">
                    <i class="fas fa-user"></i>
                </a>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="p-6">

            <!-- HEADER -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-slate-800">Notifikasi</h1>
                <p class="text-gray-500">Pemberitahuan terkait inovasi Anda</p>
            </div>

            <!-- NOTIFICATION LIST -->
            <div class="space-y-4">

                <!-- NOTIF 1 -->
                <div class="bg-white p-6 rounded-lg shadow border-l-4 border-green-500">
                    <div class="flex items-start">
                        <div class="bg-green-100 p-3 rounded-full mr-4">
                            <i class="fas fa-check text-green-500"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-800">Data Anda berhasil disubmit</h3>
                            <p class="text-sm text-gray-600 mt-1">Inovasi Anda telah berhasil dikirim dan menunggu verifikasi dari admin.</p>
                            <p class="text-xs text-gray-400 mt-2">2 jam yang lalu</p>
                        </div>
                    </div>
                </div>

                <!-- NOTIF 2 -->
                <div class="bg-white p-6 rounded-lg shadow border-l-4 border-yellow-500">
                    <div class="flex items-start">
                        <div class="bg-yellow-100 p-3 rounded-full mr-4">
                            <i class="fas fa-exclamation text-yellow-500"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-800">Silakan lengkapi dokumen</h3>
                            <p class="text-sm text-gray-600 mt-1">Mohon lengkapi dokumentasi foto dan video inovasi Anda untuk proses verifikasi.</p>
                            <p class="text-xs text-gray-400 mt-2">5 jam yang lalu</p>
                        </div>
                    </div>
                </div>

                <!-- NOTIF 3 -->
                <div class="bg-white p-6 rounded-lg shadow border-l-4 border-blue-500">
                    <div class="flex items-start">
                        <div class="bg-blue-100 p-3 rounded-full mr-4">
                            <i class="fas fa-info text-blue-500"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-800">Inovasi diverifikasi</h3>
                            <p class="text-sm text-gray-600 mt-1">Inovasi Anda telah diverifikasi oleh admin dan status sekarang adalah "Valid".</p>
                            <p class="text-xs text-gray-400 mt-2">1 hari yang lalu</p>
                        </div>
                    </div>
                </div>

                <!-- EMPTY STATE -->
                @if(empty($notifications))
                    <div class="bg-white p-12 rounded-lg shadow text-center">
                        <i class="fas fa-bell-slash text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Tidak ada notifikasi</p>
                    </div>
                @endif

            </div>

        </div>

    </div>

</div>

<!-- SCRIPT -->
<script>
// BIA MENU TOGGLE
document.addEventListener('DOMContentLoaded', function() {
    const menuBia = document.getElementById('menu-bia');
    const submenuBia = document.getElementById('submenu-bia');

    if (menuBia && submenuBia) {
        menuBia.addEventListener('click', (e) => {
            e.preventDefault();
            submenuBia.classList.toggle('hidden');
        });
    }
});
</script>

</body>
</html>
