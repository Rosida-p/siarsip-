<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIARSIP Bidtik Polda Lampung - Masuk ke Sistem</title>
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

        /* Latar belakang paling luar (gelap) */
        body {
            background-color: #0b1425; 
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Container utama: Jendela browser buatan yang mengambang */
        .window-mockup {
            width: 100%;
            max-width: 1140px;
            background-color: #1a315b; /* Warna biru navy di dalam jendela */
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
        }

       
        

        /* Isi konten di dalam jendela */
        .window-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 60px 50px;
            gap: 40px;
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
            width: 140px;
            height: auto;
            margin-bottom: 25px;
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.4));
        }

        .brand-title {
            font-size: 22px;
            font-weight: 500;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .brand-subtitle {
            font-size: 30px;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .brand-desc {
            font-size: 14px;
            color: #94a3b8;
            max-width: 340px;
            line-height: 1.6;
            font-weight: 300;
        }

        /* Bagian Kanan (Card Login Putih) */
        .right-panel {
            flex: 1;
            max-width: 460px;
            background-color: #ffffff;
            border-radius: 24px;
            padding: 40px 35px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
        }

        .form-title {
            font-size: 24px;
            color: #0f172a;
            font-weight: 700;
            margin-bottom: 35px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .form-group label span {
            color: #ef4444;
            margin-left: 3px;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px;
            font-size: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            color: #334155;
            transition: all 0.2s;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-control:focus {
            border-color: #213d80;
            box-shadow: 0 0 0 3px rgba(33, 61, 128, 0.1);
        }

        .btn-submit {
            width: 100%;
            background-color: #213d80;
            color: #ffffff;
            border: none;
            padding: 15px;
            font-size: 15px;
            font-weight: 500;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
            margin-bottom: 25px;
            transition: background-color 0.2s;
        }

        .btn-submit:hover {
            background-color: #182e63;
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

        /* Responsif untuk tablet dan HP */
        @media (max-width: 850px) {
            .window-content {
                flex-direction: column;
                padding: 40px 20px;
                gap: 40px;
            }
            .right-panel {
                width: 100%;
                max-width: 100%;
            }
            .window-header {
                display: none; /* Sembunyikan topbar browser buatan di HP agar ringkas */
            }
        }
    </style>
</head>
<body>

    <!-- Container Utama yang Mengambang -->
    <div class="window-mockup">
        
        <!-- Bagian Atas Jendela Browser -->
        <div class="window-header">
            <div class="window-dots">
                <span class="dot red"></span>
                <span class="dot yellow"></span>
                <span class="dot green"></span>
            </div>
            
        </div>

        <!-- Isi Konten Utama -->
        <div class="window-content">
            
            <!-- Sisi Kiri: Logo & Deskripsi -->
            <div class="left-panel">
                <img src="{{ asset('img/logo.png') }}" alt="Logo TIK POLRI" class="logo-img">
                <h2 class="brand-title">SIARSIP</h2>
                <h1 class="brand-subtitle">Bidtik Polda Lampung</h1>
                <p class="brand-desc">Belum punya akun? Daftar dulu menggunakan NRP dan email dinas kamu.</p>
            </div>

            <!-- Sisi Kanan: Card Form Login -->
            <div class="right-panel">
                <h2 class="form-title">Masuk ke Sistem</h2>

                <form action="{{ route('login') }}" method="POST">
    @csrf
                    
                    <div class="form-group">
                        <label>EMAIL/NRP<span>*</span></label>
                        <input type="text" name="login_identity" class="form-control" placeholder="Email sesuai yang didaftarkan" value="{{ old('login_identity') }}" required autofocus>
                    </div>

                    <div class="form-group">
                        <label>PASSWORD<span>*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password Anda" required>
                    </div>

                    <button type="submit" class="btn-submit">Masuk Sekarang</button>
                </form>

                <div class="form-footer">
                    Belum punya akun? <a href="#">Daftar di sini</a>
                </div>
            </div>

        </div>
    </div>

</body>
</html>