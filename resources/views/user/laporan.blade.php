<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIARSIP - Laporan (User)</title>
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

        /* ==================== SIDEBAR STYLES (SELARAS USER) ==================== */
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

        /* MENU LAPORAN AKTIF */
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
        .profile-avatar { width: 40px; height: 40px; border: 2px solid #3b82f6; color: #3b82f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; }
        .profile-info h3 { font-size: 14px; font-weight: 600; color: #ffffff; }
        .profile-info p { font-size: 12px; color: #3b82f6; }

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

        .header-title h2 i {
            color: #ef4444;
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

        /* ==================== FILTER BAR & ACTIONS ==================== */
        .filter-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 24px;
            background-color: #ffffff;
            padding: 16px 20px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }

        .filter-groups {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .filter-control-wrapper {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .filter-control-wrapper label {
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
        }

        .filter-select {
            padding: 8px 30px 8px 12px;
            font-size: 13px;
            color: #334155;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            outline: none;
            background-color: #ffffff;
            min-width: 110px;
            cursor: pointer;
        }

        .btn-tampilkan {
            background-color: #0c1833;
            color: #ffffff;
            border: none;
            padding: 9px 20px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
        }

        .export-actions {
            display: flex;
            gap: 10px;
        }

        .btn-export {
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            background: #ffffff;
        }

        .btn-pdf {
            border: 1px solid #fca5a5;
            color: #dc2626;
        }

        .btn-excel {
            border: 1px solid #86efac;
            color: #16a34a;
        }

        /* ==================== STATS CARDS ==================== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 24px;
        }

        .card-stat {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }

        .card-stat h3 {
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .stat-masuk h3 { color: #2563eb; }
        .stat-keluar h3 { color: #ea580c; }
        .stat-total h3 { color: #16a34a; }

        .card-stat p {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
        }

        /* ==================== TABLE REKAP ==================== */
        .rekap-container {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }

        .rekap-container h3 {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 20px;
        }

        .rekap-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .rekap-table th {
            font-size: 12px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }

        .rekap-table td {
            padding: 16px 0;
            font-size: 13px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        .rekap-table tr:last-child td {
            border-bottom: none;
        }

        .rekap-table td:nth-child(2),
        .rekap-table td:nth-child(3),
        .rekap-table td:nth-child(4) {
            color: #475569;
        }

        .rekap-table td:nth-child(4) {
            font-weight: 700;
            color: #0f172a;
        }

        /* Indicator Line Box */
        .line-indicator {
            width: 60px;
            height: 4px;
            border-radius: 2px;
            display: inline-block;
        }

        .line-nota { background-color: #0f172a; width: 60px; }
        .line-resmi { background-color: #d97706; width: 40px; }
        .line-telegram { background-color: #16a34a; width: 35px; }
        .line-sprin { background-color: #8b5cf6; width: 25px; }
        .line-bpjs { background-color: #ef4444; width: 15px; }
    </style>
</head>
<body>

    <!-- SIDEBAR KIRI (USER) -->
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
                    <a href="/user/dashboard">
                        <div class="menu-link-content">
                            <i class="fa-solid fa-chart-simple"></i> Dashboard
                        </div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="/user/arsip">
                        <div class="menu-link-content">
                            <i class="fa-regular fa-folder-open"></i> Arsip Surat
                        </div>
                        <span class="badge-count">5</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="/user/upload">
                        <div class="menu-link-content">
                            <i class="fa-solid fa-cloud-arrow-up"></i> Upload Surat
                        </div>
                    </a>
                </li>
                <li class="menu-item active">
                    <a href="/user/laporan">
                        <div class="menu-link-content">
                            <i class="fa-solid fa-chart-line"></i> Laporan
                        </div>
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <div class="sidebar-profile">
                <div class="profile-avatar">RF</div>
                <div class="profile-info">
                    <h3>Rafi Firmansyah</h3>
                    <p>Staff User</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- KONTEN UTAMA KANAN -->
    <main class="main-content">
        
        <div class="content-header">
            <div class="header-title">
                <h2><i class="fa-solid fa-chart-line"></i> Laporan</h2>
            </div>
            <a href="/user/dashboard" class="btn-kembali">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- BAR FILTER & EXPORT -->
        <div class="filter-container">
            <div class="filter-groups">
                <div class="filter-control-wrapper">
                    <label>Tahun</label>
                    <select class="filter-select">
                        <option>2025</option>
                        <option>2026</option>
                    </select>
                </div>
                <div class="filter-control-wrapper">
                    <label>Bulan</label>
                    <select class="filter-select">
                        <option>Semua Bulan</option>
                        <option>Januari</option>
                        <option>Februari</option>
                    </select>
                </div>
                <div class="filter-control-wrapper">
                    <label>Jenis</label>
                    <select class="filter-select">
                        <option>Semua</option>
                        <option>Surat Masuk</option>
                        <option>Surat Keluar</option>
                    </select>
                </div>
                <button type="button" class="btn-tampilkan">Tampilkan</button>
            </div>

            <div class="export-actions">
                <a href="#" class="btn-export btn-pdf">
                    <i class="fa-regular fa-file-pdf"></i> Export PDF
                </a>
                <a href="#" class="btn-export btn-excel">
                    <i class="fa-regular fa-file-excel"></i> Export Excel
                </a>
            </div>
        </div>

        <!-- STATS ANGKA BESAR -->
        <div class="stats-grid">
            <div class="card-stat stat-masuk">
                <h3>142</h3>
                <p>Surat Masuk 2025</p>
            </div>
            <div class="card-stat stat-keluar">
                <h3>98</h3>
                <p>Surat Keluar 2025</p>
            </div>
            <div class="card-stat stat-total">
                <h3>240</h3>
                <p>Total Tersarsip</p>
            </div>
        </div>

        <!-- TABEL REKAP KATEGORI -->
        <div class="rekap-container">
            <h3>Rekap per Kategori</h3>
            <table class="rekap-table">
                <thead>
                    <tr>
                        <th style="width: 40%;">Kategori</th>
                        <th style="width: 15%;">Masuk</th>
                        <th style="width: 15%;">Keluar</th>
                        <th style="width: 15%;">Total</th>
                        <th style="width: 15%;"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Nota Dinas</td>
                        <td>38</td>
                        <td>25</td>
                        <td>63</td>
                        <td style="text-align: right;"><span class="line-indicator line-nota"></span></td>
                    </tr>
                    <tr>
                        <td>Surat Resmi</td>
                        <td>24</td>
                        <td>18</td>
                        <td>42</td>
                        <td style="text-align: right;"><span class="line-indicator line-resmi"></span></td>
                    </tr>
                    <tr>
                        <td>Telegram</td>
                        <td>20</td>
                        <td>15</td>
                        <td>35</td>
                        <td style="text-align: right;"><span class="line-indicator line-telegram"></span></td>
                    </tr>
                    <tr>
                        <td>SPRIN</td>
                        <td>0</td>
                        <td>27</td>
                        <td>27</td>
                        <td style="text-align: right;"><span class="line-indicator line-sprin"></span></td>
                    </tr>
                    <tr>
                        <td>BPJS</td>
                        <td>18</td>
                        <td>0</td>
                        <td>18</td>
                        <td style="text-align: right;"><span class="line-indicator line-bpjs"></span></td>
                    </tr>
                </tbody>
            </table>
        </div>

    </main>

</body>
</html>