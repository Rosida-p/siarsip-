<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIARSIP - Laporan</title>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    background: #f6f7f9;
    color: #1f2430;
    display: flex;
    min-height: 100vh;
  }

  /* ---------- SIDEBAR ---------- */
  .sidebar {
    width:230px;
    background:#0c1a3e;
    color:#fff;
    display:flex;
    flex-direction:column;
    padding:20px 16px;

    position:fixed;
    top:0;
    left:0;

    height:100vh;
    overflow-y:auto;
}
 .brand {
    display:flex;
    align-items:center;
    gap:10px;
    padding:6px 4px 20px 4px;
    border-bottom:1px solid rgba(255,255,255,0.08);
    margin-bottom:18px;
}

.brand-icon {
    width:54px;
    height:54px;
    border:3px solid #f4b400;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
}

.brand-icon img{
    width:30px;
    height:30px;
}

.brand-text .title{
    font-weight:700;
    color:#e8b93b;
    font-size:15px;
    letter-spacing:0.5px;
}

.brand-text .subtitle{
    font-size:11px;
    color:#b9c0d4;
    line-height:1.3;
}

.brand-toggle{
    margin-left:auto;
    color:#8891a8;
    font-size:16px;
}

  .nav-section { margin-bottom:18px; }
  .nav-item {
    display:flex; align-items:center; gap:10px;
    padding:10px 12px;
    border-radius:8px;
    font-size:14px;
    color:#c7cde0;
    cursor:pointer;
    margin-bottom:4px;
    position:relative;
    text-decoration:none;
  }
  .nav-item:visited{
    color:#c7cde0;
}
  .nav-item .ic { width:18px; text-align:center; font-size:15px; }
  .nav-item.active {
    background:#16234f;
    color:#fff;
    border-left:3px solid #e8b93b;
    padding-left:9px;
  }
  .badge {
    margin-left:auto;
    background:#e0384c;
    color:#fff;
    font-size:11px;
    font-weight:700;
    padding:1px 7px;
    border-radius:10px;
  }
  .nav-label {
    font-size:11px;
    color:#7d86a0;
    letter-spacing:1px;
    margin:14px 0 8px 12px;
    font-weight:600;
  }

  .sidebar-footer {
    margin-top:auto;
    display:flex;
    align-items:center;
    gap:10px;
    padding:12px 8px;
    border-top:1px solid rgba(255,255,255,0.08);
  }
  .profile{
    display:flex;
    align-items:center;
    gap:12px;
    width:100%;
}

