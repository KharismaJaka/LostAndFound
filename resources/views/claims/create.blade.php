
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Klaim - FindKampus</title>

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

        .navbar {
            background: #031716;
            padding: 20px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            color: white;
            font-size: 23px;
            font-weight: 750;
            letter-spacing: -0.5px;
        }

        .brand span {
            color: #0C969C;
        }

        .back-link {
            color: #D8E8E8;
            text-decoration: none;
            font-size: 14px;
            transition: .2s;
        }

        .back-link:hover {
            color: #0C969C;
        }

        .container {
            max-width: 1000px;
            margin: 55px auto;
            padding: 0 24px;
        }

        .page-heading {
            margin-bottom: 28px;
        }

        .page-heading small {
            color: #0A7075;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-size: 11px;
        }

        .page-heading h1 {
            font-size: 32px;
            margin: 9px 0;
            color: #031716;
        }

        .page-heading p {
            color: #647777;
            font-size: 14px;
            line-height: 1.7;
        }

        .content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            align-items: start;
        }

        .card {
            background: white;
            border: 1px solid #E1EBEB;
            border-radius: 17px;
            padding: 27px;
            box-shadow: 0 8px 30px rgba(3, 47, 48, .05);
        }

        .card h2 {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .item-label {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 7px;
            background: #E4F4F3;
            color: #0A7075;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .item-name {
            font-size: 24px;
            line-height: 1.4;
            margin-bottom: 22px;
            color: #031716;
        }

        .info-group {
            padding: 15px 0;
            border-top: 1px solid #EAF0F0;
        }

        .info-group label {
            display: block;
            color: #6B8585;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .info-group p {
            color: #274D60;
            font-size: 14px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .form-description {
            color: #6B8585;
            font-size: 13px;
            line-height: 1.7;
            margin-top: -10px;
            margin-bottom: 23px;
        }

        textarea {
            width: 100%;
            min-height: 175px;
            padding: 15px;
            border: 1px solid #D8E5E5;
            border-radius: 10px;
            outline: none;
            resize: vertical;
            font-size: 14px;
            line-height: 1.7;
            color: #031716;
            background: #FBFDFD;
            transition: .2s;
        }

        textarea:focus {
            border-color: #0C969C;
            box-shadow: 0 0 0 3px rgba(12, 150, 156, .12);
        }

        textarea::placeholder {
            color: #9AABAB;
        }

        .error {
            color: #C0392B;
            font-size: 12px;
            margin-top: 7px;
        }

        .form-note {
            background: #EDF7F7;
            border-left: 3px solid #0C969C;
            padding: 13px 15px;
            border-radius: 7px;
            margin: 18px 0 23px;
            color: #426666;
            font-size: 12px;
            line-height: 1.7;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 9px;
            background: #0A7075;
            color: white;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .submit-btn:hover {
            background: #032F30;
            transform: translateY(-1px);
        }

        .cancel-link {
            display: block;
            text-align: center;
            margin-top: 17px;
            color: #6B8585;
            font-size: 13px;
            text-decoration: none;
        }

        .cancel-link:hover {
            color: #0A7075;
        }

        @media (max-width: 700px) {
            .content {
                grid-template-columns: 1fr;
            }

            .container {
                margin: 35px auto;
            }

            .page-heading h1 {
                font-size: 26px;
            }

            .navbar {
                padding: 18px 6%;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="brand">Find<span>Kampus</span></div>
        <a href="{{ route('items.index') }}" class="back-link">Kembali ke daftar barang</a>
    </nav>

    <main class="container">
        <div class="page-heading">
            <small>Pengajuan klaim</small>
            <h1>Ajukan Klaim Barang</h1>
            <p>Berikan informasi yang dapat membantu pemilik memastikan bahwa barang tersebut benar milik Anda.</p>
        </div>

        <div class="content">
            <section class="card">
                <span class="item-label">INFORMASI BARANG</span>
                <h2 class="item-name">{{ $item->name }}</h2>

                <div class="info-group">
                    <label>KATEGORI</label>
                    <p>{{ $item->category->name }}</p>
                </div>

                <div class="info-group">
                    <label>LOKASI DITEMUKAN</label>
                    <p>{{ $item->location }}</p>
                </div>

                <div class="info-group">
                    <label>DESKRIPSI BARANG</label>
                    <p>{{ $item->description }}</p>
                </div>
            </section>

            <section class="card">
                <h2>Ceritakan Kepemilikan Anda</h2>
                <p class="form-description">
                    Jelaskan ciri-ciri khusus barang atau informasi lain yang bisa membuktikan bahwa barang tersebut milik Anda.
                </p>

                <form action="{{ route('claims.store', $item) }}" method="POST">
                    @csrf

                    <textarea
                        name="description"
                        rows="5"
                        required
                        placeholder="Contoh: Barang tersebut memiliki stiker tertentu di bagian belakang. Saya juga bisa menjelaskan ciri khusus lainnya..."
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <div class="error">{{ $message }}</div>
                    @enderror

                    <div class="form-note">
                        Pastikan informasi yang diberikan sesuai dengan kondisi barang sebenarnya agar proses verifikasi berjalan lebih mudah.
                    </div>

                    <button type="submit" class="submit-btn">
                        Kirim Pengajuan Klaim
                    </button>
                </form>

                <a href="{{ route('items.index') }}" class="cancel-link">Batalkan dan kembali</a>
            </section>
        </div>
    </main>

</body>
</html>