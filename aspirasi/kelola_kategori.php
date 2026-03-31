<?php
session_start();
include 'db.php';

if($_SESSION['status_login'] != true)
    echo '<script>window.location="login.php"</script>';

$kategori = mysqli_query($conn, 
            "SELECT * FROM kategori ORDER BY id_kategori DESC");

$total_kategori = mysqli_query($conn, "SELECT COUNT(*) as total FROM kategori");
$total_row = mysqli_fetch_array($total_kategori);
$total = $total_row['total'];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Kategori | SCENTARA</title>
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
    background: #8b5cf6;
}

.btn-add:hover {
    background: #7c3aed;
}

.summary-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px,1fr));
    gap: 12px;
    margin-bottom: 20px;
}

.summary-card {
    padding: 18px;
    border-radius: 8px;
    background: #f3e8ff;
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
    background: #faf5ff;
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

.category-badge {
    background: #f3e8ff;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    display: inline-block;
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
        <li><a href="kelola_siswa.php">👥 Siswa</a></li>
        <li><a href="kelola_aspirasi.php">💬 Aspirasi</a></li>
        <li><a href="kelola_kategori.php" class="active">🏷️ Kategori</a></li>
        <li><a href="logout.php" style="color:#f87171;">🚪 Logout</a></li>
    </ul>
</div>
</header>

<div class="section">
<div class="container">

    <div class="header-section">
        <h3>📂 Data Kategori</h3>
        <a href="tambah_kategori.php" class="btn btn-add">➕ Tambah Kategori</a>
    </div>

    <div class="box">

        <!-- RINGKASAN -->
        <div class="summary-cards">
            <div class="summary-card">
                <div class="label">Total Kategori</div>
                <div class="value"><?= $total ?></div>
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th class="table-no">No</th>
                    <th>Kategori</th>
                    <th class="table-actions">Aksi</th>
                </tr>
            </thead>
            <tbody>

<?php
$no = 1;
if(mysqli_num_rows($kategori) > 0){
    while($row = mysqli_fetch_array($kategori)){
?>
                <tr>
                    <td class="table-no"><?= $no++ ?></td>
                    <td>
                        <span class="category-badge">
                            <?= htmlspecialchars($row['ket_kategori']) ?>
                        </span>
                    </td>
                    <td class="table-actions">
                        <div class="actions-group">
                            <a href="edit_kategori.php?id=<?= $row['id_kategori'] ?>" class="btn-ed">✏️ Edit</a>
                            <a href="proses_hapus.php?idk=<?= $row['id_kategori'] ?>" 
                               class="btn-hp"
                               onclick="return confirm('Yakin hapus kategori ini?')">🗑️ Hapus</a>
                        </div>
                    </td>
                </tr>
<?php }} else { ?>
                <tr>
                    <td colspan="3">
                        <div class="empty-state">
                            <p>📭 Belum ada data kategori</p>
                            <a href="tambah_kategori.php" class="btn" style="background:#8b5cf6;">
                                ➕ Tambah pertama
                            </a>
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