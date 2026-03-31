<?php
session_start();
include 'db.php'; 

if($_SESSION['status_login'] != true){
    echo '<script>window.location="login.php"</script>';
}

// Statistik
$jml_siswa     = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM siswa"));
$jml_kategori  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kategori"));
$jml_aspirasi  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi"));

$jml_menunggu  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi WHERE status='Menunggu'"));
$jml_proses    = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi WHERE status='Proses'"));
$jml_selesai   = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi WHERE status='Selesai'"));

$admin_name = isset($_SESSION['admin_global']->username) ? htmlspecialchars($_SESSION['admin_global']->username) : 'Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | SCENTARA Aspirasi</title>
<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">

<style>
.dashboard-header {
    background: linear-gradient(135deg, #2563eb, #1e40af);
    color: #fff;
    padding: 28px 0;
    margin-bottom: 28px;
}

.dashboard-header h3 {
    margin: 0;
    font-size: 26px;
}

.dashboard-header p {
    margin-top: 6px;
    font-size: 14px;
    opacity: 0.9;
}

/* Greeting */
.admin-greeting {
    background: #ffffff;
    padding: 18px 22px;
    border-radius: 8px;
    border-left: 4px solid #2563eb;
    margin-bottom: 28px;
}

.admin-greeting p {
    margin: 0;
    font-size: 14px;
}

/* Section title */
.stats-section-title {
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 16px;
    color: #1f2937;
}

/* Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 18px;
    margin-bottom: 28px;
}

/* Card */
.stat-card {
    background: #fff;
    padding: 22px;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    transition: 0.25s;
    position: relative;
}

.stat-card:hover {
    transform: translateY(-3px);
}

/* isi */
.stat-label {
    font-size: 12px;
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
}

.stat-value {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 4px;
}

.stat-desc {
    font-size: 12px;
    opacity: 0.7;
}

/* warna tetap */
.total-siswa { color: #2563eb; }
.total-kategori { color: #8b5cf6; }
.total-aspirasi { color: #06b6d4; }
.status-menunggu { color: #f59e0b; }
.status-proses { color: #3b82f6; }
.status-selesai { color: #10b981; }

/* quick link */
.quick-links {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px,1fr));
    gap: 16px;
}

.quick-link {
    background: #e0f2fe;
    padding: 18px;
    border-radius: 8px;
    text-align: center;
    transition: 0.25s;
    font-weight: 600;
    color: #1e40af;
}

.quick-link:hover {
    background: #bae6fd;
}

.quick-link-icon {
    font-size: 30px;
    margin-bottom: 6px;
}

.quick-link-text {
    font-size: 13px;
}
</style>
</head>

<body>

<header>
<div class="container">
    <h1><a href="dashboard.php">📊 SCENTARA ASPIRASI</a></h1>
    <ul>
        <li><a href="dashboard.php" class="active">📍 Dashboard</a></li>
        <li><a href="kelola_siswa.php">👥 Siswa</a></li>
        <li><a href="kelola_aspirasi.php">💬 Aspirasi</a></li>
        <li><a href="kelola_kategori.php">🏷️ Kategori</a></li>
        <li><a href="logout.php" style="color:#f87171;">🚪 Logout</a></li>
    </ul>
</div>
</header>

<section class="dashboard-header">
<div class="container">
    <h3>📊 Dashboard</h3>
    <p>Ringkasan data sistem aspirasi</p>
</div>
</section>

<main class="container">

<div class="admin-greeting">
    <p>Halo, <strong><?php echo $admin_name ?></strong> 👋</p>
    <p>Berikut data yang bisa kamu pantau hari ini.</p>
</div>

<h4 class="stats-section-title">📋 Data Utama</h4>
<div class="stats-grid">

<div class="stat-card total-siswa">
    <span class="stat-label">Total Siswa</span>
    <div class="stat-value"><?php echo $jml_siswa ?></div>
    <div class="stat-desc">Siswa yang sudah terdaftar</div>
</div>

<div class="stat-card total-kategori">
    <span class="stat-label">Kategori Aspirasi</span>
    <div class="stat-value"><?php echo $jml_kategori ?></div>
    <div class="stat-desc">Kategori yang tersedia</div>
</div>

<div class="stat-card total-aspirasi">
    <span class="stat-label">Total Aspirasi</span>
    <div class="stat-value"><?php echo $jml_aspirasi ?></div>
    <div class="stat-desc">Aspirasi yang masuk</div>
</div>

</div>

<h4 class="stats-section-title">⏳ Status Aspirasi</h4>
<div class="stats-grid">

<div class="stat-card status-menunggu">
    <span class="stat-label">Menunggu</span>
    <div class="stat-value"><?php echo $jml_menunggu ?></div>
    <div class="stat-desc">Belum diproses</div>
</div>

<div class="stat-card status-proses">
    <span class="stat-label">Diproses</span>
    <div class="stat-value"><?php echo $jml_proses ?></div>
    <div class="stat-desc">Sedang dikerjakan</div>
</div>

<div class="stat-card status-selesai">
    <span class="stat-label">Selesai</span>
    <div class="stat-value"><?php echo $jml_selesai ?></div>
    <div class="stat-desc">Sudah selesai</div>
</div>

</div>

<h4 class="stats-section-title">🔗 Menu Cepat</h4>
<div class="quick-links">

<a href="kelola_siswa.php" class="quick-link">
    <div class="quick-link-icon">👥</div>
    <div class="quick-link-text">Kelola Siswa</div>
</a>

<a href="kelola_aspirasi.php" class="quick-link">
    <div class="quick-link-icon">💬</div>
    <div class="quick-link-text">Kelola Aspirasi</div>
</a>

<a href="kelola_kategori.php" class="quick-link">
    <div class="quick-link-icon">🏷️</div>
    <div class="quick-link-text">Kelola Kategori</div>
</a>

<a href="logout.php" class="quick-link" style="background:#fee2e2;color:#991b1b;">
    <div class="quick-link-icon">🚪</div>
    <div class="quick-link-text">Logout</div>
</a>

</div>

</main>

<footer>
<div class="container">
    <small>© 2026 SCENTARA Aspirasi</small>
</div>
</footer>

</body>
</html>