
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Klaim - FindKampus</title>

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
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            background: #031716;
            position: fixed;
            left: 0;
            top: 0;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            color: white;
            font-size: 23px;
            font-weight: 750;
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

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .heading small {
            color: #0A7075;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .heading h1 {
            font-size: 30px;
            margin: 8px 0;
        }

        .heading p {
            color: #718787;
            font-size: 13px;
        }

        .total-card {
            background: #032F30;
            color: white;
            padding: 19px 25px;
            border-radius: 13px;
            min-width: 145px;
        }

        .total-card span {
            display: block;
            color: #A9CACA;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .total-card strong {
            font-size: 27px;
        }

        .success-message {
            background: #E3F4ED;
            color: #176B4A;
            border: 1px solid #B9E4D0;
            padding: 14px 17px;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .section-title {
            font-size: 17px;
            margin-bottom: 17px;
        }

        .claim-list {
            display: grid;
            gap: 17px;
        }

        .claim-card {
            background: white;
            border: 1px solid #E1EBEB;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 5px 20px rgba(3, 47, 48, .035);
            transition: .2s;
        }

        .claim-card:hover {
            border-color: #A9D2D2;
            transform: translateY(-2px);
        }

        .claim-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 20px;
        }

        .claim-top h3 {
            font-size: 19px;
            margin-bottom: 6px;
        }

        .claim-top p {
            font-size: 12px;
            color: #789090;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status.menunggu {
            background: #FFF4D9;
            color: #986A0B;
        }

        .status.diterima {
            background: #E2F5EA;
            color: #197346;
        }

        .status.ditolak {
            background: #FCE9E8;
            color: #B53C35;
        }

        .claim-info {
            background: #F7FAFA;
            border-radius: 10px;
            padding: 17px;
            margin-bottom: 19px;
        }

        .info-label {
            color: #789090;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 7px;
        }

        .info-value {
            color: #274D60;
            font-size: 13px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .claim-info .info-group + .info-group {
            margin-top: 16px;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            padding: 11px 20px;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .accept-btn {
            background: #0A7075;
        }

        .accept-btn:hover {
            background: #032F30;
        }

        .reject-btn {
            background: #FCE9E8;
            color: #B53C35;
        }

        .reject-btn:hover {
            background: #F6D5D3;
        }

        .empty-state {
            background: white;
            border: 1px dashed #B9CECE;
            border-radius: 14px;
            text-align: center;
            padding: 55px 20px;
        }

        .empty-state h3 {
            font-size: 17px;
            margin-bottom: 9px;
        }

        .empty-state p {
            color: #789090;
            font-size: 13px;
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
        }

        @media (max-width: 500px) {
            .heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .claim-top {
                flex-direction: column;
            }

            .actions {
                flex-direction: column;
            }

            .action-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="brand">Find<span>Kampus</span></div>

        <div class="menu-label">MENU ADMIN</div>

        <a href="{{ route('admin.dashboard') }}" class="menu-link">Dashboard</a>
        <a href="{{ route('admin.claims') }}" class="menu-link active">Kelola Klaim</a>
        <a href="{{ route('items.index') }}" class="menu-link">Daftar Barang</a>

        <div class="sidebar-bottom">
            <div class="account-name">{{ auth()->user()->name }}</div>
            <div class="account-role">Administrator</div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">Keluar dari akun</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="heading">
            <div>
                <small>Manajemen verifikasi</small>
                <h1>Kelola Klaim</h1>
                <p>Periksa dan verifikasi pengajuan kepemilikan barang.</p>
            </div>

            <div class="total-card">
                <span>Total pengajuan</span>
                <strong>{{ $claims->count() }}</strong>
            </div>
        </header>

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <h2 class="section-title">Daftar Pengajuan</h2>

        <div class="claim-list">
            @forelse ($claims as $claim)
                <article class="claim-card">
                    <div class="claim-top">
                        <div>
                            <h3>{{ $claim->item->name }}</h3>
                            <p>Pengajuan oleh {{ $claim->user->name }}</p>
                        </div>

                        <span class="status {{ $claim->status }}">
                            {{ ucfirst($claim->status) }}
                        </span>
                    </div>

                    <div class="claim-info">
                        <div class="info-group">
                            <div class="info-label">ALASAN KLAIM</div>
                            <p class="info-value">{{ $claim->description }}</p>
                        </div>
                    </div>

                    @if ($claim->status === 'menunggu')
                        <div class="actions">
                            <form action="{{ route('admin.claims.update', $claim) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button
                                    type="submit"
                                    name="status"
                                    value="diterima"
                                    class="action-btn accept-btn"
                                >
                                    Terima Klaim
                                </button>
                            </form>

                            <form action="{{ route('admin.claims.update', $claim) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button
                                    type="submit"
                                    name="status"
                                    value="ditolak"
                                    class="action-btn reject-btn"
                                >
                                    Tolak Klaim
                                </button>
                            </form>
                        </div>
                    @endif
                </article>
            @empty
                <div class="empty-state">
                    <h3>Belum Ada Pengajuan Klaim</h3>
                    <p>Pengajuan klaim dari pengguna akan muncul di halaman ini.</p>
                </div>
            @endforelse
        </div>
    </main>

</body>
</html>