<?php
include 'db.php';

if(isset($_POST['submit'])){

    $nis       = $_POST['nis'];
    $kategori  = $_POST['kategori'];
    $lokasi    = $_POST['lokasi'];
    $isi       = $_POST['isi'];

    // Simpan ke input_aspirasi (sesuai kolom yang ada)
    mysqli_query($conn,"INSERT INTO input_aspirasi 
        (nis, id_kategori, lokasi, ket) 
        VALUES ('$nis','$kategori','$lokasi','$isi')
    ");

    // Ambil id terakhir
    $id_pelaporan = mysqli_insert_id($conn);

    // Simpan ke tabel aspirasi
    mysqli_query($conn,"INSERT INTO aspirasi 
        (id_pelaporan, status, feedback) 
        VALUES ('$id_pelaporan','Menunggu','-')
    ");

    echo "<script>alert('✅ Aspirasi berhasil dikirim! Terima kasih atas masukan Anda.'); window.location='index.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Aspirasi | SCENTARA Aspirasi</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        .form-header {
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
            color: #fff;
            padding: 32px 0;
            margin-bottom: 32px;
            box-shadow: 0 4px 20px rgba(6, 182, 212, 0.15);
        }

        .form-header h1 {
            font-size: 28px;
            margin: 0 0 12px 0;
            font-weight: 700;
        }

        .form-header p {
            margin: 0;
            font-size: 14px;
            opacity: 0.9;
        }

        .form-container {
            max-width: 700px;
            margin: 0 auto;
            background: #fff;
            padding: 32px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1f2937;
            font-size: 14px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-family: inherit;
            font-size: 14px;
            transition: all 0.3s ease;
            box-sizing: border-box;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #06b6d4;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
        }

        .form-group textarea {
            min-height: 150px;
            font-family: inherit;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-row .form-group {
            margin-bottom: 0;
        }

        .form-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 28px;
        }

        .btn-submit {
            padding: 14px 24px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .btn-submit.primary {
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
            color: #fff;
        }

        .btn-submit.primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(6, 182, 212, 0.3);
        }

        .btn-submit.secondary {
            background: #e5e7eb;
            color: #374151;
            text-decoration: none;
            text-align: center;
        }

        .btn-submit.secondary:hover {
            background: #d1d5db;
        }

        .form-info {
            background: linear-gradient(135deg, #ecf0ff 0%, #bfdbfe 100%);
            border-left: 4px solid #06b6d4;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 28px;
            font-size: 13px;
            color: #0c4a6e;
            line-height: 1.7;
        }

        .form-info strong {
            color: #06b6d4;
            font-weight: 700;
        }

        .form-info ul {
            margin: 12px 0 0 0;
            padding-left: 20px;
        }

        .form-info li {
            margin: 6px 0;
        }

        .required-note {
            color: #ef4444;
            font-weight: 700;
        }

        .form-description {
            color: #6b7280;
            font-size: 12px;
            margin-top: 4px;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .form-header {
                padding: 24px 0;
                margin-bottom: 24px;
            }

            .form-header h1 {
                font-size: 24px;
            }

            .form-container {
                padding: 24px;
                margin: 0 0;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .form-actions {
                grid-template-columns: 1fr;
            }

            .form-info {
                font-size: 12px;
                padding: 16px;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="container">
        <h1><a href="index.php">📊 SCENTARA ASPIRASI</a></h1>
        <input type="checkbox" id="navbar-toggle">
        <button class="navbar-toggle-btn" for="navbar-toggle">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <ul>
            <li><a href="index.php">📍 Dashboard</a></li>
            <li><a href="form_aspirasi.php" class="active">➕ Kirim Aspirasi</a></li>
        </ul>
    </div>
</header>

<section class="form-header">
    <div class="container">
        <h1>💭 Kirim Aspirasi</h1>
        <p>Sampaikan masukan, keluhan, atau saran Anda kepada sekolah</p>
    </div>
</section>

<main class="container" style="padding: 32px 0;">
    <div class="form-container">
        <div class="form-info">
            <strong>ℹ️ Panduan Pengisian Form:</strong>
            <ul>
                <li><strong>NIS</strong> - Nomor induk siswa Anda</li>
                <li><strong>Kategori</strong> - Pilih kategori aspirasi (Akademik, Fasilitas, Kesejahteraan, dll)</li>
                <li><strong>Lokasi</strong> - Tempat kejadian/tempat yang terkait aspirasi Anda</li>
                <li><strong>Aspirasi</strong> - Jelaskan secara detail masukan, keluhan, atau saran Anda</li>
            </ul>
        </div>

        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label for="nis">NIS Siswa <span class="required-note">*</span></label>
                    <select id="nis" name="nis" class="input-control" required>
                        <option value="">-- Pilih NIS Anda --</option>
                        <?php
                        $nis_query = mysqli_query($conn,"SELECT nis, kelas FROM siswa ORDER BY nis");
                        while($n = mysqli_fetch_array($nis_query)){
                            echo "<option value='".$n['nis']."'>".$n['nis']." (".$n['kelas'].")</option>";
                        }
                        ?>
                    </select>
                    <div class="form-description">Silakan pilih nomor induk siswa Anda</div>
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori <span class="required-note">*</span></label>
                    <select id="kategori" name="kategori" class="input-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        $kat = mysqli_query($conn,"SELECT id_kategori, ket_kategori FROM kategori ORDER BY ket_kategori");
                        while($k = mysqli_fetch_array($kat)){
                            echo "<option value='".$k['id_kategori']."'>".$k['ket_kategori']."</option>";
                        }
                        ?>
                    </select>
                    <div class="form-description">Pilih kategori aspirasi Anda</div>
                </div>
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi Kejadian <span class="required-note">*</span></label>
                <input type="text" id="lokasi" name="lokasi" class="input-control" placeholder="Contoh: Lab Komputer, Ruang Kelas X IPA 1, Toilet, Perpustakaan" required>
                <div class="form-description">Sebutkan tempat atau lokasi terkait aspirasi Anda</div>
            </div>

            <div class="form-group">
                <label for="isi">Isi Aspirasi <span class="required-note">*</span></label>
                <textarea id="isi" name="isi" class="input-control" placeholder="Jelaskan secara detail masukan, keluhan, atau saran Anda untuk sekolah..." required></textarea>
                <div class="form-description">Tuliskan aspirasi Anda dengan jelas dan detail</div>
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" class="btn-submit primary">✅ Kirim Aspirasi</button>
                <a href="index.php" class="btn-submit secondary">❌ Batal</a>
            </div>
        </form>
    </div>
</main>

<footer>
    <div class="container">
        <small>Copyright &copy; <?= date('Y'); ?> - SCENTARA Aspirasi | Sistem Manajemen Aspirasi Siswa</small>
    </div>
</footer>

</body>
</html>