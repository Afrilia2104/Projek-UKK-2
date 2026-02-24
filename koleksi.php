<?php
include 'koneksi.php';
session_start();

if ($_SESSION['user']['Level'] != 'peminjam') {
    header("location:index.php");
    exit;
}

$user = $_SESSION['user'];
$userID = $user['UserID'];
$lvl = $user['Level'];

$query_user = mysqli_query($conn, "SELECT * FROM user WHERE UserID = '$userID'");
$data_profil = mysqli_fetch_array($query_user);

if (isset($_GET['hapus'])) {
    $koleksiID = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM koleksipribadi WHERE KoleksiID='$koleksiID' AND UserID='$userID'");
    header("location:koleksi.php");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Pribadi - DIGICORE</title>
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

        @keyframes floating {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .card-buku {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 18px;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            animation: floating 4s ease-in-out infinite;
        }

        .card-buku:hover {
            border-color: var(--primary-cyber);
            transform: scale(1.05) translateY(-5px);
            animation-play-state: paused;
            box-shadow: 0 0 25px rgba(0, 210, 255, 0.4);
            background: rgba(255, 255, 255, 0.07);
        }

        .img-container {
            /* Mengatur aspek rasio 3:4 (standar cover buku agar pas) */
            aspect-ratio: 3 / 4;
            height: auto;
            /* Biarkan tinggi menyesuaikan rasio */
            overflow: hidden;
            background: #1e293b;
            position: relative;
        }

        .img-container img {
            width: 100%;
            height: 100%;
            /* 'cover' memastikan gambar memenuhi kotak tanpa ruang kosong */
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .card-buku:hover .img-container img {
            transform: scale(1.2);
        }

        .book-title {
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 6px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.2;
            height: 2rem;
        }

        .book-meta {
            font-size: 0.7rem;
            color: #94a3b8;
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .book-meta span {
            color: #f1f5f9;
        }

        .status-badge-mini {
            font-size: 0.65rem;
            padding: 2px 8px;
            background: rgba(0, 210, 255, 0.1);
            color: var(--primary-cyber);
            border-radius: 50px;
            border: 1px solid rgba(0, 210, 255, 0.2);
            display: inline-block;
        }

        .btn-cyber-sm {
            background: linear-gradient(90deg, var(--primary-cyber), var(--secondary-cyber));
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 10px;
            font-size: 0.75rem;
            padding: 5px;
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
                    <span class="small fw-bold d-none d-sm-inline"><?= $data_profil['NamaLengkap'] ?></span>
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
                        <a href="koleksi.php" class="nav-link-custom active">
                            <i class="bi bi-bookmark-star"></i> Koleksi Saya
                        </a>
                        <a href="riwayat_peminjaman.php" class="nav-link-custom">
                            <i class="bi bi-clock-history"></i> Riwayat Pinjam
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-9">
                <div class="menu-container mb-4 animate__animated animate__fadeInRight">
                    <h5 class="fw-bold mb-0 text-white"><i class="bi bi-bookmark-star-fill text-warning me-2"></i> Koleksi Pribadi Saya</h5>
                </div>

                <div class="row g-3">
                    <?php
                    // Query diperbarui untuk mengambil NamaKategori
                    $query = mysqli_query($conn, "SELECT koleksipribadi.*, buku.Judul, buku.Penulis, buku.Penerbit, buku.Foto, buku.TahunTerbit, buku.BukuID, kategoribuku.NamaKategori
                                          FROM koleksipribadi 
                                          JOIN buku ON koleksipribadi.BukuID = buku.BukuID 
                                          LEFT JOIN kategoribuku_relasi ON buku.BukuID = kategoribuku_relasi.BukuID
                                          LEFT JOIN kategoribuku ON kategoribuku_relasi.KategoriID = kategoribuku.KategoriID
                                          WHERE koleksipribadi.UserID = '$userID'
                                          ORDER BY koleksipribadi.KoleksiID DESC");

                    if (mysqli_num_rows($query) == 0) {
                        echo "<div class='col-12'><div class='alert alert-info bg-dark border-secondary text-white rounded-4'>Belum ada buku dalam koleksi Anda.</div></div>";
                    }

                    while ($data = mysqli_fetch_array($query)) {
                    ?>
                        <div class="col-6 col-md-4 col-lg-3 animate__animated animate__fadeInUp">
                            <div class="card-buku">
                                <div class="img-container">
                                    <?php if (!empty($data['Foto']) && file_exists('assets/' . $data['Foto'])): ?>
                                        <img src="assets/<?= $data['Foto'] ?>" alt="<?= $data['Judul'] ?>">
                                    <?php else: ?>
                                        <div class="h-100 d-flex align-items-center justify-content-center text-secondary opacity-25">
                                            <i class="bi bi-image" style="font-size: 2rem;"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="card-body p-2">
                                    <div class="mb-1"><span class="status-badge-mini"><?= $data['NamaKategori'] ?? 'Umum' ?></span></div>

                                    <div class="book-title text-white"><?= $data['Judul'] ?></div>
                                    <div class="mb-2">
                                        <div class="book-meta">Penulis: <span><?= $data['Penulis'] ?></span></div>
                                        <div class="book-meta">Penerbit: <span><?= $data['Penerbit'] ?></span></div>
                                        <div class="book-meta">Tahun Terbit: <span><?= $data['TahunTerbit'] ?></span></div>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a href="ulasan.php?id=<?= $data['BukuID']; ?>" class="btn btn-cyber-sm flex-grow-1 text-decoration-none text-center">
                                            Ulasan
                                        </a>
                                        <a href="?hapus=<?= $data['KoleksiID']; ?>" class="btn btn-outline-danger btn-sm p-1" style="border-radius: 8px; font-size: 0.7rem;" onclick="return confirm('Hapus dari koleksi?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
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