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

if (isset($_POST['pinjam'])) {
    $bukuID = $_POST['BukuID'];
    $tgl_pinjam = date('Y-m-d');
    $tgl_kembali = date('Y-m-d', strtotime('+7 days'));
    $status = "Dipinjam";
    $query = mysqli_query($conn, "INSERT INTO peminjaman (UserID, BukuID, TanggalPeminjaman, TanggalPengembalian, StatusPeminjaman) 
                                  VALUES ('$userID', '$bukuID', '$tgl_pinjam', '$tgl_kembali', '$status')");
    if ($query) {
        echo "<script>alert('Buku Berhasil Dipinjam!'); window.location='riwayat_peminjaman.php';</script>";
        exit;
    }
}

if (isset($_POST['tambah_koleksi'])) {
    $bid = $_POST['BukuID'];
    $cek = mysqli_query($conn, "SELECT * FROM koleksipribadi WHERE UserID='$userID' AND BukuID='$bid'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Buku sudah ada di koleksi pribadi Anda!');</script>";
    } else {
        $query = mysqli_query($conn, "INSERT INTO koleksipribadi (UserID, BukuID) VALUES ('$userID', '$bid')");
        if ($query) {
            echo "<script>alert('Berhasil ditambahkan ke Koleksi!'); window.location='koleksi.php';</script>";
            exit;
        }
    }
}

$filter_kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Buku - DIGICORE</title>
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

        /* --- ANIMASI GERAK PADA KOTAK BUKU --- */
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

        @keyframes cyber-glow {
            0% {
                box-shadow: 0 0 5px rgba(0, 210, 255, 0.2);
            }

            50% {
                box-shadow: 0 0 20px rgba(0, 210, 255, 0.5);
            }

            100% {
                box-shadow: 0 0 5px rgba(0, 210, 255, 0.2);
            }
        }

        .card-buku {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 18px;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            /* Efek gerak mengambang otomatis */
            animation: floating 4s ease-in-out infinite;
        }

        /* Variasi waktu animasi agar tidak gerak berbarengan (lebih natural) */
        .row>div:nth-child(2n) .card-buku {
            animation-delay: 0.5s;
        }

        .row>div:nth-child(3n) .card-buku {
            animation-delay: 1s;
        }

        .card-buku:hover {
            border-color: var(--primary-cyber);
            transform: scale(1.05) translateY(-5px);
            /* Sedikit membesar saat disentuh */
            animation-play-state: paused;
            /* Berhenti mengambang saat di-hover agar mudah diklik */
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
            /* Gambar nge-zoom saat hover */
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

        .btn-pinjam-sm {
            background: linear-gradient(90deg, var(--primary-cyber), var(--secondary-cyber));
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 10px;
            font-size: 0.75rem;
            padding: 5px;
            transition: 0.3s;
        }

        .btn-pinjam-sm:hover {
            filter: brightness(1.2);
            letter-spacing: 1px;
        }

        .status-badge-mini {
            font-size: 0.65rem;
            padding: 2px 8px;
            background: rgba(0, 210, 255, 0.1);
            color: var(--primary-cyber);
            border-radius: 50px;
            border: 1px solid rgba(0, 210, 255, 0.2);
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
                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=<?= $user['NamaLengkap'] ?>" width="30" class="me-2 rounded-circle border border-primary">
                    <span class="small fw-bold d-none d-sm-inline"><?= $user['NamaLengkap'] ?></span>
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
                        <a href="peminjaman.php" class="nav-link-custom active">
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
                <div class="menu-container mb-4 animate__animated animate__fadeInRight">
                    <form method="get" class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <h5 class="fw-bold mb-0 text-white"><i class="bi bi-book-half text-primary me-2"></i> Katalog Buku</h5>
                        </div>
                        <div class="col-md-4">
                            <select name="kategori" class="form-select bg-dark border-secondary text-white rounded-pill px-3 shadow-none">
                                <option value="">Semua Kategori</option>
                                <?php
                                $kats = mysqli_query($conn, "SELECT * FROM kategoribuku");
                                while ($k = mysqli_fetch_array($kats)) {
                                    $selected = ($filter_kategori == $k['KategoriID']) ? 'selected' : '';
                                    echo "<option value='" . $k['KategoriID'] . "' $selected>" . $k['NamaKategori'] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100 rounded-pill px-4" style="background: linear-gradient(90deg, #00d2ff, #3a7bd5); border:none;">Filter</button>
                        </div>
                    </form>
                </div>

                <div class="row g-3">
                    <?php
                    $query_str = "SELECT buku.*, kategoribuku.NamaKategori 
                                  FROM buku 
                                  LEFT JOIN kategoribuku_relasi ON buku.BukuID = kategoribuku_relasi.BukuID 
                                  LEFT JOIN kategoribuku ON kategoribuku_relasi.KategoriID = kategoribuku.KategoriID";
                    if (!empty($filter_kategori)) {
                        $query_str .= " WHERE kategoribuku.KategoriID = '$filter_kategori'";
                    }
                    $query_str .= " ORDER BY buku.BukuID DESC";
                    $sql = mysqli_query($conn, $query_str);

                    while ($data = mysqli_fetch_array($sql)) {
                    ?>
                        <div class="col-6 col-md-4 col-lg-3">

                            <a href="detail_buku.php?id=<?= $data['BukuID'] ?>" style="text-decoration: none; color: inherit; display: block;">

                                <div class="card-buku shadow">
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

                                        <form method="post" class="d-flex gap-1">
                                            <input type="hidden" name="BukuID" value="<?= $data['BukuID'] ?>">
                                            <button type="submit" name="pinjam" class="btn btn-pinjam-sm flex-grow-1">Pinjam</button>
                                            <button type="submit" name="tambah_koleksi" class="btn btn-outline-info btn-sm p-1" style="border-radius: 8px; font-size: 0.7rem;">
                                                <i class="bi bi-bookmark"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>