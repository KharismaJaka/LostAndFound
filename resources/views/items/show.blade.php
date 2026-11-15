
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $item->name }} | FindKampus</title>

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
        }

        .navbar {
            background: #031716;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            color: white;
            font-size: 22px;
            font-weight: 700;
        }

        .brand span {
            color: #0C969C;
        }

        .nav-back {
            color: #D0E2DF;
            font-size: 13px;
        }

        .nav-back:hover {
            color: #6BA3BE;
        }

        .container {
            max-width: 850px;
            margin: 45px auto;
            padding: 0 22px;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading small {
            color: #0A7075;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .heading h1 {
            color: #031716;
            font-size: 30px;
            margin: 10px 0;
        }

        .detail-card {
            background: white;
            border: 1px solid #E1EBEA;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 8px 25px rgba(3, 47, 48, .04);
            margin-bottom: 25px;
        }

        .item-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .badge {
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-found {
            background: #E5F5EF;
            color: #176B4D;
        }

        .badge-lost {
            background: #E7F1F7;
            color: #274D60;
        }

        .badge-status {
            background: #FFF4D9;
            color: #986A0B;
        }

        .badge-done {
            background: #E2F5EA;
            color: #197346;
        }

        .info-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .info-group label {
            display: block;
            color: #829391;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .5px;
            margin-bottom: 7px;
        }

        .info-group p {
            color: #274D60;
            font-size: 14px;
            line-height: 1.7;
        }

        .description-section {
            padding-top: 20px;
            border-top: 1px solid #EDF1F0;
        }

        .description-section label {
            display: block;
            color: #829391;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .5px;
            margin-bottom: 7px;
        }

        .description-section p {
            color: #274D60;
            font-size: 14px;
            line-height: 1.8;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #EDF1F0;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            color: inherit;
        }

        .btn-primary {
            background: #0A7075;
            color: white;
        }

        .btn-primary:hover {
            background: #0C969C;
        }

        .btn-secondary {
            background: white;
            border: 1px solid #DCE7E5;
            color: #668080;
        }

        .btn-secondary:hover {
            background: #F3F7F7;
        }

        .claims-section {
            margin-top: 30px;
        }

        .claims-section h2 {
            font-size: 20px;
            margin-bottom: 15px;
        }

        .claim-card {
            background: white;
            border: 1px solid #E1EBEA;
            border-radius: 13px;
            padding: 20px;
            margin-bottom: 12px;
        }

        .claim-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .claim-header strong {
            font-size: 14px;
        }

        .claim-status {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
        }

        .claim-status.menunggu {
            background: #FFF4D9;
            color: #986A0B;
        }

        .claim-status.diterima {
            background: #E2F5EA;
            color: #197346;
        }

        .claim-status.ditolak {
            background: #FCE9E8;
            color: #B53C35;
        }

        .claim-card p {
            color: #718281;
            font-size: 13px;
            line-height: 1.6;
        }

        .empty-claims {
            color: #829391;
            font-size: 13px;
            padding: 20px 0;
        }

        footer {
            text-align: center;
            color: #9AA9A7;
            font-size: 12px;
            padding: 20px;
        }

        @media (max-width: 600px) {
            .info-row {
                grid-template-columns: 1fr;
            }

            .item-top {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="brand">Find<span>Kampus</span></div>
        <a href="{{ route('items.index') }}" class="nav-back">Kembali ke daftar barang</a>
    </nav>

    <main class="container">

        <div class="heading">
            <small>DETAIL BARANG</small>
            <h1>{{ $item->name }}</h1>
        </div>

        <div class="detail-card">
            <div class="item-top">
                <div style="display: flex; gap: 10px;">
                    @if ($item->type === 'ditemukan')
                        <span class="badge badge-found">Ditemukan</span>
                    @else
                        <span class="badge badge-lost">Hilang</span>
                    @endif

                    @if ($item->status === 'aktif')
                        <span class="badge badge-status">Aktif</span>
                    @else
                        <span class="badge badge-done">Selesai</span>
                    @endif
                </div>
            </div>

            <div class="info-row">
                <div class="info-group">
                    <label>KATEGORI</label>
                    <p>{{ $item->category->name }}</p>
                </div>

                <div class="info-group">
                    <label>LOKASI</label>
                    <p>{{ $item->location }}</p>
                </div>
            </div>

            <div class="info-row">
                <div class="info-group">
                    <label>DILAPORKAN OLEH</label>
                    <p>{{ $item->user->name }}</p>
                </div>

                <div class="info-group">
                    <label>TANGGAL LAPORAN</label>
                    <p>{{ $item->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>

            <div class="description-section">
                <label>DESKRIPSI</label>
                <p>{{ $item->description }}</p>
            </div>

            @if ($item->type === 'ditemukan' && $item->status === 'aktif' && $item->user_id !== auth()->id())
                <div class="actions">
                    <a href="{{ route('claims.create', $item) }}" class="btn btn-primary">Ajukan Klaim</a>
                    <a href="{{ route('items.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            @else
                <div class="actions">
                    <a href="{{ route('items.index') }}" class="btn btn-secondary">Kembali ke daftar</a>
                </div>
            @endif
        </div>

        @if (auth()->user()->role === 'admin' || $item->user_id === auth()->id())
            <div class="claims-section">
                <h2>Klaim yang Diajukan ({{ $item->claims->count() }})</h2>

                @forelse ($item->claims as $claim)
                    <div class="claim-card">
                        <div class="claim-header">
                            <strong>{{ $claim->user->name }}</strong>
                            <span class="claim-status {{ $claim->status }}">{{ ucfirst($claim->status) }}</span>
                        </div>
                        <p>{{ $claim->description }}</p>
                    </div>
                @empty
                    <p class="empty-claims">Belum ada klaim yang diajukan untuk barang ini.</p>
                @endforelse
            </div>
        @endif

    </main>

    <footer>
        FindKampus &copy; {{ date('Y') }} — Lost & Found Kampus
    </footer>

</body>
</html>
