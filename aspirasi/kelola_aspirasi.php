<?php
session_start();
include 'db.php';

if($_SESSION['status_login'] != true){
    echo '<script>window.location="login.php"</script>';
}

// ambil filter
$status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$tanggal = isset($_GET['tanggal']) ? mysqli_real_escape_string($conn, $_GET['tanggal']) : '';
$bulan = isset($_GET['bulan']) ? mysqli_real_escape_string($conn, $_GET['bulan']) : '';
$nis = isset($_GET['nis']) ? mysqli_real_escape_string($conn, $_GET['nis']) : '';
$kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($conn, $_GET['kategori']) : '';

$where = "WHERE 1=1 ";

// filter
if($status != '') $where .= "AND a.status = '$status' ";
if($search != '') $where .= "AND s.nis LIKE '%$search%' ";
if($tanggal != '') $where .= "AND DATE(ia.tanggal) = '$tanggal' ";
if($bulan != '') $where .= "AND DATE_FORMAT(ia.tanggal, '%Y-%m') = '$bulan' ";
if($nis != '') $where .= "AND s.nis = '$nis' ";
if($kategori != '') $where .= "AND ia.id_kategori = '$kategori' ";

// query
$query = mysqli_query($conn, "
    SELECT a.*, ia.*, s.kelas, k.ket_kategori
    FROM aspirasi a
    JOIN input_aspirasi ia ON a.id_pelaporan = ia.id_pelaporan
    JOIN siswa s ON ia.nis = s.nis
    JOIN kategori k ON ia.id_kategori = k.id_kategori
    $where
    ORDER BY a.id_aspirasi DESC
");

// dropdown
$siswa_list = mysqli_query($conn, "SELECT nis, kelas FROM siswa ORDER BY nis");
$kategori_list = mysqli_query($conn, "SELECT * FROM kategori");

// summary
$total_menunggu = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi WHERE status='Menunggu'"));
$total_proses   = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi WHERE status='Proses'"));
$total_selesai  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi WHERE status='Selesai'"));
$total_all = $total_menunggu + $total_proses + $total_selesai;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Kelola Aspirasi | SCENTARA</title>
<link rel="stylesheet" href="css/style.css">

<style>
.filter-section {
    background: #f9fafb;
    padding: 18px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px,1fr));
    gap: 12px;
    margin-bottom: 12px;
}

.filter-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.summary-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px,1fr));
    gap: 12px;
    margin-bottom: 20px;
}

.summary-card {
    padding: 14px;
    border-radius: 8px;
    background: #e0f2fe;
}

.summary-card .label {
    font-size: 12px;
}

.summary-card .value {
    font-size: 22px;
    font-weight: bold;
    margin-top: 4px;
}

.table-wrapper {
    overflow-x: auto;
}

.table tbody tr:hover {
    background: #f0f9ff;
}

.status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
}

