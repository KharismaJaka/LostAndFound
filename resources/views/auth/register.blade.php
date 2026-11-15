
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | FindKampus</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #F3F7F7;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            color: #183B3B;
        }

        .container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 920px;
            max-width: 100%;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(3, 47, 48, .09);
        }

        .intro {
            background: #031716;
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            font-size: 25px;
            font-weight: 700;
        }

        .brand span {
            display: block;
            color: #6BA3BE;
            font-size: 12px;
            font-weight: 400;
            margin-top: 7px;
        }

        .intro-content h2 {
            font-size: 32px;
            line-height: 1.3;
            margin-bottom: 18px;
        }

        .intro-content p {
            color: #B3C9C6;
            font-size: 14px;
            line-height: 1.8;
        }

        .intro-footer {
            color: #829D9A;
            font-size: 12px;
        }

        .register-section {
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .register-section h1 {
            color: #031716;
            font-size: 27px;
            margin-bottom: 9px;
        }

        .subtitle {
            color: #829391;
            font-size: 13px;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #DCE7E5;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
            color: #183B3B;
            transition: .2s;
        }

        input:focus {
            border-color: #0C969C;
            box-shadow: 0 0 0 3px rgba(12, 150, 156, .1);
        }

        input::placeholder {
            color: #AAB8B6;
        }

        .submit-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 9px;
            background: #0A7075;
            color: white;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 7px;
            transition: .2s;
        }

        .submit-button:hover {
            background: #0C969C;
        }

        .error-box {
            background: #FFF0F0;
            border: 1px solid #F2CCCC;
            color: #B42318;
            border-radius: 9px;
            padding: 12px 15px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .error-box ul {
            padding-left: 18px;
            line-height: 1.7;
        }

        .login-link {
            text-align: center;
            margin-top: 23px;
            font-size: 13px;
            color: #829391;
        }

        .login-link a {
            color: #0A7075;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            color: #0C969C;
        }

        @media (max-width: 650px) {
            .container {
                grid-template-columns: 1fr;
            }

            .intro {
                padding: 30px;
                min-height: 220px;
            }

            .intro-content {
                margin-top: 35px;
            }

            .intro-content h2 {
                font-size: 25px;
            }

            .intro-footer {
                display: none;
            }

            .register-section {
                padding: 35px 28px;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <section class="intro">
            <div class="brand">
                FindKampus
                <span>Lost & Found Kampus</span>
            </div>

            <div class="intro-content">
                <h2>Bergabung dengan FindKampus.</h2>
                <p>
                    Buat akun untuk melaporkan barang hilang,
                    menginformasikan barang temuan, dan membantu
                    sesama mahasiswa.
                </p>
            </div>

            <div class="intro-footer">
                FindKampus &copy; {{ date('Y') }}
            </div>
        </section>

        <section class="register-section">
            <h1>Buat Akun Baru</h1>
            <p class="subtitle">
                Lengkapi informasi berikut untuk mendaftar.
            </p>

            @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Buat password"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        required
                    >
                </div>

                <button type="submit" class="submit-button">
                    Daftar Sekarang
                </button>
            </form>

            <div class="login-link">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </section>

    </div>
</body>
</html>