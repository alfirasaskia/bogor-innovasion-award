<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile - BIA</title>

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

            <!-- MASTER DATA MENU -->
            @if(auth()->user()->role == 'admin')
            <div>
                <button id="menu-master" type="button" onclick="document.getElementById('submenu-master').classList.toggle('hidden')" class="w-full flex items-center justify-between px-6 py-3 hover:bg-blue-600 cursor-pointer focus:outline-none">
                    <span><i class="fas fa-database mr-3"></i> Master Data</span>
                    <i class="fas fa-chevron-down text-sm"></i>
                </button>

                <!-- SUBMENU -->
                <div id="submenu-master" class="hidden flex flex-col bg-blue-800 transition-all duration-300">
                    <a href="{{ route('bidang-lomba') }}" class="pl-12 py-2 hover:bg-orange-500">
                        Bidang Lomba
                    </a>
                    <a href="{{ route('kategori') }}" class="pl-12 py-2 hover:bg-orange-500">
                        Kategori
                    </a>
                </div>
            </div>
            @endif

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
        <div class="bg-blue-800 text-white px-6 py-4 flex justify-between relative">
            <span>Home / Profile</span>

            <div class="flex gap-4 items-center">

                <!-- NOTIFICATION POPUP -->
                <div class="relative">
                    <button id="notif-btn" class="hover:text-orange-300 focus:outline-none">
                        <i class="fas fa-bell"></i>
                    </button>

                    <!-- NOTIFICATION DROPDOWN -->
                    <div id="notif-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg z-50">
                        <div class="p-4 border-b">
                            <h3 class="font-semibold text-gray-800">Notifikasi</h3>
                        </div>
                        <div class="max-h-64 overflow-y-auto">
                            <div class="p-4 border-b hover:bg-gray-50">
                                <div class="flex items-start">
                                    <div class="bg-green-100 p-2 rounded-full mr-3">
                                        <i class="fas fa-check text-green-500 text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-800">Data Anda berhasil disubmit</p>
                                        <p class="text-xs text-gray-500">2 jam yang lalu</p>
                                    </div>
                                </div>
                            </div>
                            <div class="p-4 border-b hover:bg-gray-50">
                                <div class="flex items-start">
                                    <div class="bg-yellow-100 p-2 rounded-full mr-3">
                                        <i class="fas fa-exclamation text-yellow-500 text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-800">Silakan lengkapi dokumen</p>
                                        <p class="text-xs text-gray-500">5 jam yang lalu</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-2 border-t text-center">
                            <a href="#" class="text-sm text-orange-500 hover:text-orange-600">Lihat Semua</a>
                        </div>
                    </div>
                </div>

                <!-- PROFILE ICON -->
                <a href="{{ route('profile') }}" class="hover:text-orange-300">
                    <i class="fas fa-user"></i>
                </a>

                <!-- LOGOUT ICON -->
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:text-orange-300 focus:outline-none">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>

            </div>
        </div>

        <!-- CONTENT -->
        <div class="p-6">

            <!-- HEADER -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-slate-800">Profile</h1>
                <p class="text-gray-500">Kelola informasi akun Anda</p>
            </div>

            <!-- PROFILE CARD -->
            <div class="bg-white rounded-lg shadow overflow-hidden mb-6">

                <!-- HEADER -->
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6">
                    <div class="flex items-center">
                        <img src="https://i.pravatar.cc/150" class="w-24 h-24 rounded-full border-4 border-white mr-6">
                        <div class="text-white">
                            <h2 class="text-2xl font-bold">{{ auth()->user()->name }}</h2>
                            <p class="text-orange-100">{{ auth()->user()->email }}</p>
                            <span class="inline-block mt-2 px-3 py-1 bg-white text-orange-500 rounded-full text-sm font-medium">
                                {{ ucfirst(auth()->user()->role) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- FORM -->
                <div class="p-6">

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="grid md:grid-cols-2 gap-6 mb-6">

                            <!-- NAMA -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ auth()->user()->name }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                            </div>

                            <!-- EMAIL -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" name="email" value="{{ auth()->user()->email }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                            </div>

                            <!-- NO HP -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">No. HP</label>
                                <input type="text" name="phone" value="{{ auth()->user()->phone ?? '' }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                            </div>

                            <!-- ROLE (READONLY) -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                                <input type="text" value="{{ ucfirst(auth()->user()->role) }}" readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-600">
                            </div>

                        </div>

                        <!-- BUTTON -->
                        <div class="flex justify-end">
                            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-lg">
                                <i class="fas fa-save mr-2"></i> Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>

            </div>

            <!-- DELETE ACCOUNT -->
            <div class="bg-white rounded-lg shadow p-6 border border-red-200">

                <h3 class="font-semibold text-red-600 mb-2">Hapus Akun</h3>
                <p class="text-sm text-gray-600 mb-4">Tindakan ini tidak dapat dibatalkan. Semua data Anda akan dihapus secara permanen.</p>

                <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Yakin ingin menghapus akun Anda? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                        <i class="fas fa-trash mr-2"></i> Hapus Akun
                    </button>
                </form>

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
            e.stopPropagation();
            submenuBia.classList.toggle('hidden');
        });
    }
});

// NOTIFICATION POPUP TOGGLE
document.addEventListener('DOMContentLoaded', function() {
    const notifBtn = document.getElementById('notif-btn');
    const notifDropdown = document.getElementById('notif-dropdown');

    if (notifBtn && notifDropdown) {
        notifBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            notifDropdown.classList.toggle('hidden');
        });

        // Close when clicking outside
        document.addEventListener('click', (e) => {
            if (!notifBtn.contains(e.target) && !notifDropdown.contains(e.target)) {
                notifDropdown.classList.add('hidden');
            }
        });
    }
});
</script>

</body>
</html>
