<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Inovasi - BIA</title>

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

                    @if(auth()->user()->role == 'admin')
                        <a href="{{ route('administrasi') }}" class="pl-12 py-2 hover:bg-orange-500">
                            Administrasi
                        </a>
                    @endif

                    <a href="{{ route('inovasi') }}" class="pl-12 py-2 bg-orange-500">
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
            <span>Home / BIA / Data Inovasi</span>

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
                <h1 class="text-2xl font-bold text-slate-800">Data Inovasi</h1>
                @if(auth()->user()->role == 'peserta')
                    <a href="{{ route('pendaftaran-inovasi') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded">
                        <i class="fas fa-plus mr-2"></i> Tambah Inovasi
                    </a>
                @endif
            </div>

            <!-- CARD STAT -->
            <div class="grid md:grid-cols-4 gap-4 mb-6">

                <div class="bg-white p-4 shadow rounded flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">TOTAL INOVASI</p>
                        <h2 class="text-2xl font-bold">{{ $inovasis->count() }}</h2>
                    </div>
                    <i class="fas fa-lightbulb text-2xl text-orange-500"></i>
                </div>

                <div class="bg-white p-4 shadow rounded flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">DRAFT</p>
                        <h2 class="text-2xl font-bold">{{ $inovasis->where('status', 'draft')->count() }}</h2>
                    </div>
                    <i class="fas fa-file-alt text-2xl text-gray-400"></i>
                </div>

                <div class="bg-white p-4 shadow rounded flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">SUBMITTED</p>
                        <h2 class="text-2xl font-bold">{{ $inovasis->where('status', 'submitted')->count() }}</h2>
                    </div>
                    <i class="fas fa-paper-plane text-2xl text-blue-500"></i>
                </div>

                <div class="bg-white p-4 shadow rounded flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">APPROVED</p>
                        <h2 class="text-2xl font-bold">{{ $inovasis->where('status', 'approved')->count() }}</h2>
                    </div>
                    <i class="fas fa-check-circle text-2xl text-green-500"></i>
                </div>

            </div>

            <!-- TABLE -->
            <div class="bg-white rounded shadow overflow-hidden">

                <div class="p-4 border-b">
                    <input type="text" placeholder="Cari inovasi..." 
                    class="w-full border p-2 rounded">
                </div>

                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left p-4 font-semibold text-gray-600">No</th>
                            <th class="text-left p-4 font-semibold text-gray-600">Nama Inovasi</th>
                            <th class="text-left p-4 font-semibold text-gray-600">Nama Inovator</th>
                            <th class="text-left p-4 font-semibold text-gray-600">Kategori</th>
                            <th class="text-left p-4 font-semibold text-gray-600">Instansi</th>
                            <th class="text-left p-4 font-semibold text-gray-600">Bidang</th>
                            <th class="text-left p-4 font-semibold text-gray-600">Status</th>
                            <th class="text-left p-4 font-semibold text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($inovasis->count() > 0)
                            @foreach($inovasis as $index => $inovasi)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-4">{{ $index + 1 }}</td>
                                <td class="p-4 font-medium">{{ $inovasi->nama_inovasi ?? $inovasi->judul }}</td>
                                <td class="p-4">{{ $inovasi->nama_inovator }}</td>
                                <td class="p-4">{{ $inovasi->kategori ?? '-' }}</td>
                                <td class="p-4">{{ $inovasi->instansi ?? '-' }}</td>
                                <td class="p-4">{{ $inovasi->bidang_lomba ?? '-' }}</td>
                                <td class="p-4">
                                    @if($inovasi->status == 'draft')
                                        <span class="px-2 py-1 bg-gray-200 text-gray-700 rounded text-xs">Draft</span>
                                    @elseif($inovasi->status == 'submit')
                                        <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">Submit</span>
                                    @elseif($inovasi->status == 'valid')
                                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">Valid</span>
                                    @elseif($inovasi->status == 'ditolak')
                                        <span class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs">Ditolak</span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <div class="flex gap-2">
                                        @if(auth()->user()->role == 'admin')
                                            <form method="POST" action="{{ route('inovasi.approve', $inovasi->id) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="text-green-500 hover:text-green-700" title="Approve">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('inovasi.reject', $inovasi->id) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="text-red-500 hover:text-red-700" title="Reject">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <a href="#" class="text-blue-500 hover:text-blue-700" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if(auth()->user()->role == 'peserta' || auth()->user()->role == 'admin')
                                            <form method="POST" action="{{ route('inovasi.destroy', $inovasi->id) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus inovasi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr class="border-b">
                                <td class="p-4 text-gray-500" colspan="8" align="center">
                                    Belum ada data inovasi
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
