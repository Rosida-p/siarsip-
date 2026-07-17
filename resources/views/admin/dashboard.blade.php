<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>SIARSIP - Dashboard</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background:#f5f6f8;
    color:#1f2430;
    display:flex;
    min-height:100vh;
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

  /* ---------- MAIN ---------- */
  .main {
    margin-left:230px;
    padding:28px 36px;
    flex:1;
}
  .page-header {
    display:flex;
    align-items:baseline;
    gap:14px;
    margin-bottom:24px;
  }
  .page-header h1 { font-size:24px; font-weight:700; color:#151a2d; }
  .page-header .date { color:#8891a8; font-size:14px; }

  /* stat cards */
  .stats {
    display:grid;
    grid-template-columns:repeat(4, 1fr);
    gap:20px;
    margin-bottom:30px;
  }
  .stat-card {
    background:#fff;
    border-radius:12px;
    padding:18px 20px;
    display:flex;
    align-items:center;
    gap:14px;
    box-shadow:0 1px 3px rgba(20,30,60,0.06);
  }
  .stat-icon {
    width:46px; height:46px;
    border-radius:10px;
    display:flex; align-items:center; justify-content:center;
    font-size:20px;
    flex-shrink:0;
  }
  .stat-icon.blue { background:#dbeafe; color:#2563eb; }
  .stat-icon.yellow { background:#fef3c7; color:#d97706; }
  .stat-icon.red { background:#fee2e2; color:#dc2626; }
  .stat-icon.green { background:#d1fae5; color:#059669; }
  .stat-num { font-size:24px; font-weight:700; color:#151a2d; line-height:1.1; }
  .stat-label { font-size:13px; color:#8891a8; margin-top:2px; }

  /* search */
  .search-section {
    background:#fff;
    border-radius:12px;
    padding:22px 24px;
    margin-bottom:26px;
    box-shadow:0 1px 3px rgba(20,30,60,0.06);
  }
  .search-title {
    font-size:16px; font-weight:700;
    margin-bottom:16px;
    display:flex; align-items:center; gap:8px;
  }
  .search-row {
    display:grid;
    grid-template-columns: 2.4fr 1fr 1fr 1fr auto auto;
    gap:14px;
    align-items:end;
  }
  .field label {
    display:block;
    font-size:11px;
    font-weight:700;
    color:#8891a8;
    letter-spacing:0.5px;
    margin-bottom:6px;
  }
  .field .input-wrap {
    position:relative;
  }
  .field input[type="text"], .field select, .field input[type="month"] {
    width:100%;
    padding:11px 14px;
    border:1px solid #e4e7ee;
    background:#f3f4f7;
    border-radius:8px;
    font-size:13px;
    color:#333;
    outline:none;
  }
  .field .input-wrap .icon-left {
    position:absolute; left:12px; top:50%; transform:translateY(-50%);
    color:#a3aabd; font-size:13px;
  }
  .field .input-wrap input[type="text"] { padding-left:34px; }
  .field .input-wrap .icon-right {
    position:absolute; right:12px; top:50%; transform:translateY(-50%);
    color:#a3aabd; font-size:13px; cursor:pointer;
  }

  .dropdown{
    position:relative;
    width:100%;
}

.dropdown-header{
    height:42px;
    background:#f3f4f7;
    border:1px solid #e4e7ee;
    border-radius:8px;
    padding:0 14px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    cursor:pointer;
    font-size:13px;
    color:#333;
}

.dropdown-list{
    display:none;
    position:absolute;
    top:46px;
    left:0;
    width:100%;
    background:#fff;
    border:1px solid #e4e7ee;
    border-radius:8px;
    overflow:hidden;
    z-index:999;
    box-shadow:0 10px 25px rgba(0,0,0,.12);
}

.dropdown.active .dropdown-list{
    display:block;
}

.dropdown-item{
    padding:12px 14px;
    cursor:pointer;
    font-size:13px;
    transition:.2s;
}

.dropdown-item:hover{
    background:#213d80;
    color:#fff;
}

  .btn {
    padding:11px 22px;
    border-radius:8px;
    font-size:13px;
    font-weight:700;
    border:none;
    cursor:pointer;
    white-space:nowrap;
  }
  .link-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
}
  .btn-primary { background:#0c1a3e; color:#fff; }
  .btn-secondary { background:#fff; color:#333; border:1px solid #e4e7ee; }

  /* table */
  .table-section {
    background:#fff;
    border-radius:12px;
    padding:22px 24px;
    box-shadow:0 1px 3px rgba(20,30,60,0.06);
  }
  .table-header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:16px;
  }
  .table-header h2 {
    font-size:16px; font-weight:700;
    display:flex; align-items:center; gap:8px;
  }
  .link-btn {
    background:none; border:none;
    font-size:13px; font-weight:600;
    color:#151a2d;
    cursor:pointer;
    padding:8px 14px;
    border:1px solid #e4e7ee;
    border-radius:8px;
  }
  table { width:100%; border-collapse:collapse; }
  thead th {
    text-align:left;
    font-size:11px;
    letter-spacing:0.5px;
    color:#8891a8;
    font-weight:700;
    padding:8px 10px;
    border-bottom:1px solid #eef0f4;
  }
  tbody td {
    padding:16px 10px;
    font-size:13.5px;
    border-bottom:1px solid #f2f3f6;
    color:#2b3040;
  }
  tbody tr:last-child td { border-bottom:none; }
  .no-surat { color:#2563eb; font-weight:600; }
  .tag {
    display:inline-flex;
    align-items:center;
    gap:5px;
    padding:4px 10px;
    border-radius:14px;
    font-size:12px;
    font-weight:600;
  }
  .logout-btn{
    padding:8px 14px;
    border:none;
    border-radius:8px;
    background:#16234f;
    color:#fff;
    font-size:13px;
    font-weight:600;
    cursor:pointer;
    transition:.2s;
    white-space:nowrap;
}

.logout-btn:hover{
    background:#29407e;
    border-color:#3c5bb5;
}
.logout-divider{
    margin:10px 0;
    border-top:1px solid rgba(255,255,255,.08);
}

.logout-menu{
    width:100%;
    background:none;
    border:none;
    text-align:left;
    font:inherit;
    color:#c7cde0;
    cursor:pointer;
}

.logout-menu:hover{
    background:#16234f;
    color:#fff;
    border-left:3px solid #e8b93b;
    padding-left:9px;
}
  .tag.masuk { background:#dbeafe; color:#2563eb; }
  .tag.keluar { background:#fef3c7; color:#b45309; }
</style>

</head>
<body>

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

    <div class="nav-section">

   <a href="{{ route('admin.dashboard') }}"
   class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
    <span class="ic">🏠</span> Dashboard
</a>

<a href="{{ route('admin.arsipsurat') }}"
   class="nav-item {{ request()->routeIs('admin.arsipsurat') ? 'active' : '' }}">
    <span class="ic">📁</span> Arsip Surat
</a>

<a href="{{ route('admin.laporan') }}"
   class="nav-item {{ request()->routeIs('admin.laporan') ? 'active' : '' }}">
    <span class="ic">📊</span> Laporan
</a>

</div>

<div class="nav-label">ADMIN</div>

<div class="nav-section">

    <a href="{{ route('admin.logaktivitas') }}" class="nav-item">
        <span class="ic">📄</span> Log Aktivitas
    </a>

     <a href="{{ route('admin.kelolauser') }}" class="nav-item">
        <span class="ic">👥</span> Kelola User
    </a>

    <form action="{{ route('logout') }}" method="POST" class="logout-form">
    </form>

</div>

<div class="sidebar-footer">

    <div class="profile">

        <div class="avatar">AD</div>

        <div class="profile-info">
            <div class="uname">Bripka Andika</div>
            <div class="urole">Admin</div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                Logout
            </button>
        </form>

    </div>

</div>

</aside>

  <!-- MAIN -->
  <div class="main">
    <div class="page-header">
      <h1>Dashboard</h1>
    </div>

    <div class="stats">
      <div class="stat-card">
        <div class="stat-icon blue">📥</div>
        <div><div class="stat-num">142</div><div class="stat-label">Surat Masuk</div></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon yellow">📤</div>
        <div><div class="stat-num">98</div><div class="stat-label">Surat Keluar</div></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon red">⚠️</div>
        <div><div class="stat-num">3</div><div class="stat-label">Surat Belum Diproses</div></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon green">🗄️</div>
        <div><div class="stat-num">240</div><div class="stat-label">Total Terarsip</div></div>
      </div>
    </div>

    <div class="search-section">
      <div class="search-title">🔍 Cari Surat</div>
      <div class="search-row">
        <div class="field">
          <div class="input-wrap">
            <span class="icon-left">🔍</span>
            <input type="text" placeholder="Ketik perihal, nomor surat, pengirim">
            <span class="icon-right">✕</span>
          </div>
        </div>
        <div class="field">
    <label>JENIS</label>

    <div class="dropdown" id="jenisDropdown">

        <div class="dropdown-header">
            <span id="jenisText">Semua</span>
            <span>▼</span>
        </div>

        <div class="dropdown-list">

            <div class="dropdown-item">Semua</div>
            <div class="dropdown-item">Surat Masuk</div>
            <div class="dropdown-item">Surat Keluar</div>

        </div>

    </div>

</div>
        <div class="field">
    <label>KATEGORI</label>

    <div class="dropdown" id="kategoriDropdown">

        <div class="dropdown-header">
            <span id="kategoriText">Semua</span>
            <span>▼</span>
        </div>

        <div class="dropdown-list">
            <div class="dropdown-item">Semua</div>
            <div class="dropdown-item">SPRIN</div>
            <div class="dropdown-item">NOTA DINAS</div>
            <div class="dropdown-item">SURAT BIASA</div>
            <div class="dropdown-item">TELEGRAM</div>
            <div class="dropdown-item">BERITA ACARA</div>
            <div class="dropdown-item">SURAT CUTI/IZIN</div>
            <div class="dropdown-item">BA MASUK</div>
            <div class="dropdown-item">TR MABES</div>
            <div class="dropdown-item">REKOMENDASI</div>
            <div class="dropdown-item">SKEP</div>
            <div class="dropdown-item">BPJS</div>
        </div>

    </div>
</div>

<div class="field">
  <label>PERIODE</label>
<div class="input-wrap">
    <input type="month" value="2025-06" class="periode-input">
</div>
</div>
        <button class="btn btn-primary">Cari</button>
        <button class="btn btn-secondary">Reset</button>
      </div>
    </div>

    <div class="table-section">
      <div class="table-header">
        <h2>📄 Surat Terbaru</h2>
        <a href="{{ route('admin.arsipsurat') }}" class="link-btn">
    Lihat Semua (240) →
       </a>
       </div>
      <table>
        <thead>
          <tr>
            <th>NO SURAT</th>
            <th>JENIS</th>
            <th>PERIHAL</th>
            <th>DIUPLOAD OLEH</th>
            <th>TGL</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="no-surat">SM/020/VI/2025</td>
            <td><span class="tag masuk">📥 Masuk</span></td>
            <td>Undangan Rakorda TIK</td>
            <td>Bripka Andika</td>
            <td>23 Jun</td>
          </tr>
          <tr>
            <td class="no-surat">SK/015/VI/2025</td>
            <td><span class="tag keluar">📤 Keluar</span></td>
            <td>Laporan Operasi Kamtibmas</td>
            <td>Ipda Rafi</td>
            <td>23 Jun</td>
          </tr>
          <tr>
            <td class="no-surat">SK/014/VI/2025</td>
            <td><span class="tag keluar">📤 Keluar</span></td>
            <td>Nota Dinas Koordinasi Wilayah</td>
            <td>Bripka Andika</td>
            <td>21 Jun</td>
          </tr>
          <tr>
            <td class="no-surat">SM/019/VI/2025</td>
            <td><span class="tag masuk">📥 Masuk</span></td>
            <td>Permohonan Pengamanan Acara</td>
            <td>Kompol Sari</td>
            <td>22 Jun</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
  <script>
const dropdown = document.getElementById("jenisDropdown");
const header = dropdown.querySelector(".dropdown-header");
const text = document.getElementById("jenisText");

header.onclick = function () {
    dropdown.classList.toggle("active");
};

document.querySelectorAll("#jenisDropdown .dropdown-item").forEach(item => {

    item.onclick = function () {

        text.innerText = this.innerText;

        dropdown.classList.remove("active");

    };

});

document.addEventListener("click", function(e){

    if(!dropdown.contains(e.target)){
        dropdown.classList.remove("active");
    }

});
</script>
<script>
const kategoriDropdown = document.getElementById("kategoriDropdown");
const kategoriHeader = kategoriDropdown.querySelector(".dropdown-header");
const kategoriText = document.getElementById("kategoriText");

kategoriHeader.onclick = function () {
    kategoriDropdown.classList.toggle("active");
};

kategoriDropdown.querySelectorAll(".dropdown-item").forEach(item => {

    item.onclick = function () {

        kategoriText.innerText = this.innerText;

        kategoriDropdown.classList.remove("active");

    };

});

document.addEventListener("click", function(e){

    if(!kategoriDropdown.contains(e.target)){
        kategoriDropdown.classList.remove("active");
    }

});
</script>

</body>
</html>