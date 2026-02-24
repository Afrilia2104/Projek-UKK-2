<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman
if (!isset($_SESSION['user'])) {
    header("location:auth.php");
    exit;
}

$user = $_SESSION['user'];
$userID = $user['UserID'];
$lvl = $user['Level'];
$bukuID = $_GET['id']; // ID Buku yang diulas

// Ambil data profil terbaru untuk navbar
$query_user = mysqli_query($conn, "SELECT * FROM user WHERE UserID = '$userID'");
$data_profil = mysqli_fetch_array($query_user);

// Ambil Detail Buku
$buku_res = mysqli_query($conn, "SELECT * FROM buku WHERE BukuID='$bukuID'");
$buku = mysqli_fetch_array($buku_res);

// Simpan Ulasan Baru
if (isset($_POST['simpan_ulasan'])) {
    $ulasan = mysqli_real_escape_string($conn, $_POST['Ulasan']);
    $rating = $_POST['Rating'];

    mysqli_query($conn, "INSERT INTO ulasanbuku (UserID, BukuID, Ulasan, Rating) 
                         VALUES ('$userID', '$bukuID', '$ulasan', '$rating')");
    echo "<script>alert('Ulasan berhasil dikirim!'); window.location='ulasan.php?id=$bukuID';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan: <?= $buku['Judul']; ?> - DIGICORE</title>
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

        /* --- STYLE CARD KONTEN --- */
        .glass-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 25px;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            color: white;
            border-radius: 12px;
        }

        .btn-cyber {
            background: linear-gradient(90deg, var(--primary-cyber), var(--secondary-cyber));
            border: none;
            color: white;
            font-weight: 700;
            border-radius: 12px;
            transition: 0.3s;
        }

        .btn-cyber:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 210, 255, 0.3);
            color: white;
        }

        .ulasan-item {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid var(--primary-cyber);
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
            <div class="dropdown me-3">
                <a href="#" class="text-white text-decoration-none d-flex align-items-center bg-white bg-opacity-10 py-1 px-3 rounded-pill">
                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=<?= $data_profil['NamaLengkap'] ?>" width="30" class="me-2 rounded-circle border border-primary">
                    <span class="small fw-bold d-none d-sm-inline"><?= $data_profil['NamaLengkap'] ?></span>
                </a>
            </div>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3"><i class="bi bi-power"></i> Keluar</a>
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
                        <a href="riwayat_peminjaman.php" class="nav-link-custom">
                            <i class="bi bi-clock-history"></i> Riwayat Pinjam
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-9">
                <div class="row g-4">
                    <div class="col-lg-5 animate__animated animate__fadeInUp">
                        <div class="glass-card">
                            <h4 class="fw-bold text-white mb-4"><i class="bi bi-pencil-square text-primary me-2"></i> Beri Ulasan</h4>
                            <div class="p-3 mb-4 rounded-4" style="background: rgba(0, 210, 255, 0.05); border: 1px solid rgba(0, 210, 255, 0.1);">
                                <h6 class="fw-bold text-white mb-1"><?= $buku['Judul']; ?></h6>
                                <p class="text-secondary small mb-0">Penulis: <?= $buku['Penulis']; ?></p>
                            </div>

                            <form method="post">
                                <div class="mb-3">
                                    <label class="small fw-bold text-secondary mb-2">RATING (1 - 10)</label>
                                    <input type="number" name="Rating" class="form-control" min="1" max="10" placeholder="Rating" required>
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold text-secondary mb-2">ULASAN ANDA</label>
                                    <textarea name="Ulasan" class="form-control" rows="5" placeholder="Tulis ulasan Anda..." required></textarea>
                                </div>
                                <button type="submit" name="simpan_ulasan" class="btn btn-cyber w-100 py-3 mt-2">
                                    KIRIM ULASAN <i class="bi bi-send-fill ms-2"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-7 animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                        <div class="glass-card">
                            <h4 class="fw-bold text-white mb-4"><i class="bi bi-chat-left-dots text-primary me-2"></i> Daftar Ulasan</h4>
                            <div style="max-height: 500px; overflow-y: auto; padding-right: 10px;">
                                <?php
                                $ulasan_query = mysqli_query($conn, "SELECT ulasanbuku.*, user.NamaLengkap 
                                                                     FROM ulasanbuku 
                                                                     JOIN user ON ulasanbuku.UserID = user.UserID 
                                                                     WHERE BukuID = '$bukuID' ORDER BY UlasanID DESC");

                                if (mysqli_num_rows($ulasan_query) == 0) {
                                    echo "<div class='text-center py-5 opacity-50'><p>Belum ada ulasan.</p></div>";
                                }

                                while ($u = mysqli_fetch_array($ulasan_query)) {
                                ?>
                                    <div class="ulasan-item">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="fw-bold text-white small"><?= $u['NamaLengkap'] ?></span>
                                            <span class="badge bg-warning text-dark">⭐ <?= $u['Rating'] ?>/10</span>
                                        </div>
                                        <p class="text-secondary small mb-0 italic">"<?= $u['Ulasan'] ?>"</p>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>