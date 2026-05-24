<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>About Details - Invent Bootstrap Template</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
</head>

<body class="service-details-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container position-relative d-flex align-items-center justify-content-between">

      <div class="nav-pill d-flex align-items-center justify-content-between w-100">
        <a href="{{ url('/') }}" class="logo d-flex align-items-center me-auto me-xl-0">
          <h1 class="sitename">Invent</h1><span>.</span>
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="{{ url('/') }}#hero">Home</a></li>
            <li><a href="{{ url('/') }}#about">About</a></li>
            <li><a href="{{ url('/') }}#how-we-work">How We Work</a></li>
            <li><a href="{{ url('/') }}#services">Services</a></li>
            <li><a href="{{ url('/') }}#contact">Contact</a></li>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <div class="header-actions d-flex align-items-center">
          <a href="#" class="nav-icon-btn js-nav-search-toggle" aria-label="Search"><i class="bi bi-search"></i></a>
          <div class="nav-search">
            <form class="nav-search-form" autocomplete="off">
              <input type="text" class="nav-search-input" placeholder="Cari..." aria-label="Search input">
              <a href="#" class="nav-search-close js-nav-search-close" aria-label="Close search"><i class="bi bi-x"></i></a>
            </form>
          </div>
          <a href="#" class="btn-login" aria-label="Login">Login</a>
        </div>
      </div>

    </div>
  </header>

  <main class="main">

    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">How We Work</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{ url('/') }}">Home</a></li>
            <li class="current">{{ $step['title'] }}</li>
          </ol>
        </nav>
      </div>
    </div>

    <section id="how-we-work-details" class="service-details section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          <div class="col-lg-4 order-lg-2">
            <div class="service-sidebar" data-aos="fade-left" data-aos-delay="200">

              <div class="service-overview-card">
                <div class="service-icon">
                  <i class="bi {{ $step['icon'] }}"></i>
                </div>
                <h3>{{ $slug === 'manfaat-bia' ? 'Manfaat BIA' : $step['title'] }}</h3>
                <p>{{ $slug === 'tentang-bia' ? 'Ajang apresiasi inovasi bagi warga Kota Bogor yang diselenggarakan oleh BAPPERIDA Kota Bogor.' : ($slug === 'manfaat-bia' ? 'Peserta Bogor Innovation Award memperoleh apresiasi, dukungan pengembangan inovasi, serta kesempatan inkubasi berkelanjutan.' : ($slug === 'maksud-tujuan' ? 'BIA bertujuan membangun ekosistem inovasi yang mendorong kreativitas, daya saing, dan pertumbuhan industri kreatif di Kota Bogor.' : ($slug === 'dasar-hukum' ? 'Landasan hukum ini menjadi dasar pelaksanaan Bogor Innovation Award secara tertib, transparan, dan akuntabel.' : $step['summary']))) }}</p>
                <div class="service-stats">
                  <div class="stat-item">
                    <span class="stat-number">{{ $step['number'] }}</span>
                    <span class="stat-label">Step</span>
                  </div>
                  <div class="stat-item">
                    <span class="stat-number">4</span>
                    <span class="stat-label">Total Steps</span>
                  </div>
                </div>
              </div>

              <div class="quick-info-card">
                <h4>Highlights</h4>
                <div class="info-grid">
                  @if ($slug === 'tentang-bia')
                    <div class="info-row">
                      <span class="label">Item:</span>
                      <span class="value">Lomba inovasi tingkat Kota Bogor</span>
                    </div>
                    <div class="info-row">
                      <span class="label">Item:</span>
                      <span class="value">Apresiasi bagi masyarakat inovatif</span>
                    </div>
                    <div class="info-row">
                      <span class="label">Item:</span>
                      <span class="value">Mendorong daya saing daerah</span>
                    </div>
                  @elseif ($slug === 'manfaat-bia')
                    <div class="info-row">
                      <span class="label">Item:</span>
                      <span class="value">Total Hadiah Rp126.000.000,-</span>
                    </div>
                    <div class="info-row">
                      <span class="label">Item:</span>
                      <span class="value">Sertifikat &amp; Penghargaan Resmi</span>
                    </div>
                    <div class="info-row">
                      <span class="label">Item:</span>
                      <span class="value">Fasilitasi HKI &amp; Inkubasi Inovasi</span>
                    </div>
                  @elseif ($slug === 'maksud-tujuan')
                    <div class="info-row">
                      <span class="label">Item:</span>
                      <span class="value">Budaya inovasi IPTEK</span>
                    </div>
                    <div class="info-row">
                      <span class="label">Item:</span>
                      <span class="value">Penghargaan bagi inovator</span>
                    </div>
                    <div class="info-row">
                      <span class="label">Item:</span>
                      <span class="value">Peningkatan Indeks Inovasi Daerah</span>
                    </div>
                  @elseif ($slug === 'dasar-hukum')
                    <div class="info-row">
                      <span class="label">Item:</span>
                      <span class="value">Regulasi Inovasi Daerah</span>
                    </div>
                    <div class="info-row">
                      <span class="label">Item:</span>
                      <span class="value">Kebijakan Pemerintah Pusat dan Daerah</span>
                    </div>
                    <div class="info-row">
                      <span class="label">Item:</span>
                      <span class="value">Dasar Penyelenggaraan BIA</span>
                    </div>
                  @else
                    @foreach ($step['highlights'] as $highlight)
                      <div class="info-row">
                        <span class="label">Item:</span>
                        <span class="value">{{ $highlight }}</span>
                      </div>
                    @endforeach
                  @endif
                </div>
              </div>

            </div>
          </div>

          <div class="col-lg-8 order-lg-1">
            <div class="service-main-content">

              <div class="hero-section" data-aos="zoom-in" data-aos-delay="150">
                <img src="{{ asset('assets/img/cta/cta-4.webp') }}" alt="How We Work" class="img-fluid">
              </div>

              <div class="content-section" data-aos="fade-up" data-aos-delay="200">
                @if ($slug === 'tentang-bia')
                  <h1>Bogor Innovation Award (BIA)</h1>
                  <div class="content-intro bia-step-content">
                    <p>Bogor Innovation Award (BIA) merupakan lomba inovasi yang diselenggarakan oleh Badan Perencanaan Pembangunan, Riset dan Inovasi Daerah (BAPPERIDA) Kota Bogor dan ditujukan bagi warga Kota Bogor.</p>
                    <p>BIA merupakan bentuk apresiasi Pemerintah Kota Bogor kepada masyarakat yang telah menghasilkan karya dan gagasan inovatif sebagai solusi atas berbagai permasalahan serta berkontribusi dalam pembangunan daerah.</p>
                    <p class="mb-0">Melalui Bogor Innovation Award, Pemerintah Kota Bogor mendorong tumbuhnya budaya kreatif dan inovatif guna meningkatkan daya saing serta kualitas hidup masyarakat Kota Bogor.</p>
                  </div>
                @elseif ($slug === 'manfaat-bia')
                  <h1>Manfaat Mengikuti BIA</h1>
                  <div class="content-intro bia-step-content">
                    <p>Mengikuti Bogor Innovation Award memberikan berbagai manfaat strategis bagi inovator, baik secara apresiasi, pengembangan, maupun keberlanjutan inovasi.</p>
                    <p>Manfaat yang diperoleh peserta BIA antara lain:</p>
                    <ol class="bia-benefits mb-0">
                      <li>
                        <span class="benefit-badge">1</span>
                        <span>Mendapatkan hadiah uang dengan total hadiah sebesar Rp126.000.000,-</span>
                      </li>
                      <li>
                        <span class="benefit-badge">2</span>
                        <span>Mendapatkan sertifikat resmi Bogor Innovation Award</span>
                      </li>
                      <li>
                        <span class="benefit-badge">3</span>
                        <span>Mendapatkan penghargaan dari Pemerintah Kota Bogor</span>
                      </li>
                      <li>
                        <span class="benefit-badge">4</span>
                        <span>Difasilitasi sertifikasi Hak Kekayaan Intelektual (HKI)</span>
                      </li>
                      <li>
                        <span class="benefit-badge">5</span>
                        <span>Siap diinkubasi dan berkesempatan menjadi Duta Inovasi Kota Bogor</span>
                      </li>
                    </ol>
                    <p class="mt-3 mb-0">Manfaat ini diharapkan dapat mendorong inovator untuk terus mengembangkan dan mengimplementasikan inovasi secara berkelanjutan.</p>
                  </div>
                @elseif ($slug === 'maksud-tujuan')
                  <h1>Maksud dan Tujuan BIA</h1>
                  <div class="content-intro bia-step-content">
                    <p>Bogor Innovation Award diselenggarakan sebagai upaya strategis Pemerintah Kota Bogor dalam mendorong pengembangan kreativitas dan inovasi masyarakat guna meningkatkan daya saing daerah.</p>
                    <p>Maksud dan tujuan BIA antara lain:</p>
                    <ol class="bia-benefits mb-0">
                      <li>
                        <span class="benefit-badge">1</span>
                        <span>Mendorong kreativitas dan inovasi masyarakat Kota Bogor</span>
                      </li>
                      <li>
                        <span class="benefit-badge">2</span>
                        <span>Membentuk budaya kreatif dan inovatif di bidang IPTEK sebagai alternatif solusi permasalahan dalam meningkatkan daya saing Kota Bogor</span>
                      </li>
                      <li>
                        <span class="benefit-badge">3</span>
                        <span>Memberikan penghargaan kepada masyarakat (pelajar, mahasiswa, peneliti, dan masyarakat umum) yang mampu menghasilkan karya kreatif dan inovatif</span>
                      </li>
                      <li>
                        <span class="benefit-badge">4</span>
                        <span>Mendorong pertumbuhan industri kreatif di Kota Bogor</span>
                      </li>
                      <li>
                        <span class="benefit-badge">5</span>
                        <span>Meningkatkan Indeks Inovasi Daerah</span>
                      </li>
                      <li>
                        <span class="benefit-badge">6</span>
                        <span>Mendorong terwujudnya masyarakat yang cerdas, adaptif, dan berdaya saing</span>
                      </li>
                    </ol>
                  </div>
                @elseif ($slug === 'dasar-hukum')
                  <h1>Dasar Hukum Bogor Innovation Award</h1>
                  <div class="content-intro bia-step-content">
                    <p>Penyelenggaraan Bogor Innovation Award (BIA) dilaksanakan berdasarkan ketentuan peraturan perundang-undangan yang berlaku sebagai landasan hukum dalam pengembangan dan penilaian inovasi daerah.</p>
                    <p>Dasar hukum penyelenggaraan BIA meliputi:</p>
                    <ol class="bia-benefits mb-0">
                      <li>
                        <span class="benefit-badge">1</span>
                        <span>Undang-Undang Nomor 11 Tahun 2019 tentang Sistem Nasional Ilmu Pengetahuan dan Teknologi (Sinasiptek)</span>
                      </li>
                      <li>
                        <span class="benefit-badge">2</span>
                        <span>Peraturan Pemerintah Nomor 38 Tahun 2017 tentang Inovasi Daerah</span>
                      </li>
                      <li>
                        <span class="benefit-badge">3</span>
                        <span>Peraturan Menteri Pendayagunaan Aparatur Negara dan Reformasi Birokrasi Republik Indonesia Nomor 3 Tahun 2018 tentang Kompetisi Inovasi Pelayanan Publik di Lingkungan Kementerian/Lembaga, Pemerintah Daerah, Badan Usaha Milik Negara, dan Badan Usaha Milik Daerah</span>
                      </li>
                      <li>
                        <span class="benefit-badge">4</span>
                        <span>Peraturan Bersama Menteri Riset dan Teknologi dan Menteri Dalam Negeri Nomor 03 Tahun 2012 dan Nomor 36 Tahun 2012 tentang Sistem Inovasi Daerah (SIDa)</span>
                      </li>
                      <li>
                        <span class="benefit-badge">5</span>
                        <span>Peraturan Menteri Dalam Negeri Nomor 104 Tahun 2018 tentang Penilaian dan Pemberian Penghargaan dan/atau Insentif Inovasi Daerah</span>
                      </li>
                      <li>
                        <span class="benefit-badge">6</span>
                        <span>Peraturan Daerah Kota Bogor Nomor 12 Tahun 2023 tentang Anggaran Pendapatan dan Belanja Daerah Kota Bogor Tahun Anggaran 2024</span>
                      </li>
                    </ol>
                  </div>
                @else
                  <h1>{{ $step['title'] }}</h1>
                  <div class="content-intro">
                    <p>{{ $step['description'] }}</p>
                  </div>
                @endif
              </div>

            </div>
          </div>
        </div>

      </div>

    </section>

  </main>

  <footer id="footer" class="footer light-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="{{ url('/') }}" class="logo d-flex align-items-center">
            <span class="sitename">MyWebsite</span>
          </a>
          <div class="footer-contact pt-3">
            <p>A108 Adam Street</p>
            <p>New York, NY 535022</p>
            <p class="mt-3"><strong>Phone:</strong> <span>+1 5589 55488 55</span></p>
            <p><strong>Email:</strong> <span>info@example.com</span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/') }}#about">About us</a></li>
            <li><a href="{{ url('/') }}#services">Services</a></li>
            <li><a href="#">Terms of service</a></li>
            <li><a href="#">Privacy policy</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><a href="#">Web Design</a></li>
            <li><a href="#">Web Development</a></li>
            <li><a href="#">Product Management</a></li>
            <li><a href="#">Marketing</a></li>
            <li><a href="#">Graphic Design</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Hic solutasetp</h4>
          <ul>
            <li><a href="#">Molestiae accusamus iure</a></li>
            <li><a href="#">Excepturi dignissimos</a></li>
            <li><a href="#">Suscipit distinctio</a></li>
            <li><a href="#">Dilecta</a></li>
            <li><a href="#">Sit quas consectetur</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Nobis illum</h4>
          <ul>
            <li><a href="#">Ipsam</a></li>
            <li><a href="#">Laudantium dolorum</a></li>
            <li><a href="#">Dinera</a></li>
            <li><a href="#">Trodelas</a></li>
            <li><a href="#">Flexo</a></li>
          </ul>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">MyWebsite</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> | <a href="https://bootstrapmade.com/tools/">DevTools</a>
      </div>
    </div>

  </footer>

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>

  <script src="{{ asset('assets/js/main.js') }}"></script>

</body>

</html>
