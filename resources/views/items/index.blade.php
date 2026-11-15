
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang | FindKampus</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #F3F7F7;
            color: #183B3B;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #031716;
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            padding: 0 12px 35px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .brand h1 {
            font-size: 23px;
        }

        .brand p {
            color: #6BA3BE;
            font-size: 12px;
            margin-top: 6px;
        }

        .nav-label {
            color: #8BA6A4;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            margin: 30px 12px 12px;
        }

        .nav-link {
            display: block;
            padding: 13px 14px;
            margin-bottom: 6px;
            border-radius: 9px;
            color: #C5D7D5;
            font-size: 14px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #0A7075;
            color: white;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
            border-top: 1px solid rgba(255,255,255,.12);
        }

        .user-mini {
            padding: 0 10px 18px;
        }

        .user-mini strong {
            display: block;
            font-size: 14px;
        }

        .user-mini span {
            color: #8BA6A4;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .logout {
            width: 100%;
            padding: 11px;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 8px;
            background: transparent;
            color: white;
            cursor: pointer;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 35px 45px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .breadcrumb {
            color: #829391;
            font-size: 13px;
        }

        .welcome {
            margin-bottom: 28px;
        }

        .welcome small {
            color: #0A7075;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .welcome h2 {
            font-size: 29px;
            color: #031716;
            margin: 10px 0;
        }

        .welcome p {
            color: #829391;
            font-size: 14px;
            line-height: 1.7;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .toolbar h3 {
            font-size: 18px;
        }

        .add-button {
            background: #0A7075;
            color: white;
            padding: 12px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .add-button:hover {
            background: #0C969C;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .success {
            background: #E5F5EF;
            border: 1px solid #B8E4D0;
            color: #176B4D;
        }

        .error {
            background: #FFF0F0;
            border: 1px solid #F2CCCC;
            color: #B42318;
        }

        .item-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .item-card {
            background: white;
            border: 1px solid #E1EBEA;
            border-radius: 13px;
            padding: 23px;
            transition: .2s;
        }

        .item-card:hover {
            border-color: #0C969C;
            box-shadow: 0 8px 22px rgba(3,47,48,.06);
            transform: translateY(-2px);
        }

        .item-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 17px;
        }

        .item-type {
            color: #0A7075;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-found {
            background: #E5F5EF;
            color: #176B4D;
        }

        .status-lost {
            background: #E7F1F7;
            color: #274D60;
        }

        .item-card h4 {
            font-size: 18px;
            color: #183B3B;
            margin-bottom: 15px;
        }

        .item-details {
            display: grid;
            gap: 11px;
            color: #718281;
            font-size: 13px;
            line-height: 1.5;
        }

        .detail-label {
            display: block;
            color: #A0AEAC;
            font-size: 11px;
            margin-bottom: 2px;
        }

        .item-description {
            padding-top: 13px;
            margin-top: 14px;
            border-top: 1px solid #EDF1F0;
            color: #718281;
            font-size: 13px;
            line-height: 1.6;
        }

        .item-footer {
            padding-top: 17px;
            margin-top: 17px;
            border-top: 1px solid #EDF1F0;
        }

        .claim-button {
            display: inline-block;
            background: #E6F3F2;
            color: #0A7075;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        .claim-button:hover {
            background: #D4EBE9;
        }

        .empty-state {
            background: white;
            border: 1px solid #E1EBEA;
            border-radius: 13px;
            padding: 55px 20px;
            text-align: center;
            grid-column: 1 / -1;
        }

        .empty-state h4 {
            font-size: 17px;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #829391;
            font-size: 13px;
        }

        footer {
            margin-top: 45px;
            padding-top: 20px;
            border-top: 1px solid #E1EBEA;
            color: #9AA9A7;
            font-size: 12px;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 205px;
            }

            .main {
                padding: 28px 22px;
            }

            .item-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .brand {
                padding-bottom: 15px;
            }

            .nav-label {
                margin-top: 18px;
            }

            .sidebar-bottom {
                margin-top: 15px;
                padding-top: 15px;
            }

            .main {
                padding: 25px 18px;
            }

            .toolbar {
                align-items: flex-start;
            }

            .welcome h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="brand">
            <h1>FindKampus</h1>
            <p>Lost & Found Kampus</p>
        </div>

        <div class="nav-label">MENU UTAMA</div>

        <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
        <a href="{{ route('items.index') }}" class="nav-link active">Daftar Barang</a>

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
            <span class="breadcrumb">Halaman / Daftar Barang</span>
            <span class="breadcrumb">FindKampus</span>
        </div>

        <section class="welcome">
            <small>KATALOG BARANG</small>
            <h2>Daftar Barang</h2>
            <p>
                Temukan barang yang hilang atau lihat informasi barang
                yang sudah ditemukan di lingkungan kampus.
            </p>
        </section>

        @if (session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="toolbar">
            <h3>Semua Laporan</h3>
            @if(auth()->user()->role === 'user')
                <a href="{{ route('items.create') }}" class="add-button">+ Buat Laporan</a>
            @endif
        </div>

        <section class="item-grid">
            @forelse ($items as $item)

                <article class="item-card">
                    <div class="item-top">
                        <span class="item-type">
                            {{ $item->type }}
                        </span>

                        @if ($item->type === 'ditemukan')
                            <span class="status status-found">Ditemukan</span>
                        @else
                            <span class="status status-lost">Hilang</span>
                        @endif
                    </div>

                    <h4>{{ $item->name }}</h4>

                    <div class="item-details">
                        <div>
                            <span class="detail-label">Kategori</span>
                            {{ $item->category->name }}
                        </div>

                        <div>
                            <span class="detail-label">Lokasi</span>
                            {{ $item->location }}
                        </div>

                        <div>
                            <span class="detail-label">Dilaporkan oleh</span>
                            {{ $item->user->name }}
                        </div>
                    </div>

                    <div class="item-description">
                        <span class="detail-label">Deskripsi</span>
                        {{ $item->description }}
                    </div>

                    @if ($item->type === 'ditemukan' && $item->user_id !== auth()->id())
                        <div class="item-footer">
                            <a href="{{ route('claims.create', $item) }}" class="claim-button">
                                Ajukan Klaim
                            </a>
                        </div>
                    @endif
                </article>

            @empty
                <div class="empty-state">
                    <h4>Belum Ada Laporan Barang</h4>
                    <p>Belum ada barang yang dilaporkan. Jadilah yang pertama membuat laporan.</p>
                </div>
            @endforelse
        </section>

        <footer>
            FindKampus &copy; {{ date('Y') }} — Lost & Found Kampus
        </footer>

    </main>
</div>
</body>
</html>