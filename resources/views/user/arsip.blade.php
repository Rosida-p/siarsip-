<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIARSIP - Arsip Surat</title>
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

        /* ==================== SIDEBAR STYLES (SELARAS & BISA DI-SCROLL) ==================== */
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

        .sidebar::-webkit-scrollbar {
            width: 0px;
        }

        .sidebar-top {
            padding: 24px 16px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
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
            border: 2px solid #eab308;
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
            color: #f59e0b;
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

        /* SEKARANG MENU ARSIP SURAT YANG AKTIF */
        .menu-item.active a {
            background-color: #1e2d53;
            color: #ffffff;
            border-left: 4px solid #f59e0b;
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
            background-color: #e11d48;
            color: white;
            font-size: 11px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 50%;
        }

        .sidebar-footer {
            padding: 20px 16px;
            margin-top: auto;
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
            border: 2px solid #f59e0b;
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

        /* ==================== MAIN CONTENT ARSIP ==================== */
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
        }

        .header-title h2 {
            font-size: 24px;
            color: #0f172a;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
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
        }

        /* Area Filter Atas */
        .filter-container {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .filter-row-top {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 15px;
        }

        .search-wrapper {
            position: relative;
            flex: 1;
            display: flex;
            align-items: center;
        }

        .search-wrapper i.fa-magnifying-glass {
            position: absolute;
            left: 14px;
            color: #94a3b8;
        }

        .search-wrapper i.fa-xmark {
            position: absolute;
            right: 14px;
            color: #94a3b8;
            cursor: pointer;
        }

        .input-search {
            width: 100%;
            padding: 10px 40px;
            font-size: 13px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            outline: none;
        }

        .btn-toggle-jenis {
            padding: 10px 20px;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background-color: #ffffff;
            cursor: pointer;
            color: #334155;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-toggle-jenis.active {
            background-color: #0c1833;
            color: #ffffff;
            border-color: #0c1833;
        }

        .select-kategori-wrapper {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .select-kategori-wrapper label {
            font-size: 10px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
        }

        .select-kategori {
            padding: 10px 16px;
            font-size: 13px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background-color: #ffffff;
            color: #334155;
            min-width: 130px;
            outline: none;
        }

        .filter-row-bottom {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .filter-row-bottom label {
            font-size: 10px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
        }

        .input-bulan-group {
            display: flex;
            gap: 12px;
        }

        .input-bulan {
            padding: 10px 12px;
            font-size: 13px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            color: #334155;
            outline: none;
        }

        .btn-cari-filter {
            background-color: #0c1833;
            color: white;
            border: none;
            padding: 10px 24px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
        }

        /* Area Data Tabel */
        .data-container {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .data-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .total-info {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }

        .export-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-export {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Tabel Utama */
        .main-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .main-table th {
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            padding: 14px 12px;
            border-bottom: 1px solid #f1f5f9;
        }

        .main-table td {
            padding: 16px 12px;
            font-size: 13px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        .surat-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        /* Macam-macam Gaya Badge */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge.masuk { background-color: #eff6ff; color: #2563eb; }
        .badge.keluar { background-color: #fffbeb; color: #d97706; }
        
        .badge.kategori-undangan { background-color: #eff6ff; color: #3b82f6; }
        .badge.kategori-laporan { background-color: #e0f2fe; color: #0284c7; }
        .badge.kategori-resmi { background-color: #f3e8ff; color: #9333ea; }
        .badge.kategori-dinas { background-color: #fefbeb; color: #d97706; }

        .badge.user-saya { background-color: #fffbeb; color: #ca8a04; }
        .badge.user-saya::before { content: "⭐"; font-size: 9px; }
        .badge.user-other { background-color: #f1f5f9; color: #475569; }

        .badge.status-proses { background-color: #fefbeb; color: #d97706; border-radius: 20px; }
        .badge.status-kirim { background-color: #e0f2fe; color: #0284c7; border-radius: 20px; }
        .badge.status-masuk { background-color: #dbeafe; color: #2563eb; border-radius: 20px; }
        .badge.status-selesai { background-color: #f0fdf4; color: #16a34a; border-radius: 20px; }

        /* Tombol Aksi Kanan */
        .action-cell {
            display: flex;
            gap: 6px;
        }

        .btn-action {
            width: 28px;
            height: 28px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            background-color: #ffffff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #475569;
        }
        .btn-action.edit { color: #d97706; border-color: #fde68a; }
        .btn-action.delete { color: #dc2626; border-color: #fecaca; }

        /* Pagination Bawah */
        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            font-size: 13px;
            color: #64748b;
        }

        .pagination {
            display: flex;
            gap: 4px;
            list-style: none;
        }

        .page-item a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            color: #475569;
            text-decoration: none;
            font-weight: 500;
            font-size: 12px;
        }

        .page-item.active a {
            background-color: #0c1833;
            color: #ffffff;
            border-color: #0c1833;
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
                <li class="menu-item active">
                    <a href="/arsip">
                        <div class="menu-link-content">
                            <i class="fa-regular fa-folder-open"></i> Arsip Surat
                        </div>
                        <span class="badge-count">5</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#">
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
                <h2>📁 Arsip Surat</h2>
            </div>
            <button class="btn-upload">
                <i class="fa-solid fa-cloud-arrow-up"></i> Upload Surat
            </button>
        </div>

        <!-- Bagian Filter Atas -->
        <div class="filter-container">
            <div class="filter-row-top">
                <div class="search-wrapper">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" class="input-search" placeholder="Cari perihal, nomor, pengirim...">
                    <i class="fa-solid fa-xmark"></i>
                </div>
                <button class="btn-toggle-jenis active">Semua</button>
                <button class="btn-toggle-jenis"><i class="fa-solid fa-envelope-open-text" style="color:#2563eb;"></i> Masuk</button>
                <button class="btn-toggle-jenis"><i class="fa-solid fa-paper-plane" style="color:#d97706;"></i> Keluar</button>
                
                <div class="select-kategori-wrapper">
                    <label>Kategori</label>
                    <select class="select-kategori">
                        <option>Semua</option>
                    </select>
                </div>
            </div>
            
            <div class="filter-row-bottom">
                <label>Bulan</label>
                <div class="input-bulan-group">
                    <input type="month" class="input-bulan" value="2025-06">
                    <button class="btn-cari-filter">Cari</button>
                </div>
            </div>
        </div>

        <!-- Bagian Tabel Data -->
        <div class="data-container">
            <div class="data-header">
                <div class="total-info">240 surat terarsip</div>
                <div class="export-buttons">
                    <button class="btn-export">📄 PDF</button>
                    <button class="btn-export">📊 Excel</button>
                </div>
            </div>

            <table class="main-table">
                <thead>
                    <tr>
                        <th>No Surat</th>
                        <th>Jenis</th>
                        <th>Tgl</th>
                        <th>Pengirim / Tujuan</th>
                        <th>Perihal</th>
                        <th>Kategori</th>
                        <th>Diupload</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><a href="#" class="surat-link">SM/020/VI/2025</a></td>
                        <td><span class="badge masuk">Masuk</span></td>
                        <td>23 Jun</td>
                        <td>Mabes Polri</td>
                        <td>Undangan Rakorda TIK</td>
                        <td><span class="badge kategori-undangan">Undangan</span></td>
                        <td><span class="badge user-saya">Saya</span></td>
                        <td><span class="badge status-proses">Diproses</span></td>
                        <td class="action-cell">
                            <button class="btn-action"><i class="fa-regular fa-eye"></i></button>
                            <button class="btn-action edit"><i class="fa-regular fa-pen-to-square"></i></button>
                            <button class="btn-action delete"><i class="fa-regular fa-trash-can"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td><a href="#" class="surat-link">SK/015/VI/2025</a></td>
                        <td><span class="badge keluar">Keluar</span></td>
                        <td>23 Jun</td>
                        <td>Mabes Polri</td>
                        <td>Laporan Operasi Kamtibmas</td>
                        <td><span class="badge kategori-laporan">Laporan</span></td>
                        <td><span class="badge user-other">Bripka Andika</span></td>
                        <td><span class="badge status-kirim">Dikirim</span></td>
                        <td class="action-cell">
                            <button class="btn-action"><i class="fa-regular fa-eye"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td><a href="#" class="surat-link">SM/019/VI/2025</a></td>
                        <td><span class="badge masuk">Masuk</span></td>
                        <td>22 Jun</td>
                        <td>Gubernur Lampung</td>
                        <td>Permohonan Pengamanan Acara</td>
                        <td><span class="badge kategori-resmi">Surat Resmi</span></td>
                        <td><span class="badge user-saya">Saya</span></td>
                        <td><span class="badge status-masuk">Masuk</span></td>
                        <td class="action-cell">
                            <button class="btn-action"><i class="fa-regular fa-eye"></i></button>
                            <button class="btn-action edit"><i class="fa-regular fa-pen-to-square"></i></button>
                            <button class="btn-action delete"><i class="fa-regular fa-trash-can"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td><a href="#" class="surat-link">SM/018/VI/2025</a></td>
                        <td><span class="badge masuk">Masuk</span></td>
                        <td>21 Jun</td>
                        <td>Kemenkes RI</td>
                        <td>Edaran Protokol Kesehatan</td>
                        <td><span class="badge kategori-dinas">Nota Dinas</span></td>
                        <td><span class="badge user-other">Kompol Sari</span></td>
                        <td><span class="badge status-selesai">Selesai</span></td>
                        <td class="action-cell">
                            <button class="btn-action"><i class="fa-regular fa-eye"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Bagian Pagination -->
            <div class="table-footer">
                <div>1–4 dari 240</div>
                <ul class="pagination">
                    <li class="page-item"><a href="#"><i class="fa-solid fa-chevron-left"></i></a></li>
                    <li class="page-item active"><a href="#">1</a></li>
                    <li class="page-item"><a href="#">2</a></li>
                    <li class="page-item"><a href="#">3</a></li>
                    <li class="page-item"><a href="#"><i class="fa-solid fa-chevron-right"></i></a></li>
                </ul>
            </div>
        </div>

    </main>

</body>
</html>