<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediaGear - Peminjaman Alat Kreatif</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #172033;
        }

        header {
            background: #172554;
            color: white;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
        }

        header h2 {
            color: #93c5fd;
            font-size: 22px;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .nav-btn {
            display: inline-block;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: opacity 0.2s ease;
        }

        .nav-btn:hover {
            opacity: 0.9;
        }

        .nav-btn-outline {
            color: white;
            border: 1.5px solid #93c5fd;
            background: transparent;
        }

        .nav-btn-primary {
            background: #2563eb;
            color: white;
            border: 1.5px solid #2563eb;
        }

        .hero {
            padding: 85px 8%;
            background: linear-gradient(120deg, #172554, #2563eb);
            color: white;
        }

        .hero h1 {
            font-size: clamp(28px, 5vw, 46px);
            max-width: 750px;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero p {
            max-width: 680px;
            line-height: 1.8;
            margin-bottom: 28px;
            color: #dbeafe;
        }

        .btn {
            display: inline-block;
            padding: 13px 26px;
            background: #fbbf24;
            color: #172554;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: opacity 0.2s ease;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .section {
            padding: 55px 8%;
        }

        .section h2 {
            margin-bottom: 12px;
        }

        .intro {
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .card {
            padding: 25px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
        }

        .emoji {
            font-size: 36px;
            margin-bottom: 14px;
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .card p {
            color: #64748b;
            line-height: 1.7;
        }

        footer {
            padding: 25px 8%;
            text-align: center;
            background: #172554;
            color: white;
            line-height: 1.8;
        }

        @media (max-width: 900px) {
            .grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            header {
                padding: 16px 6%;
                justify-content: space-between;
            }

            .nav-btn {
                padding: 8px 14px;
                font-size: 13px;
            }

            .hero {
                padding: 55px 6%;
            }

            .section {
                padding: 40px 6%;
            }

            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <header>
        <h2>MediaGear</h2>

        <nav>
            @auth
                <a href="{{ url('/dashboard') }}" class="nav-btn nav-btn-primary">Dashboard</a>
            @else
                <a href="{{ url('/login') }}" class="nav-btn nav-btn-outline">Login</a>
                <a href="{{ url('/register') }}" class="nav-btn nav-btn-primary">Buat Perusahaan</a>
            @endauth
        </nav>
    </header>

    <main>
        <section class="hero" id="beranda">
            <h1>Peminjaman Alat Kreatif dalam Satu Platform</h1>

            <p>
                Sistem informasi peminjaman alat media dokumentasi,
                fotografi, videografi, dan desain grafis untuk
                mempermudah pencarian serta pengelolaan peralatan.
            </p>

            @auth
                <a href="{{ url('/dashboard') }}" class="btn">Masuk ke Dashboard</a>
            @else
                <a href="{{ url('/login') }}" class="btn">Login</a>
            @endauth
        </section>

        <section class="section" id="kategori">
            <h2>Kategori Peralatan</h2>

            <p class="intro">
                Temukan peralatan yang sesuai dengan kebutuhan
                produksi media dan proyek kreatifmu.
            </p>

            <div class="grid">
                <article class="card">
                    <div class="emoji">📷</div>
                    <h3>Kamera dan Lensa</h3>
                    <p>DSLR, mirrorless, kamera video, smartphone, dan lensa.</p>
                </article>

                <article class="card">
                    <div class="emoji">🎥</div>
                    <h3>Alat Stabilitas</h3>
                    <p>Tripod, monopod, gimbal, dan stabilizer.</p>
                </article>

                <article class="card">
                    <div class="emoji">💡</div>
                    <h3>Pencahayaan</h3>
                    <p>Lampu studio, flash, softbox, dan reflektor.</p>
                </article>

                <article class="card">
                    <div class="emoji">🎙️</div>
                    <h3>Peralatan Audio</h3>
                    <p>Mikrofon eksternal, wireless mic, dan audio recorder.</p>
                </article>

                <article class="card">
                    <div class="emoji">💾</div>
                    <h3>Aksesori</h3>
                    <p>Memory card, filter lensa, baterai, tas, dan backdrop.</p>
                </article>

                <article class="card">
                    <div class="emoji">🖥️</div>
                    <h3>Editing dan Desain</h3>
                    <p>Komputer, laptop, serta media penyimpanan eksternal.</p>
                </article>
            </div>
        </section>

        <section class="section" id="tentang">
            <h2>Tentang MediaGear</h2>

            <p class="intro">
                MediaGear merupakan rancangan sistem untuk mendata
                peralatan, memantau ketersediaan, dan mencatat
                peminjaman serta pengembalian alat.
            </p>
        </section>
    </main>

    <footer>
        <strong>MediaGear</strong>
        <p>Sistem Informasi Peminjaman Peralatan Media Kreatif</p>
        <p>&copy; {{ date('Y') }} MediaGear</p>
    </footer>
</body>
</html>