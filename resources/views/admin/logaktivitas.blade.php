<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>SIARSIP - Log Aktivitas</title>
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
    margin-left: 220px; /* sama dengan lebar sidebar */
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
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
  .topbar-note {
    font-size:13px;
    font-style:italic;
    color:#9ca3af;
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

  .stats-row {
    display:flex;
    gap:20px;
    margin-bottom:20px;
  }
  .stat-card {
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:12px;
    padding:20px 24px;
    flex:1;
  }
  .stat-number {
    font-size:28px;
    font-weight:700;
    color:#111827;
  }
  .stat-number.red { color:#dc2626; }
  .stat-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: #6b7280;
    margin-top: 6px;
}

.stat-label {
    font-size: 13px;
    color: #6b7280;
    margin-top: 6px;
}

  .filter-bar {
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:12px;
    padding:18px 22px;
    display:flex;
    align-items:flex-end;
    gap:20px;
    margin-bottom:20px;
  }
  .filter-caret {
    color:#9ca3af;
    font-size:12px;
    padding-bottom:11px;
  }
  .filter-search {
    flex:1;
    display:flex;
    align-items:center;
    gap:8px;
    border:1px solid #d1d5db;
    border-radius:8px;
    padding:10px 14px;
  }
  .filter-search input {
    border:none;
    outline:none;
    font-size:14px;
    color:#374151;
    flex:1;
  }
  .filter-search input::placeholder { color:#9ca3af; }
  .filter-group { display:flex; flex-direction:column; gap:6px; }
  .filter-group label {
    font-size:11px;
    font-weight:700;
    color:#6b7280;
    text-transform:uppercase;
    letter-spacing:0.03em;
  }
  .filter-group select, .filter-group input[type="date"] {
    padding:9px 14px;
    border-radius:8px;
    border:1px solid #d1d5db;
    font-size:14px;
    color:#374151;
  }
  .btn-reset {
    background:#fff;
    border:1px solid #d1d5db;
    padding:10px 18px;
    border-radius:8px;
    font-size:14px;
    font-weight:600;
    color:#374151;
    cursor:pointer;
    height:38px;
  }

  .card {
    background:#fff;
    border-radius:12px;
    border:1px solid #e5e7eb;
    overflow:hidden;
  }

  table { width:100%; border-collapse:collapse; }
  thead th {
    text-align:left;
    font-size:11px;
    letter-spacing:0.04em;
    text-transform:uppercase;
    color:#6b7280;
    font-weight:700;
    padding:16px 24px;
    border-bottom:1px solid #e5e7eb;
  }
  tbody td {
    padding:16px 24px;
    font-size:14px;
    color:#111827;
    border-bottom:1px solid #f1f5f9;
    vertical-align:top;
  }
  tbody tr:last-child td { border-bottom:none; }

  .waktu-cell { white-space:nowrap; color:#374151; }

  .action-badge {
    display:inline-flex;
    align-items:center;
    gap:4px;
    font-size:12px;
    font-weight:700;
    padding:5px 12px;
    border-radius:6px;
    white-space:nowrap;
  }
  .action-upload { background:#dbeafe; color:#1d4ed8; }
  .action-login { background:#dcfce7; color:#166534; }
  .login-square {
    width:12px;
    height:12px;
    border-radius:3px;
    background:#111827;
    display:inline-block;
  }
  .action-hapus { background:#fee2e2; color:#dc2626; }
  .action-edit { background:#fef3c7; color:#92400e; }
  .action-daftar { background:#ede9fe; color:#6d28d9; }

  .detail-title { font-weight:600; color:#111827; }
  .detail-title a { color:#2563eb; text-decoration:none; font-weight:600; }
  .detail-sub { font-size:13px; color:#6b7280; margin-top:2px; }

  .user-cell {
    display:flex;
    align-items:center;
    gap:10px;
    white-space:nowrap;
  }
  .avatar {
    width:30px; height:30px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-weight:700;
    font-size:11px;
    flex-shrink:0;
  }
  .user-name { font-weight:600; color:#111827; }

  .table-footer {
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:16px 24px;
  }
  .table-footer-info { font-size:13px; color:#6b7280; }
  .pagination {
    display:flex;
    align-items:center;
    gap:8px;
  }
  .page-btn {
    width:32px; height:32px;
    border-radius:8px;
    border:1px solid #d1d5db;
    background:#fff;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    font-size:13px;
    color:#374151;
    cursor:pointer;
  }
  .btn-cari {
    background: #0c1a3e;
    color: #fff;
    border: 1px solid #0c1a3e;
    border-radius: 10px;
    padding: 10px 22px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s;
}

.btn-cari:hover {
    background: #16234f;
}
  .page-btn.active {
    background:#111827;
    color:#fff;
    border-color:#111827;
    font-weight:700;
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

    <a href="{{ route('admin.logaktivitas') }}"
   class="nav-item {{ request()->routeIs('admin.logaktivitas') ? 'active' : '' }}">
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
    <h1>📋 Log aktivitas sistem</h1>
    <div class="topbar-note">Hanya admin yang dapat melihat halaman ini</div>
  </div>

  <div class="content">

    <div class="alert-banner">
      🔒 Log tidak dapat dihapus atau diubah oleh siapapun — termasuk admin. Ini adalah catatan permanen aktivitas sistem.
    </div>

    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-number">1.284</div>
        <div class="stat-label">≡ Total aktivitas</div>
      </div>
      <div class="stat-card">
    <div class="stat-number">47</div>

    <div class="stat-label">
        ⬆️ Upload hari ini
    </div>
</div>
      <div class="stat-card">
        <div class="stat-number">8</div>
        <div class="stat-label">👤 User aktif hari ini</div>
      </div>
      <div class="stat-card">
    <div class="stat-number red">3</div>
    <div class="stat-label">🗑️ Hapus hari ini</div>
</div>
    </div>

    <div class="filter-bar">
      <div class="filter-search">
        🔍 <input type="text" placeholder="Cari nama user atau detail...">
      </div>
      <div class="filter-group">
    <label>Jenis Aksi</label>

    <select name="aksi">
        <option value="">Semua</option>
        <option value="login">Login</option>
        <option value="upload">Upload</option>
        <option value="edit">Edit</option>
        <option value="hapus">Hapus</option>
        <option value="daftar">Daftar</option>
    </select>
</div>
      <div class="filter-group">
        <label>Tanggal</label>
        <input type="date" value="2025-06-23">
      </div>
      <button class="btn-cari">Cari</button>
    </div>

    <div class="card">
      <table>
        <thead>
          <tr>
            <th>Waktu</th>
            <th>Aksi</th>
            <th>Detail</th>
            <th>User</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="waktu-cell">23 Jun · 11:42</td>
            <td><span class="action-badge action-upload">⬆ Upload</span></td>
            <td>
              <div class="detail-title">Upload surat masuk — <a href="#">SM/021/VI/2025</a></div>
              <div class="detail-sub">Undangan Rakorda TIK — Nota Dinas</div>
            </td>
            <td>
              <div class="user-cell">
                <div class="avatar" style="background:#166534;">IR</div>
                <span class="user-name">Ipda Rafi</span>
              </div>
            </td>
          </tr>
          <tr>
            <td class="waktu-cell">23 Jun · 11:30</td>
            <td><span class="action-badge action-login"><span class="login-square"></span> Login</span></td>
            <td><div class="detail-title">Login ke sistem</div></td>
            <td>
              <div class="user-cell">
                <div class="avatar" style="background:#581c87;">KS</div>
                <span class="user-name">Kompol Sari</span>
              </div>
            </td>
          </tr>
          <tr>
            <td class="waktu-cell">23 Jun · 10:15</td>
            <td><span class="action-badge action-hapus">🗑️ Hapus</span></td>
            <td>
              <div class="detail-title">Hapus surat keluar — <a href="#">SK/012/VI/2025</a></div>
              <div class="detail-sub">Laporan Operasi — dihapus oleh pemilik</div>
            </td>
            <td>
              <div class="user-cell">
                <div class="avatar" style="background:#1e3a8a;">AD</div>
                <span class="user-name">Bripka Andika</span>
              </div>
            </td>
          </tr>
          <tr>
            <td class="waktu-cell">23 Jun · 09:58</td>
            <td><span class="action-badge action-edit">✎ Edit</span></td>
            <td>
              <div class="detail-title">Edit surat masuk — <a href="#">SM/019/VI/2025</a></div>
              <div class="detail-sub">Permohonan Pengamanan — ubah perihal</div>
            </td>
            <td>
              <div class="user-cell">
                <div class="avatar" style="background:#166534;">IR</div>
                <span class="user-name">Ipda Rafi</span>
              </div>
            </td>
          </tr>
          <tr>
            <td class="waktu-cell">23 Jun · 09:30</td>
            <td><span class="action-badge action-upload">⬆ Upload</span></td>
            <td>
              <div class="detail-title">Upload surat keluar — <a href="#">SK/015/VI/2025</a></div>
              <div class="detail-sub">Laporan Kamtibmas — Nota Dinas Keluar</div>
            </td>
            <td>
              <div class="user-cell">
                <div class="avatar" style="background:#581c87;">KS</div>
                <span class="user-name">Kompol Sari</span>
              </div>
            </td>
          </tr>
          <tr>
            <td class="waktu-cell">23 Jun · 08:45</td>
            <td><span class="action-badge action-login"><span class="login-square"></span> Login</span></td>
            <td><div class="detail-title">Login ke sistem</div></td>
            <td>
              <div class="user-cell">
                <div class="avatar" style="background:#166534;">IR</div>
                <span class="user-name">Ipda Rafi</span>
              </div>
            </td>
          </tr>
          <tr>
            <td class="waktu-cell">23 Jun · 08:30</td>
            <td><span class="action-badge action-upload">⬆ Upload</span></td>
            <td>
              <div class="detail-title">Upload surat masuk — <a href="#">SM/020/VI/2025</a></div>
              <div class="detail-sub">Undangan Rakorda Mabes — Undangan Masuk</div>
            </td>
            <td>
              <div class="user-cell">
                <div class="avatar" style="background:#1e3a8a;">AD</div>
                <span class="user-name">Bripka Andika</span>
              </div>
            </td>
          </tr>
          <tr>
            <td class="waktu-cell">23 Jun · 08:15</td>
            <td><span class="action-badge action-login"><span class="login-square"></span> Login</span></td>
            <td><div class="detail-title">Login ke sistem</div></td>
            <td>
              <div class="user-cell">
                <div class="avatar" style="background:#1e3a8a;">AD</div>
                <span class="user-name">Bripka Andika</span>
              </div>
            </td>
          </tr>
          <tr>
            <td class="waktu-cell">22 Jun · 16:20</td>
            <td><span class="action-badge action-daftar">👤 Daftar</span></td>
            <td>
              <div class="detail-title">Daftar akun baru</div>
              <div class="detail-sub">NRP: 00007 berhasil diverifikasi</div>
            </td>
            <td>
              <div class="user-cell">
                <div class="avatar" style="background:#14532d;">BW</div>
                <span class="user-name">Briptu Wahyu</span>
              </div>
            </td>
          </tr>
          <tr>
            <td class="waktu-cell">22 Jun · 14:55</td>
            <td><span class="action-badge action-upload">⬆ Upload</span></td>
            <td>
              <div class="detail-title">Upload surat masuk — <a href="#">SM/019/VI/2025</a></div>
              <div class="detail-sub">Permohonan Pengamanan — Surat Resmi</div>
            </td>
            <td>
              <div class="user-cell">
                <div class="avatar" style="background:#581c87;">KS</div>
                <span class="user-name">Kompol Sari</span>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <div class="table-footer">
        <div class="table-footer-info">Menampilkan 1–10 dari 1.284</div>
        <div class="pagination">
          <span class="page-btn">‹</span>
          <span class="page-btn active">1</span>
          <span class="page-btn">2</span>
          <span class="page-btn">3</span>
          <span class="page-btn">›</span>
        </div>
      </div>
    </div>

  </div>
</div>

</body>
</html>