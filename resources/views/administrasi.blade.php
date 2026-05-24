<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Administrasi BIA</title>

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
                <button id="menu-bia" type="button" onclick="document.getElementById('submenu-bia').classList.toggle('hidden')" class="w-full flex items-center justify-between px-6 py-3 bg-orange-500 cursor-pointer focus:outline-none">
                    <span><i class="fas fa-lightbulb mr-3"></i> BIA</span>
                    <i class="fas fa-chevron-down text-sm"></i>
                </button>

                <!-- SUBMENU -->
                <div id="submenu-bia" class="hidden flex flex-col bg-blue-800 transition-all duration-300">

                    <a href="{{ route('administrasi') }}" class="pl-12 py-2 bg-orange-500">
                        Administrasi
                    </a>

                    <a href="{{ route('inovasi') }}" class="pl-12 py-2 hover:bg-orange-500">
                        Data Inovasi
                    </a>

                </div>
            </div>

            <!-- MASTER DATA MENU -->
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
            <span>Home / BIA / Administrasi</span>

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
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-slate-800">Administrasi</h1>
                <a href="#" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                    <i class="fas fa-file-excel mr-2"></i> Export Excel
                </a>
            </div>

            <!-- CARD STAT -->
            <div class="grid md:grid-cols-3 gap-4 mb-6">

                <div class="bg-white p-4 shadow rounded flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">TOTAL PESERTA</p>
                        <h2 class="text-2xl font-bold">{{ $users ?? 0 }}</h2>
                    </div>
                    <i class="fas fa-users text-2xl text-blue-500"></i>
                </div>

                <div class="bg-white p-4 shadow rounded flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">TOTAL INOVASI</p>
                        <h2 class="text-2xl font-bold">{{ $inovasis ?? 0 }}</h2>
                    </div>
                    <i class="fas fa-lightbulb text-2xl text-orange-500"></i>
                </div>

                <div class="bg-white p-4 shadow rounded flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">PENDING VERIFIKASI</p>
                        <h2 class="text-2xl font-bold">{{ $pending ?? 0 }}</h2>
                    </div>
                    <i class="fas fa-clock text-2xl text-yellow-500"></i>
                </div>

            </div>

            <!-- TABLE PESERTA -->
            <div class="bg-white rounded shadow overflow-hidden mb-6">

                <div class="p-4 border-b">
                    <h3 class="font-semibold">Daftar Peserta</h3>
                </div>

                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left p-4 font-semibold text-gray-600">No</th>
                            <th class="text-left p-4 font-semibold text-gray-600">Nama</th>
                            <th class="text-left p-4 font-semibold text-gray-600">Email</th>
                            <th class="text-left p-4 font-semibold text-gray-600">No. HP</th>
                            <th class="text-left p-4 font-semibold text-gray-600">Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($usersData) && $usersData->count() > 0)
                            @foreach($usersData as $index => $user)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-4">{{ $index + 1 }}</td>
                                <td class="p-4 font-medium">{{ $user->name }}</td>
                                <td class="p-4">{{ $user->email }}</td>
                                <td class="p-4">{{ $user->phone ?? '-' }}</td>
                                <td class="p-4">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">{{ ucfirst($user->role) }}</span>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr class="border-b">
                                <td class="p-4 text-gray-500" colspan="5" align="center">
                                    Belum ada data peserta
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>

            </div>

        </div>

    </div>

</div>

<!-- SCRIPT -->
<script>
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
