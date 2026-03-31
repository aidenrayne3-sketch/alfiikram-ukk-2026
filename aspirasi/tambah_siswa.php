<?php
session_start();
include 'db.php';

if($_SESSION['status_login'] != true)
    echo '<script>window.location="login.php"</script>';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Siswa | SCENTARA</title>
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
    opacity: 0.9;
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
    margin-bottom: 20px;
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

.fields-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

@media(max-width:768px){
    .form-actions { grid-template-columns: 1fr; }
    .fields-row { grid-template-columns: 1fr; }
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
    <h3>👥 Tambah Siswa</h3>
    <p>Masukkan data siswa baru ke sistem</p>
</div>
</section>

<main class="container">

<div class="form-container">

<div class="form-info">
    💡 Pastikan NIS belum pernah digunakan.
</div>

<form method="POST">

<div class="fields-row">

<div class="form-group">
    <label>NIS</label>
    <input type="text" name="nis" placeholder="Contoh: 2024001" required>
</div>

<div class="form-group">
    <label>Kelas</label>
    <select name="kelas" required>
        <option value="">Pilih kelas</option>
        <option>X-A</option>
        <option>X-B</option>
        <option>X-C</option>
        <option>X-D</option>
        <option>XI-A</option>
        <option>XI-B</option>
        <option>XI-C</option>
        <option>XI-D</option>
        <option>XII-A</option>
        <option>XII-B</option>
        <option>XII-C</option>
        <option>XII-D</option>
    </select>
</div>

</div>

<div class="form-actions">
    <button type="submit" name="submit" class="btn-submit primary">Simpan</button>
    <a href="kelola_siswa.php" class="btn-submit secondary">Batal</a>
</div>

</form>

</div>
</main>

<script>
<?php 
if(isset($_POST['submit'])){
    $nis   = $_POST['nis'];
    $kelas = $_POST['kelas']; 

    $cek = mysqli_query($conn,"SELECT * FROM siswa WHERE nis='$nis'");

    if(mysqli_num_rows($cek) > 0){
        echo 'alert("NIS sudah terdaftar");';
    }else{
        $insert = mysqli_query($conn,"INSERT INTO siswa (nis, kelas) VALUES ('$nis', '$kelas')");

        if($insert){
            echo 'alert("Data berhasil ditambahkan");';
            echo 'window.location="kelola_siswa.php";';
        }else{
            echo 'alert("Gagal menyimpan data");';
        }
    }
}
?>
</script>

<footer>
<div class="container">
    <small>© 2026 SCENTARA Aspirasi</small>
</div>
</footer>

</body>
</html>