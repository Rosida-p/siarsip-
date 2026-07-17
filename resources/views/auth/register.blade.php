<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIARSIP Bidtik Polda Lampung - Register</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #1a315b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .container {
            display: flex;
            width: 100%;
            max-width: 1200px;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
        }

        /* Bagian Kiri (Logo & Info) */
        .left-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            color: #ffffff;
        }

        .logo-img {
            width: 150px;
            height: auto;
            margin-bottom: 25px;
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.3));
        }

        .brand-title {
            font-size: 24px;
            font-weight: 500;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .brand-subtitle {
            font-size: 32px;
            font-weight: 400;
            margin-bottom: 25px;
        }

        .brand-desc {
            font-size: 16px;
            color: #94a3b8;
            max-width: 360px;
            line-height: 1.5;
            font-weight: 300;
        }

        /* Bagian Kanan (Formulir Pendaftaran) */
        .right-panel {
            flex: 1;
            max-width: 520px;
            background-color: #ffffff;
            border-radius: 30px;
            padding: 45px 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }

        .form-title {
            font-size: 26px;
            color: #1e293b;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .form-subtitle {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 35px;
            font-weight: 400;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group label span {
            color: #3b82f6;
            margin-left: 2px;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px;
            font-size: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            color: #334155;
            transition: border-color 0.2s;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-control:focus {
            border-color: #2563eb;
        }

        .btn-submit {
            width: 100%;
            background-color: #213d80;
            color: #ffffff;
            border: none;
            padding: 16px;
            font-size: 15px;
            font-weight: 500;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 10px;
            margin-bottom: 25px;
            transition: background-color 0.2s;
        }

        .btn-submit:hover {
            background-color: #1a3168;
        }

        .form-footer {
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }

        .form-footer a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        /* Responsive untuk layar HP / Tablet */
        @media (max-width: 900px) {
            .container {
                flex-direction: column;
                gap: 40px;
                padding: 20px 0;
            }
            .right-panel {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        
        <!-- Kolom Kiri: Logo dan Text -->
        <div class="left-panel">
            <!-- Menampilkan foto logo asli menggunakan fungsi asset() Laravel -->
            <img src="{{ asset('img/logo.png') }}" alt="Logo TIK POLRI" class="logo-img">
            
            <h2 class="brand-title">SIARSIP</h2>
            <h1 class="brand-subtitle">Bidtik Polda Lampung</h1>
            <p class="brand-desc">Belum punya akun? Daftar dulu menggunakan NRP dan email dinas kamu.</p>
        </div>

        <!-- Kolom Kanan: Card Form -->
        <div class="right-panel">
            <h2 class="form-title">Daftar Akun Baru</h2>
            <p class="form-subtitle">Untuk personel Bidtik yang pertama kali memakai sistem</p>

            <form action="#" method="POST">
                @csrf {{-- Proteksi CSRF bawaan Laravel --}}
                
                <div class="form-group">
                    <label>Nama Lengkap<span>*</span></label>
                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama sesuai identitas dinas" value="{{ old('nama_lengkap') }}" required>
                </div>

                <div class="form-group">
                    <label>NRP<span>*</span></label>
                    <input type="text" name="nrp" class="form-control" placeholder="Nomor Registrasi Polisi" value="{{ old('nrp') }}" required>
                </div>

                <div class="form-group">
                    <label>Pangkat / Jabatan</label>
                    <input type="text" name="pangkat_jabatan" class="form-control" placeholder="Brigadir, Ipda, Kompol, dll" value="{{ old('pangkat_jabatan') }}">
                </div>

                <div class="form-group">
                    <label>Email Dinas<span>*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="email@bidtik.go.id" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label>Password<span>*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password<span>*</span></label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="btn-submit">Daftar Sekarang</button>
            </form>

            <div class="form-footer">
                Sudah punya akun? <a href="#">Masuk di sini</a>
            </div>
        </div>

    </div>

</body>
</html>