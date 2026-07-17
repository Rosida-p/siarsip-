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
    position: fixed;
    top: 0;
    left: 0;

    width:220px;
    height:100vh;

    background:#0f172a;
    color:#cbd5e1;

    display:flex;
    flex-direction:column;
    overflow-y:auto;
}
  .sidebar-brand {
    display:flex;
    align-items:center;
    gap:10px;
    padding:20px 18px;
    border-bottom:1px solid rgba(255,255,255,0.08);
  }
 .brand-icon {
    width:54px;
    height:54px;
    border:3px solid #f5b942;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
    overflow:hidden;
}

.brand-icon img{
    width:30px;
    height:30px;
    object-fit:contain;
}
  .brand-text .title { color:#f5b942; font-weight:700; font-size:14px; line-height:1.3; }
  .brand-text .subtitle { color:#94a3b8; font-size:11px; }
 
  .nav-section { padding:14px 0; }
  .nav-item {
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px 20px;
    font-size:14px;
    color:#cbd5e1;
    text-decoration:none;
    cursor:pointer;
  }
  .nav-item:hover { background:rgba(255,255,255,0.04); }
  .nav-icon-doc { display:inline-flex; align-items:center; }
  .nav-item.active {
    background:#1e3a8a;
    color:#fff;
    font-weight:600;
    border-radius:6px;
    margin:0 8px;
    padding:10px 12px;
    width:calc(100% - 16px);
  }
 
  .nav-label {
    font-size:11px;
    letter-spacing:0.06em;
    color:#64748b;
    padding:14px 20px 6px;
    text-transform:uppercase;
    font-weight:600;
  }
 
  .sidebar-spacer { flex:1; }
 
  .sidebar-user {
    display:flex;
    align-items:center;
    gap:10px;
    padding:16px 18px;
    border-top:1px solid rgba(255,255,255,0.08);
  }
  .avatar-small {
    width:36px; height:36px;
    border-radius:50%;
    border:2px solid #f5b942;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
    font-size:13px;
    color:#f5b942;
  }
  .sidebar-user .name { font-size:13px; font-weight:700; color:#fff; }
  .sidebar-user .role { font-size:11px; color:#f5b942; }
 
  /* Main content */
  .main {
    flex: 1;
    display: flex;
    flex-direction: column;

    margin-left: 220px;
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
 
  .content { padding:24px 32px; max-width:1900px; }
 
  .section-title {
    display:flex;
    align-items:center;
    gap:8px;
    font-weight:700;
    font-size:15px;
    color:#111827;
    margin-bottom:14px;
  }
 
  .info-banner {
    background:#eff6ff;
    border:1px solid #bfdbfe;
    border-radius:10px;
    padding:12px 18px;
    font-size:14px;
    color:#1d4ed8;
    margin-bottom:20px;
  }
 
  .card {
    background:#fff;
    border-radius:12px;
    border:1px solid #e5e7eb;
    padding:20px 24px;
    margin-bottom:20px;
  }
 
  .card-title {
    font-weight:700;
    font-size:15px;
    color:#111827;
    margin-bottom:16px;
  }
 
  .form-row {
    display:flex;
    gap:20px;
    margin-bottom:16px;
  }
  .form-group { flex:1; }
  .form-group label {
    display:block;
    font-size:11px;
    font-weight:700;
    letter-spacing:0.03em;
    color:#6b7280;
    text-transform:uppercase;
    margin-bottom:6px;
  }
  .form-group label .req { color:#dc2626; }
  .form-group input {
    width:100%;
    padding:10px 14px;
    border-radius:8px;
    border:1px solid #d1d5db;
    font-size:14px;
    color:#374151;
  }
  .form-group input::placeholder { color:#9ca3af; }
 
  .form-actions {
    display:flex;
    justify-content:flex-end;
    gap:12px;
    margin-top:8px;
  }
  .btn-batal {
    background:#fff;
    border:1px solid #d1d5db;
    padding:10px 20px;
    border-radius:8px;
    font-size:14px;
    font-weight:600;
    color:#374151;
    cursor:pointer;
  }
  .btn-simpan {
    background:#111827;
    color:#fff;
    border:none;
    padding:10px 20px;
    border-radius:8px;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
  }
 
  .table-wrap { overflow-x:auto; }
  table { width:100%; border-collapse:collapse; }
  thead th {
    text-align:left;
    font-size:11px;
    letter-spacing:0.04em;
    text-transform:uppercase;
    color:#6b7280;
    font-weight:700;
    padding:0 24px 12px;
    border-bottom:1px solid #e5e7eb;
  }
  tbody td {
    padding:16px 24px;
    font-size:14px;
    color:#111827;
    border-bottom:1px solid #f1f5f9;
  }
  tbody tr:last-child td { border-bottom:none; }
  tbody tr.highlight { background:#fefce8; }
  .name-bold { font-weight:700; }
 
  .status-badge {
    display:inline-flex;
    align-items:center;
    gap:4px;
    font-size:12px;
    font-weight:600;
    padding:5px 12px;
    border-radius:999px;
  }
  .status-done { background:#dcfce7; color:#166534; }
  .status-pending { background:#f1f5f9; color:#64748b; }
 
  .icon-btn {
    width:32px; height:32px;
    border-radius:8px;
    border:1px solid #d1d5db;
    background:#fff;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
    color:#9ca3af;
  }
 
  .table-summary {
    padding:16px 24px 4px;
    font-size:13px;
    color:#6b7280;
  }
  .table-summary b { color:#111827; }
 
  .card-header-row {
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 24px 20px;
  }
  .card-header-row .section-title { margin-bottom:0; }
  .search-input-small {
    padding:9px 14px;
    border-radius:8px;
    border:1px solid #d1d5db;
    font-size:14px;
    color:#374151;
    width:220px;
  }
 
  .badge-admin {
    background:#fde68a;
    color:#92400e;
    font-size:12px;
    font-weight:700;
    padding:5px 14px;
    border-radius:999px;
  }
  .role-staff { color:#111827; font-size:14px; }
  .btn-hapus {
    background:#fff;
    border:1px solid #fecaca;
    color:#dc2626;
    font-size:13px;
    font-weight:600;
    padding:7px 14px;
    border-radius:8px;
    cursor:pointer;
    white-space:nowrap;
  }
  .dash { color:#9ca3af; }
 
  .card.plain { padding:20px 0 8px; }
</style>
</head>
<body>
 
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">
            <img src="{{ asset('img/logo.png') }}" alt="Logo SIARSIP">
        </div>

        <div class="brand-text">
            <div class="title">SIARSIP</div>
            <div class="subtitle">Bidtik Polda Lampung</div>
        </div>
    </div>
 
  <div class="nav-section">
    <a class="nav-item" href="#">📊 Dashboard</a>
    <a class="nav-item" href="#">
      <span class="nav-icon-doc">
        <svg width="18" height="18" viewBox="0 0 24 24">
          <path d="M5 3h9l5 5v12a1.5 1.5 0 0 1-1.5 1.5h-12A1.5 1.5 0 0 1 4 20V4.5A1.5 1.5 0 0 1 5.5 3z" fill="#f5b942"/>
          <path d="M14 3v4.5A1.5 1.5 0 0 0 15.5 9H19z" fill="#e0982f"/>
        </svg>
      </span>
      Arsip Surat
    </a>
    <a class="nav-item" href="#">📋 Laporan</a>
 
    <div class="nav-label">Admin</div>
    <a class="nav-item active" href="#">👥 Kelola User</a>
    <a class="nav-item" href="#">📄 Log Aktivitas</a>
  </div>
 
  <div class="sidebar-spacer"></div>
 
  <div class="sidebar-user">
    <div class="avatar-small">AD</div>
    <div>
      <div class="name">Bripka Andika</div>
      <div class="role">Admin</div>
    </div>
  </div>
</aside> 
 
<div class="main">
  <div class="topbar">
    <h1>👥 Kelola User</h1>
    <button class="btn-kembali">← Kembali</button>
  </div>
 
  <div class="content">
 
    <div class="section-title">
      <span class="nav-icon-doc">
        <svg width="18" height="18" viewBox="0 0 24 24">
          <path d="M5 3h9l5 5v12a1.5 1.5 0 0 1-1.5 1.5h-12A1.5 1.5 0 0 1 4 20V4.5A1.5 1.5 0 0 1 5.5 3z" fill="#f5b942"/>
          <path d="M14 3v4.5A1.5 1.5 0 0 0 15.5 9H19z" fill="#e0982f"/>
        </svg>
      </span>
      Daftar NRP Anggota Bidtik
    </div>
 
    <div class="info-banner">
      ℹ️ Hanya NRP yang terdaftar di sini yang bisa membuat akun. Tambah NRP saat ada anggota baru masuk Bidtik.
    </div>
 
    <div class="card">
      <div class="card-title">Tambah NRP Baru</div>
      <div class="form-row">
        <div class="form-group">
          <label>NRP <span class="req">*</span></label>
          <input type="text" placeholder="Nomor Registrasi Polisi">
        </div>
        <div class="form-group">
          <label>Nama Anggota <span class="req">*</span></label>
          <input type="text" placeholder="Nama lengkap">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Pangkat</label>
          <input type="text" placeholder="Brigadir, Ipda, dll">
        </div>
        <div class="form-group">
          <label>Jabatan</label>
          <input type="text" placeholder="Staff TIK, Kasubbid, dll">
        </div>
      </div>
      <div class="form-actions">
        <button class="btn-batal">Batal</button>
        <button class="btn-simpan">✓ Simpan NRP</button>
      </div>
    </div>
 
    <div class="card plain">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th style="padding-left:24px;">NRP</th>
              <th>Nama Anggota</th>
              <th>Pangkat</th>
              <th>Status Akun</th>
              <th style="padding-right:24px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td style="padding-left:24px;">00001</td>
              <td class="name-bold">Bripka Andika Saputra</td>
              <td>Bripka</td>
              <td><span class="status-badge status-done">✓ Sudah daftar</span></td>
              <td style="padding-right:24px;">
             <span class="icon-btn">🗑️</span>
             </td>
            </tr>
            <tr>
              <td style="padding-left:24px;">00005</td>
              <td class="name-bold">Ipda Rafi Firmansyah</td>
              <td>Ipda</td>
              <td><span class="status-badge status-done">✓ Sudah daftar</span></td>
              <td style="padding-right:24px;">
              <span class="icon-btn">🗑️</span>
             </td>
            </tr>
            <tr>
              <td style="padding-left:24px;">00004</td>
              <td class="name-bold">Kompol Sari Dewi</td>
              <td>Kompol</td>
              <td><span class="status-badge status-done">✓ Sudah daftar</span></td>
              <td style="padding-right:24px;">
            <span class="icon-btn">🗑️</span>
            </td>
            <tr class="highlight">
              <td style="padding-left:24px;">00008</td>
              <td class="name-bold">Brigadir Doni Pratama</td>
              <td>Brigadir</td>
              <td><span class="status-badge status-pending">○ Belum daftar</span></td>
              <td style="padding-right:24px;">
              <span class="icon-btn">🗑️</span>
            </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="table-summary">
        <b>4</b> NRP terdaftar · <b>3</b> sudah membuat akun · 1 belum daftar
      </div>
    </div>
 
    <div class="card plain">
      <div class="card-header-row">
        <div class="section-title">👤 Akun User Aktif</div>
        <input class="search-input-small" type="text" placeholder="Cari nama...">
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th style="padding-left:24px;">Nama</th>
              <th>NRP</th>
              <th>Role</th>
              <th>Daftar</th>
              <th style="padding-right:24px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td style="padding-left:24px;" class="name-bold">Bripka Andika Saputra</td>
              <td>00001</td>
              <td><span class="badge-admin">Admin</span></td>
              <td>1 Jan 2025</td>
              <td style="padding-right:24px;"><span class="dash">—</span></td>
            </tr>
            <tr>
              <td style="padding-left:24px;" class="name-bold">Ipda Rafi Firmansyah</td>
              <td>00005</td>
              <td><span class="role-staff">Staff</span></td>
              <td>12 Mar 2025</td>
              <td style="padding-right:24px;"><button class="btn-hapus">🗑 Hapus</button></td>
            </tr>
            <tr>
              <td style="padding-left:24px;" class="name-bold">Kompol Sari Dewi</td>
              <td>00004</td>
              <td><span class="role-staff">Staff</span></td>
              <td>18 Mar 2025</td>
              <td style="padding-right:24px;"><button class="btn-hapus">🗑 Hapus</button></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
 
  </div>
</div>
 
</body>
</html>