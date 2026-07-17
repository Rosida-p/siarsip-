<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIARSIP - Arsip Surat</title>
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
  .sidebar{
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
    z-index:1000;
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
    color:#e8b93b;
    font-weight:700;
    font-size:15px;
    letter-spacing:0.5px;
}
  .brand-text .subtitle {
    font-size:11px;
    color:#b9c0d4;
    line-height:1.3;
}
  .brand-toggle {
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
  .main{
    margin-left:230px;
    padding:28px 36px;
}

  .topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;

    background: #fff;
    border: 1px solid #e7e9ee;
    border-radius: 10px;

    padding: 18px 20px;
    margin-bottom: 20px;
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
  .btn-gold {
    background: #e0a63a;
    color: #241a04;
    border-color: #e0a63a;
    font-weight: 700;
  }
  .btn-gold:hover { background: #d19a30; }
  .btn-dark {
    background: #171c28;
    color: #fff;
    border-color: #171c28;
  }
  .btn-dark:hover { background: #262d3d; }

  .content {
    padding: 0;
}

  /* ---------- FILTER BAR ---------- */
  .filter-card {
    background: #fff;
    border: 1px solid #e7e9ee;
    border-radius: 10px;
    padding: 18px 20px;
    margin-bottom: 20px;
  }
  .filter-row {
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .search-box {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px solid #e2e4ea;
    border-radius: 8px;
    padding: 9px 14px;
    color: #9099ac;
    font-size: 13.5px;
  }
  .search-box input {
    border: none;
    outline: none;
    flex: 1;
    font-size: 13.5px;
    color: #1f2430;
  }
  .search-box .clear-x { cursor: pointer; color: #b7bccb; }

  .filter-toggle-group {
    display: flex;
    gap: 6px;
    flex-shrink: 0;
  }
  .toggle-btn {
    padding: 9px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    border: 1px solid #e0e2e8;
    background: #fff;
    color: #545b6b;
    cursor: pointer;
    white-space: nowrap;
  }
  .toggle-btn.active {
    background: #171c28;
    color: #fff;
    border-color: #171c28;
  }

  .kategori-select {
    flex-shrink: 0;
    text-align: right;
  }
  .kategori-select .field-label {
    font-size: 10px;
    letter-spacing: 0.6px;
    color: #9099ac;
    font-weight: 700;
    margin-bottom: 5px;
  }
  select {
    padding: 8px 12px;
    border-radius: 8px;
    border: 1px solid #e2e4ea;
    font-size: 13px;
    color: #2a2f3a;
    background: #fff;
  }

  .filter-row-2 {
    display: flex;
    align-items: flex-end;
    gap: 12px;
    margin-top: 16px;
  }
  .month-field .field-label {
    font-size: 10px;
    letter-spacing: 0.6px;
    color: #9099ac;
    font-weight: 700;
    margin-bottom: 5px;
  }
  .month-field input[type="month"] {
    padding: 8px 12px;
    border-radius: 8px;
    border: 1px solid #e2e4ea;
    font-size: 13px;
    color: #2a2f3a;
  }

  /* ---------- TABLE CARD ---------- */
  .table-card {
    background: #f4f5f8;
    border: 1px solid #e7e9ee;
    border-radius: 10px;
    overflow: hidden;
  }
  .table-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 20px;
  }
  .table-title { font-size: 14.5px; font-weight: 700; color: #1a1f2b; }
  .export-actions { display: flex; gap: 10px; }

  .table-wrap {
    overflow-x: auto;
    background: #fff;
    margin: 0 1px;
  }
  table {
    width: 100%;
    border-collapse: collapse;
  }
  thead th {
    text-align: left;
    font-size: 10.5px;
    letter-spacing: 0.5px;
    color: #9099ac;
    font-weight: 700;
    padding: 10px 16px;
    border-bottom: 1px solid #edeef2;
    white-space: nowrap;
  }
  tbody td {
    padding: 16px;
    font-size: 13.5px;
    color: #2a2f3a;
    border-bottom: 1px solid #f1f2f5;
    white-space: nowrap;
  }
  tbody tr:last-child td { border-bottom: none; }

  .no-surat { color: #2856c9; font-weight: 700; }

  .pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 12px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 20px;
  }
  .pill-masuk { background: #e6effe; color: #2d63d1; }
  .pill-keluar { background: #fdf1d8; color: #a9740e; }
  .pill-undangan { background: #eef0f4; color: #545b6b; }
  .pill-laporan { background: #e6effe; color: #2d63d1; }
  .pill-suratresmi { background: #f2ecfc; color: #7440c7; }
  .pill-notadinas { background: #fdf1d8; color: #a9740e; }
  .pill-saya { background: #fdf6e0; color: #a9740e; }

  .status-pill {
    display: inline-block;
    font-size: 12px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 20px;
  }
  .status-diproses { background: #fdf1d8; color: #a9740e; }
  .status-dikirim { background: #e6effe; color: #2d63d1; }
  .status-masuk { background: #e6effe; color: #2d63d1; }
  .status-selesai { background: #e2f6e9; color: #1c8a4b; }

  .aksi-cell { display: flex; gap: 6px; }
  .icon-btn {
    width: 28px;
    height: 28px;
    border-radius: 6px;
    border: 1px solid #e2e4ea;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 12.5px;
  }
  .icon-btn:hover { background: #f5f6f8; }
  .icon-btn.edit { border-color: #f3e3ad; color: #b8860b; background: #fffcf0; }
  .icon-btn.delete { border-color: #f3d3cf; color: #d9483a; background: #fdf7f6; }

  .table-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    background: #fff;
  }
  .kategori-dropdown{
    width:180px;
    height:40px;
    border:1px solid #dcdfe6;
    border-radius:8px;
    padding:0 12px;
    font-size:14px;
    background:#fff;
    cursor:pointer;
}
  .table-footer .count { font-size: 12.5px; color: #9099ac; }
  .pagination { display: flex; gap: 6px; }
  .page-btn {
    width: 30px;
    height: 30px;
    border-radius: 7px;
    border: 1px solid #e2e4ea;
    background: #fff;
    font-size: 12.5px;
    font-weight: 600;
    color: #545b6b;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .page-btn.active { background: #171c28; color: #fff; border-color: #171c28; }
  .page-btn:hover:not(.active) { background: #f5f6f8; }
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

</nav>
</nav>

<div class="nav-label">ADMIN</div>

<nav class="nav-section" style="padding-top:0;">

    <a href="{{ route('admin.logaktivitas') }}" class="nav-item">
        <span class="icon">📄</span>Log Aktivitas
    </a>

    <a href="{{ route('admin.kelolauser') }}" class="nav-item">
        <span class="icon">👥</span>Kelola User
    </a>

</nav>

   <div class="sidebar-footer">
    <div class="avatar">AD</div>
    <div>
        <div class="uname">Bripka Andika</div>
        <div class="urole">Admin</div>
    </div>
</div>
  </aside>

  <!-- MAIN -->
  <main class="main">
    <div class="topbar">
      <h1>🗂️ Arsip Surat</h1>
      
    </div>

    <div class="content">
      <!-- FILTER -->
      <div class="filter-card">
        <div class="filter-row">
          <div class="search-box">
            <span>🔍</span>
            <input type="text" id="searchInput" placeholder="Cari perihal, nomor, pengirim...">
            <span class="clear-x">✕</span>
          </div>
          <div class="filter-toggle-group">
    <button id="btnSemua" class="toggle-btn active">Semua</button>
    <button id="btnMasuk" class="toggle-btn">📥 Masuk</button>
    <button id="btnKeluar" class="toggle-btn">📤 Keluar</button>
</div>
          <div class="kategori-select">
    <div class="field-label">KATEGORI</div>

    <select id="kategoriFilter" name="kategori" class="kategori-dropdown">
        <option value="">Semua</option>
        <option>SPRIN</option>
        <option>NOTA DINAS</option>
        <option>SURAT BIASA</option>
        <option>TELEGRAM</option>
        <option>BERITA ACARA</option>
        <option>SURAT CUTI / IZIN</option>
        <option>BA MASUK</option>
        <option>TR MABES</option>
        <option>REKOMENDASI</option>
        <option>SKEP</option>
        <option>BPJS</option>
    </select>
</div>
        </div>

       <div class="filter-row-2">

    <div class="month-field">
        <div class="field-label">BULAN</div>
        <input type="month" value="2025-06">
    </div>

    <button id="btnCari" class="btn btn-dark">Cari</button>

</div>

</div> <!-- penutup filter-card -->

      <!-- TABLE -->
      <div class="table-card">
        <div class="table-header">
          <div class="table-title">240 surat terarsip</div>
          <div class="export-actions">
            <button class="btn">📄 PDF</button>
            <button class="btn">📊 Excel</button>
          </div>
        </div>

        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>NO SURAT</th>
                <th>JENIS</th>
                <th>TGL</th>
                <th>PENGIRIM / TUJUAN</th>
                <th>PERIHAL</th>
                <th>KATEGORI</th>
                <th>DIUPLOAD</th>
                <th>AKSI</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <tr data-jenis="masuk" data-kategori="Undangan">
                 <td class="no-surat">SM/020/VI/2025</td>
                <td><span class="pill pill-masuk">📥 Masuk</span></td>
                <td>23 Jun</td>
                <td>Mabes Polri</td>
                <td>Undangan Rakorda TIK</td>
                <td><span class="pill pill-undangan">Undangan</span></td>
                <td><span class="pill pill-saya">⭐ Saya</span></td>
                <td>
                  <div class="aksi-cell">
                    <div class="icon-btn">👁</div>
                    <div class="icon-btn edit">✏️</div>
                    <div class="icon-btn delete">🗑️</div>
                  </div>
                </td>
              </tr>
              <tr>
                <tr data-jenis="keluar" data-kategori="Laporan">
               <td class="no-surat">SK/015/VI/2025</td>
                <td><span class="pill pill-keluar">📤 Keluar</span></td>
                <td>23 Jun</td>
                <td>Mabes Polri</td>
                <td>Laporan Operasi Kamtibmas</td>
                <td><span class="pill pill-laporan">Laporan</span></td>
                <td>Bripka Andika</td>
                
                <td>
                  <div class="aksi-cell">
                    <div class="icon-btn">👁</div>
                  </div>
                </td>
              </tr>
              <tr>
                <tr data-jenis="masuk" data-kategori="Surat Resmi">
                <td class="no-surat">SM/019/VI/2025</td>
                <td><span class="pill pill-masuk">📥 Masuk</span></td>
                <td>22 Jun</td>
                <td>Gubernur Lampung</td>
                <td>Permohonan Pengamanan Acara</td>
                <td><span class="pill pill-suratresmi">Surat Resmi</span></td>
                <td><span class="pill pill-saya">⭐ Saya</span></td>
                <td>
                  <div class="aksi-cell">
                    <div class="icon-btn">👁</div>
                    <div class="icon-btn edit">✏️</div>
                    <div class="icon-btn delete">🗑️</div>
                  </div>
                </td>
              </tr>
              <tr>
                <tr data-jenis="masuk" data-kategori="Nota Dinas">
               <td class="no-surat">SM/018/VI/2025</td>
                <td><span class="pill pill-masuk">📥 Masuk</span></td>
                <td>21 Jun</td>
                <td>Kemenkes RI</td>
                <td>Edaran Protokol Kesehatan</td>
                <td><span class="pill pill-notadinas">Nota Dinas</span></td>
                <td>Kompol Sari</td>
                
                <td>
                  <div class="aksi-cell">
                    <div class="icon-btn">👁</div>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

                <div class="table-footer">
          <div class="count">1–4 dari 240</div>
          <div class="pagination">
            <div class="page-btn">‹</div>
            <div class="page-btn active">1</div>
            <div class="page-btn">2</div>
            <div class="page-btn">3</div>
            <div class="page-btn">›</div>
          </div>
        </div>
      </div>
    </div>
  </main>

<script>
const rows = document.querySelectorAll("tbody tr");

const btnSemua = document.getElementById("btnSemua");
const btnMasuk = document.getElementById("btnMasuk");
const btnKeluar = document.getElementById("btnKeluar");

const btnCari = document.getElementById("btnCari");
const searchInput = document.getElementById("searchInput");
const kategoriFilter = document.getElementById("kategoriFilter");

function filterSurat(jenis){

    rows.forEach(row=>{

        if(jenis==="semua"){
            row.style.display="";
        }else{
            row.style.display =
                row.dataset.jenis===jenis ? "" : "none";
        }

    });

    document.querySelectorAll(".toggle-btn").forEach(btn=>{
        btn.classList.remove("active");
    });

    if(jenis==="semua") btnSemua.classList.add("active");
    if(jenis==="masuk") btnMasuk.classList.add("active");
    if(jenis==="keluar") btnKeluar.classList.add("active");
}

btnSemua.onclick = ()=> filterSurat("semua");
btnMasuk.onclick = ()=> filterSurat("masuk");
btnKeluar.onclick = ()=> filterSurat("keluar");

btnCari.onclick = function(){

    const keyword = searchInput.value.toLowerCase();
    const kategori = kategoriFilter.value.toLowerCase();

    rows.forEach(row=>{

        const text = row.innerText.toLowerCase();
        const kategoriRow = row.dataset.kategori.toLowerCase();

        const cocokKeyword =
            keyword === "" || text.includes(keyword);

        const cocokKategori =
            kategori === "" || kategoriRow === kategori;

        if(cocokKeyword && cocokKategori){
            row.style.display = "";
        }else{
            row.style.display = "none";
        }

    });

};

searchInput.addEventListener("keypress", function(e){

    if(e.key === "Enter"){
        btnCari.click();
    }

});

</script>

</body>
</html>