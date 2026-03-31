<?php
session_start();
include 'db.php';

if($_SESSION['status_login'] != true){
    echo '<script>window.location="login.php"</script>';
}

// Validasi ID
if(!isset($_GET['id']) || $_GET['id'] == ''){
    echo '<script>window.location="kelola_kategori.php"</script>';
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data kategori
$query = mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori = '$id'");
$data = mysqli_fetch_array($query);

if(!$data){
    echo '<script>alert("Data tidak ditemukan!"); window.location="kelola_kategori.php"</script>';
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori | SCENTARA Aspirasi</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        .form-header {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            color: #fff;
            padding: 32px 0;
            margin-bottom: 32px;
        }

        .form-header h3 {
            font-size: 28px;
            margin: 0;
        }

        .form-container {
            max-width: 600px;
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

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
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
            background: #7c3aed;
            color: #fff;
        }

        .secondary {
            background: #e5e7eb;
            text-align: center;
            text-decoration: none;
            line-height: 40px;
        }

        .form-info {
            background: #fef3c7;
            padding: 12px;
            border-left: 4px solid orange;
            margin-bottom: 20px;
        }

        .error-message {
            background: #fee2e2;
            padding: 10px;
            margin-top: 15px;
            border-radius: 6px;
            color: red;
        }
    </style>
</head>

<body>

<header>
    <div class="container">
        <h1><a href="dashboard.php">📊 SCENTARA ASPIRASI</a></h1>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="kelola_kategori.php">Kategori</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</header>

<section class="form-header">
    <div class="container">
        <h3>✏️ Edit Kategori</h3>
        <p>Perbarui nama kategori aspirasi</p>
    </div>
</section>

<main class="container">
    <div class="form-container">

        <div class="form-info">
            💡 Ubah nama kategori dengan hati-hati karena mempengaruhi data yang ada.
        </div>

        <form method="POST">
            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="nama" 
                       value="<?= htmlspecialchars($data['ket_kategori']) ?>" 
                       required>
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" class="btn-submit primary">
                    ✅ Simpan
                </button>
                <a href="kelola_kategori.php" class="btn-submit secondary">
                    ❌ Batal
                </a>
            </div>
        </form>

        <?php
        if(isset($_POST['submit'])){
            $nama = mysqli_real_escape_string($conn, $_POST['nama']);
            $nama = ucwords(trim($nama));

            if($nama == ''){
                echo '<div class="error-message">❌ Nama tidak boleh kosong!</div>';
            } else {

                // cek duplikat
                $cek = mysqli_query($conn, "
                    SELECT * FROM kategori 
                    WHERE ket_kategori = '$nama' 
                    AND id_kategori != '$id'
                ");

                if(mysqli_num_rows($cek) > 0){
                    echo '<div class="error-message">⚠️ Nama kategori sudah ada!</div>';
                } else {

                    $update = mysqli_query($conn, "
                        UPDATE kategori 
                        SET ket_kategori = '$nama'
                        WHERE id_kategori = '$id'
                    ");

                    if($update){
                        echo '<script>
                                alert("✅ Berhasil diupdate!");
                                window.location="kelola_kategori.php";
                              </script>';
                    } else {
                        echo '<div class="error-message">
                                ❌ Gagal: '.mysqli_error($conn).'
                              </div>';
                    }
                }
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