
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan | FindKampus</title>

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
            display: block;
            color: #6BA3BE;
            font-size: 11px;
            font-weight: 400;
            margin-top: 4px;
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

        .heading p {
            color: #829391;
            font-size: 14px;
            line-height: 1.7;
        }

        .form-card {
            background: white;
            border: 1px solid #E1EBEA;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 8px 25px rgba(3, 47, 48, .04);
        }

        .form-group {
            margin-bottom: 23px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
            color: #274D60;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #DCE7E5;
            border-radius: 9px;
            background: #FFFFFF;
            color: #183B3B;
            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #0C969C;
            box-shadow: 0 0 0 3px rgba(12, 150, 156, .1);
        }

        input::placeholder, textarea::placeholder {
            color: #AAB8B6;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
            line-height: 1.6;
        }

        .form-hint {
            color: #98A7A5;
            font-size: 11px;
            margin-top: 7px;
        }

        .error-box {
            background: #FFF0F0;
            border: 1px solid #F2CCCC;
            color: #B42318;
            padding: 13px 17px;
            border-radius: 9px;
            margin-bottom: 22px;
            font-size: 13px;
            line-height: 1.7;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            padding-top: 23px;
            border-top: 1px solid #EDF1F0;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .btn-back {
            background: white;
            border: 1px solid #DCE7E5;
            color: #668080;
        }

        .btn-back:hover {
            background: #F3F7F7;
        }

        .btn-submit {
            background: #0A7075;
            border: 1px solid #0A7075;
            color: white;
        }

        .btn-submit:hover {
            background: #0C969C;
            border-color: #0C969C;
        }

        footer {
            text-align: center;
            color: #9AA9A7;
            font-size: 12px;
            padding: 20px;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 18px 22px;
            }

            .container {
                margin: 30px auto;
            }

            .heading h1 {
                font-size: 25px;
            }

            .form-card {
                padding: 23px 19px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="brand">
            FindKampus
            <span>Lost & Found Kampus</span>
        </div>

        <a href="{{ route('items.index') }}" class="nav-back">Kembali ke daftar barang</a>
    </nav>

    <main class="container">

        <div class="heading">
            <small>FORMULIR LAPORAN</small>
            <h1>Buat Laporan Barang</h1>
            <p>
                Lengkapi informasi barang dengan benar agar
                memudahkan proses pencarian dan identifikasi.
            </p>
        </div>

        <div class="form-card">

            @if ($errors->any())
                <div class="error-box">
                    <strong>Periksa kembali data yang dimasukkan:</strong>
                    <ul style="padding-left: 20px; margin-top: 6px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('items.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="type">Jenis Laporan</label>
                    <select id="type" name="type" required>
                        <option value="">Pilih jenis laporan</option>
                        <option value="hilang" {{ old('type') === 'hilang' ? 'selected' : '' }}>
                            Barang Hilang — Saya kehilangan barang
                        </option>
                        <option value="ditemukan" {{ old('type') === 'ditemukan' ? 'selected' : '' }}>
                            Barang Ditemukan — Saya menemukan barang
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="name">Nama Barang</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Dompet hitam, botol minum, atau laptop"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="category_id">Kategori Barang</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Pilih kategori barang</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="location">Lokasi</label>
                    <input
                        type="text"
                        id="location"
                        name="location"
                        value="{{ old('location') }}"
                        placeholder="Contoh: Gedung FMIPA, ruang kelas, atau perpustakaan"
                        required
                    >
                    <p class="form-hint">
                        Masukkan lokasi barang hilang atau ditemukan.
                    </p>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi Barang</label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Jelaskan ciri-ciri barang, warna, merek, kondisi, atau informasi lainnya..."
                        required
                    >{{ old('description') }}</textarea>
                </div>

                <div class="form-actions">
                    <a href="{{ route('items.index') }}" class="btn btn-back">Batal</a>

                    <button type="submit" class="btn btn-submit">
                        Simpan Laporan
                    </button>
                </div>
            </form>

        </div>

    </main>

    <footer>
        FindKampus &copy; {{ date('Y') }} — Lost & Found Kampus
    </footer>

</body>
</html>