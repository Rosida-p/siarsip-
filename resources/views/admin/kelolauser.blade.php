<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>SIARSIP - Kelola User</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    background:#f3f4f6;
    display:flex;
    min-height:100vh;
  }

  /* Sidebar */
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


  /* Main content */
  .main {
    margin-left:230px;
    flex:1;
    display:flex;
    flex-direction:column;
}

  .topbar {
    background:#fff;
    padding:20px 32px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    border-bottom:1px solid #e5e7eb;
  }
  .topbar h1 {
    font-size:24px;
    font-weight:700;
    color:#111827;
    display:flex;
    align-items:center;
    gap:10px;
  }
  .btn-kembali {
    background:#fff;
    border:1px solid #d1d5db;
    padding:9px 18px;
    border-radius:8px;
    font-size:14px;
    font-weight:600;
    color:#374151;
    cursor:pointer;
  }

  .content { padding:24px 32px; }

  .alert-banner {
    background:#fef3c7;
    border:1px solid #fde68a;
    border-radius:10px;
    padding:14px 20px;
    font-size:14px;
    color:#78350f;
    margin-bottom:20px;
  }
  .alert-banner .danger { color:#dc2626; font-weight:700; }
  .alert-banner .warn-strong { color:#b45309; font-weight:700; }

  .card {
    background:#fff;
    border-radius:12px;
    border:1px solid #e5e7eb;
    overflow:hidden;
  }

  .card-header {
    background:#f9fafb;
    padding:20px 24px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
    border-bottom:1px solid #e5e7eb;
  }
  .card-header .count {
    font-weight:700;
    font-size:15px;
    color:#111827;
    white-space:nowrap;
  }
  .search-input {
    flex:1;
    max-width:680px;
    padding:11px 16px;
    border-radius:8px;
    border:1px solid #d1d5db;
    font-size:14px;
    color:#374151;
    background:#fff;
  }
  .search-input::placeholder { color:#9ca3af; }

  .btn-tambah {
    background:#111827;
    color:#fff;
    border:none;
    padding:11px 20px;
    border-radius:8px;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
    white-space:nowrap;
  }

  .user-row {
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:18px 24px;
    border-bottom:1px solid #f1f5f9;
    gap:16px;
  }
  .user-row:last-child { border-bottom:none; }
  .user-row.suspicious { background:#fef2f2; }

  .user-left {
    display:flex;
    align-items:center;
    gap:14px;
  }
  .avatar {
    width:44px; height:44px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-weight:700;
    font-size:14px;
    flex-shrink:0;
  }
  .user-info .name {
    font-weight:700;
    font-size:15px;
    color:#111827;
    display:flex;
    align-items:center;
    gap:8px;
  }
  .user-info .meta {
    font-size:13px;
    color:#6b7280;
    margin-top:2px;
  }

  .suspicious-tag {
    color:#dc2626;
    font-size:13px;
    font-weight:700;
    display:inline-flex;
    align-items:center;
    gap:4px;
  }

  .user-right {
    display:flex;
    align-items:center;
    gap:14px;
    flex-shrink:0;
  }
  .badge-admin {
    background:#fde68a;
    color:#92400e;
    font-size:13px;
    font-weight:700;
    padding:6px 16px;
    border-radius:999px;
  }
  .link-staff {
    color:#2563eb;
    font-size:14px;
    font-weight:600;
    text-decoration:none;
  }
  .btn-hapus {
    background:#fff;
    border:1px solid #fecaca;
    color:#dc2626;
    font-size:13px;
    font-weight:600;
    padding:8px 16px;
    border-radius:8px;
    cursor:pointer;
    white-space:nowrap;
  }
  .btn-hapus-sekarang {
    background:#fff;
    border:1px solid #dc2626;
    color:#dc2626;
    font-size:13px;
    font-weight:700;
    padding:8px 16px;
    border-radius:8px;
    cursor:pointer;
    white-space:nowrap;
  }
  .btn-cari{
    background:#0c1a3e;
    color:#fff;
    border:none;
    border-radius:10px;
    padding:12px 22px;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
    transition:.2s;
}

.btn-cari:hover{
    background:#16234f;
}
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

     <a href="{{ route('admin.kelolauser') }}"
   class="nav-item {{ request()->routeIs('admin.kelolauser') ? 'active' : '' }}">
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

  
        </form>

    </div>

</div>

</aside>




<div class="main">
  <div class="topbar">
    <h1>👥 Kelola User</h1>
    <button class="btn-kembali">← Kembali</button>
  </div>

  <div class="content">
    <div class="alert-banner">
      💪 Admin hanya bisa <span class="danger">menghapus akun</span> yang mencurigakan atau personel yang sudah tidak bertugas di Bidtik. Akun baru otomatis dibuat saat staff mendaftar sendiri lewat halaman Daftar — <span class="warn-strong">tidak ada fitur tambah/edit manual.</span>
    </div>

    <div class="card">
    <div class="card-header">
        <div class="count">Daftar User Terdaftar (8 akun)</div>

        <input class="search-input"
               type="text"
               placeholder="Cari nama, NRP, email...">

        <button class="btn-cari">
            Cari
        </button>

        <button class="btn-tambah">
            + Tambah NRP
        </button>
    </div>

      <div class="user-row">
        <div class="user-left">
          <div class="avatar" style="background:#1e3a8a;">AD</div>
          <div class="user-info">
            <div class="name">Bripka Andika Saputra</div>
            <div class="meta">NRP: 00003 · admin@bidtik.go.id · Daftar: 1 Jan 2025</div>
          </div>
        </div>
        <div class="user-right">
          <span class="badge-admin">Admin</span>
        </div>
      </div>

      <div class="user-row">
        <div class="user-left">
          <div class="avatar" style="background:#166534;">IR</div>
          <div class="user-info">
            <div class="name">Ipda Rafi Firmansyah</div>
            <div class="meta">NRP: 00005 · rafi@bidtik.go.id · Daftar: 12 Mar 2025</div>
          </div>
        </div>
        <div class="user-right">
          <a class="link-staff" href="#">Staff</a>
          <button class="btn-hapus">🗑️ Hapus</button>
        </div>
      </div>

      <div class="user-row">
        <div class="user-left">
          <div class="avatar" style="background:#581c87;">KS</div>
          <div class="user-info">
            <div class="name">Kompol Sari Dewi</div>
            <div class="meta">NRP: 00004 · sari@bidtik.go.id · Daftar: 18 Mar 2025</div>
          </div>
        </div>
        <div class="user-right">
          <a class="link-staff" href="#">Staff</a>
          <button class="btn-hapus">🗑️ Hapus</button>
        </div>
      </div>

      <div class="user-row">
        <div class="user-left">
          <div class="avatar" style="background:#7f1d1d;">HN</div>
          <div class="user-info">
            <div class="name">AKBP Hendra Nugraha</div>
            <div class="meta">NRP: 00002 · hendra@bidtik.go.id · Daftar: 2 Feb 2025</div>
          </div>
        </div>
        <div class="user-right">
          <a class="link-staff" href="#">Staff</a>
          <button class="btn-hapus">🗑️ Hapus</button>
        </div>
      </div>

      <div class="user-row">
        <div class="user-left">
          <div class="avatar" style="background:#14532d;">BW</div>
          <div class="user-info">
            <div class="name">Briptu Wahyu Pratama</div>
            <div class="meta">NRP: 00006 · wahyu@bidtik.go.id · Daftar: 5 Apr 2025</div>
          </div>
        </div>
        <div class="user-right">
          <a class="link-staff" href="#">Staff</a>
          <button class="btn-hapus">🗑️ Hapus</button>
        </div>
      </div>

      <div class="user-row suspicious">
        <div class="user-left">
          <div class="avatar" style="background:#7f1d1d;">??</div>
          <div class="user-info">
            <div class="name">Akun Tidak Dikenal &nbsp;<span class="suspicious-tag">⚠ Mencurigakan</span></div>
            <div class="meta">NRP: tidak valid · xxxx@gmail.com · Daftar: 29 Jun 2025</div>
          </div>
        </div>
        <div class="user-right">
          <button class="btn-hapus-sekarang">🗑️ Hapus Sekarang</button>
        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>