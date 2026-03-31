<?php
session_start();
include 'db.php';

if($_SESSION['status_login'] != true){
    echo '<script>window.location="login.php"</script>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Kategori | SCENTARA</title>
<link rel="stylesheet" href="css/style.css">

<style>
.form-header {
    background: linear-gradient(135deg,#8b5cf6,#7c3aed);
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
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    font-size: 14px;
}

.form-group input {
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
    background: #8b5cf6;
    color: #fff;
}

.btn-submit.secondary {
    background: #e5e7eb;
    color: #374151;
    text-align: center;
}

.form-info {
    background: #fef3c7;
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
        <li><a href="kelola_kategori.php">🏷️ Kategori</a></li>
        <li><a href="logout.php" style="color:#f87171;">🚪 Logout</a></li>
    </ul>
</div>
</header>

<section class="form-header">
<div class="container">
    <h3>🏷️ Tambah Kategori</h3>
    <p>Buat kategori baru untuk data aspirasi</p>
</div>
</section>

<main class="container">

<div class="form-container">

<div class="form-info">
    💡 Gunakan nama kategori yang mudah dipahami.
</div>

<form method="POST">

<div class="form-group">
    <label>Nama Kategori</label>
    <input type="text" name="nama" placeholder="Contoh: Akademik, Fasilitas" required>
</div>

<div class="form-actions">
    <button type="submit" name="submit" class="btn-submit primary">Simpan</button>
    <a href="kelola_kategori.php" class="btn-submit secondary">Batal</a>
</div>

</form>

<?php
if(isset($_POST['submit'])){
    $nama = ucwords($_POST['nama']);

    $insert = mysqli_query($conn, "INSERT INTO kategori (ket_kategori) VALUES ('$nama')");

    if($insert){
        echo '<script>alert("Kategori berhasil ditambahkan");</script>';
        echo '<script>window.location="kelola_kategori.php"</script>';
    }else{
        echo '<div style="margin-top:15px;color:red;">Gagal menyimpan data</div>';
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