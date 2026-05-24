<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard BIA</title>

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
            <a href="{{ route('dashboard') }}" class="flex items-center px-6 py-3 bg-orange-500">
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
            <span>Home / Dashboard</span>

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

            @if(auth()->user()->role == 'peserta')

                <!-- PESERTA DASHBOARD -->
                <!-- WELCOME BANNER -->
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-6 rounded-lg shadow-lg mb-6">
                    <h1 class="text-2xl font-bold mb-2">Selamat Datang, {{ auth()->user()->name }}!</h1>
                    <p class="text-orange-100">Dashboard Peserta - Bogor Innovation Award</p>
                </div>

                <!-- CARD STAT -->
                <div class="grid md:grid-cols-4 gap-4 mb-6">

                    <div class="bg-white p-6 shadow rounded-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium">SUBMIT</p>
                                <h2 class="text-3xl font-bold text-gray-800">0</h2>
                            </div>
                            <div class="bg-orange-100 p-3 rounded-full">
                                <i class="fas fa-upload text-2xl text-orange-500"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 shadow rounded-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium">KATEGORI</p>
                                <h2 class="text-3xl font-bold text-gray-800">5</h2>
                            </div>
                            <div class="bg-blue-100 p-3 rounded-full">
                                <i class="fas fa-trophy text-2xl text-blue-500"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 shadow rounded-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium">TOTAL PESERTA</p>
                                <h2 class="text-3xl font-bold text-gray-800">0</h2>
                            </div>
                            <div class="bg-green-100 p-3 rounded-full">
                                <i class="fas fa-users text-2xl text-green-500"></i>
                            </div>
                        </div>
                    </div>

                    <!-- JAM -->
                    <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-6 shadow rounded-lg text-center">
                        <h2 id="clock" class="text-3xl font-bold">00:00</h2>
                        <p id="date" class="text-sm"></p>
                    </div>

                </div>

                <!-- JUDUL UTAMA -->
                <div class="bg-white p-6 rounded-lg shadow mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 text-center">Bogor Innovation Award</h2>
                </div>

                <!-- INFORMASI / PETUNJUK -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center mb-4">
                        <div class="bg-blue-100 p-3 rounded-lg mr-3">
                            <i class="fas fa-info-circle text-2xl text-blue-500"></i>
                        </div>
                        <h3 class="font-semibold text-lg text-gray-800">Petunjuk Pengisian Dokumen</h3>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <p class="text-gray-700 mb-3">Unggah persyaratan dokumen administrasi sebagai berikut:</p>
                        <ul class="text-sm text-gray-600 space-y-2">
                            <li class="flex items-start">
                                <span class="bg-blue-100 text-blue-600 rounded-full w-5 h-5 flex items-center justify-center text-xs mr-2 mt-0.5">1</span>
                                Lampiran 1: Form Deskripsi Proposal Inovasi
                            </li>
                            <li class="flex items-start">
                                <span class="bg-blue-100 text-blue-600 rounded-full w-5 h-5 flex items-center justify-center text-xs mr-2 mt-0.5">2</span>
                                Lampiran 2: Surat Pernyataan Kebenaran Data dan Informasi
                            </li>
                            <li class="flex items-start">
                                <span class="bg-blue-100 text-blue-600 rounded-full w-5 h-5 flex items-center justify-center text-xs mr-2 mt-0.5">3</span>
                                Lampiran 3: Surat Pernyataan Tidak Sedang Mengikuti Lomba
                            </li>
                            <li class="flex items-start">
                                <span class="bg-blue-100 text-blue-600 rounded-full w-5 h-5 flex items-center justify-center text-xs mr-2 mt-0.5">4</span>
                                Dokumentasi Pembuatan Inovasi berupa foto
                            </li>
                            <li class="flex items-start">
                                <span class="bg-blue-100 text-blue-600 rounded-full w-5 h-5 flex items-center justify-center text-xs mr-2 mt-0.5">5</span>
                                Dokumentasi Pembuatan Inovasi berupa video
                            </li>
                        </ul>
                    </div>
                </div>

            @else

                <!-- ADMIN DASHBOARD -->
                <!-- WELCOME BANNER -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white p-6 rounded-lg shadow-lg mb-6">
                    <h1 class="text-2xl font-bold mb-2">Selamat Datang, Admin!</h1>
                    <p class="text-blue-100">Kelola Bogor Innovation Award dengan mudah dan efisien</p>
                </div>

                <!-- CARD STAT -->
                <div class="grid md:grid-cols-4 gap-4 mb-6">

                    <div class="bg-white p-6 shadow rounded-lg border-l-4 border-blue-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium">TOTAL PESERTA</p>
                                <h2 class="text-3xl font-bold text-gray-800">0</h2>
                            </div>
                            <div class="bg-blue-100 p-3 rounded-full">
                                <i class="fas fa-users text-2xl text-blue-500"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 shadow rounded-lg border-l-4 border-orange-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium">TOTAL INOVASI</p>
                                <h2 class="text-3xl font-bold text-gray-800">0</h2>
                            </div>
                            <div class="bg-orange-100 p-3 rounded-full">
                                <i class="fas fa-lightbulb text-2xl text-orange-500"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 shadow rounded-lg border-l-4 border-green-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium">SUDAH DIVERIFIKASI</p>
                                <h2 class="text-3xl font-bold text-gray-800">0</h2>
                            </div>
                            <div class="bg-green-100 p-3 rounded-full">
                                <i class="fas fa-check-circle text-2xl text-green-500"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 shadow rounded-lg border-l-4 border-red-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium">BELUM DIVERIFIKASI</p>
                                <h2 class="text-3xl font-bold text-gray-800">0</h2>
                            </div>
                            <div class="bg-red-100 p-3 rounded-full">
                                <i class="fas fa-clock text-2xl text-red-500"></i>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- QUICK ACTIONS -->
                <div class="grid md:grid-cols-3 gap-4 mb-6">

                    <a href="{{ route('inovasi') }}" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-shadow border border-gray-200">
                        <div class="flex items-center">
                            <div class="bg-orange-100 p-4 rounded-lg mr-4">
                                <i class="fas fa-list text-2xl text-orange-500"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Data Inovasi</h3>
                                <p class="text-sm text-gray-500">Kelola semua inovasi</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('administrasi') }}" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-shadow border border-gray-200">
                        <div class="flex items-center">
                            <div class="bg-blue-100 p-4 rounded-lg mr-4">
                                <i class="fas fa-cog text-2xl text-blue-500"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Administrasi</h3>
                                <p class="text-sm text-gray-500">Kelola peserta & sistem</p>
                            </div>
                        </div>
                    </a>

                    <a href="#" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-shadow border border-gray-200">
                        <div class="flex items-center">
                            <div class="bg-green-100 p-4 rounded-lg mr-4">
                                <i class="fas fa-file-excel text-2xl text-green-500"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Export Excel</h3>
                                <p class="text-sm text-gray-500">Download laporan</p>
                            </div>
                        </div>
                    </a>

                </div>

                <!-- NOTIFICATION -->
                <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border border-yellow-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <div class="bg-yellow-100 p-2 rounded-full mr-3">
                            <i class="fas fa-bell text-yellow-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-yellow-800">Notifikasi</p>
                            <p class="text-sm text-yellow-700">Tidak ada data yang belum diverifikasi</p>
                        </div>
                    </div>
                </div>

                <!-- TABLE -->
                <div class="bg-white rounded-lg shadow overflow-hidden">

                    <div class="p-6 border-b flex justify-between items-center">
                        <div>
                            <h3 class="font-semibold text-lg text-gray-800">Data Terbaru</h3>
                            <p class="text-sm text-gray-500">Inovasi yang baru saja didaftarkan</p>
                        </div>
                        <a href="{{ route('inovasi') }}" class="text-orange-500 hover:text-orange-600 text-sm font-medium">
                            Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>

                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left p-4 font-semibold text-gray-600">No</th>
                                <th class="text-left p-4 font-semibold text-gray-600">Nama</th>
                                <th class="text-left p-4 font-semibold text-gray-600">Inovasi</th>
                                <th class="text-left p-4 font-semibold text-gray-600">Status</th>
                                <th class="text-left p-4 font-semibold text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-4 text-gray-500" colspan="5" align="center">
                                    <div class="py-8">
                                        <i class="fas fa-inbox text-4xl text-gray-300 mb-2"></i>
                                        <p class="text-gray-400">Belum ada data</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </div>

            @endif

        </div>

    </div>

</div>

<!-- SCRIPT JAM -->
<script>
function updateClock() {
    const now = new Date();

    const time = now.toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit'
    });

    const date = now.toLocaleDateString('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });

    document.getElementById('clock').innerText = time;
    document.getElementById('date').innerText = date;
}

setInterval(updateClock, 1000);
updateClock();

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
