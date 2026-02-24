<?php
include 'koneksi.php';
session_start();

// Proteksi: Hanya Admin dan Petugas
if ($_SESSION['user']['Level'] == 'peminjam') {
    header("location:index.php");
    exit;
}

$user = $_SESSION['user'];
$userID = $user['UserID'];
$lvl = $user['Level'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Denda - Cyber Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-cyber: #00d2ff;
            --secondary-cyber: #3a7bd5;
            --dark-bg: #0f172a;
            --glass: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at top right, #1e293b, #0f172a);
            color: #f8fafc;
            min-height: 100vh;
        }

        .bg-blob {
            position: fixed;
            width: 400px;
            height: 400px;
            background: linear-gradient(135deg, rgba(0, 210, 255, 0.1), rgba(58, 123, 213, 0.1));
            filter: blur(80px);
            border-radius: 50%;
            z-index: -1;
        }

        .navbar {
            background: rgba(15, 23, 42, 0.8) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--glass-border);
        }

        .menu-container {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 20px;
            backdrop-filter: blur(10px);
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            padding: 12px 18px;
            margin-bottom: 8px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 15px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid transparent;
        }

        .nav-link-custom i {
            font-size: 1.2rem;
            margin-right: 12px;
        }

        .nav-link-custom:hover {
            background: rgba(0, 210, 255, 0.1);
            color: var(--primary-cyber);
            transform: translateX(10px);
            border: 1px solid rgba(0, 210, 255, 0.2);
        }

        .nav-link-custom.active {
            background: linear-gradient(90deg, var(--primary-cyber), var(--secondary-cyber));
            color: white;
            box-shadow: 0 10px 20px rgba(0, 210, 255, 0.2);
        }

        .glass-card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            backdrop-filter: blur(10px);
            overflow: hidden;
        }

        .custom-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            color: #333;
        }

        .custom-table thead {
            background: #212529;
            color: white;
        }

        .custom-table th,
        .custom-table td {
            border: 1px solid #dee2e6;
            padding: 15px;
            vertical-align: middle;
        }

        @media print {

            .navbar,
            .menu-container,
            .no-print,
            .bg-blob,
            .navbar-brand {
                display: none !important;
            }

            body {
                background: white !important;
                color: black !important;
            }

            .glass-card {
                border: none !important;
                background: none !important;
            }

            .custom-table {
                width: 100% !important;
                border: 1px solid #000 !important;
            }

            .container {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .col-md-9 {
                width: 100% !important;
            }
        }
    </style>
</head>

<body>
    <div class="bg-blob" style="top: -10%; right: 0;"></div>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top px-4 animate__animated animate__fadeInDown">
        <a class="navbar-brand fw-extrabold fs-3 d-flex align-items-center" href="index.php">
            <div class="p-2 bg-primary rounded-3 me-2 d-flex shadow-lg"><i class="bi bi-cpu-fill text-white"></i></div>
            <span>DIGI<span class="text-primary">CORE</span></span>
        </a>
        <div class="ms-auto d-flex align-items-center">
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3 no-print"><i class="bi bi-power"></i> Keluar</a>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <div class="row">
            <div class="col-md-3 mb-4 no-print">
                <div class="menu-container animate__animated animate__fadeInLeft">
                    <h6 class="text-uppercase small fw-bold text-primary mb-4 px-2" style="letter-spacing: 2px;">Menu Utama</h6>
                    <a href="index.php" class="nav-link-custom"><i class="bi bi-grid-1x2-fill"></i> Beranda</a>
                    <div class="my-3 border-top border-secondary opacity-25"></div>
                    <a href="pendataan_buku.php" class="nav-link-custom"><i class="bi bi-journal-text"></i> Pendataan Buku</a>
                    <a href="kategori.php" class="nav-link-custom"><i class="bi bi-tags"></i> Kategori Buku</a>
                    <a href="laporan.php" class="nav-link-custom"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
                    <a href="laporan_denda.php" class="nav-link-custom active text-danger"><i class="bi bi-cash-stack"></i> Laporan Denda</a>
                    <?php if ($lvl == 'administrator'): ?>
                        <a href="manajemen_petugas.php" class="nav-link-custom"><i class="bi bi-shield-check"></i> Manajemen Petugas</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-9">
                <div class="glass-card p-4 animate__animated animate__fadeInUp">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold text-white m-0"><i class="bi bi-cash-stack text-primary me-2"></i> Laporan Pendapatan Denda</h5>
                        <div class="no-print">
                            <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 fw-bold">
                                <i class="bi bi-printer me-2"></i> CETAK
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table custom-table shadow-sm">
                            <thead>
                                <tr class="text-center">
                                    <th width="50">No</th>
                                    <th class="text-start">Nama Peminjam</th>
                                    <th class="text-start">Judul Buku</th>
                                    <th>Tgl Kembali</th>
                                    <th>Tgl Real</th>
                                    <th class="text-end">Denda</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $total_semua = 0;
                                $sql = mysqli_query($conn, "SELECT peminjaman.*, user.NamaLengkap, buku.Judul 
                                                            FROM peminjaman 
                                                            JOIN user ON peminjaman.UserID = user.UserID 
                                                            JOIN buku ON peminjaman.BukuID = buku.BukuID 
                                                            WHERE peminjaman.Denda > 0 
                                                            ORDER BY TanggalPengembalian DESC");

                                while ($row = mysqli_fetch_array($sql)) {
                                    $total_semua += $row['Denda'];
                                ?>
                                    <tr>
                                        <td class="text-center fw-bold"><?= $no++; ?></td>
                                        <td><?= $row['NamaLengkap']; ?></td>
                                        <td><?= $row['Judul']; ?></td>
                                        <td class="text-center small"><?= $row['TanggalPeminjaman']; ?></td>
                                        <td class="text-center small"><?= $row['TanggalPengembalian']; ?></td>
                                        <td class="text-end text-danger fw-bold">Rp <?= number_format($row['Denda'], 0, ',', '.'); ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                            <tfoot class="table-dark">
                                <tr>
                                    <th colspan="5" class="text-end">TOTAL PENDAPATAN :</th>
                                    <th class="text-end text-warning">Rp <?= number_format($total_semua, 0, ',', '.'); ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <?php if (mysqli_num_rows($sql) == 0) : ?>
                        <div class="alert alert-info text-center mt-3 bg-dark text-white border-0">Belum ada data denda yang masuk.</div>
                    <?php endif; ?>

                    <p class="text-muted small mt-3 no-print">* Laporan ini hanya menampilkan data peminjam yang terlambat mengembalikan buku.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>