.profile-info{
    flex:1;
}
  .avatar {
    width:34px; height:34px;
    border-radius:50%;
    background:#16234f;
    border:1px solid #e8b93b;
    display:flex; align-items:center; justify-content:center;
    font-size:12px; font-weight:700; color:#e8b93b;
  }
  .sidebar-footer .uname { font-size:13px; font-weight:600; color:#fff; }
  .sidebar-footer .urole { font-size:11px; color:#e8b93b; }


  .main{
    margin-left:230px;
    padding:28px 36px;
    flex:1;
    min-height:100vh;
}

  .topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 32px;
    background: #fff;
    border-bottom: 1px solid #e7e9ee;
  }
  .topbar h1 {
    font-size: 21px;
    font-weight: 700;
    color: #171c28;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    border: 1px solid #e0e2e8;
    background: #fff;
    color: #2a2f3a;
    cursor: pointer;
    white-space: nowrap;
  }
  .btn:hover { background: #f5f6f8; }

  .content { padding: 24px 32px; }

  /* ---------- FILTER BAR ---------- */
  .filter-bar {
    display: flex;
    align-items: flex-end;
    gap: 18px;
    padding-bottom: 22px;
    border-bottom: 1px solid #e7e9ee;
    margin-bottom: 24px;
    flex-wrap: wrap;
  }
  .filter-field .field-label {
    font-size: 10.5px;
    letter-spacing: 0.6px;
    color: #9099ac;
    font-weight: 700;
    margin-bottom: 6px;
  }
  select {
    padding: 9px 14px;
    border-radius: 8px;
    border: 1px solid #e2e4ea;
    font-size: 13.5px;
    color: #2a2f3a;
    background: #fff;
    min-width: 120px;
  }
  .btn-dark {
    background: #171c28;
    color: #fff;
    border-color: #171c28;
    padding: 10px 20px;
  }
  .btn-dark:hover { background: #262d3d; }

  .export-group {
    margin-left: auto;
    display: flex;
    gap: 10px;
  }
  .btn-export-pdf { color: #d9483a; border-color: #f3d3cf; }
  .btn-export-pdf:hover { background: #fdf3f2; }
  .btn-export-excel { color: #1c8a4b; border-color: #bfe6cf; }
  .btn-export-excel:hover { background: #f1faf4; }

  /* ---------- STAT CARDS ---------- */
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 28px;
  }
  .stat-card {
    background: #e9eaee;
    border-radius: 10px;
    padding: 32px 20px;
    text-align: center;
    border: 1px solid #dcdee4;
  }
  .stat-number {
    font-size: 40px;
    font-weight: 800;
    line-height: 1;
    margin-bottom: 10px;
  }
  .stat-number.blue { color: #2d63d1; }
  .stat-number.orange { color: #e0762a; }
  .stat-number.green { color: #1c8a4b; }
  .stat-label {
    font-size: 13.5px;
    color: #6b7386;
    font-weight: 500;
  }

  /* ---------- REKAP TABLE ---------- */
  .rekap-title {
    font-size: 17px;
    font-weight: 700;
    color: #171c28;
    margin-bottom: 16px;
  }
  .rekap-card {
    background: #fff;
    border: 1px solid #e7e9ee;
    border-radius: 10px;
    overflow: hidden;
  }
  .table-scroll {
    overflow-x: auto;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    min-width: 560px;
  }
  thead th {
    text-align: left;
    font-size: 10.5px;
    letter-spacing: 0.5px;
    color: #9099ac;
    font-weight: 700;
    padding: 14px 24px;
    border-bottom: 1px solid #edeef2;
    white-space: nowrap;
  }
  tbody td {
    padding: 16px 24px;
    font-size: 14px;
    color: #2a2f3a;
    border-bottom: 1px solid #f1f2f5;
    white-space: nowrap;
  }
  tbody tr:last-child td { border-bottom: none; }
  .kategori-name { font-weight: 500; }
  .total-cell {
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .total-value { font-weight: 700; }
  .mini-bar {
    height: 5px;
    border-radius: 3px;
    flex-shrink: 0;
  }

  /* ---------- MOBILE RESPONSIVE ---------- */
  @media (max-width: 640px) {
    .table-scroll { overflow-x: visible; }
    table { min-width: 0; }
    thead { display: none; }
    tbody tr {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 20px;
      border-bottom: 1px solid #f1f2f5;
    }
    tbody tr:last-child { border-bottom: none; }
    tbody td {
      padding: 0;
      border-bottom: none;
      white-space: normal;
    }
    tbody td:nth-child(2), tbody td:nth-child(3) { display: none; }
    .kategori-name { font-size: 13.5px; }
    .total-cell { gap: 10px; }
  }
  .bar-notadinas { background: #171c28; }
  .bar-suratresmi { background: #e0a63a; }
  .bar-telegram { background: #2f9e5c; }
  .bar-sprin { background: #7c5cf0; }
  .bar-bpjs { background: #e5484d; }
</style>
</head>
<body>

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="brand">
        <div class="brand-icon">
            <img src="{{ asset('img/logo.png') }}" alt="Logo SIARSIP">
        </div>
        <div class="brand-text">
            <div class="title">SIARSIP</div>
            <div class="subtitle">Bidtik Polda<br>Lampung</div>
        </div>
        <div class="brand-toggle">▦</div>
    </div>

    <nav class="nav-section">
      <a href="{{ route('admin.dashboard') }}"
   class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
    <span class="icon">🏠</span> Dashboard
</a>
      <a href="{{ route('admin.arsipsurat') }}"
   class="nav-item {{ request()->routeIs('admin.arsipsurat') ? 'active' : '' }}">
    <span class="icon">📁</span> Arsip Surat
</a>
      <a href="{{ route('admin.laporan') }}"
   class="nav-item {{ request()->routeIs('admin.laporan') ? 'active' : '' }}">
    <span class="icon">📊</span> Laporan
</a>
    </nav>

    <div class="nav-label">ADMIN</div>
    <nav class="nav-section" style="padding-top:0;">
      <a href="{{ route('admin.logaktivitas') }}"
   class="nav-item {{ request()->routeIs('admin.logaktivitas') ? 'active' : '' }}">
    <span class="icon">📄</span> Log Aktivitas
</a>

<a href="{{ route('admin.kelolauser') }}"
   class="nav-item {{ request()->routeIs('admin.kelolauser') ? 'active' : '' }}">
    <span class="icon">👥</span> Kelola User
</a>
    </nav>

    <div class="sidebar-footer">
      <div class="avatar">AD</div>
      <div>
        <div class="user-name">Bripka Andika</div>
        <div class="user-role">Admin</div>
      </div>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="main">
    <div class="topbar">
      <h1>📊 Laporan</h1>
      <button class="btn">← Kembali</button>
    </div>

    <div class="content">
      <!-- FILTER -->
     <div class="filter-bar">

    <div class="filter-field">
        <div class="field-label">TAHUN</div>
        <select>
            <option>2032</option>
            <option selected>2031</option>
            <option>2030</option>
            <option>2029</option>
            <option>2028</option>
            <option>2027</option>
            <option>2026</option>
        </select>
    </div>

    <div class="filter-field">
        <div class="field-label">BULAN</div>
        <select>
            <option selected>Semua Bulan</option>
            <option>Januari</option>
            <option>Februari</option>
            <option>Maret</option>
            <option>April</option>
            <option>Mei</option>
            <option>Juni</option>
            <option>Juli</option>
            <option>Agustus</option>
            <option>September</option>
            <option>Oktober</option>
            <option>November</option>
            <option>Desember</option>
        </select>
    </div>

    <div class="filter-field">
        <div class="field-label">JENIS</div>
        <select>
            <option>Semua</option>
            <option>Masuk</option>
            <option>Keluar</option>
        </select>
    </div>

    <button class="btn btn-dark">Tampilkan</button>

    <div class="export-group">
        <button class="btn btn-export-pdf">📄 Export PDF</button>
        <button class="btn btn-export-excel">📊 Export Excel</button>
    </div>

</div>

      <!-- STATS -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-number blue">142</div>
          <div class="stat-label">Surat Masuk 2025</div>
        </div>
        <div class="stat-card">
          <div class="stat-number orange">98</div>
          <div class="stat-label">Surat Keluar 2025</div>
        </div>
        <div class="stat-card">
          <div class="stat-number green">240</div>
          <div class="stat-label">Total Terarsip</div>
        </div>
      </div>

      <!-- REKAP TABLE -->
      <div class="rekap-title">Rekap per Kategori</div>
      <div class="rekap-card">
        <div class="table-scroll">
        <table>
          <thead>
            <tr>
              <th>KATEGORI</th>
              <th>MASUK</th>
              <th>KELUAR</th>
              <th>TOTAL</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="kategori-name">Nota Dinas</td>
              <td>38</td>
              <td>25</td>
              <td><div class="total-cell"><span class="total-value">63</span><div class="mini-bar bar-notadinas" style="width:60px;"></div></div></td>
            </tr>
            <tr>
              <td class="kategori-name">Surat Resmi</td>
              <td>24</td>
              <td>18</td>
              <td><div class="total-cell"><span class="total-value">42</span><div class="mini-bar bar-suratresmi" style="width:40px;"></div></div></td>
            </tr>
            <tr>
              <td class="kategori-name">Telegram</td>
              <td>20</td>
              <td>15</td>
              <td><div class="total-cell"><span class="total-value">35</span><div class="mini-bar bar-telegram" style="width:33px;"></div></div></td>
            </tr>
            <tr>
              <td class="kategori-name">SPRIN</td>
              <td>0</td>
              <td>27</td>
              <td><div class="total-cell"><span class="total-value">27</span><div class="mini-bar bar-sprin" style="width:26px;"></div></div></td>
            </tr>
            <tr>
              <td class="kategori-name">BPJS</td>
              <td>18</td>
              <td>0</td>
              <td><div class="total-cell"><span class="total-value">18</span><div class="mini-bar bar-bpjs" style="width:17px;"></div></div></td>
            </tr>
          </tbody>
        </table>
        </div>
      </div>
    </div>
  </main>

</body>
</html>
