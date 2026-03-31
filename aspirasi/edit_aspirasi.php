<?php
session_start();
include 'db.php';

if($_SESSION['status_login'] != true){
    echo '<script>window.location="login.php"</script>';
}

// Validasi ID
if(!isset($_GET['id']) || $_GET['id'] == ''){
    echo '<script>window.location="kelola_aspirasi.php"</script>';
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data
$query = mysqli_query($conn, "SELECT * FROM aspirasi WHERE id_aspirasi='$id'");
$data = mysqli_fetch_array($query);

if(!$data){
    echo '<script>alert("Data tidak ditemukan!"); window.location="kelola_aspirasi.php"</script>';
    exit;
}

// PROSES UPDATE
if(isset($_POST['submit'])){
    $status   = mysqli_real_escape_string($conn, $_POST['status']);
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);

    if($status == ''){
        echo '<script>alert("Status wajib dipilih!")</script>';
    } else {

        $update = mysqli_query($conn, "
            UPDATE aspirasi 
            SET status='$status',
                feedback='$feedback'
            WHERE id_aspirasi='$id'
        ");

        if($update){
            echo '<script>
                    alert("✅ Data aspirasi berhasil diperbarui!");
                    window.location="kelola_aspirasi.php";
                  </script>';
        }else{
            echo '<script>alert("❌ Gagal: '.mysqli_error($conn).'");</script>';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Aspirasi | SCENTARA Aspirasi</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">

    <style>
        .form-header {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: #fff;
            padding: 32px 0;
            margin-bottom: 32px;
        }

        .form-container {
            max-width: 700px;
            margin: auto;
            background: #fff;
            padding: 32px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            font-weight: 600;
            display: block;
            margin-bottom: 6px;
        }

        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        textarea {
            min-height: 140px;
        }

        .form-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .btn-submit {
            padding: 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .primary {
            background: #2563eb;
            color: #fff;
        }

        .secondary {
            background: #e5e7eb;
            text-align: center;
            text-decoration: none;
            line-height: 40px;
        }

        .form-info {
            background: #e0f2fe;
            padding: 12px;
            border-left: 4px solid #2563eb;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<header>
    <div class="container">
        <h1><a href="dashboard.php">📊 SCENTARA ASPIRASI</a></h1>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="kelola_aspirasi.php">Aspirasi</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</header>

<section class="form-header">
    <div class="container">
        <h3>✏️ Update Status & Feedback</h3>
        <p>Kelola progres penanganan aspirasi siswa</p>
    </div>
</section>

<main class="container">
    <div class="form-container">

        <div class="form-info">
            💡 Pilih status dan berikan feedback yang jelas untuk siswa.
        </div>

        <form method="POST">
            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="Menunggu" <?= ($data['status']=='Menunggu')?'selected':''; ?>>⏳ Menunggu</option>
                    <option value="Proses" <?= ($data['status']=='Proses')?'selected':''; ?>>⚙️ Proses</option>
                    <option value="Selesai" <?= ($data['status']=='Selesai')?'selected':''; ?>>✅ Selesai</option>
                </select>
            </div>

            <div class="form-group">
                <label>Feedback</label>
                <textarea name="feedback" placeholder="Tulis feedback..."><?= htmlspecialchars($data['feedback']) ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" class="btn-submit primary">
                    ✅ Simpan
                </button>
                <a href="kelola_aspirasi.php" class="btn-submit secondary">
                    ❌ Batal
                </a>
            </div>
        </form>

    </div>
</main>

<footer>
    <div class="container">
        <small>© 2026 SCENTARA Aspirasi</small>
    </div>
</footer>

</body>
</html>