.status-menunggu { background:#fde68a; }
.status-proses { background:#93c5fd; }
.status-selesai { background:#a7f3d0; }

.actions-group {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    justify-content: center;
}

.empty-state {
    text-align: center;
    padding: 40px;
    color: #9ca3af;
}
</style>
</head>

<body>

<header>
<div class="container">
    <h1><a href="dashboard.php">📊 SCENTARA ASPIRASI</a></h1>
    <ul>
        <li><a href="dashboard.php">📍 Dashboard</a></li>
        <li><a href="kelola_siswa.php">👥 Siswa</a></li>
        <li><a href="kelola_aspirasi.php" class="active">💬 Aspirasi</a></li>
        <li><a href="kelola_kategori.php">🏷️ Kategori</a></li>
        <li><a href="logout.php" style="color:#f87171;">🚪 Logout</a></li>
    </ul>
</div>
</header>

<div class="section">
<div class="container">

<h3>📋 Data Aspirasi</h3>

<div class="box">

<!-- FILTER -->
<form method="GET" class="filter-section">
    <h4>🔍 Filter</h4>

    <div class="filter-grid">
        <select name="status" class="input-control">
            <option value="">Semua Status</option>
            <option value="Menunggu" <?= ($status=='Menunggu')?'selected':''; ?>>⏳ Menunggu</option>
            <option value="Proses" <?= ($status=='Proses')?'selected':''; ?>>⚙️ Proses</option>
            <option value="Selesai" <?= ($status=='Selesai')?'selected':''; ?>>✅ Selesai</option>
        </select>

        <select name="nis" class="input-control">
            <option value="">Semua Siswa</option>
            <?php while($s = mysqli_fetch_array($siswa_list)){ ?>
            <option value="<?= $s['nis'] ?>" <?= ($nis==$s['nis'])?'selected':''; ?>>
                <?= $s['nis'] ?> (<?= $s['kelas'] ?>)
            </option>
            <?php } ?>
        </select>

        <select name="kategori" class="input-control">
            <option value="">Semua Kategori</option>
            <?php while($k = mysqli_fetch_array($kategori_list)){ ?>
            <option value="<?= $k['id_kategori'] ?>" <?= ($kategori==$k['id_kategori'])?'selected':''; ?>>
                <?= $k['ket_kategori'] ?>
            </option>
            <?php } ?>
        </select>
    </div>

    <div class="filter-grid">
        <input type="date" name="tanggal" value="<?= $tanggal ?>" class="input-control">
        <input type="month" name="bulan" value="<?= $bulan ?>" class="input-control">
        <input type="text" name="search" placeholder="Cari NIS..." value="<?= $search ?>" class="input-control">
    </div>

    <div class="filter-buttons">
        <button class="btn" style="background:#2563eb;">🔎 Tampilkan</button>
        <a href="kelola_aspirasi.php" class="btn" style="background:#6b7280;">Reset</a>
    </div>
</form>

<!-- SUMMARY -->
<div class="summary-cards">
    <div class="summary-card">
        <div class="label">Selesai</div>
        <div class="value"><?= $total_selesai ?></div>
    </div>
    <div class="summary-card">
        <div class="label">Proses</div>
        <div class="value"><?= $total_proses ?></div>
    </div>
    <div class="summary-card">
        <div class="label">Menunggu</div>
        <div class="value"><?= $total_menunggu ?></div>
    </div>
    <div class="summary-card">
        <div class="label">Total</div>
        <div class="value"><?= $total_all ?></div>
    </div>
</div>

<!-- TABLE -->
<div class="table-wrapper">
<table class="table">
<thead>
<tr>
    <th>No</th>
    <th>NIS</th>
    <th>Kelas</th>
    <th>Kategori</th>
    <th>Status</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php 
$no = 1;
if(mysqli_num_rows($query) > 0){
while($row = mysqli_fetch_array($query)){
$status_class = 'status-menunggu';
if($row['status']=='Proses') $status_class='status-proses';
elseif($row['status']=='Selesai') $status_class='status-selesai';
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $row['nis'] ?></td>
<td><?= $row['kelas'] ?></td>
<td><?= $row['ket_kategori'] ?></td>
<td><span class="status <?= $status_class ?>"><?= $row['status'] ?></span></td>
<td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
<td>
<div class="actions-group">
<a href="detail_aspirasi.php?id=<?= $row['id_aspirasi'] ?>" class="btn-ed">👁️</a>
<a href="edit_aspirasi.php?id=<?= $row['id_aspirasi'] ?>" class="btn-ed">✏️</a>
<a href="proses_hapus.php?idt=<?= $row['id_aspirasi'] ?>" class="btn-hp" onclick="return confirm('Yakin hapus?')">🗑️</a>
</div>
</td>
</tr>

<?php }} else { ?>
<tr>
<td colspan="7">
<div class="empty-state">
<p>📭 Data tidak ditemukan</p>
</div>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

</div>
</div>
</div>

<footer>
<p>&copy; 2026 SCENTARA Aspirasi</p>
</footer>

</body>
</html>