<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman
if ($_SESSION['user']['Level'] != 'peminjam') {
    header("location:index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("location:peminjaman.php");
    exit;
}

$id = $_GET['id'];
$user = $_SESSION['user'];
$userID = $user['UserID'];

// Ambil Detail Buku - Pastikan kolom Stok ikut terambil
$query = mysqli_query($conn, "SELECT buku.*, kategoribuku.NamaKategori 
                              FROM buku 
                              LEFT JOIN kategoribuku_relasi ON buku.BukuID = kategoribuku_relasi.BukuID 
                              LEFT JOIN kategoribuku ON kategoribuku_relasi.KategoriID = kategoribuku.KategoriID
                              WHERE buku.BukuID = '$id'");
$data = mysqli_fetch_array($query);

// Hitung Rating
$query_rating = mysqli_query($conn, "SELECT AVG(Rating) as rata_rating, COUNT(*) as total_ulasan FROM ulasanbuku WHERE BukuID = '$id'");
$rating_data = mysqli_fetch_array($query_rating);
$rata_rating = round($rating_data['rata_rating'], 1) ?: 0;
$total_ulasan = $rating_data['total_ulasan'];

// Ambil Data Ulasan
$query_ulasan = mysqli_query($conn, "SELECT ulasanbuku.*, user.NamaLengkap 
                                     FROM ulasanbuku 
                                     LEFT JOIN user ON ulasanbuku.UserID = user.UserID 
                                     WHERE ulasanbuku.BukuID = '$id' 
                                     ORDER BY ulasanbuku.UlasanID DESC");

// --- LOGIKA STOK REAL-TIME ---
// Menghitung berapa banyak buku ini yang sedang dipinjam (StatusPeminjaman = 'Dipinjam')
$query_cek_pinjam = mysqli_query($conn, "SELECT COUNT(*) as jml_dipinjam FROM peminjaman WHERE BukuID = '$id' AND StatusPeminjaman = 'Dipinjam'");
$data_pinjam = mysqli_fetch_array($query_cek_pinjam);

// Sisa Stok = Stok Master (dari tabel buku) - Jumlah yang sedang dipinjam
$stok_sekarang = $data['Stok'] - $data_pinjam['jml_dipinjam'];

// Keamanan: Jika hasil minus (data tidak sinkron), paksa ke angka 0
if ($stok_sekarang < 0) {
    $stok_sekarang = 0;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail - <?= $data['Judul'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-cyber: #00d2ff;
            --glass: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at top right, #1e293b, #0f172a);
            color: #f8fafc;
            min-height: 100vh;
        }

        .navbar {
            background: rgba(15, 23, 42, 0.8) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--glass-border);
        }

        .detail-card {
            background: var(--glass);
            backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 30px;
            margin-top: 30px;
        }

        .img-main {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            object-fit: contain;
            background: rgba(0, 0, 0, 0.2);
            padding: 10px;
        }

        .info-stat {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 15px;
            text-align: center;
            border: 1px solid var(--glass-border);
            height: 100%;
        }

        .text-cyan {
            color: var(--primary-cyber);
        }

        .ulasan-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 20px;
            position: relative;
            border-left: 5px solid var(--primary-cyber);
        }

        .ulasan-user {
            font-weight: 800;
            font-size: 1.1rem;
            color: #fff;
            margin-bottom: 5px;
            display: block;
        }

        .ulasan-text {
            color: #94a3b8;
            font-style: italic;
            margin-bottom: 0;
        }

        .rating-stars {
            position: absolute;
            top: 25px;
            right: 25px;
            color: #ffc107;
        }
    </style>
</head>

<body>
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
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3"><i class="bi bi-power"></i> Keluar</a>
        </div>
    </nav>

    <div class="container pb-5">
        <a href="peminjaman.php" class="btn btn-link text-white text-decoration-none mt-4 animate__animated animate__fadeInLeft">
            <i class="bi bi-arrow-left"></i> Kembali ke Katalog
        </a>

        <div class="detail-card animate__animated animate__fadeInUp">
            <div class="row">
                <div class="col-md-4 mb-4 text-center">
                    <img src="assets/<?= $data['Foto'] ?>" class="img-main" alt="Cover">
                </div>

                <div class="col-md-8">
                    <span class="badge bg-primary mb-2 rounded-pill px-3"><?= $data['NamaKategori'] ?></span>
                    <h1 class="fw-bold display-6"><?= $data['Judul'] ?></h1>
                    <p class="text-secondary fs-5">Karya <span class="text-white fw-semibold"><?= $data['Penulis'] ?></span></p>

                    <div class="d-flex align-items-center mb-4">
                        <div class="text-warning me-2 fs-5">
                            <?php for ($i = 1; $i <= 5; $i++) {
                                echo ($i <= $rata_rating) ? '<i class="bi bi-star-fill"></i>' : '<i class="bi bi-star"></i>';
                            } ?>
                        </div>
                        <span class="fw-bold fs-5"><?= $rata_rating ?></span>
                        <span class="text-secondary ms-2">(<?= $total_ulasan ?> ulasan)</span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-6 col-sm-3">
                            <div class="info-stat">
                                <i class="bi bi-calendar3 text-cyan mb-1 d-block fs-4"></i>
                                <small class="text-secondary d-block uppercase small-extra">TERBIT</small>
                                <strong><?= $data['TahunTerbit'] ?></strong>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="info-stat">
                                <i class="bi bi-building text-cyan mb-1 d-block fs-4"></i>
                                <small class="text-secondary d-block uppercase small-extra">PENERBIT</small>
                                <strong style="font-size: 0.8rem;"><?= $data['Penerbit'] ?></strong>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="info-stat">
                                <i class="bi bi-arrow-repeat text-cyan mb-1 d-block fs-4"></i>
                                <small class="text-secondary d-block uppercase small-extra">STOK TERSEDIA</small>
                                <strong class="fs-5">
                                    <?= $stok_sekarang ?> / <?= $data['Stok'] ?>
                                </strong>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="info-stat">
                                <i class="bi bi-award text-cyan mb-1 d-block fs-4"></i>
                                <small class="text-secondary d-block uppercase small-extra">RATING</small>
                                <strong><?= $rata_rating ?>/5</strong>
                            </div>
                        </div>
                    </div>

                    <h5 class="fw-bold text-white mb-3 mt-4"><i class="bi bi-info-circle text-primary me-2"></i> Sinopsis Buku</h5>
                    <p class="text-secondary mb-5" style="line-height: 1.8; text-align: justify;">
                        Buku berjudul "<strong><?= $data['Judul'] ?></strong>" merupakan karya dari <strong><?= $data['Penulis'] ?></strong>.
                        Buku ini dikategorikan dalam kelompok <strong><?= $data['NamaKategori'] ?></strong> dan diterbitkan oleh <strong><?= $data['Penerbit'] ?></strong>.
                    </p>

                    <h4 class="fw-bold text-white mb-4"><i class="bi bi-chat-left-text-fill text-primary me-2"></i> Ulasan Pembaca</h4>
                    <div class="ulasan-list">
                        <?php if (mysqli_num_rows($query_ulasan) > 0): ?>
                            <?php while ($u = mysqli_fetch_array($query_ulasan)): ?>
                                <div class="ulasan-card animate__animated animate__fadeInUp">
                                    <span class="ulasan-user"><?= $u['NamaLengkap'] ?></span>
                                    <p class="ulasan-text">"<?= $u['Ulasan'] ?>"</p>
                                    <div class="rating-stars">
                                        <?php for ($i = 1; $i <= 5; $i++) {
                                            echo ($i <= $u['Rating']) ? '<i class="bi bi-star-fill"></i> ' : '<i class="bi bi-star"></i> ';
                                        } ?>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="p-4 text-center opacity-50">Belum ada ulasan untuk buku ini.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>