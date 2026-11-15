
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | FindKampus</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --dark: #031716;
            --surface: #032F30;
            --primary: #0A7075;
            --accent: #0C969C;
            --highlight: #6BA3BE;
            --muted: #274D60;
            --background: #F3F7F7;
            --white: #FFFFFF;
            --text: #183B3B;
            --subtext: #718787;
            --border: #E1EBEB;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: var(--background);
            color: var(--text);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 255px;
            background: var(--dark);
            color: white;
            padding: 30px 20px 22px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 10;
        }

        .brand {
            padding: 0 12px 30px;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }

        .brand h1 {
            font-size: 24px;
            letter-spacing: -1px;
            font-weight: 800;
        }

        .brand h1 span {
            color: var(--accent);
        }

        .brand p {
            color: #8BA6A4;
            font-size: 11px;
            margin-top: 7px;
            letter-spacing: .3px;
        }

        .nav-label {
            color: #6BA3BE;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 30px 12px 13px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 13px 14px;
            margin-bottom: 6px;
            border-radius: 9px;
            color: #C5D7D5;
            font-size: 13px;
            transition: .2s;
            border-left: 3px solid transparent;
        }

        .nav-link:hover {
            background: rgba(12,150,156,.12);
            color: white;
        }

        .nav-link.active {
            background: var(--surface);
            color: white;
            border-left-color: var(--accent);
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 22px;
            border-top: 1px solid rgba(255,255,255,.12);
        }

        .user-mini {
            padding: 0 10px 17px;
            min-width: 0;
        }

        .user-mini strong {
            display: block;
            font-size: 13px;
            margin-bottom: 5px;
            overflow-wrap: anywhere;
        }

        .user-mini span {
            display: block;
            color: #8BA6A4;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .logout {
            display: block;
            width: 100%;
            padding: 11px;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 8px;
            background: transparent;
            color: white;
            cursor: pointer;
            font-size: 12px;
            transition: .2s;
        }

        .logout:hover {
            background: var(--muted);
        }

        /* MAIN CONTENT */

        .main {
            flex: 1;
            min-width: 0;
            margin-left: 255px;
            padding: 35px 48px;
            max-width: 1600px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 22px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 34px;
        }

        .breadcrumb {
            color: #829391;
            font-size: 12px;
        }

        .topbar-label {
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        /* WELCOME */

        .welcome {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #032F30, #0A7075);
            border-radius: 17px;
            padding: 35px 36px;
            color: white;
            margin-bottom: 27px;
        }

        .welcome::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 50%;
            right: -65px;
            top: -105px;
            box-shadow: 0 0 0 30px rgba(255,255,255,.025),
                        0 0 0 60px rgba(255,255,255,.025);
        }

        .welcome small {
            color: #A9DCDD;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.8px;
        }

        .welcome h2 {
            position: relative;
            z-index: 1;
            font-size: 29px;
            margin: 12px 0 10px;
            letter-spacing: -.5px;
        }

        .welcome p {
            position: relative;
            z-index: 1;
            color: #D0E5E4;
            font-size: 13px;
            line-height: 1.8;
            max-width: 540px;
        }

        .welcome-line {
            width: 42px;
            height: 3px;
            background: var(--accent);
            border-radius: 5px;
            margin-top: 22px;
        }

        /* STATS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 21px 24px;
            box-shadow: 0 4px 15px rgba(3,47,48,.025);
        }

        .stat-card small {
            color: #829391;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .stat-card .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: var(--dark);
            margin: 8px 0 4px;
        }

        .stat-card p {
            color: #829391;
            font-size: 12px;
        }

        /* PROFILE */

        .profile-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 21px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 35px;
            box-shadow: 0 4px 15px rgba(3,47,48,.025);
        }

        .profile-info small {
            color: #829391;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .profile-info h3 {
            margin: 8px 0 5px;
            font-size: 17px;
            color: var(--dark);
        }

        .profile-info p {
            color: #829391;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .role {
            background: #E6F3F2;
            color: var(--primary);
            padding: 9px 16px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* QUICK ACCESS */

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
            gap: 10px;
        }

        .section-heading h3 {
            font-size: 17px;
            color: var(--dark);
        }

        .section-heading span {
            color: #829391;
            font-size: 11px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .menu-card {
            position: relative;
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 23px;
            transition: .25s;
            overflow: hidden;
        }

        .menu-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--accent);
            transition: .25s;
        }

        .menu-card:hover {
            border-color: #A8D1D1;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(3,47,48,.055);
        }

        .menu-card:hover::before {
            width: 100%;
        }

        .card-number {
            display: inline-block;
            color: var(--primary);
            background: #E6F3F2;
            padding: 7px 10px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
            margin-bottom: 18px;
        }

        .menu-card h4 {
            font-size: 16px;
            margin-bottom: 8px;
            color: var(--dark);
        }

        .menu-card p {
            color: #829391;
            font-size: 12px;
            line-height: 1.8;
            min-height: 43px;
        }

        .card-link {
            display: inline-flex;
            align-items: center;
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            margin-top: 19px;
            transition: .2s;
        }

        .menu-card:hover .card-link {
            color: var(--accent);
        }

        /* FOOTER */

        footer {
            margin-top: 45px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            color: #9AA9A7;
            font-size: 11px;
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {
            .main {
                padding: 30px 25px;
            }

            .sidebar {
                width: 225px;
            }

            .main {
                margin-left: 225px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 20px;
            }

            .layout {
                display: block;
            }

            .brand {
                padding-bottom: 18px;
            }

            .nav-label {
                margin-top: 18px;
            }

            .nav-link {
                display: inline-flex;
                padding: 10px 12px;
                margin: 0 3px 5px 0;
            }

            .sidebar-bottom {
                margin-top: 15px;
                padding-top: 15px;
            }

            .main {
                margin-left: 0;
                padding: 25px 18px;
            }

            .welcome {
                padding: 27px 23px;
            }

            .welcome h2 {
                font-size: 24px;
            }
        }

        @media (max-width: 480px) {
            .menu-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .profile-card {
                align-items: flex-start;
                flex-direction: column;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            footer {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="layout">

        <aside class="sidebar">
            <div class="brand">
                <h1>Find<span>Kampus</span></h1>
                <p>Lost & Found Kampus</p>
            </div>

            <div class="nav-label">MENU UTAMA</div>

            <a href="{{ route('dashboard') }}" class="nav-link active">Dashboard</a>
            <a href="{{ route('items.index') }}" class="nav-link">Daftar Barang</a>

            @if(auth()->user()->role === 'user')
                <a href="{{ route('items.create') }}" class="nav-link">Buat Laporan</a>
            @endif

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="nav-link">Panel Admin</a>
                <a href="{{ route('admin.claims') }}" class="nav-link">Kelola Klaim</a>
            @endif

            <div class="sidebar-bottom">
                <div class="user-mini">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->email }}</span>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout">Keluar dari akun</button>
                </form>
            </div>
        </aside>

        <main class="main">

            <div class="topbar">
                <span class="breadcrumb">Halaman / Dashboard</span>
                <span class="topbar-label">FindKampus</span>
            </div>

            <section class="welcome">
                <small>DASHBOARD PENGGUNA</small>

                <h2>Selamat datang, {{ auth()->user()->name }}</h2>

                <p>
                    Temukan barang yang hilang dan bantu sesama mahasiswa
                    menemukan kembali barang miliknya melalui FindKampus.
                </p>

                <div class="welcome-line"></div>
            </section>

            <section class="stats-grid">
                <div class="stat-card">
                    <small>BARANG AKTIF</small>
                    <div class="stat-value">{{ $activeItemsCount }}</div>
                    <p>Laporan yang masih aktif</p>
                </div>

                <div class="stat-card">
                    <small>LAPORAN SAYA</small>
                    <div class="stat-value">{{ $myItemsCount }}</div>
                    <p>Barang yang saya laporkan</p>
                </div>

                <div class="stat-card">
                    <small>KLAIM SAYA</small>
                    <div class="stat-value">{{ $myClaimsCount }}</div>
                    <p>Klaim yang saya ajukan</p>
                </div>

                <div class="stat-card">
                    <small>MENUNGGU</small>
                    <div class="stat-value">{{ $pendingClaimsCount }}</div>
                    <p>Klaim menunggu verifikasi</p>
                </div>
            </section>

            <section class="profile-card">
                <div class="profile-info">
                    <small>INFORMASI AKUN</small>
                    <h3>{{ auth()->user()->name }}</h3>
                    <p>{{ auth()->user()->email }}</p>
                </div>

                <span class="role">{{ ucfirst(auth()->user()->role) }}</span>
            </section>

            <div class="section-heading">
                <h3>Akses Cepat</h3>
                <span>Pilih menu untuk melanjutkan</span>
            </div>

            <section class="menu-grid">

                @if(auth()->user()->role === 'user')
                    <a href="{{ route('items.create') }}" class="menu-card">
                        <div class="card-number">01 / LAPORAN</div>
                        <h4>Laporkan Barang</h4>
                        <p>Buat laporan barang hilang atau barang yang ditemukan di lingkungan kampus.</p>
                        <span class="card-link">Buat laporan &rarr;</span>
                    </a>
                @endif

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="menu-card">
                        <div class="card-number">01 / ADMIN</div>
                        <h4>Panel Admin</h4>
                        <p>Pantau dan kelola aktivitas sistem FindKampus.</p>
                        <span class="card-link">Buka halaman &rarr;</span>
                    </a>

                    <a href="{{ route('admin.claims') }}" class="menu-card">
                        <div class="card-number">02 / KLAIM</div>
                        <h4>Kelola Klaim</h4>
                        <p>Periksa pengajuan klaim barang dari pengguna.</p>
                        <span class="card-link">Kelola klaim &rarr;</span>
                    </a>
                @endif

                <a href="{{ route('items.index') }}" class="menu-card">
                    <div class="card-number">{{ auth()->user()->role === 'user' ? '02' : '03' }} / KATALOG</div>
                    <h4>Daftar Barang</h4>
                    <p>Lihat daftar barang hilang dan ditemukan oleh pengguna lain.</p>
                    <span class="card-link">Lihat barang &rarr;</span>
                </a>

            </section>

            <footer>
                <span>FindKampus &copy; {{ date('Y') }}</span>
                <span>Lost & Found Kampus</span>
            </footer>

        </main>
    </div>
</body>
</html>