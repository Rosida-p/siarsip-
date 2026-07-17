<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIARSIP - Upload Surat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #f8fafc;
            display: flex;
            min-height: 100vh;
        }

        /* ==================== SIDEBAR STYLES (SELARAS) ==================== */
        .sidebar {
            width: 260px;
            background-color: #0c1833;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            overflow-y: auto; 
        }

        .sidebar::-webkit-scrollbar { width: 0px; }
        .sidebar-top { padding: 24px 16px; }
        
        .sidebar-brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 35px;
            padding: 0 4px;
        }

        .brand-left { display: flex; align-items: center; gap: 12px; }
        
        .sidebar-logo-wrapper {
            width: 42px;
            height: 42px;
            border: 2px solid #eab308;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
        }

        .sidebar-logo { width: 100%; height: auto; }
        .brand-text h1 { font-size: 15px; font-weight: 700; color: #f59e0b; letter-spacing: 0.5px; }
        .brand-text p { font-size: 11px; color: #94a3b8; line-height: 1.3; }
        .icon-grid-header { color: #64748b; font-size: 18px; cursor: pointer; }

        .sidebar-menu { list-style: none; display: flex; flex-direction: column; gap: 8px; }
        .menu-item a { display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; color: #94a3b8; text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.2s; }
        .menu-link-content { display: flex; align-items: center; gap: 14px; }

        /* MENU UPLOAD SURAT AKTIF */
        .menu-item.active a {
            background-color: #1e2d53;
            color: #ffffff;
            border-left: 4px solid #f59e0b;
            border-top-left-radius: 4px;
            border-bottom-left-radius: 4px;
            border-top-right-radius: 12px;
            border-bottom-right-radius: 12px;
        }

        .menu-item a:hover:not(.active) { background-color: rgba(255, 255, 255, 0.03); color: #ffffff; border-radius: 8px; }
        .badge-count { background-color: #e11d48; color: white; font-size: 11px; font-weight: 700; padding: 1px 6px; border-radius: 50%; }
        
        .sidebar-footer { padding: 20px 16px; margin-top: auto; }
        .sidebar-profile { border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 20px; display: flex; align-items: center; gap: 12px; }
        .profile-avatar { width: 40px; height: 40px; border: 2px solid #f59e0b; color: #f59e0b; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; }
        .profile-info h3 { font-size: 14px; font-weight: 600; color: #ffffff; }
        .profile-info p { font-size: 12px; color: #f59e0b; }

        /* ==================== MAIN CONTENT ==================== */
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 30px 40px;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 20px;
        }

        .header-title h2 {
            font-size: 24px;
            color: #0f172a;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-kembali {
            background-color: #ffffff;
            color: #334155;
            border: 1px solid #e2e8f0;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-container {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }

        .form-container h3 {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 20px;
        }

        .step-title {
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            margin-bottom: 12px;
            margin-top: 20px;
        }
        .step-title span { color: #dc2626; }

        /* 1. Grid Jenis Surat */
        .jenis-surat-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
        }

        .card-jenis {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            background-color: #ffffff;
        }

        .card-jenis.active {
            border: 2px solid #2563eb;
            background-color: #eff6ff;
        }

        .card-jenis i { font-size: 20px; color: #2563eb; margin-bottom: 8px; display: block;}
        .card-jenis.keluar i { color: #d97706; }
        
        .card-jenis h4 { font-size: 13px; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
        .card-jenis p { font-size: 11px; color: #64748b; }

        /* 2. Grid Kategori Surat */
        .kategori-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
            margin-bottom: 24px;
        }

        .card-kategori {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            cursor: pointer;
            font-size: 11px;
            font-weight: 600;
            color: #334155;
            background-color: #ffffff;
            transition: all 0.2s;
        }

        .card-kategori.active {
            border: 1px solid #2563eb;
            background-color: #eff6ff;
        }

        .card-kategori i { display: block; margin-bottom: 6px; font-size: 14px; color: #64748b;}

        /* Form Inputs Layout */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        .form-group label {
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
        }
        .form-group label span { color: #dc2626; }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            font-size: 13px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            outline: none;
            color: #334155;
            background-color: #ffffff;
        }

        .form-control:disabled {
            background-color: #eff6ff;
            color: #2563eb;
            font-weight: 600;
        }

        .form-control.disabled-grey {
            background-color: #f8fafc;
            color: #64748b;
        }

        .form-subtext {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 4px;
        }

        /* File Upload Box (Drag & Drop) */
        .upload-drag-box {
            border: 2px dashed #cbd5e1;
            border-radius: 8px;
            padding: 40px 20px;
            text-align: center;
            cursor: pointer;
            background-color: #ffffff;
            margin-top: 20px;
            margin-bottom: 30px;
            transition: all 0.2s;
        }

        .upload-drag-box:hover {
            border-color: #2563eb;
            background-color: #f8fafc;
        }

        .upload-drag-box i {
            font-size: 24px;
            color: #94a3b8;
            margin-bottom: 12px;
        }

        .upload-drag-box h5 {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 4px;
        }

        .upload-drag-box p {
            font-size: 11px;
            color: #94a3b8;
        }

        /* Action Buttons Bawah */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            border-top: 1px solid #f1f5f9;
            padding-top: 20px;
        }

        .btn-batal {
            background-color: #ffffff;
            color: #334155;
            border: 1px solid #e2e8f0;
            padding: 10px 24px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-simpan {
            background-color: #0c1833;
            color: #ffffff;
            border: none;
            padding: 10px 24px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>
<body>

    <!-- SIDEBAR KIRI -->
    <aside class="sidebar">
        <div class="sidebar-top">
            <div class="sidebar-brand">
                <div class="brand-left">
                    <div class="sidebar-logo-wrapper">
                        <img src="{{ asset('img/logo.png') }}" alt="Logo" class="sidebar-logo">
                    </div>
                    <div class="brand-text">
                        <h1>SIARSIP</h1>
                        <p>Bidtik Polda<br>Lampung</p>
                    </div>
                </div>
                <div class="icon-grid-header">
                    <i class="fa-solid fa-table-cells"></i>
                </div>
            </div>

            <ul class="sidebar-menu">
                <li class="menu-item">
                    <a href="/dashboard">
                        <div class="menu-link-content">
                            <i class="fa-solid fa-chart-simple"></i> Dashboard
                        </div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="/arsip">
                        <div class="menu-link-content">
                            <i class="fa-regular fa-folder-open"></i> Arsip Surat
                        </div>
                        <span class="badge-count">5</span>
                    </a>
                </li>
                <li class="menu-item active">
                    <a href="/upload">
                        <div class="menu-link-content">
                            <i class="fa-solid fa-cloud-arrow-up"></i> Upload Surat
                        </div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#">
                        <div class="menu-link-content">
                            <i class="fa-solid fa-chart-line"></i> Laporan
                        </div>
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <div class="sidebar-profile">
                <div class="profile-avatar">AD</div>
                <div class="profile-info">
                    <h3>Bripka Andika</h3>
                    <p>Admin</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- KONTEN UTAMA KANAN -->
    <main class="main-content">
        
        <div class="content-header">
            <div class="header-title">
                <h2>📥 Upload Surat</h2>
            </div>
            <a href="/arsip" class="btn-kembali">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- Form Box Utama -->
        <form class="form-container">
            <h3>Form Upload Surat</h3>

            <!-- LANGKAH 1 -->
            <div class="step-title">1 — Pilih Jenis Surat <span>*</span></div>
            <div class="jenis-surat-grid">
                <div class="card-jenis active">
                    <i class="fa-solid fa-envelope-open-text"></i>
                    <h4>Surat Masuk</h4>
                    <p>Surat yang diterima dari luar</p>
                </div>
                <div class="card-jenis keluar">
                    <i class="fa-solid fa-paper-plane"></i>
                    <h4>Surat Keluar</h4>
                    <p>Surat yang dikirim ke luar</p>
                </div>
            </div>

            <!-- LANGKAH 2 -->
            <div class="step-title">2 — Data Surat</div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Nomor Agenda</label>
                    <input type="text" class="form-control" value="SM/021/VI/2025" disabled>
                    <div class="form-subtext">Generate otomatis oleh sistem</div>
                </div>
                <div class="form-group">
                    <label>Diupload Oleh</label>
                    <input type="text" class="form-control disabled-grey" value="Ipda Rafi Firmansyah" disabled>
                    <div class="form-subtext">Dari akun yang sedang login</div>
                </div>
            </div>

            <!-- KATEGORI SURAT -->
            <div class="form-group" style="margin-bottom: 16px;">
                <label>Kategori Surat <span>*</span></label>
                <div class="kategori-grid">
                    <div class="card-kategori active"><i class="fa-regular fa-file-lines"></i> Sprin</div>
                    <div class="card-kategori"><i class="fa-regular fa-file"></i> Surat Biasa</div>
                    <div class="card-kategori"><i class="fa-solid fa-bolt"></i> Telegram</div>
                    <div class="card-kategori"><i class="fa-regular fa-envelope"></i> Nota Dinas</div>
                    <div class="card-kategori"><i class="fa-regular fa-file-badge"></i> Surat Cuti/Izin</div>
                    <div class="card-kategori"><i class="fa-regular fa-folder"></i> SKEP</div>
                    <div class="card-kategori"><i class="fa-regular fa-handshake"></i> Berita Acara</div>
                    <div class="card-kategori"><i class="fa-solid fa-shield-halved"></i> BPJS</div>
                    <div class="card-kategori"><i class="fa-regular fa-circle-check"></i> Rekomendasi</div>
                    <div class="card-kategori"><i class="fa-solid fa-chart-column"></i> TR Mabes</div>
                </div>
            </div>

            <!-- INPUT TANGGAL & PENGIRIM -->
            <div class="form-row">
                <div class="form-group">
                    <label>Tanggal Terima / Kirim <span>*</span></label>
                    <input type="date" class="form-control" value="2025-06-23">
                </div>
                <div class="form-group">
                    <label>Tanggal Surat <span>*</span></label>
                    <input type="date" class="form-control">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Pengirim / Tujuan <span>*</span></label>
                    <input type="text" class="form-control" placeholder="Nama pengirim atau tujuan surat">
                </div>
                <div class="form-group">
                    <label>Instansi</label>
                    <input type="text" class="form-control" placeholder="Nama instansi (opsional)">
                </div>
            </div>

            <div class="form-group full-width" style="margin-bottom: 16px;">
                <label>Perihal <span>*</span></label>
                <input type="text" class="form-control" placeholder="Tuliskan perihal atau pokok surat">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>No Surat Pengirim</label>
                    <input type="text" class="form-control" placeholder="Opsional">
                </div>
                <div class="form-group">
                    <label>Sifat</label>
                    <select class="form-control">
                        <option>Biasa</option>
                        <option>Rahasia</option>
                        <option>Penting</option>
                    </select>
                </div>
            </div>

            <!-- AREA DRAG DROP FILE -->
            <div class="upload-drag-box">
                <i class="fa-solid fa-paperclip"></i>
                <h5>Klik untuk pilih file atau drag & drop</h5>
                <p>PDF, JPG, PNG · Maksimal 10 MB per file</p>
                <input type="file" style="display: none;" id="fileInput">
            </div>

            <!-- TOMBOL AKSI -->
            <div class="form-actions">
                <button type="button" class="btn-batal">Batal</button>
                <button type="submit" class="btn-simpan">
                    <i class="fa-solid fa-box-archive"></i> Simpan ke Arsip
                </button>
            </div>
        </form>

    </main>

</body>
</html>