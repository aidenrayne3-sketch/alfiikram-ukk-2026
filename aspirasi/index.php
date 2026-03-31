<?php
include 'db.php';

// Hitung total semua aspirasi
$total = mysqli_query($conn,"SELECT COUNT(*) as jml FROM aspirasi");
$t = mysqli_fetch_assoc($total);

// Hitung status
$status = mysqli_query($conn,"
SELECT 
COALESCE(SUM(CASE WHEN status='Menunggu' THEN 1 ELSE 0 END),0) as menunggu,
COALESCE(SUM(CASE WHEN status='Proses' THEN 1 ELSE 0 END),0) as proses,
COALESCE(SUM(CASE WHEN status='Selesai' THEN 1 ELSE 0 END),0) as selesai
FROM aspirasi
");
$s = mysqli_fetch_assoc($status);

$search = isset($_GET['search']) ? $_GET['search'] : '';
// Ambil semua data aspirasi
$data = mysqli_query($conn,"
SELECT i.nis, k.ket_kategori, i.lokasi, i.ket, a.status, a.feedback
FROM aspirasi a
JOIN input_aspirasi i ON a.id_pelaporan=i.id_pelaporan
JOIN kategori k ON i.id_kategori=k.id_kategori
WHERE 
i.nis LIKE '%$search%' OR
k.ket_kategori LIKE '%$search%' OR
i.lokasi LIKE '%$search%' OR
i.ket LIKE '%$search%'
ORDER BY i.id_pelaporan DESC
");
 
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa | SCENTARA Aspirasi</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        .dashboard-header {
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
            color: #fff;
            padding: 32px 0;
            margin-bottom: 32px;
            box-shadow: 0 4px 20px rgba(6, 182, 212, 0.15);
        }

        .dashboard-header h1 {
            font-size: 28px;
            margin: 0 0 12px 0;
            font-weight: 700;
        }

        .dashboard-header p {
            margin: 0;
            font-size: 14px;
            opacity: 0.9;
        }

        .student-greeting {
            background: #f0f9ff;
            padding: 20px 24px;
            border-radius: 8px;
            border-left: 4px solid #06b6d4;
            margin-bottom: 32px;
            border: 1px solid #cffafe;
        }

        .student-greeting p {
            margin: 0;
            color: #0c4a6e;
            font-size: 14px;
            line-height: 1.6;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: #fff;
            padding: 24px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: currentColor;
        }

        .stat-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .stat-icon {
            font-size: 28px;
            opacity: 0.8;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 8px;
            display: block;
        }

        .stat-value {
            font-size: 36px;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-desc {
            font-size: 12px;
            opacity: 0.7;
        }

        .stat-card.total-aspirasi {
            color: #06b6d4;
        }

        .stat-card.status-menunggu {
            color: #f59e0b;
        }

        .stat-card.status-proses {
            color: #3b82f6;
        }

        .stat-card.status-selesai {
            color: #10b981;
        }

        .search-section {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            margin-bottom: 24px;
        }

        .search-section h4 {
            margin: 0 0 16px 0;
            color: #1f2937;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .search-form {
            display: grid;
            grid-template-columns: 1fr auto auto;
            gap: 12px;
        }

        .search-form input {
            padding: 12px !important;
            border: 1px solid #d1d5db !important;
            border-radius: 6px !important;
            font-size: 14px !important;
            transition: all 0.3s ease;
        }

        .search-form input:focus {
            outline: none !important;
            border-color: #06b6d4 !important;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
        }

        .search-form .btn {
            padding: 12px 24px !important;
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%) !important;
            border: none !important;
            border-radius: 6px !important;
            font-weight: 600 !important;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.3px;
        }

        .search-form .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(6, 182, 212, 0.3);
        }

        .search-form .btn-reset {
            background: #6b7280 !important;
        }

        .search-form .btn-reset:hover {
            background: #4b5563 !important;
        }

        .data-section-title {
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 32px 0 20px 0;
            padding-bottom: 12px;
            border-bottom: 2px solid #e5e7eb;
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table thead tr {
            background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        }

        .table thead th {
            padding: 16px;
            text-align: left;
            font-weight: 700;
            color: #374151;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border-bottom: 2px solid #e5e7eb;
        }

        .table tbody tr {
            border-bottom: 1px solid #e5e7eb;
            transition: background-color 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: #f0f9ff;
        }

        .table tbody td {
            padding: 16px;
            font-size: 14px;
            color: #374151;
        }

        .table-nis {
            font-weight: 600;
            color: #2563eb;
            min-width: 80px;
        }

        .table-kategori {
            font-weight: 600;
            color: #8b5cf6;
            min-width: 120px;
        }

        .table-lokasi {
            min-width: 100px;
            color: #6b7280;
        }

        .table-aspirasi {
            min-width: 200px;
            max-width: 300px;
        }

        .table-aspirasi-short {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .table-status {
            min-width: 100px;
        }

        .table-feedback {
            min-width: 150px;
            max-width: 250px;
            font-size: 13px;
            color: #6b7280;
        }

        .table-feedback-short {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #9ca3af;
        }

        .empty-state p {
            margin: 0;
            font-size: 16px;
            font-weight: 500;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }

        .status-menunggu {
            background: linear-gradient(135deg, #fef08a 0%, #fde047 100%);
            color: #78350f;
            border: 1px solid #fcd34d;
        }

        .status-proses {
            background: linear-gradient(135deg, #bfdbfe 0%, #93c5fd 100%);
            color: #1e40af;
            border: 1px solid #60a5fa;
        }

        .status-selesai {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        @media (max-width: 768px) {
            .dashboard-header {
                padding: 24px 0;
                margin-bottom: 24px;
            }

            .dashboard-header h1 {
                font-size: 24px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 16px;
                margin-bottom: 24px;
            }

            .search-form {
                grid-template-columns: 1fr;
            }

            .table thead th,
            .table tbody td {
                padding: 12px;
                font-size: 12px;
            }

            .table-aspirasi,
            .table-feedback {
                min-width: auto;
                max-width: none;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="container">
        <h1><a href="dashboard_siswa.php">📊 SCENTARA ASPIRASI</a></h1>
        <input type="checkbox" id="navbar-toggle">
        <button class="navbar-toggle-btn" for="navbar-toggle">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <ul>
            <li><a href="dashboard_siswa.php" class="active">📍 Dashboard</a></li>
            <li><a href="form_aspirasi.php">➕ Kirim Aspirasi</a></li>
        </ul>
    </div>
</header>

<section class="dashboard-header">
    <div class="container">
        <h1>📊 Dashboard Aspirasi</h1>
        <p>Pantau status aspirasi dan feedback dari sekolah</p>
    </div>
</section>

<main class="container" style="padding: 32px 0;">
    <!-- Student Greeting -->
    <div class="student-greeting">
        <p>👋 Selamat datang di portal aspirasi siswa SCENTARA! Anda dapat melihat semua aspirasi yang telah disampaikan dan status penanganannya di sini.</p>
    </div>

    <!-- Statistics Section -->
    <h4 class="data-section-title">📈 Statistik Aspirasi</h4>
    <div class="stats-grid">
        <div class="stat-card total-aspirasi">
            <div class="stat-card-header">
                <div>
                    <span class="stat-label">Total Aspirasi</span>
                    <div class="stat-value"><?= $t['jml']; ?></div>
                    <div class="stat-desc">Aspirasi tercatat</div>
                </div>
                <div class="stat-icon">💡</div>
            </div>
        </div>

        <div class="stat-card status-menunggu">
            <div class="stat-card-header">
                <div>
                    <span class="stat-label">Menunggu Proses</span>
                    <div class="stat-value"><?= $s['menunggu']; ?></div>
                    <div class="stat-desc">Menunggu ditinjau</div>
                </div>
                <div class="stat-icon">⏳</div>
            </div>
        </div>

        <div class="stat-card status-proses">
            <div class="stat-card-header">
                <div>
                    <span class="stat-label">Sedang Diproses</span>
                    <div class="stat-value"><?= $s['proses']; ?></div>
                    <div class="stat-desc">Dalam penanganan</div>
                </div>
                <div class="stat-icon">⚙️</div>
            </div>
        </div>

        <div class="stat-card status-selesai">
            <div class="stat-card-header">
                <div>
                    <span class="stat-label">Selesai</span>
                    <div class="stat-value"><?= $s['selesai']; ?></div>
                    <div class="stat-desc">Sudah ditangani</div>
                </div>
                <div class="stat-icon">✅</div>
            </div>
        </div>
    </div>

    <!-- Search Section -->
    <h4 class="data-section-title">🔎 Pencarian Aspirasi</h4>
    <div class="search-section">
        <form method="GET" class="search-form">
            <input type="text" name="search" placeholder="Cari berdasarkan NIS, kategori, lokasi, atau isi aspirasi..." value="<?= $search; ?>">
            <button type="submit" class="btn">🔎 Cari</button>
            <a href="dashboard_siswa.php" class="btn btn-reset">↺ Reset</a>
        </form>
    </div>

    <!-- Data Section -->
    <h4 class="data-section-title">📋 Daftar Aspirasi</h4>
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th class="table-nis">NIS</th>
                    <th class="table-kategori">Kategori</th>
                    <th class="table-lokasi">Lokasi</th>
                    <th class="table-aspirasi">Aspirasi</th>
                    <th class="table-status">Status</th>
                    <th class="table-feedback">Feedback</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if(mysqli_num_rows($data) > 0){
                    while($row = mysqli_fetch_array($data)){ 
                        $status_class = '';
                        $status_text = '';
                        if($row['status'] == 'Menunggu'){
                            $status_class = 'status-menunggu';
                            $status_text = '⏳ Menunggu';
                        } elseif($row['status'] == 'Proses'){
                            $status_class = 'status-proses';
                            $status_text = '⚙️ Diproses';
                        } else {
                            $status_class = 'status-selesai';
                            $status_text = '✅ Selesai';
                        }
                ?>
                <tr>
                    <td class="table-nis"><?= htmlspecialchars($row['nis']); ?></td>
                    <td class="table-kategori"><?= htmlspecialchars($row['ket_kategori']); ?></td>
                    <td class="table-lokasi"><?= htmlspecialchars($row['lokasi']); ?></td>
                    <td class="table-aspirasi">
                        <span class="table-aspirasi-short"><?= htmlspecialchars($row['ket']); ?></span>
                    </td>
                    <td class="table-status">
                        <span class="status-badge <?= $status_class ?>"><?= $status_text ?></span>
                    </td>
                    <td class="table-feedback">
                        <span class="table-feedback-short"><?= htmlspecialchars($row['feedback']); ?></span>
                    </td>
                </tr>
                <?php }} else { ?>
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <p>📭 Tidak ada aspirasi yang sesuai dengan pencarian</p>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</main>

<footer>
    <div class="container">
        <small>Copyright &copy; <?= date('Y'); ?> - SCENTARA Aspirasi | Sistem Manajemen Aspirasi Siswa</small>
    </div>
</footer>

</body>
</html>