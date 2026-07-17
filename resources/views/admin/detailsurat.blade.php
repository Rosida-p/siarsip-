<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIARSIP - Detail Surat</title>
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
    width: 220px;
    background: #10182b;
    color: #cbd2e1;
    display: flex;
    flex-direction: column;
    flex-shrink: 0;
  }
  .brand {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 20px 18px;
  }
  .brand-icon {
    width: 54px;
    height: 54px;
    border: 3px solid #f4b400;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
}

.brand-icon img {
    width: 30px;
    height: 30px;
}
  .brand-text .title {
    color: #f0a93a;
    font-weight: 700;
    font-size: 14px;
    letter-spacing: 0.3px;
  }
  .brand-text .subtitle {
    color: #7c8598;
    font-size: 11px;
    margin-top: 1px;
  }

  .nav-section {
    padding: 6px 10px;
  }
  .nav-label {
    font-size: 10px;
    letter-spacing: 0.8px;
    color: #58607a;
    padding: 14px 12px 6px;
    font-weight: 600;
  }
  .nav-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 12px;
    border-radius: 8px;
    font-size: 13.5px;
    color: #b8bfd1;
    cursor: pointer;
    text-decoration: none;
  }
  .nav-item:hover { background: #182140; color: #fff; }
  .nav-item .icon { width: 16px; text-align: center; opacity: 0.85; }

  .sidebar-footer {
    margin-top: auto;
    padding: 14px 16px;
    border-top: 1px solid #1c2540;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: #1a2440;
    border: 1.5px solid #f0a93a;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    color: #f0a93a;
    flex-shrink: 0;
  }
  .user-name { font-size: 13px; font-weight: 600; color: #fff; }
  .user-role { font-size: 11px; color: #f0a93a; }

  /* ---------- MAIN ---------- */
  .main {
    flex: 1;
    padding: 28px 36px;
    max-width: 1440px;
  }

  .page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
  }
  .page-header h1 {
    font-size: 20px;
    font-weight: 700;
    color: #171c28;
  }
  .header-actions { display: flex; gap: 10px; }
  .btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    border: 1px solid #e0e2e8;
    background: #fff;
    color: #2a2f3a;
    cursor: pointer;
  }
  .btn:hover { background: #f5f6f8; }
  .btn-danger { color: #d9483a; border-color: #f3d3cf; }
  .btn-danger:hover { background: #fdf3f2; }
  .btn-dark {
    background: #171c28;
    color: #fff;
    border-color: #171c28;
  }
  .btn-dark:hover { background: #262d3d; }

  .banner {
    background: #fdf6e0;
    border: 1px solid #f3e3ad;
    color: #8a6d1d;
    font-size: 13.5px;
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
  }
  .banner a { color: #2856c9; font-weight: 600; text-decoration: none; }

  .content-grid {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 20px;
    align-items: start;
  }

  .card {
    background: #fff;
    border: 1px solid #e7e9ee;
    border-radius: 10px;
  }

  .surat-card { padding: 22px 24px; }
  .surat-top {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
  }
  .surat-nomor { font-size: 17px; font-weight: 700; color: #171c28; }
  .badge {
    font-size: 11.5px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 20px;
  }
  .badge-masuk { background: #e6effe; color: #2d63d1; }
  .badge-jenis { background: #eef0f4; color: #545b6b; }

  .detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px 40px;
  }
  .field-group { margin-bottom: 18px; }
  .field-label {
    font-size: 10.5px;
    letter-spacing: 0.6px;
    color: #9099ac;
    font-weight: 700;
    margin-bottom: 5px;
  }
  .field-value {
    font-size: 15px;
    font-weight: 700;
    color: #1a1f2b;
  }
  .field-value.link { color: #2856c9; }
  .field-sub {
    font-size: 12.5px;
    color: #9099ac;
    font-weight: 400;
  }
  .tag-pill {
    display: inline-block;
    font-size: 12.5px;
    font-weight: 600;
    color: #3c4152;
    background: #eef0f4;
    padding: 4px 12px;
    border-radius: 20px;
  }

  hr.divider {
    border: none;
    border-top: 1px solid #edeef2;
    margin: 4px 0 18px;
  }

  .riwayat-card { padding: 22px 24px; margin-top: 20px; }
  .riwayat-card h2 { font-size: 16px; font-weight: 700; margin-bottom: 16px; color: #171c28; }
  .riwayat-item {
    display: flex;
    gap: 12px;
    padding-bottom: 16px;
    border-bottom: 1px solid #f1f2f5;
  }
  .riwayat-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #e9edfb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
  }
  .riwayat-title { font-size: 13.5px; font-weight: 700; color: #1a1f2b; }
  .riwayat-meta { font-size: 12.5px; color: #9099ac; margin-top: 2px; }

  /* ---------- FILE PANEL ---------- */
  .file-card { padding: 20px; }
  .file-card h2 { font-size: 15px; font-weight: 700; margin-bottom: 14px; color: #171c28; }
  .file-preview {
    background: #f4f5f8;
    border-radius: 8px;
    height: 300px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    margin-bottom: 14px;
  }
  .file-preview .doc-icon { margin-bottom: 12px; }
  .file-preview .file-name { font-size: 13.5px; font-weight: 700; color: #1a1f2b; }
  .file-preview .file-meta { font-size: 12px; color: #9099ac; margin-top: 3px; }

  .file-actions { display: flex; gap: 10px; }
  .file-actions .btn { flex: 1; justify-content: center; }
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
      <a class="nav-item"><span class="icon">📊</span>Dashboard</a>
      <a class="nav-item"><span class="icon">🗂️</span>Arsip Surat</a>
      <a class="nav-item"><span class="icon">📋</span>Laporan</a>
    </nav>

    <div class="nav-label">ADMIN</div>
    <nav class="nav-section" style="padding-top:0;">
      <a class="nav-item"><span class="icon">👥</span>Kelola User</a>
      <a class="nav-item"><span class="icon">📄</span>Log Aktivitas</a>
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
    <div class="page-header">
      <h1>Detail Surat — SM/020/VI/2025</h1>
      <div class="header-actions">
        <button class="btn">✏️ Edit</button>
        <button class="btn btn-danger">🗑️ Hapus</button>
        <button class="btn">← Kembali</button>
      </div>
    </div>

    <div class="banner">
      ⭐ Kamu yang mengupload surat ini — <a href="#">kamu bisa edit dan hapus.</a>
    </div>

    <div class="content-grid">
      <!-- LEFT COLUMN -->
      <div>
        <div class="card surat-card">
          <div class="surat-top">
            <span class="surat-nomor">SM/020/VI/2025</span>
            <span class="badge badge-masuk">📥 Masuk</span>
            <span class="badge badge-jenis">Undangan</span>
          </div>

          <hr class="divider" style="margin-top:-6px;">

          <div class="detail-grid">
            <div>
              <div class="field-group">
                <div class="field-label">PENGIRIM</div>
                <div class="field-value">Mabes Polri</div>
              </div>
              <div class="field-group">
                <div class="field-label">PERIHAL</div>
                <div class="field-value">Undangan Rapat Koordinasi Nasional Bidang TIK</div>
              </div>
              <div class="field-group" style="margin-bottom:0;">
                <div class="field-label">DIUPLOAD OLEH</div>
                <div class="field-value link">Bripka Andika <span class="field-sub">· 23 Jun 08:15</span></div>
              </div>
            </div>
            <div>
              <div class="field-group">
                <div class="field-label">TANGGAL TERIMA</div>
                <div class="field-value">23 Juni 2025</div>
              </div>
              <div class="field-group" style="margin-bottom:0;">
                <div class="field-label">JENIS</div>
                <span class="tag-pill">Biasa</span>
              </div>
            </div>
          </div>
        </div>

        <div class="card riwayat-card">
          <h2>Riwayat</h2>
          <div class="riwayat-item" style="border-bottom:none; padding-bottom:0;">
            <div class="riwayat-icon">📥</div>
            <div>
              <div class="riwayat-title">Surat diarsip ke sistem</div>
              <div class="riwayat-meta">Ipda Rafi · 23 Jun 08:15</div>
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT COLUMN -->
      <div class="card file-card">
        <h2>File Surat</h2>
        <div class="file-preview">
          <svg class="doc-icon" width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6 2C4.9 2 4 2.9 4 4V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V8L14 2H6Z" stroke="#7b8296" stroke-width="1.4" stroke-linejoin="round"/>
            <path d="M14 2V8H20" stroke="#7b8296" stroke-width="1.4" stroke-linejoin="round"/>
            <line x1="8" y1="13" x2="16" y2="13" stroke="#7b8296" stroke-width="1.4" stroke-linecap="round"/>
            <line x1="8" y1="17" x2="13" y2="17" stroke="#7b8296" stroke-width="1.4" stroke-linecap="round"/>
          </svg>
          <div class="file-name">undangan-rakorda.pdf</div>
          <div class="file-meta">2.4 MB · PDF</div>
        </div>
        <div class="file-actions">
          <button class="btn btn-dark">▶️ Preview</button>
          <button class="btn">⬇️ Download</button>
        </div>
      </div>
    </div>
  </main>

</body>
</html>