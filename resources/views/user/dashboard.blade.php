<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIARSIP - Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Menggunakan FontAwesome untuk ikon agar mirip dengan gambar -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #f8fafc; /* Latar belakang abu-abu sangat terang */
            display: flex;
            min-height: 100vh;
        }

        /* ==================== SIDEBAR STYLES ==================== */
        /* ==================== SIDEBAR STYLES (PERSIS GAMBAR) ==================== */
.sidebar {
    width: 260px;
    background-color: #0c1833; /* Warna biru navy gelap persis gambar */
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
    
    /* TRICK AGAR BISA DI-SCROLL ATAS BAWAH (GA KEKUNCI) */
    overflow-y: auto; 
}

/* Sembunyikan scrollbar agar sidebar tetap terlihat bersih */
.sidebar::-webkit-scrollbar {
    width: 0px;
}

.sidebar-top {
    padding: 24px 16px;
}

.sidebar-brand {
    display: flex;
    align-items: center;
    justify-content: space-between; /* Agar ikon grid terlempar ke kanan */
    margin-bottom: 35px;
    padding: 0 4px;
}

.brand-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.sidebar-logo-wrapper {
    width: 42px;
    height: 42px;
    border: 2px solid #eab308; /* Lingkaran kuning pembungkus logo */
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 4px;
}

.sidebar-logo {
    width: 100%;
    height: auto;
}

.brand-text h1 {
    font-size: 15px;
    font-weight: 700;
    color: #f59e0b; /* Kuning oranye SIARSIP */
    letter-spacing: 0.5px;
}

.brand-text p {
    font-size: 11px;
    color: #94a3b8;
    line-height: 1.3;
}

.icon-grid-header {
    color: #64748b;
    font-size: 18px;
    cursor: pointer;
}

.sidebar-menu {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.menu-item a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    color: #94a3b8;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s;
}

.menu-link-content {
    display: flex;
    align-items: center;
    gap: 14px;
}

.menu-item a img.menu-icon-img {
    width: 18px;
    height: 18px;
    object-fit: contain;
}

/* KUNCI UTAMA: Gaya Menu Aktif (Dashboard) Persis Gambar */
.menu-item.active a {
    background-color: #1e2d53; /* Background biru semi-transparan */
    color: #ffffff;
    border-left: 4px solid #f59e0b; /* Border kiri kuning menyala melengkung */
    border-top-left-radius: 4px;
    border-bottom-left-radius: 4px;
    border-top-right-radius: 12px;
    border-bottom-right-radius: 12px;
}

.menu-item a:hover:not(.active) {
    background-color: rgba(255, 255, 255, 0.03);
    color: #ffffff;
    border-radius: 8px;
}

.badge-count {
    background-color: #e11d48; /* Merah cerah bulatan angka */
    color: white;
    font-size: 11px;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 50%;
}

/* Profil Pengguna Bawah */
.sidebar-footer {
    padding: 20px 16px;
    margin-top: auto; /* Mendorong profil selalu di paling bawah jika menu sedikit */
}

