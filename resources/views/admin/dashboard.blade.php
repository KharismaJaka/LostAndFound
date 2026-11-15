
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - FindKampus</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #F3F7F7;
            color: #031716;
        }

        .sidebar {
            position: fixed;
            width: 245px;
            height: 100vh;
            background: #031716;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            color: white;
            font-size: 24px;
            font-weight: 800;
            margin: 0 10px 45px;
        }

        .brand span {
            color: #0C969C;
        }

        .menu-label {
            color: #6BA3BE;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 0 12px 13px;
        }

        .menu-link {
            display: block;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 9px;
            color: #B7CECE;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #032F30;
            color: white;
        }

        .menu-link.active {
            border-left: 3px solid #0C969C;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #274D60;
            padding-top: 20px;
        }

        .account-name {
            color: white;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .account-role {
            color: #6BA3BE;
            font-size: 11px;
            margin-bottom: 17px;
        }

        .logout-btn {
            width: 100%;
            padding: 11px;
            border: 1px solid #274D60;
            border-radius: 8px;
            background: transparent;
            color: #D8E8E8;
            cursor: pointer;
            font-size: 12px;
            transition: .2s;
        }

        .logout-btn:hover {
            background: #274D60;
        }

        .main {
            margin-left: 245px;
            padding: 42px 5%;
            max-width: 1500px;
        }

        .welcome {
            margin-bottom: 32px;
        }

        .welcome small {
            color: #0A7075;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .welcome h1 {
            font-size: 31px;
            margin: 9px 0;
        }

        .welcome p {
            color: #718787;
            font-size: 14px;
            line-height: 1.7;
        }

        .welcome strong {
            color: #0A7075;
        }

        /* STATS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: #032F30;
            color: white;
            padding: 22px 25px;
            border-radius: 13px;
        }

        .stat-card span {
            display: block;
            color: #A9CACA;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .stat-card strong {
            font-size: 30px;
        }

        .stat-card p {
            color: #A9CACA;
            font-size: 11px;
            margin-top: 5px;
        }

        .section-title {
            font-size: 17px;
            margin-bottom: 17px;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }

        .quick-card {
            background: white;
            border: 1px solid #E1EBEB;
            border-radius: 15px;
            padding: 25px;
            text-decoration: none;
            color: inherit;
            transition: .2s;
            box-shadow: 0 5px 20px rgba(3, 47, 48, .035);
        }

        .quick-card:hover {
            border-color: #0C969C;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(3, 47, 48, .08);
        }

        .card-number {
            display: inline-block;
            background: #E4F4F3;
            color: #0A7075;
            font-size: 11px;
            font-weight: 800;
            padding: 7px 10px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .quick-card h3 {
            font-size: 17px;
            margin-bottom: 9px;
        }

        .quick-card p {
            color: #718787;
            font-size: 13px;
            line-height: 1.7;
        }

        .card-arrow {
            display: inline-block;
            margin-top: 20px;
            color: #0A7075;
            font-size: 12px;
            font-weight: 700;
        }

        .info-panel {
            background: #032F30;
            color: white;
            border-radius: 15px;
            padding: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .info-panel h3 {
            font-size: 17px;
            margin-bottom: 9px;
        }

        .info-panel p {
            color: #B7CECE;
            font-size: 13px;
            line-height: 1.7;
        }

        .info-panel a {
            background: #0C969C;
            color: white;
            text-decoration: none;
            padding: 12px 17px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s;
        }

        .info-panel a:hover {
            background: #6BA3BE;
            color: #031716;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 18px 20px;
            }

            .brand {
                margin: 0 0 15px;
            }

            .menu-label,
            .sidebar-bottom {
                display: none;
            }

            .menu-link {
                display: inline-block;
                margin: 0 3px 0 0;
                padding: 10px;
            }

            .main {
                margin-left: 0;
                padding: 30px 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 550px) {
            .quick-grid {
                grid-template-columns: 1fr;
            }

            .welcome h1 {
                font-size: 25px;
            }

            .info-panel {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">Find<span>Kampus</span></div>

        <div class="menu-label">MENU ADMIN</div>

        <a href="{{ route('admin.dashboard') }}" class="menu-link active">Dashboard</a>
        <a href="{{ route('admin.claims') }}" class="menu-link">Kelola Klaim</a>
        <a href="{{ route('items.index') }}" class="menu-link">Daftar Barang</a>

        <div class="sidebar-bottom">
            <div class="account-name">{{ auth()->user()->name }}</div>
            <div class="account-role">Administrator</div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    Keluar dari akun
                </button>
            </form>
        </div>
    </aside>

    <main class="main">

        <header class="welcome">
            <small>Administrator panel</small>

            <h1>
                Selamat datang, {{ auth()->user()->name }}
            </h1>

            <p>
                Kelola aktivitas FindKampus dan pantau pengajuan klaim
                barang yang dilaporkan oleh pengguna.
            </p>
        </header>

        <section class="stats-grid">
            <div class="stat-card">
                <span>Total Barang</span>
                <strong>{{ $totalItems }}</strong>
                <p>{{ $activeItems }} masih aktif</p>
            </div>

            <div class="stat-card">
                <span>Total Klaim</span>
                <strong>{{ $totalClaims }}</strong>
                <p>{{ $pendingClaims }} menunggu verifikasi</p>
            </div>

            <div class="stat-card">
                <span>Total Pengguna</span>
                <strong>{{ $totalUsers }}</strong>
                <p>Pengguna terdaftar</p>
            </div>
        </section>

        <h2 class="section-title">Menu Pengelolaan</h2>

        <section class="quick-grid">

            <a href="{{ route('admin.claims') }}" class="quick-card">
                <span class="card-number">01</span>
                <h3>Kelola Pengajuan Klaim</h3>
                <p>
                    Periksa alasan klaim dari pengguna dan tentukan
                    apakah pengajuan diterima atau ditolak.
                </p>
                <span class="card-arrow">Buka pengelolaan klaim &rarr;</span>
            </a>

            <a href="{{ route('items.index') }}" class="quick-card">
                <span class="card-number">02</span>
                <h3>Daftar Barang</h3>
                <p>
                    Lihat seluruh informasi barang hilang dan barang
                    yang telah ditemukan oleh pengguna.
                </p>
                <span class="card-arrow">Lihat daftar barang &rarr;</span>
            </a>

        </section>

        <section class="info-panel">
            <div>
                <h3>Verifikasi Pengajuan Klaim</h3>
                <p>
                    Pastikan setiap pengajuan diperiksa berdasarkan
                    informasi yang diberikan oleh pengguna.
                </p>
            </div>

            <a href="{{ route('admin.claims') }}">Periksa Klaim</a>
        </section>

    </main>

</body>
</html>