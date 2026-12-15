
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReKeep - Berbagi dan Menggunakan Kembali</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #269B55;
            --blue: #0875C9;
            --yellow: #FFC400;
            --dark-green: #103B27;
            --cream: #FAFAF2;
            --white: #FFFFFF;
            --text: #35443A;
            --muted: #7B897F;
            --border: #E5EAE3;
            --shadow: 0 8px 25px rgba(16, 59, 39, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            background: var(--cream);
            line-height: 1.6;
        }

        /* CONTAINER */
        .container {
            width: min(1180px, 90%);
            margin: 0 auto;
        }

        /* NAVBAR */
        .navbar {
            background: var(--white);
            padding: 18px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            color: var(--dark-green);
            text-decoration: none;
        }

        .logo span {
            color: var(--dark-green);
        }

        .nav-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .nav-actions a {
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 22px;
            border-radius: 9px;
            transition: 0.2s;
        }

        .login-link {
            color: var(--green);
        }

        .login-link:hover {
            color: var(--dark-green);
        }

        .register-link {
            background: var(--yellow);
            color: var(--dark-green);
        }

        .register-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 196, 0, 0.25);
        }

        /* HERO */
        .hero {
            min-height: 590px;
            padding: 65px 7%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--cream);
        }

        .hero-content {
            max-width: 600px;
            flex: 1;
        }

        .tagline {
            display: inline-block;
            background: #E2F4E7;
            color: var(--green);
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: clamp(34px, 5vw, 54px);
            line-height: 1.2;
            margin-bottom: 22px;
            color: white;
        }

        .hero h1 span {
            color: #FFC400;
        }

        .hero p {
            color: #E5F3E9;
            line-height: 1.9;
            font-size: 15px;
            margin-bottom: 30px;
            max-width: 520px;
        }

        .hero-button {
            display: inline-block;
            padding: 14px 28px;
            background: var(--yellow);
            color: var(--dark-green);
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .hero-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 196, 0, 0.25);
        }

        .hero-visual {
            width: 360px;
            height: 330px;
            flex-shrink: 0;
            border-radius: 35px;
            background: var(--white);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }

        .hero-icon {
            font-size: 105px;
            margin-bottom: 15px;
        }

        .hero-visual h3 {
            color: var(--dark-green);
            font-size: 23px;
        }

        .hero-visual p {
            color: #35443A;
            margin: 8px 20px 0;
            text-align: center;
            font-size: 13px;
        }

        .hero-card {
            width: 100%;
            max-width: 1180px;
            min-height: 390px;
            margin: 0 auto;
            padding: 55px 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
            background: linear-gradient(115deg, #103B27, #269B55);
            border-radius: 20px;
            box-shadow: var(--shadow);
        }
        /* FEATURES */
        .features {
            padding: 75px 7%;
            text-align: center;
        }

        .features h2 {
            color: var(--dark-green);
            font-size: 30px;
            margin-bottom: 12px;
        }

        .features-description {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 40px;
        }

        .feature-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature-card {
            background: var(--white);
            padding: 30px 24px;
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: var(--shadow);
            transition: 0.25s;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 25px rgba(16, 59, 39, 0.12);
        }

        .feature-icon {
            font-size: 36px;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            color: var(--dark-green);
            font-size: 17px;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        /* FOOTER */
        .footer {
            background: var(--dark-green);
            padding: 40px 0;
            color: var(--white);
            font-size: 13px;
        }

        .footer-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--white);
            text-decoration: none;
            font-size: 20px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .footer-logo .logo-icon {
            color: var(--green);
            font-size: 24px;
        }

        .footer-content p {
            margin: 0;
            color: #D2E5D7;
            font-size: 12px;
            line-height: 1.6;
        }

        .footer-content > span {
            color: #B9D1BF;
            font-size: 10px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .navbar {
                padding: 16px 5%;
            }

            .logo {
                font-size: 21px;
            }

            .nav-actions {
                gap: 4px;
            }

            .nav-actions a {
                padding: 9px 12px;
                font-size: 12px;
            }

            .hero {
                padding: 35px 5%;
            }

            .hero-card {
                flex-direction: column;
                text-align: center;
                padding: 40px 25px;
                gap: 35px;
            }

            .hero-content {
                max-width: 100%;
            }

            .hero p {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-visual {
                width: 100%;
                max-width: 340px;
                height: 270px;
            }

            .feature-list {
                grid-template-columns: 1fr;
            }

            .features h2 {
                font-size: 25px;
            }

            .footer-content {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <header class="navbar">
        <a href="{{ url('/') }}" class="logo">♻ Re<span>Keep</span></a>

        <nav class="nav-actions">
            @auth
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : url('/user/dashboard') }}"
                   class="register-link">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="login-link">Masuk</a>
                <a href="{{ route('register') }}" class="register-link">Daftar</a>
            @endauth
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="hero-card">

            <div class="hero-content">
                <span class="tagline">♻ Mulai dari hal sederhana</span>

                <h1>
                    Berbagi Material,<br>
                    Ciptakan <span>Manfaat Baru.</span>
                </h1>

                <p>
                    ReKeep adalah platform yang mempertemukan orang-orang
                    untuk berbagi, menemukan, dan memanfaatkan kembali
                    material yang masih memiliki nilai guna.
                </p>

                <a href="{{ route('register') }}" class="hero-button">
                    Mulai Bergabung →
                </a>
            </div>

            <div class="hero-visual">
                <div class="hero-icon">♻️</div>
                <h3>Reuse for a Better Future</h3>
                <p>Material yang tidak terpakai bisa menjadi sesuatu yang bernilai.</p>
            </div>
        </section>

        <section class="features">
            <h2>Apa yang Bisa Kamu Lakukan?</h2>
            <p class="features-description">
                Temukan cara mudah untuk ikut mengurangi limbah dan berbagi manfaat.
            </p>

            <div class="feature-list">
                <div class="feature-card">
                    <div class="feature-icon">📦</div>
                    <h3>Bagikan Material</h3>
                    <p>
                        Tawarkan material yang masih layak digunakan
                        kepada pengguna lain.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🔎</div>
                    <h3>Temukan Kebutuhan</h3>
                    <p>
                        Cari material yang kamu butuhkan dan ajukan
                        permintaan dengan mudah.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🌱</div>
                    <h3>Bangun Kepedulian</h3>
                    <p>
                        Berkontribusi melalui penggunaan kembali material
                        dan dapatkan apresiasi.
                    </p>
                </div>
            </div>
        </section>
    </main>

    @include('partials.footer')

</body>
</html>
