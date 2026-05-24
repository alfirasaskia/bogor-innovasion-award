<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bogor Innovation Award</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800;900&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
        .hero-bg {
            background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.5)), url('{{ asset('assets/img/Tambahkan judul (1).png') }}');
            background-size: cover;
            background-position: center top;
            background-repeat: no-repeat;
            background-attachment: fixed;
            position: relative;
            min-height: 100vh;
        }
        .hero-bg::after {
            display: none;
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        .btn-hover {
            transition: all 0.3s ease;
        }
        .btn-hover:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(249, 115, 22, 0.3);
        }
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: #f97316;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .timeline-line {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 100%;
            background: linear-gradient(to bottom, #f97316, #ea580c);
        }
        @media (max-width: 768px) {
            .timeline-line {
                left: 20px;
            }
        }
        .team-wrapper {
            overflow: hidden;
            position: relative;
        }

        .team-carousel {
            display: flex;
            gap: 24px;
            width: max-content;
            animation: slideSmooth 25s linear infinite;
        }

        .team-card {
            flex: 0 0 260px;
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .team-card:hover {
            transform: translateY(-8px);
        }

        .team-info {
            padding: 15px;
            text-align: center;
        }

        @keyframes slideSmooth {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }
        .animate-card {
            animation: float 3s ease-in-out infinite;
        }
        .animate-card:hover {
            animation: none;
        }
        .text-orange {
            color: #ff6600;
            font-size: 14px;
        }
        .text-orange {
            color: #f97316;
        }
        .shadow-sm {
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .about-card {
            background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .about-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .about-card-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }
        .about-card-orange {
            background: linear-gradient(135deg, #ff6b00 0%, #ff8c00 100%);
        }
        .about-card-green {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        }
        .about-card-blue {
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
        }
        .about-list li {
            padding: 8px 0;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }
        .about-list li:last-child {
            border-bottom: none;
        }
        .about-list li::before {
            content: "•";
            color: #ff6b00;
            font-weight: bold;
            font-size: 18px;
            line-height: 1;
        }
        .overlay-text {
            position: absolute;
            bottom: 20px;
            left: 20px;
        }
        .bidang-card {
            border-radius: 12px;
            transition: 0.3s;
        }
        .bidang-card:hover {
            transform: translateY(-5px);
        }
        .icon-box {
            width: 45px;
            height: 45px;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 18px;
        }
        .visi-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 12px;
            transition: 0.3s;
        }
        .visi-card:hover {
            transform: translateY(-5px);
        }
        .floating-box {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }
        .tujuan-card {
            transition: 0.3s;
        }
        .tujuan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-gray-50">

<!-- NAVBAR -->
<nav class="bg-white/95 backdrop-blur-sm shadow-lg fixed w-full z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <div class="flex items-center">
                <a href="{{ url('/') }}" class="flex items-center space-x-2">
                    <img src="{{ asset('assets/img/bia.png') }}" alt="BIA Logo" class="h-12 object-contain">
                    <div>
                        <h1 class="font-bold text-xl text-slate-800">BIA</h1>
                        <p class="text-xs text-slate-500 -mt-1">Bogor Innovation Award</p>
                    </div>
                </a>
            </div>
            
            <div class="hidden md:flex items-center space-x-8">
                <a href="#hero" class="nav-link text-slate-700 hover:text-orange-500 font-medium transition-colors">Home</a>
                <a href="#tentang" class="nav-link text-slate-700 hover:text-orange-500 font-medium transition-colors">Tentang</a>
                <a href="#kategori" class="nav-link text-slate-700 hover:text-orange-500 font-medium transition-colors">Kategori</a>
                <a href="#kegiatan" class="nav-link text-slate-700 hover:text-orange-500 font-medium transition-colors">Kegiatan</a>
                <a href="#kontak" class="nav-link text-slate-700 hover:text-orange-500 font-medium transition-colors">Kontak</a>
            </div>

            <div class="hidden md:flex items-center space-x-4">
                <a href="{{ route('login') }}" class="btn-hover bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white px-6 py-2.5 rounded-xl font-semibold shadow-lg shadow-orange-500/30 flex items-center space-x-2 transition-all duration-300">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Masuk/Daftar</span>
                </a>
            </div>

            <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg hover:bg-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
        <div class="px-4 py-4 space-y-3">
            <a href="#hero" class="block text-slate-700 hover:text-orange-500 font-medium">Home</a>
            <a href="#tentang" class="block text-slate-700 hover:text-orange-500 font-medium">Tentang</a>
            <a href="#kategori" class="block text-slate-700 hover:text-orange-500 font-medium">Kategori</a>
            <a href="#kegiatan" class="block text-slate-700 hover:text-orange-500 font-medium">Kegiatan</a>
            <a href="#kontak" class="block text-slate-700 hover:text-orange-500 font-medium">Kontak</a>
            <a href="{{ route('login') }}" class="block bg-gradient-to-r from-orange-500 to-orange-600 text-white text-center px-6 py-2.5 rounded-xl font-semibold flex items-center justify-center space-x-2">
                <i class="bi bi-box-arrow-in-right"></i>
                <span>Masuk/Daftar</span>
            </a>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section id="hero" class="hero-bg min-h-screen flex items-center justify-center text-center px-4 pt-20">
    <div class="max-w-4xl mx-auto hero-text">
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-black text-white mb-6 leading-tight whitespace-nowrap" style="font-family: 'Poppins', sans-serif; letter-spacing: 0.05em; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">
            Bogor Innovation Award
        </h1>
    </div>
</section>

<script>
    window.addEventListener('scroll', () => {
        const heroText = document.querySelector('.hero-text');
        const scrolled = window.pageYOffset;
        if (heroText) {
            heroText.style.transform = `translateY(${scrolled * 0.3}px)`;
            heroText.style.opacity = 1 - scrolled / 700;
        }
    });
</script>



<!-- VISI MISI SECTION -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">

            <!-- KIRI (TEXT) -->
            <div>
                <span class="inline-block bg-blue-100 text-blue-600 font-semibold text-sm px-4 py-2 rounded-full mb-4">
                    VISI & MISI KOTA BOGOR
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mb-4">
                    Visi Kota Bogor 2025 - 2030
                </h2>

                <h3 class="text-2xl md:text-3xl font-bold text-blue-600 mb-8">
                    BOGOR BERES - BOGOR MAJU
                </h3>

                <!-- MISI -->
                <div class="visi-card flex items-start space-x-4 mb-4">
                    <div class="icon-box flex-shrink-0">
                        <i class="bi bi-lightbulb"></i>
                    </div>
                    <div>
                        <h6 class="font-bold text-slate-800 mb-1 text-lg">Kota Cerdas</h6>
                        <p class="text-gray-600 text-base">
                            Mewujudkan Kota Bogor yang Cerdas
                        </p>
                    </div>
                </div>

                <div class="visi-card flex items-start space-x-4 mb-4">
                    <div class="icon-box flex-shrink-0">
                        <i class="bi bi-heart-pulse"></i>
                    </div>
                    <div>
                        <h6 class="font-bold text-slate-800 mb-1 text-lg">Sehat dan Sejahtera</h6>
                        <p class="text-gray-600 text-base">
                            Mewujudkan Kota Bogor yang Sehat dan Sejahtera
                        </p>
                    </div>
                </div>

                <div class="visi-card flex items-start space-x-4">
                    <div class="icon-box flex-shrink-0">
                        <i class="bi bi-car-front"></i>
                    </div>
                    <div>
                        <h6 class="font-bold text-slate-800 mb-1 text-lg">Kota Lancar</h6>
                        <p class="text-gray-600 text-base">
                            Mewujudkan Kota Bogor yang Lancar
                        </p>
                    </div>
                </div>
            </div>

            <!-- KANAN (GAMBAR) -->
            <div class="relative">
                <img src="{{ asset('assets/img/about/bogor-city-hall-front-and-square.jpg') }}" class="w-full rounded-2xl shadow-lg object-cover h-[350px]">
                
                <!-- FLOAT BOX - OUTSIDE IMAGE -->
                <div class="floating-box absolute -bottom-6 -right-6">
                    <h4 class="font-bold text-xl mb-0">2025-2030</h4>
                    <small class="text-orange-100">Visi Pembangunan</small>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- TENTANG SECTION -->
<section id="tentang" class="py-20 text-center bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-orange font-bold text-sm uppercase tracking-wider mb-2">TENTANG PROGRAM</p>

        <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mb-4">
            Apa itu Bogor Innovation Award?
        </h2>

        <p class="text-gray-600 max-w-3xl mx-auto text-lg mb-8">
            Bogor Innovation Award (BIA) adalah lomba inovasi yang diselenggarakan oleh
            Bapperida Kota Bogor, ditujukan untuk warga Kota Bogor sebagai bentuk apresiasi
            pemerintah kepada masyarakat yang telah berinovasi.
        </p>

        <div class="grid md:grid-cols-3 gap-6">
            <!-- Maksud & Tujuan -->
            <div class="bg-white rounded-3xl shadow-lg p-6 text-left border border-gray-100">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-full flex items-center justify-center flex-shrink-0">
                        <img src="{{ asset('assets/img/goals.png') }}" alt="Maksud & Tujuan" class="w-12 h-12 object-cover rounded-full">
                    </div>
                    <h5 class="font-bold text-orange-500 text-lg">Maksud & Tujuan</h5>
                </div>
                <ul class="text-gray-600 text-sm space-y-2">
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-orange-500 mt-0.5 flex-shrink-0"></i>
                        <span>Mendorong Kreatifitas dan Inovasi Masyarakat Kota Bogor</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-orange-500 mt-0.5 flex-shrink-0"></i>
                        <span>Membentuk budaya kreatif dan inovatif di bidang IPTEK sebagai alternatif solusi permasalahan dalam meningkatkan daya saing Kota Bogor</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-orange-500 mt-0.5 flex-shrink-0"></i>
                        <span>Memberikan Penghargaan Kepada masyarakat (Pelajar, Mahasiswa, Peneliti, dan Masyarakat umum) yang mampu menghasilkan karya yang kreatif dan Inovatif</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-orange-500 mt-0.5 flex-shrink-0"></i>
                        <span>Mendorong Pertumbuhan Industri Kreatif di Kota Bogor</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-orange-500 mt-0.5 flex-shrink-0"></i>
                        <span>Meningkatkan Indeks Inovasi Daerah</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-orange-500 mt-0.5 flex-shrink-0"></i>
                        <span>Mendorong Terwujudnya Masyarakat yang cerdas</span>
                    </li>
                </ul>
            </div>

            <!-- Manfaat -->
            <div class="bg-white rounded-3xl shadow-lg p-6 text-left border border-gray-100">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-blue-700 rounded-full flex items-center justify-center flex-shrink-0">
                        <img src="{{ asset('assets/img/about-plan.jpg') }}" alt="Manfaat" class="w-12 h-12 object-cover rounded-full">
                    </div>
                    <h5 class="font-bold text-blue-600 text-lg">Manfaat</h5>
                </div>
                <ul class="text-gray-600 text-sm space-y-2">
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-blue-600 mt-0.5 flex-shrink-0"></i>
                        <span>Akan Mendapatkan hadiah uang</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-blue-600 mt-0.5 flex-shrink-0"></i>
                        <span>Akan Mendapatkan sertifikat</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-blue-600 mt-0.5 flex-shrink-0"></i>
                        <span class="font-semibold text-blue-600">Total hadiah 126.000.000</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-blue-600 mt-0.5 flex-shrink-0"></i>
                        <span>Akan Mendapatkan penghargaan</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-blue-600 mt-0.5 flex-shrink-0"></i>
                        <span>Difasilitasi untuk sertifikasi HKI</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-blue-600 mt-0.5 flex-shrink-0"></i>
                        <span>Siap di inkubasi dan menjadi Duta Inovasi Kota Bogor</span>
                    </li>
                </ul>
            </div>

            <!-- Dasar Hukum -->
            <div class="bg-white rounded-3xl shadow-lg p-6 text-left border border-gray-100">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-full flex items-center justify-center flex-shrink-0">
                        <img src="{{ asset('assets/img/DH.png') }}" alt="Dasar Hukum" class="w-12 h-12 object-cover rounded-full">
                    </div>
                    <h5 class="font-bold text-orange-500 text-lg">Dasar Hukum</h5>
                </div>
                <ul class="text-gray-600 text-sm space-y-2">
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-orange-500 mt-0.5 flex-shrink-0"></i>
                        <span>UU No. 11 Tahun 2019 Tentang Sinasiptek</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-orange-500 mt-0.5 flex-shrink-0"></i>
                        <span>PP No. 38 Tahun 2017 Tentang Inovasi Daerah</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-orange-500 mt-0.5 flex-shrink-0"></i>
                        <span class="text-justify">Peraturan Mentri Pendayagunaan Aparatur Negara dan Reformasi Birokrasi Republik Indonesia Nomor 3 Tahun 2018 Tentang Kompetisi Inovasi Pelayanan Publik Di Lingkungan Kementrian/Lembaga, Pemerintahan Daerah, Badan Usaha Milik Negara, dan Badan Usaha Milik Daerah Tahun 2024</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-orange-500 mt-0.5 flex-shrink-0"></i>
                        <span>Peraturan Bersama Menristek dan Mendagri No. 03/2012 dan No. 36/2012 tentang SIDa</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-orange-500 mt-0.5 flex-shrink-0"></i>
                        <span>Permendagri No. 104/2018 tentang Penilaian dan Pemberian Penghargaan dan atau Insentif Inovasi Daerah</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-orange-500 mt-0.5 flex-shrink-0"></i>
                        <span>Perda Kota Bogor No. 12/2023 tentang Anggaran Pendapatan dan Belanja Daerah Kota Bogor Tahun 2024</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- BIDANG LOMBA SECTION -->
<section id="bidang-lomba" class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Judul -->
        <div class="text-center mb-12">
                      <span class="text-orange-500 font-semibold text-sm uppercase tracking-wider">BIDANG</span>

            <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mt-2 mb-4">Bidang Lomba </h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                Berbagai kategori lomba inovasi yang dapat diikuti oleh peserta.
            </p>
        </div>

        <div class="grid lg:grid-cols-4 gap-8">
            <!-- KIRI (GAMBAR) -->
            <div class="lg:col-span-1">
                <div class="relative h-full min-h-[500px] rounded-2xl overflow-hidden shadow-lg">
                    <img src="{{ asset('assets/img/about/tugu-kujang.jpg') }}" class="w-full h-full object-cover object-center">
                    <div class="overlay-text absolute bottom-6 left-6">
                        <h5 class="text-white font-bold text-xl mb-2">Tugu Kujang Bogor</h5>
                        <small class="text-orange-300 font-medium">Simbol kebanggaan Kota Bogor</small>
                    </div>
                </div>
            </div>

            <!-- KANAN (LIST BIDANG) -->
            <div class="lg:col-span-3">
                <div class="grid md:grid-cols-2 gap-4">
                    <!-- ITEM 1 -->
                    <div class="bidang-card bg-white shadow-sm p-4">
                        <div class="flex items-start space-x-4">
                            <div class="icon-box flex-shrink-0">
                                <img src="{{ asset('assets/img/energi.png') }}" alt="Energi Terbarukan" class="w-12 h-12 object-contain">
                            </div>
                            <div>
                                <h6 class="font-bold text-slate-800 mb-1">Energi Terbarukan</h6>
                                <small class="text-gray-600">Energi terbarukan merujuk pada sumber daya energi alam yang dapat diperbaharui secara terus-menerus dan tidak terbatas, seperti sinar matahari, angin, air, panas bumi, dan biomassa.</small>
                            </div>
                        </div>
                    </div>

                    <!-- ITEM 2 -->
                    <div class="bidang-card bg-white shadow-sm p-4">
                        <div class="flex items-start space-x-4">
                            <div class="icon-box flex-shrink-0">
                                <img src="{{ asset('assets/img/agri.png') }}" alt="Pangan & Agribisnis" class="w-12 h-12 object-contain">
                            </div>
                            <div>
                                <h6 class="font-bold text-slate-800 mb-1">Pangan & Agribisnis</h6>
                                <small class="text-gray-600">Pangan dalam agribisnis merupakan suatu keharusan agar produk yang dihasilkan selalu mendapat tempat di mata konsumen dan memberikan nilai tambah yang optimal bagi para pelaku yang terlibat di dalamnya.</small>
                            </div>
                        </div>
                    </div>

                    <!-- ITEM 3 -->
                    <div class="bidang-card bg-white shadow-sm p-4">
                        <div class="flex items-start space-x-4">
                            <div class="icon-box flex-shrink-0">
                                <img src="{{ asset('assets/img/tik.png') }}" alt="Teknologi Informasi & Komunikasi" class="w-12 h-12 object-contain">
                            </div>
                            <div>
                                <h6 class="font-bold text-slate-800 mb-1">Teknologi Informasi & Komunikasi</h6>
                                <small class="text-gray-600">Kompetisi yang bertujuan untuk merangsang kreativitas dan mendorong pengembangan ide-ide baru di bidang teknologi informasi dan komunikasi.</small>
                            </div>
                        </div>
                    </div>

                    <!-- ITEM 4 -->
                    <div class="bidang-card bg-white shadow-sm p-4">
                        <div class="flex items-start space-x-4">
                            <div class="icon-box flex-shrink-0">
                                <img src="{{ asset('assets/img/air.png') }}" alt="Air Minum, Kebersihan dan Lingkungan Hidup" class="w-12 h-12 object-contain">
                            </div>
                            <div>
                                <h6 class="font-bold text-slate-800 mb-1">Air Minum, Kebersihan dan Lingkungan Hidup</h6>
                                <small class="text-gray-600">Bertujuan untuk mencari ide-ide kreatif dan solusi inovatif dalam mengatasi permasalahan terkait air bersih, sanitasi, dan lingkungan.</small>
                            </div>
                        </div>
                    </div>

                    <!-- ITEM 5 -->
                    <div class="bidang-card bg-white shadow-sm p-4">
                        <div class="flex items-start space-x-4">
                            <div class="icon-box flex-shrink-0">
                                <img src="{{ asset('assets/img/trans.png') }}" alt="Transportasi Ramah Lingkungan" class="w-12 h-12 object-contain">
                            </div>
                            <div>
                                <h6 class="font-bold text-slate-800 mb-1">Transportasi Ramah Lingkungan</h6>
                                <small class="text-gray-600">Transportasi ramah lingkungan atau yang biasa dikenal dengan Green Transportation merupakan inovasi berkelanjutan yang dipromosikan untuk mengurangi emisi karbon, mengurangi polusi dan menghemat energi.</small>
                            </div>
                        </div>
                    </div>

                    <!-- ITEM 6 -->
                    <div class="bidang-card bg-white shadow-sm p-4">
                        <div class="flex items-start space-x-4">
                            <div class="icon-box flex-shrink-0">
                                <img src="{{ asset('assets/img/pndidik.png') }}" alt="Pendidikan" class="w-12 h-12 object-contain">
                            </div>
                            <div>
                                <h6 class="font-bold text-slate-800 mb-1">Pendidikan</h6>
                                <small class="text-gray-600">Inovasi pendidikan adalah suatu gagasan, produk, atau pekerjaan baru yang dapat digunakan sebagai pembaharu untuk mencapai tujuan pendidikan atau memecahkan masalah dalam dunia pendidikan.</small>
                            </div>
                        </div>
                    </div>

                    <!-- ITEM 7 -->
                    <div class="bidang-card bg-white shadow-sm p-4">
                        <div class="flex items-start space-x-4">
                            <div class="icon-box flex-shrink-0">
                                <img src="{{ asset('assets/img/kerajin.png') }}" alt="Kerajinan Rumah Tangga" class="w-12 h-12 object-contain">
                            </div>
                            <div>
                                <h6 class="font-bold text-slate-800 mb-1">Kerajinan Rumah Tangga</h6>
                                <small class="text-gray-600">Penerapan ide baru dalam pembuatan barang kerajinan di rumah, dengan memanfaatkan teknik, bahan, atau desain inovatif untuk meningkatkan kualitas, fungsi, dan efisiensi produk.</small>
                            </div>
                        </div>
                    </div>

                    <!-- ITEM 8 -->
                    <div class="bidang-card bg-white shadow-sm p-4">
                        <div class="flex items-start space-x-4">
                            <div class="icon-box flex-shrink-0">
                                <img src="{{ asset('assets/img/sosial.png') }}" alt="Sosial" class="w-12 h-12 object-contain">
                            </div>
                            <div>
                                <h6 class="font-bold text-slate-800 mb-1">Sosial</h6>
                                <small class="text-gray-600">Inovasi sosial adalah kegiatan pemberdayaan yang dapat menyelesaikan permasalahan/kebutuhan sosial dan mendorong perbaikan kapabilitas dan hubungan sosial, serta pemanfaatan asset dan sumberdaya yang lebih baik.</small>
                            </div>
                        </div>
                    </div>

                    <!-- ITEM 9 -->
                    <div class="bidang-card bg-white shadow-sm p-4">
                        <div class="flex items-start space-x-4">
                            <div class="icon-box flex-shrink-0">
                                <img src="{{ asset('assets/img/ekonomi.png') }}" alt="Ekonomi Kreatif" class="w-12 h-12 object-contain">
                            </div>
                            <div>
                                <h6 class="font-bold text-slate-800 mb-1">Ekonomi Kreatif</h6>
                                <small class="text-gray-600">Ekonomi kreatif merupakan proses ekonomi yang termasuk kegiatan produksi dan distribusi barang serta jasa di dalamnya yang membutuhkan gagasan dan ide kreatif serta kemampuan intelektual dalam membangunnya.</small>
                            </div>
                        </div>
                    </div>

                    <!-- ITEM 10 -->
                    <div class="bidang-card bg-white shadow-sm p-4">
                        <div class="flex items-start space-x-4">
                            <div class="icon-box flex-shrink-0">
                                <img src="{{ asset('assets/img/obat.png') }}" alt="Kesehatan & Obat-obatan" class="w-12 h-12 object-contain">
                            </div>
                            <div>
                                <h6 class="font-bold text-slate-800 mb-1">Kesehatan & Obat-obatan</h6>
                                <small class="text-gray-600">Inovasi dalam kesehatan dan obat-obatan mencakup berbagai terobosan dan kemajuan yang dirancang untuk meningkatkan kualitas perawatan kesehatan, mengatasi penyakit, dan memperbaiki kualitas hidup pasien.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KATEGORI SECTION -->
<section id="kategori" class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-orange-500 font-semibold text-sm uppercase tracking-wider">Kategori</span>
            <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mt-2 mb-4">Data Kategori Peserta</h2>
            <p class="text-orange-600 font-bold text-xl max-w-2xl mx-auto">
                TOTAL PESERTA: 1
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-6">
            <div class="card-hover bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-left">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-person-fill text-2xl text-orange-500"></i>
                    </div>
                    <p class="text-orange-500 font-bold text-3xl">1</p>
                </div>
                <h3 class="font-bold text-base text-slate-800">Pelajar SMP/MTS</h3>
            </div>

            <div class="card-hover bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-left">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-mortarboard-fill text-2xl text-green-600"></i>
                    </div>
                    <p class="text-orange-500 font-bold text-3xl">1</p>
                </div>
                <h3 class="font-bold text-base text-slate-800">Pelajar SMA/SMK/MA</h3>
            </div>

            <div class="card-hover bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-left">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-building text-2xl text-purple-600"></i>
                    </div>
                    <p class="text-orange-500 font-bold text-3xl">0</p>
                </div>
                <h3 class="font-bold text-base text-slate-800">Perguruan Tinggi/Lembaga</h3>
            </div>

            <div class="card-hover bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-left">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-people-fill text-2xl text-blue-600"></i>
                    </div>
                    <p class="text-orange-500 font-bold text-3xl">0</p>
                </div>
                <h3 class="font-bold text-base text-slate-800">Masyarakat</h3>
            </div>

            <div class="card-hover bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-left">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-person-badge-fill text-2xl text-orange-500"></i>
                    </div>
                    <p class="text-orange-500 font-bold text-3xl">0</p>
                </div>
                <h3 class="font-bold text-base text-slate-800">ASN</h3>
            </div>
        </div>
    </div>
</section>

<!-- DOKUMEN PERSYARATAN SECTION -->
<section id="daftar" class="py-24 bg-gradient-to-br from-orange-400 to-orange-600">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Dokumen Persyaratan Lomba</h2>
        <p class="text-orange-100 text-lg mb-8 max-w-2xl mx-auto">
            Unduh dan lengkapi dokumen persyaratan berikut untuk berpartisipasi dalam Bogor Innovation Award.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="https://linktr.ee/BIA2026" target="_blank" class="btn-hover bg-white text-orange-500 px-8 py-4 rounded-xl font-bold text-lg shadow-xl">
                <i class="bi bi-file-earmark-text mr-2"></i> Dokumen
            </a>
            <a href="https://youtu.be/gcyeIBsOpz8" target="_blank" class="btn-hover bg-white text-orange-500 px-8 py-4 rounded-xl font-bold text-lg shadow-xl">
                <i class="bi bi-play-circle mr-2"></i> Video
            </a>
        </div>
    </div>
</section>

<!-- INOVASI SECTION -->
<section id="kegiatan" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-orange-500 font-semibold text-sm uppercase tracking-wider">Kegiatan</span>
            <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mt-2 mb-4">Kegiatan BIA 2025</h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                Beberapa inovasi terbaik yang telah terdaftar di Bogor Innovation Award.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="card-hover bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden cursor-pointer" onclick="openModal('kickoff')">
                <div class="h-48 overflow-hidden">
                    <img src="{{ asset('assets/img/bia25-1.png') }}" alt="Kick Off BIA 2025" class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                    <span class="text-xs font-semibold text-orange-500 bg-orange-50 px-3 py-1 rounded-full">Kegiatan</span>
                    <h3 class="text-xl font-bold text-slate-800 mt-3 mb-2">Kick Off BIA 2025</h3>
                    <p class="text-gray-600 text-sm mb-4">Pembukaan resmi Bogor Innovation Award 2025.</p>
                </div>
            </div>

            <div class="card-hover bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden cursor-pointer" onclick="openModal('validasi')">
                <div class="h-48 overflow-hidden">
                    <img src="{{ asset('assets/img/bia25-6.jpg') }}" alt="Validasi Lapangan Festival" class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                    <span class="text-xs font-semibold text-green-600 bg-green-50 px-3 py-1 rounded-full">Kegiatan</span>
                    <h3 class="text-xl font-bold text-slate-800 mt-3 mb-2">Validasi Lapangan Festival</h3>
                    <p class="text-gray-600 text-sm mb-4">Proses validasi lapangan untuk festival inovasi.</p>
                </div>
            </div>

            <div class="card-hover bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="h-48 overflow-hidden">
                    <img src="{{ asset('assets/img/bia227.jpg') }}" alt="Festival Inovasi" class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                    <span class="text-xs font-semibold text-purple-600 bg-purple-50 px-3 py-1 rounded-full">Kegiatan</span>
                    <h3 class="text-xl font-bold text-slate-800 mt-3 mb-2">Festival Inovasi</h3>
                    <p class="text-gray-600 text-sm mb-4">Festival inovasi Bogor Innovation Award.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TEAM SECTION -->
<section id="team" class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-orange-500 font-semibold text-sm uppercase tracking-wider">Tim Kami</span>
            <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mt-2 mb-4">Tim BIA Kota Bogor</h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">Tim pengelola Bogor Innovation Award</p>
        </div>

        <div class="team-wrapper">
            <div class="team-carousel">

                <!-- ====== DATA ASLI ====== -->
                <div class="team-card">
                    <div class="h-[320px] overflow-hidden">
                        <img src="{{ asset('assets/img/akbar.jpeg') }}" class="w-full h-full object-cover">
                    </div>
                    <div class="team-info">
                        <h5 class="font-semibold">Dr. Ir. Tri Prartono, M.Sc</h5>
                        <p class="text-orange-500 text-sm">JURI 1</p>
                    </div>
                </div>

                <div class="team-card">
                    <div class="h-[320px] overflow-hidden">
                        <img src="{{ asset('assets/img/irwan.jpg') }}" class="w-full h-full object-cover">
                    </div>
                    <div class="team-info">
                        <h5 class="font-semibold">Irwan Budhi Iswanto</h5>
                        <p class="text-orange-500 text-sm">JURI 2</p>
                    </div>
                </div>

                <div class="team-card">
                    <div class="h-[320px] overflow-hidden">
                        <img src="{{ asset('assets/img/lin.jpeg') }}" class="w-full h-full object-cover">
                    </div>
                    <div class="team-info">
                        <h5 class="font-semibold">Iin Roseptina</h5>
                        <p class="text-orange-500 text-sm">JURI 3</p>
                    </div>
                </div>

                <div class="team-card">
                    <div class="h-[320px] overflow-hidden">
                        <img src="{{ asset('assets/img/heny.jpg') }}" class="w-full h-full object-cover">
                    </div>
                    <div class="team-info">
                        <h5 class="font-semibold">Henny Nurliani</h5>
                        <p class="text-orange-500 text-sm">JURI 4</p>
                    </div>
                </div>

                <div class="team-card">
                    <div class="h-[320px] overflow-hidden">
                        <img src="{{ asset('assets/img/tri.png') }}" class="w-full h-full object-cover">
                    </div>
                    <div class="team-info">
                        <h5 class="font-semibold">Tri Suryanto</h5>
                        <p class="text-orange-500 text-sm">JURI 5</p>
                    </div>
                </div>

                <!-- ====== DUPLIKAT (WAJIB BIAR SMOOTH) ====== -->
                <div class="team-card">
                    <div class="h-[320px] overflow-hidden">
                        <img src="{{ asset('assets/img/akbar.jpeg') }}" class="w-full h-full object-cover">
                    </div>
                    <div class="team-info">
                        <h5 class="font-semibold">Dr. Ir. Tri Prartono</h5>
                        <p class="text-orange-500 text-sm">JURI 1</p>
                    </div>
                </div>

                <div class="team-card">
                    <div class="h-[320px] overflow-hidden">
                        <img src="{{ asset('assets/img/irwan.jpg') }}" class="w-full h-full object-cover">
                    </div>
                    <div class="team-info">
                        <h5 class="font-semibold">Irwan Budhi</h5>
                        <p class="text-orange-500 text-sm">JURI 2</p>
                    </div>
                </div>

                <div class="team-card">
                    <div class="h-[320px] overflow-hidden">
                        <img src="{{ asset('assets/img/lin.jpeg') }}" class="w-full h-full object-cover">
                    </div>
                    <div class="team-info">
                        <h5 class="font-semibold">Iin Roseptina</h5>
                        <p class="text-orange-500 text-sm">JURI 3</p>
                    </div>
                </div>

                <div class="team-card">
                    <div class="h-[320px] overflow-hidden">
                        <img src="{{ asset('assets/img/heny.jpg') }}" class="w-full h-full object-cover">
                    </div>
                    <div class="team-info">
                        <h5 class="font-semibold">Henny Nurliani</h5>
                        <p class="text-orange-500 text-sm">JURI 4</p>
                    </div>
                </div>

                <div class="team-card">
                    <div class="h-[320px] overflow-hidden">
                        <img src="{{ asset('assets/img/tri.png') }}" class="w-full h-full object-cover">
                    </div>
                    <div class="team-info">
                        <h5 class="font-semibold">Tri Suryanto</h5>
                        <p class="text-orange-500 text-sm">JURI 5</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- KONTAK SECTION -->
<section id="kontak" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-orange-500 font-semibold text-sm uppercase tracking-wider">Kontak</span>
            <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mt-2 mb-4">Hubungi Kami</h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                Punya pertanyaan? Jangan ragu untuk menghubungi tim kami.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-orange-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-lg text-slate-800 mb-2">Alamat</h3>
                <p class="text-gray-600">Jl. Kapten Muslihat No.21 Bogor 16121</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-whatsapp text-3xl text-green-600"></i>
                </div>
                <h3 class="font-bold text-lg text-slate-800 mb-2">Nomor Whatsapp</h3>
                <p class="text-gray-600 text-sm">Lusi: 0818720014<br>Syiva M F: 085770022550<br>Dwi hari: 082221863282</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-lg text-slate-800 mb-2">Email</h3>
                <p class="text-gray-600">litbangbappeda@kotabogor.go.id</p>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-slate-900/95 backdrop-blur-sm text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-4 gap-8 mb-8">
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <img src="{{ asset('assets/img/bia.png') }}" alt="BIA Logo" class="h-10 object-contain">
                    <div>
                        <h1 class="font-bold text-xl">BIA</h1>
                        <p class="text-xs text-gray-400 -mt-1">Bogor Innovation Award</p>
                    </div>
                </div>
                <p class="text-gray-400 text-sm">Program unggulan Pemerintah Kota Bogor untuk mendorong inovasi di berbagai sektor.</p>
            </div>

            <div>
                <h3 class="font-bold text-lg mb-4">Menu</h3>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="#hero" class="hover:text-white transition-colors">Home</a></li>
                    <li><a href="#tentang" class="hover:text-white transition-colors">Tentang</a></li>
                    <li><a href="#kategori" class="hover:text-white transition-colors">Kategori</a></li>
                    <li><a href="#inovasi" class="hover:text-white transition-colors">Inovasi</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-bold text-lg mb-4">Kategori</h3>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="#" class="hover:text-white transition-colors">Teknologi Digital</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Lingkungan</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Pelayanan Publik</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">UMKM & Ekonomi</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-bold text-lg mb-4">Sosial Media</h3>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-orange-500 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-orange-400 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-pink-600 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-...[174 bytes truncated]
                    </a>
                    <a href="#" class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-red-600 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-800 pt-8 text-center">
            <p class="text-gray-400 text-sm">© 2026 Bogor Innovation Award. All rights reserved.</p>
        </div>
    </div>
</footer>

<script>
    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    mobileMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                // Close mobile menu if open
                mobileMenu.classList.add('hidden');
            }
        });
    });

    // Navbar background on scroll
    window.addEventListener('scroll', () => {
        const nav = document.querySelector('nav');
        if (window.scrollY > 50) {
            nav.classList.add('shadow-lg');
        } else {
            nav.classList.remove('shadow-lg');
        }
    });

    // Modal functionality
    function openModal(type) {
        const modal = document.getElementById('photoModal');
        const modalTitle = document.getElementById('modalTitle');
        const photoGrid = document.getElementById('photoGrid');
        
        if (type === 'kickoff') {
            modalTitle.textContent = 'Foto Kick Off BIA 2025';
            photoGrid.innerHTML = `
                <img src="{{ asset('assets/img/bia25-2.jpg') }}" alt="Kick Off Photo 2" class="w-full h-auto rounded-lg">
                <img src="{{ asset('assets/img/bia25-3.jpg') }}" alt="Kick Off Photo 3" class="w-full h-auto rounded-lg">
            `;
        } else if (type === 'validasi') {
            modalTitle.textContent = 'Foto Validasi Lapangan Festival';
            photoGrid.innerHTML = `
                <img src="{{ asset('assets/img/bia25-5.jpg') }}" alt="Validasi Photo 1" class="w-full h-auto rounded-lg">
                <img src="{{ asset('assets/img/bia25-4.jpg') }}" alt="Validasi Photo 2" class="w-full h-auto rounded-lg">
            `;
        }
        
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        const modal = document.getElementById('photoModal');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Close modal when clicking outside
    document.addEventListener('click', (e) => {
        const modal = document.getElementById('photoModal');
        if (modal && e.target.id === 'photoModal') {
            closeModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
</script>

<!-- Photo Modal -->
<div id="photoModal" class="hidden fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden">
        <div class="flex justify-between items-center p-4 border-b">
            <h3 id="modalTitle" class="text-xl font-bold text-slate-800">Foto</h3>
            <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
        </div>
        <div class="p-4 overflow-y-auto max-h-[calc(90vh-80px)]">
            <div id="photoGrid" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>

</body>
</html>
