<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman
if ($_SESSION['user']['Level'] != 'peminjam') {
    header("location:index.php");
    exit;
}

$user = $_SESSION['user'];
$userID = $user['UserID'];
$lvl = $user['Level'];

// Ambil data profil terbaru untuk disinkronkan
$query_user = mysqli_query($conn, "SELECT * FROM user WHERE UserID = '$userID'");
$data_profil = mysqli_fetch_array($query_user);

// Logika Pengembalian
if (isset($_POST['kembalikan'])) {
    $pID = $_POST['PeminjamanID'];
    $tgl_kembali_real = date('Y-m-d');
    $batas_kembali = $_POST['BatasPengembalian'];
    $denda = 0;
    $tarif_denda = 2000;

    if (strtotime($tgl_kembali_real) > strtotime($batas_kembali)) {
        $selisih = strtotime($tgl_kembali_real) - strtotime($batas_kembali);
        $hari_terlambat = floor($selisih / (60 * 60 * 24));
        $denda = $hari_terlambat * $tarif_denda;
    }

    $query = mysqli_query($conn, "UPDATE peminjaman SET 
                                  TanggalPengembalian='$tgl_kembali_real', 
                                  StatusPeminjaman='Sudah Dikembalikan',
                                  Denda='$denda' 
                                  WHERE PeminjamanID='$pID'");

    if ($query) {
        echo "<script>alert('Buku berhasil dikembalikan!'); window.location='riwayat_peminjaman.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - DIGICORE</title>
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

        /* --- SIDEBAR NAVIGASI SINKRON DASHBOARD --- */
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

        /* --- STYLE CARD RIWAYAT --- */
        @keyframes floatCard {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-5px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .riwayat-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.4s;
            animation: floatCard 4s ease-in-out infinite;
        }

        .riwayat-card:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--primary-cyber);
            box-shadow: 0 0 30px rgba(0, 210, 255, 0.15);
            transform: scale(1.01);
            animation-play-state: paused;
        }

        .status-pill {
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 800;
        }

        .status-dipinjam {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .status-kembali {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .btn-action {
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.8rem;
            padding: 10px 20px;
        }
    </style>
</head>

<body>
    <div class="bg-blob" style="top: -10%; right: 0;"></div>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top px-4 animate__animated animate__fadeInDown">
        <a class="navbar-brand fw-extrabold fs-3 d-flex align-items-center" href="index.php">
            <div class="p-2 bg-primary rounded-3 me-2 d-flex shadow-lg">
                <i class="bi bi-cpu-fill text-white"></i>
            </div>
            <span>DIGI<span class="text-primary">CORE</span></span>
        </a>
        <div class="ms-auto d-flex align-items-center">
            <div class="dropdown me-3">
                <a href="#" class="text-white text-decoration-none d-flex align-items-center bg-white bg-opacity-10 py-1 px-3 rounded-pill">
                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=<?= $data_profil['NamaLengkap'] ?>" width="30" class="me-2 rounded-circle border border-primary">
                    <span class="small fw-bold"><?= $data_profil['NamaLengkap'] ?></span>
                </a>
            </div>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                <i class="bi bi-power"></i> Keluar
            </a>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="menu-container animate__animated animate__fadeInLeft">
                    <h6 class="text-uppercase small fw-bold text-primary mb-4 px-2" style="letter-spacing: 2px;">Menu Utama</h6>
                    <a href="index.php" class="nav-link-custom">
                        <i class="bi bi-grid-1x2-fill"></i> Beranda
                    </a>
                    <?php if ($lvl == 'peminjam'): ?>
                        <div class="my-3 border-top border-secondary opacity-25"></div>
                        <a href="peminjaman.php" class="nav-link-custom">
                            <i class="bi bi-search-heart"></i> Pinjam Buku
                        </a>
                        <a href="koleksi.php" class="nav-link-custom">
                            <i class="bi bi-bookmark-star"></i> Koleksi Saya
                        </a>
                        <a href="riwayat_peminjaman.php" class="nav-link-custom active">
                            <i class="bi bi-clock-history"></i> Riwayat Pinjam
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-9">
                <div class="menu-container animate__animated animate__fadeInRight">
                    <h5 class="fw-bold mb-4 text-white"><i class="bi bi-clock-history text-primary me-2"></i> Riwayat Peminjaman</h5>

                    <?php
                    $sql = mysqli_query($conn, "SELECT peminjaman.*, buku.Judul, buku.BukuID 
                                                FROM peminjaman 
                                                JOIN buku ON peminjaman.BukuID = buku.BukuID 
                                                WHERE peminjaman.UserID = '$userID' ORDER BY PeminjamanID DESC");

                    while ($data = mysqli_fetch_array($sql)) {
                        $is_dipinjam = ($data['StatusPeminjaman'] == 'Dipinjam');
                        $tgl_sekarang = date('Y-m-d');
                        $batas = $data['TanggalPengembalian'];
                        $denda_val = 0;

                        if ($is_dipinjam && strtotime($tgl_sekarang) > strtotime($batas)) {
                            $selisih = strtotime($tgl_sekarang) - strtotime($batas);
                            $hari = floor($selisih / (60 * 60 * 24));
                            $denda_val = $hari * 2000;
                        }
                    ?>
                        <div class="riwayat-card">
                            <div class="row align-items-center">
                                <div class="col-md-5">
                                    <div style="font-size: 0.75rem; color: #64748b; text-uppercase; font-weight: 700;">Judul Buku</div>
                                    <div class="fw-bold text-white text-truncate"><?= $data['Judul'] ?></div>
                                    <?php if ($denda_val > 0): ?>
                                        <span class="badge bg-danger mt-1">Denda: Rp <?= number_format($denda_val, 0, ',', '.') ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-2 text-center">
                                    <div style="font-size: 0.75rem; color: #64748b; text-uppercase; font-weight: 700;">Pinjam</div>
                                    <div class="text-white small"><?= $data['TanggalPeminjaman'] ?></div>
                                </div>
                                <div class="col-md-2 text-center">
                                    <div style="font-size: 0.75rem; color: #64748b; text-uppercase; font-weight: 700;">Batas</div>
                                    <div class="text-warning small"><?= $data['TanggalPengembalian'] ?></div>
                                </div>
                                <div class="col-md-3 text-end">
                                    <div class="d-flex flex-column align-items-end gap-2">
                                        <span class="status-pill <?= $is_dipinjam ? 'status-dipinjam' : 'status-kembali' ?>">
                                            <?= strtoupper($data['StatusPeminjaman']) ?>
                                        </span>

                                        <?php if ($is_dipinjam) : ?>
                                            <form method="post">
                                                <input type="hidden" name="PeminjamanID" value="<?= $data['PeminjamanID']; ?>">
                                                <input type="hidden" name="BatasPengembalian" value="<?= $data['TanggalPengembalian']; ?>">
                                                <button type="submit" name="kembalikan" class="btn btn-danger btn-action shadow-sm" onclick="return confirm('Kembalikan buku ini?')">
                                                    KEMBALIKAN
                                                </button>
                                            </form>
                                        <?php else : ?>
                                            <a href="ulasan.php?id=<?= $data['BukuID']; ?>" class="btn btn-primary btn-action shadow-sm" style="background: linear-gradient(90deg, #00d2ff, #3a7bd5); border:none;">
                                                ULASAN
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>