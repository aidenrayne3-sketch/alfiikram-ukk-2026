<?php
session_start();
include 'db.php';

if($_SESSION['status_login'] != true){
    echo '<script>window.location="login.php"</script>';
}

$id = $_GET['id'];

$query = mysqli_query($conn, "
    SELECT a.*, ia.*, s.nis, s.kelas, k.ket_kategori
    FROM aspirasi a
    JOIN input_aspirasi ia ON a.id_pelaporan = ia.id_pelaporan
    JOIN siswa s ON ia.nis = s.nis
    JOIN kategori k ON ia.id_kategori = k.id_kategori
    WHERE a.id_aspirasi = '$id'
");

$data = mysqli_fetch_array($query);

if(!$data){
    echo "Data tidak ditemukan";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Aspirasi | SCENTARA</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <style>
        .detail-header {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: #fff;
            padding: 24px;
            border-radius: 8px;
            margin-bottom: 24px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .detail-header h2 {
            margin: 0 0 8px 0;
            font-size: 22px;
            font-weight: 700;
        }

        .detail-header p {
            margin: 0;
            font-size: 13px;
            opacity: 0.9;
        }

        .card-detail {
            background: #ffffff;
            padding: 32px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
            max-width: 900px;
            margin: 0 auto;
        }

        .detail-section {
            margin-bottom: 32px;
        }

        .detail-section:last-child {
            margin-bottom: 0;
        }

        .section-title {
            font-size: 14px;
            font-weight: 700;
            color: #1f2937;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 2px solid #e5e7eb;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 24px;
            padding: 16px 0;
            border-bottom: 1px solid #f3f4f6;
            align-items: start;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #6b7280;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .detail-value {
            color: #1f2937;
            font-size: 14px;
            line-height: 1.6;
            word-break: break-word;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .status-menunggu {
            background-color: #fef3c7;
            color: #b45309;
        }

        .status-proses {
            background-color: #bfdbfe;
            color: #1e40af;
        }

        .status-selesai {
            background-color: #d1fae5;
            color: #065f46;
        }

        .feedback-box {
            background: #fef9e7;
            border-left: 4px solid #f59e0b;
            padding: 16px;
            border-radius: 6px;
            color: #92400e;
            font-size: 13px;
            line-height: 1.6;
        }

        .feedback-box.empty {
            background: #f3f4f6;
            border-left-color: #d1d5db;
            color: #6b7280;
            font-style: italic;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 2px solid #e5e7eb;
        }

        .action-buttons a {
            text-decoration: none;
        }

        .btn-back {
            background: #6b7280;
        }

        .btn-back:hover {
            background: #4b5563;
        }

        .btn-edit {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        }

        .btn-edit:hover {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a5f 100%);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .info-card {
            background: #f9fafb;
            padding: 14px;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
        }

        .info-card-label {
            font-size: 12px;
            color: #6b7280;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 6px;
        }

        .info-card-value {
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
        }

        @media (max-width: 768px) {
            .card-detail {
                padding: 20px;
            }

            .detail-row {
                grid-template-columns: 1fr;
                gap: 8px;
                padding: 14px 0;
            }

            .detail-label {
                margin-bottom: 4px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-buttons a {
                width: 100%;
                text-align: center;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="container">
        <h1><a href="dashboard.php">📊 SCENTARA ASPIRASI</a></h1>
        <input type="checkbox" id="navbar-toggle">
        <button class="navbar-toggle-btn" for="navbar-toggle">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <ul>
            <li><a href="dashboard.php">📍 Dashboard</a></li>
            <li><a href="kelola_aspirasi.php">💬 Aspirasi</a></li>
            <li><a href="logout.php" style="color: #fca5a5;">🚪 Logout</a></li>
        </ul>
    </div>
</header>

<div class="section">
    <div class="container">
        <div class="detail-header">
            <h2>📋 Detail Aspirasi</h2>
            <p>ID Aspirasi: #<?= $data['id_aspirasi'] ?></p>
        </div>

        <div class="card-detail">
            <!-- STATUS SECTION -->
            <div class="detail-section">
                <div class="section-title">📊 Status</div>
                <div class="detail-row">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        <span class="status-badge status-<?= strtolower($data['status']) ?>">
                            <?php 
                            $status_icon = '⏳';
                            if($data['status'] == 'Proses') $status_icon = '⚙️';
                            elseif($data['status'] == 'Selesai') $status_icon = '✅';
                            echo $status_icon . ' ' . $data['status'];
                            ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- INFORMASI SISWA -->
            <div class="detail-section">
                <div class="section-title">👤 Informasi Siswa</div>
                
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-card-label">NIS</div>
                        <div class="info-card-value"><?= htmlspecialchars($data['nis']) ?></div>
                    </div>
                    <div class="info-card">
                        <div class="info-card-label">Kelas</div>
                        <div class="info-card-value"><?= htmlspecialchars($data['kelas']) ?></div>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Kategori</div>
                    <div class="detail-value">
                        <span style="background: #dbeafe; color: #1e40af; padding: 4px 12px; border-radius: 4px; font-size: 12px; font-weight: 600;">
                            <?= htmlspecialchars($data['ket_kategori']) ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- DETAIL ASPIRASI -->
            <div class="detail-section">
                <div class="section-title">📝 Detail Aspirasi</div>
                
                <div class="detail-row">
                    <div class="detail-label">Lokasi</div>
                    <div class="detail-value"><?= htmlspecialchars($data['lokasi'] ?? '-') ?></div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Keterangan</div>
                    <div class="detail-value"><?= nl2br(htmlspecialchars($data['ket'])) ?></div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Tanggal</div>
                    <div class="detail-value">
                        <?= date('d F Y', strtotime($data['tanggal'])) ?><br>
                        <span style="color: #9ca3af; font-size: 12px;">
                            Jam: <?= date('H:i', strtotime($data['tanggal'])) ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- FEEDBACK SECTION -->
            <div class="detail-section">
                <div class="section-title">💬 Feedback</div>
                
                <div class="feedback-box <?= empty($data['feedback']) || $data['feedback'] == '-' ? 'empty' : '' ?>">
                    <?php 
                    if(empty($data['feedback']) || $data['feedback'] == '-') {
                        echo '📭 Belum ada feedback dari admin';
                    } else {
                        echo nl2br(htmlspecialchars($data['feedback']));
                    }
                    ?>
                </div>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="action-buttons">
                <a href="kelola_aspirasi.php" class="btn btn-back">
                    ← Kembali ke Daftar
                </a>
                <a href="edit_aspirasi.php?id=<?= $data['id_aspirasi'] ?>" class="btn btn-edit">
                    ✏️ Edit Data
                </a>
            </div>
        </div>
    </div>
</div>

<footer>
    <p>&copy; 2026 SCENTARA Aspirasi Siswa | Sistem Pengaduan dan Aspirasi Terpadu</p>
</footer>

</body>
</html>