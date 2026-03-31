<?php
session_start();
include 'db.php';

if($_SESSION['status_login'] != true) 
    echo '<script>window.location="login.php"</script>';

$search = isset($_GET['search']) ? $_GET['search'] : '';

if($search != ''){
    $query = "SELECT * FROM siswa 
              WHERE nis LIKE '%$search%' 
              OR kelas LIKE '%$search%' 
              ORDER BY nis DESC";
} else {
    $query = "SELECT * FROM siswa ORDER BY nis DESC";
}

$siswa = mysqli_query($conn, $query);

$total_siswa = mysqli_query($conn, "SELECT COUNT(*) as total FROM siswa");
$total_row = mysqli_fetch_array($total_siswa);
$total = $total_row['total'];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Siswa | SCENTARA</title>
<link rel="stylesheet" href="css/style.css">

<style>
.header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 12px;
}

.btn-add {
    background: #10b981;
}

.btn-add:hover {
    background: #059669;
}

.search-section {
    background: #f9fafb;
    padding: 18px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.search-section h4 {
    margin-bottom: 12px;
    font-size: 14px;
}

.search-form {
    display: grid;
    grid-template-columns: 1fr auto auto;
    gap: 10px;
}

.summary-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 12px;
    margin-bottom: 20px;
}

.summary-card {
    padding: 18px;
    border-radius: 8px;
    background: #e0f2fe;
}

.summary-card .label {
    font-size: 12px;
}

.summary-card .value {
    font-size: 28px;
    font-weight: bold;
    margin-top: 6px;
}

.table-wrapper {
    overflow-x: auto;
}

.table tbody tr:hover {
    background: #f0f9ff;
}

.table-no {
    text-align: center;
    width: 50px;
}

.table-actions {
    text-align: center;
}

.actions-group {
    display: flex;
    gap: 6px;
    justify-content: center;
    flex-wrap: wrap;
}

.empty-state {
    text-align: center;
    padding: 50px 20px;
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
        <li><a href="kelola_siswa.php" class="active">👥 Siswa</a></li>
        <li><a href="kelola_aspirasi.php">💬 Aspirasi</a></li>
        <li><a href="kelola_kategori.php">🏷️ Kategori</a></li>
        <li><a href="logout.php" style="color:#f87171;">🚪 Logout</a></li>
    </ul>
</div>
</header>

<div class="section">
<div class="container">

    <div class="header-section">
        <h3>👥 Data Siswa</h3>
        <a href="tambah_siswa.php" class="btn btn-add">➕ Tambah Siswa</a>
    </div>

    <div class="box">

        <!-- SEARCH -->
        <form method="GET" class="search-section">
            <h4>🔍 Cari</h4>
            <div class="search-form">
                <input type="text" name="search" 
                    placeholder="Cari NIS atau kelas..." 
                    value="<?= htmlspecialchars($search) ?>" 
                    class="input-control">

                <button type="submit" class="btn" style="background:#2563eb;">
                    🔎 Cari
                </button>

                <a href="kelola_siswa.php" class="btn" style="background:#6b7280; text-decoration:none;">
                    Reset
                </a>
            </div>
        </form>

        <!-- RINGKASAN -->
        <div class="summary-cards">
            <div class="summary-card">
                <div class="label">Total Siswa</div>
                <div class="value"><?= $total ?></div>
            </div>

            <div class="summary-card">
                <div class="label">Hasil</div>
                <div class="value"><?= mysqli_num_rows($siswa) ?></div>
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th class="table-no">No</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th class="table-actions">Aksi</th>
                </tr>
            </thead>
            <tbody>

<?php 
$no = 1;
if(mysqli_num_rows($siswa) > 0){
    while($row = mysqli_fetch_array($siswa)){
?>
                <tr>
                    <td class="table-no"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nis']) ?></td>
                    <td><?= htmlspecialchars($row['kelas']) ?></td>
                    <td class="table-actions">
                        <div class="actions-group">
                            <a href="edit_siswa.php?id=<?= $row['nis'] ?>" class="btn-ed">✏️ Edit</a>
                            <a href="proses_hapus.php?idd=<?= $row['nis'] ?>" 
                               class="btn-hp" 
                               onclick="return confirm('Yakin hapus data ini?')">🗑️ Hapus</a>
                        </div>
                    </td>
                </tr>
<?php }} else { ?>
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <p>📭 Data tidak ditemukan</p>
                            <?php if($search != ''): ?>
                                <a href="kelola_siswa.php" class="btn" style="background:#6b7280;">
                                    Kembali
                                </a>
                            <?php endif; ?>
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