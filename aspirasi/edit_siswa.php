<?php
session_start();
include 'db.php';

if($_SESSION['status_login'] != true){
    echo '<script>window.location="login.php"</script>';
}

$nis_id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$nis_id'");

if(mysqli_num_rows($query) == 0){
    echo '<script>window.location="kelola_siswa.php"</script>';
}

$s = mysqli_fetch_object($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Siswa | SCENTARA</title>
<link rel="stylesheet" href="css/style.css">

<style>
.form-header {
    background: linear-gradient(135deg,#2563eb,#1e40af);
    color: #fff;
    padding: 28px 0;
    margin-bottom: 28px;
}

.form-header h3 {
    margin: 0;
    font-size: 26px;
}

.form-header p {
    margin-top: 6px;
    font-size: 14px;
}

.form-container {
    max-width: 600px;
    margin: auto;
    background: #fff;
    padding: 26px;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    font-size: 14px;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 10px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
}

.form-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-top: 20px;
}

.btn-submit {
    padding: 10px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
}

.btn-submit.primary {
    background: #2563eb;
    color: #fff;
}

.btn-submit.secondary {
    background: #e5e7eb;
    color: #374151;
    text-align: center;
}

.form-info {
    background: #e0f2fe;
    padding: 14px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-size: 13px;
}

@media(max-width:768px){
    .form-actions { grid-template-columns: 1fr; }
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
        <li><a href="logout.php" style="color:#f87171;">🚪 Logout</a></li>
    </ul>
</div>
</header>

<section class="form-header">
<div class="container">
    <h3>✏️ Edit Siswa</h3>
    <p>Ubah data kelas siswa</p>
</div>
</section>

<main class="container">

<div class="form-container">

<div class="form-info">
    💡 NIS tidak bisa diubah, hanya kelas yang dapat diedit.
</div>

<form method="post">

<div class="form-group">
    <label>NIS</label>
    <input type="text" value="<?= htmlspecialchars($s->nis); ?>" disabled>
</div>

<div class="form-group">
    <label>Kelas</label>
    <select name="kelas" required>
        <option value="">Pilih kelas</option>
        <option value="X-A" <?= ($s->kelas=='X-A')?'selected':''; ?>>X-A</option>
        <option value="X-B" <?= ($s->kelas=='X-B')?'selected':''; ?>>X-B</option>
        <option value="X-C" <?= ($s->kelas=='X-C')?'selected':''; ?>>X-C</option>
        <option value="X-D" <?= ($s->kelas=='X-D')?'selected':''; ?>>X-D</option>
        <option value="XI-A" <?= ($s->kelas=='XI-A')?'selected':''; ?>>XI-A</option>
        <option value="XI-B" <?= ($s->kelas=='XI-B')?'selected':''; ?>>XI-B</option>
        <option value="XI-C" <?= ($s->kelas=='XI-C')?'selected':''; ?>>XI-C</option>
        <option value="XI-D" <?= ($s->kelas=='XI-D')?'selected':''; ?>>XI-D</option>
        <option value="XII-A" <?= ($s->kelas=='XII-A')?'selected':''; ?>>XII-A</option>
        <option value="XII-B" <?= ($s->kelas=='XII-B')?'selected':''; ?>>XII-B</option>
        <option value="XII-C" <?= ($s->kelas=='XII-C')?'selected':''; ?>>XII-C</option>
        <option value="XII-D" <?= ($s->kelas=='XII-D')?'selected':''; ?>>XII-D</option>
    </select>
</div>

<div class="form-actions">
    <button type="submit" name="submit" class="btn-submit primary">Simpan</button>
    <a href="kelola_siswa.php" class="btn-submit secondary">Batal</a>
</div>

</form>

<?php 
if(isset($_POST['submit'])){
    $kelas = $_POST['kelas'];

    $update = mysqli_query($conn, "UPDATE siswa SET kelas='$kelas' WHERE nis='$nis_id'");

    if($update){
        echo '<script>alert("Data berhasil diperbarui");</script>';
        echo '<script>window.location="kelola_siswa.php"</script>';
    } else {
        echo '<script>alert("Gagal menyimpan data");</script>';
    }
}
?>

</div>
</main>

<footer>
<div class="container">
    <small>© 2026 SCENTARA Aspirasi</small>
</div>
</footer>

</body>
</html>