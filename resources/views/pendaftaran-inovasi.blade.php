<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pendaftaran Inovasi - BIA</title>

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
            <span>Home / BIA / Pendaftaran Inovasi</span>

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
                <h1 class="text-2xl font-bold text-slate-800">Pendaftaran Inovasi</h1>
                <p class="text-gray-600">Isi formulir di bawah ini untuk mendaftarkan inovasi Anda</p>
            </div>

            <!-- FORM -->
            <div class="bg-white rounded shadow p-6">

                <form method="POST" action="{{ route('pendaftaran-inovasi.store') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- NAMA INOVATOR -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Nama Inovator *</label>
                        <input type="text" name="nama_inovator" placeholder="Nama inovator"
                        class="w-full border p-3 rounded" required>
                    </div>

                    <!-- KATEGORI PESERTA -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Kategori Peserta</label>
                        <select name="kategori_peserta" class="w-full border p-3 rounded">
                            <option value="">Pilih Kategori Peserta</option>
                            <option value="Individu">Individu</option>
                            <option value="Tim">Tim</option>
                        </select>
                    </div>

                    <!-- KATEGORI -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Kategori</label>
                        <select name="kategori" class="w-full border p-3 rounded">
                            <option value="">Pilih Kategori</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->nama_kategori }}">{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- NAMA INOVASI -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Nama Inovasi *</label>
                        <input type="text" name="nama_inovasi" placeholder="Nama inovasi"
                        class="w-full border p-3 rounded" required>
                    </div>

                    <!-- KELURAHAN -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Kelurahan</label>
                        <select name="kelurahan" class="w-full border p-3 rounded">
                            <option value="">Pilih Kelurahan</option>
                            <option value="Bogor Tengah">Bogor Tengah</option>
                            <option value="Bogor Barat">Bogor Barat</option>
                            <option value="Bogor Timur">Bogor Timur</option>
                            <option value="Bogor Selatan">Bogor Selatan</option>
                            <option value="Bogor Utara">Bogor Utara</option>
                            <option value="Tanah Sareal">Tanah Sareal</option>
                        </select>
                    </div>

                    <!-- KECAMATAN -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Kecamatan</label>
                        <input type="text" name="kecamatan" placeholder="Kecamatan"
                        class="w-full border p-3 rounded">
                    </div>

                    <!-- ALAMAT -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Alamat</label>
                        <textarea name="alamat" rows="3" placeholder="Alamat lengkap"
                        class="w-full border p-3 rounded"></textarea>
                    </div>

                    <!-- KATEGORI PAN -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Kategori Pan</label>
                        <input type="text" name="kategori_pan" placeholder="Kategori Pan"
                        class="w-full border p-3 rounded">
                    </div>

                    <!-- ASAL INSTANSI -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Asal Instansi</label>
                        <input type="text" name="asal_instansi" placeholder="Asal Instansi"
                        class="w-full border p-3 rounded">
                    </div>

                    <!-- BIDANG LOMBA -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Bidang Lomba</label>
                        <select name="bidang_lomba" class="w-full border p-3 rounded">
                            <option value="">Pilih Bidang Lomba</option>
                            @foreach($bidangLombas as $bidangLomba)
                                <option value="{{ $bidangLomba->nama_bidang }}">{{ $bidangLomba->nama_bidang }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- DESKRIPSI SINGKAT -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Jelaskan Secara Singkat Inovasi Yang Di Ajukan *</label>
                        <textarea name="deskripsi_singkat" rows="4" placeholder="Jelaskan inovasi Anda secara singkat"
                        class="w-full border p-3 rounded" required></textarea>
                    </div>

                    <!-- FILE PROPOSAL (PDF) -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Form Deskripsi Proposal Inovasi (PDF)</label>
                        <input type="file" name="file_proposal" accept=".pdf"
                        class="w-full border p-3 rounded">
                        <p class="text-sm text-gray-500 mt-1">Maksimal 5MB, format PDF</p>
                    </div>

                    <!-- FILE DOKUMENTASI (JPG/PNG) -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Dokumentasi proses pembuatan inovasi hingga hasil produk akhir dari inovasi (JPG/PNG)</label>
                        <input type="file" name="file_dokumentasi" accept="image/*"
                        class="w-full border p-3 rounded">
                        <p class="text-sm text-gray-500 mt-1">Maksimal 5MB, format JPG/PNG</p>
                    </div>

                    <!-- BUTTONS -->
                    <div class="flex gap-4">
                        <a href="{{ route('inovasi') }}"
                        class="flex-1 bg-gray-500 hover:bg-gray-600 text-white py-3 rounded text-center">
                            Batal
                        </a>
                        <button type="submit"
                        class="flex-1 bg-orange-500 hover:bg-orange-600 text-white py-3 rounded">
                            Simpan Draft
                        </button>
                        <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded">
                            Submit
                        </button>
                    </div>

                </form>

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