.sidebar-profile {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    padding-top: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.profile-avatar {
    width: 40px;
    height: 40px;
    border: 2px solid #f59e0b; /* Lingkaran kuning pembungkus profil AD */
    color: #f59e0b;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 13px;
}

.profile-info h3 {
    font-size: 14px;
    font-weight: 600;
    color: #ffffff;
}

.profile-info p {
    font-size: 12px;
    color: #f59e0b;
}
        /* ==================== MAIN CONTENT STYLES ==================== */
        .main-content {
            margin-left: 260px; /* Memberi ruang untuk fixed sidebar */
            flex: 1;
            padding: 30px 40px;
        }

        /* Header atas content */
        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-title h2 {
            font-size: 24px;
            color: #0f172a;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header-title span {
            font-size: 14px;
            color: #64748b;
            font-weight: 400;
        }

        .btn-upload {
            background-color: #f59e0b;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 6px -1px rgba(245, 158, 11, 0.2);
        }

        /* Row Info Card (Statistik) */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .stat-icon.blue { background-color: #eff6ff; color: #3b82f6; }
        .stat-icon.yellow { background-color: #fefbeb; color: #d97706; }
        .stat-icon.red { background-color: #fef2f2; color: #ef4444; }
        .stat-icon.green { background-color: #f0fdf4; color: #22c55e; }

        .stat-info h4 {
            font-size: 26px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.2;
        }

        .stat-info p {
            font-size: 12px;
            color: #64748b;
        }

        /* Section Cari Surat (Filter) */
        .filter-section {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-bottom: 35px;
        }

        .section-title-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 2.5fr 1.2fr 1.2fr 1.2fr auto auto;
            gap: 12px;
            align-items: flex-end;
        }

        .form-group-filter {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group-filter label {
            font-size: 10px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i.prefix-icon {
            position: absolute;
            left: 12px;
            color: #94a3b8;
            font-size: 14px;
        }

        .input-wrapper i.suffix-icon {
            position: absolute;
            right: 12px;
            color: #94a3b8;
            cursor: pointer;
            font-size: 14px;
        }

        .filter-control {
            width: 100%;
            padding: 10px 12px;
            font-size: 13px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            background-color: #f8fafc;
            outline: none;
            color: #334155;
        }

        .filter-control.has-icon {
            padding-left: 36px;
        }

        .btn-search {
            background-color: #0c192c;
            color: white;
            border: none;
            padding: 11px 24px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-reset {
            background-color: transparent;
            color: #64748b;
            border: 1px solid #e2e8f0;
            padding: 11px 20px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
        }

        /* Section Tabel Surat Terbaru */
        .table-section {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn-see-all {
            background-color: transparent;
            border: 1px solid #e2e8f0;
            color: #334155;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .surat-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .surat-table th {
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            letter-spacing: 0.5px;
        }

        .surat-table td {
            padding: 16px;
            font-size: 13px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        .surat-table tr:last-child td {
            border-bottom: none;
        }

        .no-surat-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        .no-surat-link:hover {
            text-decoration: underline;
        }

        /* Badge Jenis Surat */
        .badge-jenis {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-jenis.masuk {
            background-color: #eff6ff;
            color: #2563eb;
        }

        .badge-jenis.keluar {
            background-color: #fffbeb;
            color: #d97706;
        }

        .badge-jenis::before {
            content: "✦";
            font-size: 10px;
        }
    </style>
</head>
<body>

    <!-- SIDEBAR KIRI -->
    <!-- SIDEBAR KIRI -->
<aside class="sidebar">
    <div class="sidebar-top">
        <!-- Brand & Ikon Grid -->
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
            <!-- Ikon Kotak Sembilan / Grid Atas Kanan -->
            <div class="icon-grid-header">
                <i class="fa-solid fa-table-cells"></i>
            </div>
        </div>

        <!-- Daftar Menu Navigasi -->
        <ul class="sidebar-menu">
            <li class="menu-item active">
                <a href="#">
                    <div class="menu-link-content">
                        📊 <!-- Ganti dengan <img src="icon-dashboard.png" class="menu-icon-img"> jika ada -->
                        Dashboard
                    </div>
                </a>
            </li>
            <li class="menu-item">
                <a href="#">
                    <div class="menu-link-content">
                        📂 
                        Arsip Surat
                    </div>
                    <span class="badge-count">5</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#">
                    <div class="menu-link-content">
                        📥 
                        Upload Surat
                    </div>
                </a>
            </li>
            <li class="menu-item">
                <a href="#">
                    <div class="menu-link-content">
                        📈 
                        Laporan
                    </div>
                </a>
            </li>
        </ul>
    </div>

    <!-- Profil Akun Bagian Bawah -->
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
        
        <!-- Header Atas -->
        <div class="content-header">
            <div class="header-title">
                <h2>Dashboard <span>Selasa, 23 Juni 2025</span></h2>
            </div>
            <button class="btn-upload">
                <i class="fa-solid fa-cloud-arrow-up"></i> Upload Surat
            </button>
        </div>

        <!-- Grid 4 Card Informasi Statistik -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fa-solid fa-envelope-open-text"></i></div>
                <div class="stat-info">
                    <h4>142</h4>
                    <p>Surat Masuk</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon yellow"><i class="fa-solid fa-paper-plane"></i></div>
                <div class="stat-info">
                    <h4>98</h4>
                    <p>Surat Keluar</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon red"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div class="stat-info">
                    <h4>3</h4>
                    <p>Surat Belum Diproses</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fa-solid fa-box-archive"></i></div>
                <div class="stat-info">
                    <h4>240</h4>
                    <p>Total Terarsip</p>
                </div>
            </div>
        </div>

        <!-- Bagian Cari Surat / Filter -->
        <div class="filter-section">
            <div class="section-title-wrapper">
                <i class="fa-solid fa-magnifying-glass" style="color: #64748b;"></i>
                <h3 class="section-title">Cari Surat</h3>
            </div>
            
            <div class="filter-form">
                <div class="form-group-filter">
                    <div class="input-wrapper">
                        <i class="fa-solid fa-magnifying-glass prefix-icon"></i>
                        <input type="text" class="filter-control has-icon" placeholder="Ketik perihal, nomor surat, pengirim">
                        <i class="fa-solid fa-xmark suffix-icon"></i>
                    </div>
                </div>

                <div class="form-group-filter">
                    <label>Jenis</label>
                    <select class="filter-control">
                        <option>Semua</option>
                        <option>Masuk</option>
                        <option>Keluar</option>
                    </select>
                </div>

                <div class="form-group-filter">
                    <label>Kategori</label>
                    <select class="filter-control">
                        <option>Semua</option>
                    </select>
                </div>

                <div class="form-group-filter">
                    <label>Periode</label>
                    <input type="month" class="filter-control" value="2025-06">
                </div>

                <button class="btn-search">Cari</button>
                <button class="btn-reset">Reset</button>
            </div>
        </div>

        <!-- Bagian Tabel Surat Terbaru -->
        <div class="table-section">
            <div class="table-header">
                <div class="section-title-wrapper">
                    <i class="fa-regular fa-folder" style="color: #64748b;"></i>
                    <h3 class="section-title">Surat Terbaru</h3>
                </div>
                <a href="#" class="btn-see-all">Lihat Semua <i class="fa-solid fa-arrow-right"></i></a>
            </div>

            <table class="surat-table">
                <thead>
                    <tr>
                        <th>No Surat</th>
                        <th>Jenis</th>
                        <th>Perihal</th>
                        <th>Diupload Oleh</th>
                        <th>Tgl</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><a href="#" class="no-surat-link">SM/020/VI/2025</a></td>
                        <td><span class="badge-jenis masuk">Masuk</span></td>
                        <td>Undangan Rakorda TIK</td>
                        <td>Bripka Andika</td>
                        <td>23 Jun</td>
                    </tr>
                    <tr>
                        <td><a href="#" class="no-surat-link">SK/015/VI/2025</a></td>
                        <td><span class="badge-jenis keluar">Keluar</span></td>
                        <td>Laporan Operasi Kamtibmas</td>
                        <td>Ipda Rafi</td>
                        <td>23 Jun</td>
                    </tr>
                    <tr>
                        <td><a href="#" class="no-surat-link">SK/014/VI/2025</a></td>
                        <td><span class="badge-jenis keluar">Keluar</span></td>
                        <td>Nota Dinas Koordinasi Wilayah</td>
                        <td>Bripka Andika</td>
                        <td>21 Jun</td>
                    </tr>
                    <tr>
                        <td><a href="#" class="no-surat-link">SM/019/VI/2025</a></td>
                        <td><span class="badge-jenis masuk">Masuk</span></td>
                        <td>Permohonan Pengamanan Acara</td>
                        <td>Kompol Sari</td>
                        <td>22 Jun</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </main>

</body>
</html>