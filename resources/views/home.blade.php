<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>KITAMITRA - Satu Platform, Banyak Bantuan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #f8fafc;
            color: #172554;
        }

        /* NAVBAR */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 8%;
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,0.04);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 26px;
            font-weight: bold;
            color: #123b78;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            text-decoration: none;
            color: #334155;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: #2563eb;
        }

        .btn {
            display: inline-block;
            background: #2563eb;
            color: white !important;
            padding: 13px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        /* HERO */
        .hero {
            padding: 100px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 60px;
        }

        .hero-content {
            max-width: 600px;
        }

        .badge {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 10px 18px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: 52px;
            line-height: 1.2;
            margin-bottom: 25px;
            color: #123b78;
        }

        .hero h1 span {
            color: #2563eb;
        }

        .hero p {
            color: #64748b;
            line-height: 1.8;
            margin-bottom: 32px;
            font-size: 16px;
        }

        .hero-image {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            width: 400px;
            height: 350px;
            min-width: 300px;
            border-radius: 35px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 120px;
            box-shadow: 0 15px 40px rgba(37,99,235,0.12);
        }

        /* SECTION */
        .section {
            padding: 85px 8%;
            text-align: center;
        }

        .section h2 {
            font-size: 34px;
            color: #123b78;
            margin-bottom: 15px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 45px;
            line-height: 1.7;
        }

        /* KATEGORI */
        .categories {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 30px;
            max-width: 950px;
            margin: auto;
        }

        .category {
            background: white;
            padding: 40px 35px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 8px 25px rgba(0,0,0,0.04);
            transition: 0.3s;
            text-align: left;
        }

        .category:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 35px rgba(37,99,235,0.12);
        }

        .category-icon {
            width: 75px;
            height: 75px;
            background: #dbeafe;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            margin-bottom: 25px;
        }

        .category h3 {
            font-size: 24px;
            color: #123b78;
            margin-bottom: 15px;
        }

        .category p {
            color: #64748b;
            line-height: 1.8;
            min-height: 85px;
            margin-bottom: 25px;
        }

        .category .btn {
            font-size: 14px;
        }

        /* KEUNGGULAN */
        .advantages {
            background: white;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 40px;
        }

        .step {
            padding: 35px 25px;
            background: #f8fafc;
            border-radius: 18px;
            border: 1px solid #e2e8f0;
        }

        .step-number {
            width: 55px;
            height: 55px;
            background: #2563eb;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
            margin: 0 auto 20px;
        }

        .step h3 {
            color: #123b78;
            margin-bottom: 15px;
        }

        .step p {
            color: #64748b;
            line-height: 1.7;
            font-size: 14px;
        }

        /* CTA */
        .cta {
            margin: 70px 8%;
            padding: 75px 30px;
            background: linear-gradient(135deg, #123b78, #2563eb);
            color: white;
            border-radius: 25px;
            text-align: center;
        }

        .cta h2 {
            font-size: 34px;
            margin-bottom: 20px;
        }

        .cta p {
            margin-bottom: 30px;
            color: #dbeafe;
            line-height: 1.8;
        }

        .cta .btn {
            background: white;
            color: #123b78 !important;
        }

        .cta .btn:hover {
            background: #dbeafe;
        }

        /* FOOTER */
        footer {
            padding: 45px 8%;
            background: #0f172a;
            color: white;
            text-align: center;
        }

        footer h3 {
            font-size: 25px;
            margin-bottom: 12px;
        }

        footer p {
            color: #cbd5e1;
            margin-bottom: 20px;
        }

        footer small {
            color: #94a3b8;
        }

        /* RESPONSIVE */
        @media(max-width: 900px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding: 70px 7%;
            }

            .hero-image {
                width: 100%;
                max-width: 400px;
            }

            .hero h1 {
                font-size: 42px;
            }
        }

        @media(max-width: 768px) {
            nav {
                padding: 18px 6%;
            }

            .nav-links {
                gap: 12px;
            }

            .nav-links a:not(.btn) {
                display: none;
            }

            .categories {
                grid-template-columns: 1fr;
            }

            .steps {
                grid-template-columns: 1fr;
            }

            .section h2 {
                font-size: 27px;
            }

            .cta h2 {
                font-size: 27px;
            }
        }

        @media(max-width: 480px) {
            .hero h1 {
                font-size: 34px;
            }

            .hero-image {
                height: 260px;
                font-size: 90px;
            }

            .category {
                padding: 30px 25px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav>
        <div class="logo">KITAMITRA.</div>

        <div class="nav-links">
            <a href="/">Beranda</a>
            <a href="#kategori">Layanan</a>
            <a href="#cara-kerja">Cara Kerja</a>
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}" class="btn">Daftar</a>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">

        <div class="hero-content">

            <div class="badge">
                SATU PLATFORM, BANYAK BANTUAN
            </div>

            <h1>
                Butuh Bantuan?
                <span>Kami Siap Membantu.</span>
            </h1>

            <p>
                KITAMITRA adalah platform penyedia jasa yang
                menghubungkan kamu dengan mitra terpercaya.
                Mulai dari mencari teman untuk menemani aktivitas
                hingga bantuan antar dan titip kebutuhan sehari-hari.
            </p>

            <a href="#kategori" class="btn">
                Temukan Layanan →
            </a>

        </div>

        <div class="hero-image">
            🤝
        </div>

    </section>

    <!-- KATEGORI LAYANAN -->
    <section class="section" id="kategori">

        <h2>Jelajahi Layanan Kami</h2>

        <p class="subtitle">
            Pilih layanan sesuai kebutuhanmu.
            KITAMITRA siap membantu aktivitasmu.
        </p>

        <div class="categories">

    @forelse ($categories as $category)

        <div class="category">

            <div class="category-icon">

                @if ($category->slug == 'teman-temani')
                    🤝
                @elseif ($category->slug == 'antar-titip')
                    📦
                @else
                    ⭐
                @endif

            </div>

            <h3>{{ $category->name }}</h3>

            <p>
                {{ $category->description }}
            </p>

            <a href="{{ route('register') }}" class="btn">
                Pilih Layanan →
            </a>

        </div>

    @empty

        <div class="category">
            <h3>Belum Ada Layanan</h3>
            <p>
                Saat ini belum tersedia kategori layanan.
                Silakan kunjungi kembali nanti.
            </p>
        </div>

    @endforelse

</div>

        </div>

    </section>

    <!-- CARA KERJA -->
    <section class="section advantages" id="cara-kerja">

        <h2>Bagaimana KITAMITRA Bekerja?</h2>

        <p class="subtitle">
            Mendapatkan bantuan kini lebih mudah dalam tiga langkah.
        </p>

        <div class="steps">

            <div class="step">

                <div class="step-number">01</div>

                <h3>Pilih Layanan</h3>

                <p>
                    Tentukan layanan Teman Temani atau
                    Antar & Titip sesuai kebutuhanmu.
                </p>

            </div>

            <div class="step">

                <div class="step-number">02</div>

                <h3>Temukan Mitra</h3>

                <p>
                    Hubungkan kebutuhanmu dengan mitra
                    yang tersedia di KITAMITRA.
                </p>

            </div>

            <div class="step">

                <div class="step-number">03</div>

                <h3>Selesaikan Pesanan</h3>

                <p>
                    Nikmati layanan yang kamu pesan dan
                    berikan penilaian setelah pekerjaan selesai.
                </p>

            </div>

        </div>

    </section>

    <!-- CTA -->
    <section class="cta">

        <h2>Jadilah Bagian dari KITAMITRA</h2>

        <p>
            Dapatkan bantuan untuk kebutuhanmu atau bergabung
            menjadi mitra dan temukan peluang penghasilan baru.
        </p>

        <a href="{{ route('register') }}" class="btn">
            Gabung Sekarang →
        </a>

    </section>

    <!-- FOOTER -->
    <footer>

        <h3>KITAMITRA.</h3>

        <p>
            Satu Platform, Banyak Bantuan.
        </p>

        <small>
            © 2026 KITAMITRA. All Rights Reserved.
        </small>

    </footer>

</body>
</html>