<?php
include 'koneksi.php';
session_start();

if ($_SESSION['user']['Level'] == 'peminjam') {
    header("location:index.php");
    exit;
}

$user = $_SESSION['user'];
$lvl = $user['Level'];

// Tambah Kategori
if (isset($_POST['tambah_kategori'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['NamaKategori']);
    mysqli_query($conn, "INSERT INTO kategoribuku (NamaKategori) VALUES ('$nama')");
    echo "<script>alert('Kategori berhasil ditambah'); window.location='kategori.php';</script>";
}

// Edit Kategori (Fitur Baru)
if (isset($_POST['edit_kategori'])) {
    $id = $_POST['KategoriID'];
    $nama = mysqli_real_escape_string($conn, $_POST['NamaKategori']);
    $query = mysqli_query($conn, "UPDATE kategoribuku SET NamaKategori='$nama' WHERE KategoriID='$id'");
    if ($query) {
        echo "<script>alert('Kategori berhasil diperbarui'); window.location='kategori.php';</script>";
    }
}

// Hapus Kategori
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM kategoribuku_relasi WHERE KategoriID='$id'");
    $query = mysqli_query($conn, "DELETE FROM kategoribuku WHERE KategoriID='$id'");
    if ($query) {
        echo "<script>alert('Kategori berhasil dihapus'); window.location='kategori.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Buku - DIGICORE</title>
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

        .animasi-float {
            animation: floating 3s ease-in-out infinite;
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

        .custom-table tbody tr:hover {
            background-color: rgba(0, 210, 255, 0.05) !important;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            color: white !important;
            border-radius: 15px;
            padding: 10px 15px;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--primary-cyber);
            box-shadow: none;
            color: white;
        }

        /* Modal Theme - Sesuai Design Anda */
        .modal-content {
            background: #1e293b !important;
            color: white;
            border: 1px solid var(--primary-cyber);
            border-radius: 20px;
        }

        /* SOLUSI AGAR BISA DIPENCET: Menghapus backdrop yang menutupi modal */
        .modal-backdrop {
            opacity: 0.5 !important;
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
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3"><i class="bi bi-power"></i> Keluar</a>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="menu-container animate__animated animate__fadeInLeft">
                    <h6 class="text-uppercase small fw-bold text-primary mb-4 px-2" style="letter-spacing: 2px;">Menu Utama</h6>
                    <a href="index.php" class="nav-link-custom"><i class="bi bi-grid-1x2-fill"></i> Beranda</a>
                    <div class="my-3 border-top border-secondary opacity-25"></div>
                    <a href="pendataan_buku.php" class="nav-link-custom"><i class="bi bi-journal-text"></i> Pendataan Buku</a>
                    <a href="kategori.php" class="nav-link-custom active"><i class="bi bi-tags"></i> Kategori Buku</a>
                    <a href="laporan.php" class="nav-link-custom"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
                    <a href="laporan_denda.php" class="nav-link-custom text-danger"><i class="bi bi-cash-stack"></i> Laporan Denda</a>
                    <?php if ($lvl == 'administrator'): ?>
                        <a href="manajemen_petugas.php" class="nav-link-custom"><i class="bi bi-shield-check"></i> Manajemen Petugas</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-9">
                <div class="glass-card p-4 mb-4 animasi-float animate__animated animate__fadeInDown">
                    <h5 class="fw-bold text-white mb-4"><i class="bi bi-tag-fill text-primary me-2"></i> Tambah Kategori Baru</h5>
                    <form method="post">
                        <div class="row g-3">
                            <div class="col-md-9">
                                <label class="small fw-bold text-secondary mb-1">NAMA KATEGORI</label>
                                <input type="text" name="NamaKategori" class="form-control" placeholder="Contoh: Novel, Sejarah, Teknologi..." required>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" name="tambah_kategori" class="btn btn-primary w-100 rounded-pill fw-bold py-2 shadow" style="background: linear-gradient(90deg, var(--primary-cyber), var(--secondary-cyber)); border:none;">
                                    <i class="bi bi-plus-lg me-2"></i> SIMPAN
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="glass-card p-4 animate__animated animate__fadeInUp">
                    <h5 class="fw-bold text-white mb-4"><i class="bi bi-table text-primary me-2"></i> Daftar Kategori</h5>
                    <div class="table-responsive">
                        <table class="table custom-table shadow-sm">
                            <thead>
                                <tr class="text-center">
                                    <th width="80">No</th>
                                    <th>Nama Kategori</th>
                                    <th width="200">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $sql = mysqli_query($conn, "SELECT * FROM kategoribuku ORDER BY NamaKategori ASC");
                                if (mysqli_num_rows($sql) == 0) {
                                    echo "<tr><td colspan='3' class='text-center py-3 text-muted'>Belum ada kategori.</td></tr>";
                                }
                                while ($data = mysqli_fetch_array($sql)) {
                                ?>
                                    <tr>
                                        <td class="text-center fw-bold"><?= $no++; ?></td>
                                        <td class="fw-bold text-dark text-center"><?= $data['NamaKategori']; ?></td>
                                        <td class="text-center">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <button type="button" class="btn btn-warning btn-sm fw-bold px-3 text-white rounded-pill"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editModalKategori<?= $data['KategoriID']; ?>">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </button>
                                                <a href="kategori.php?hapus=<?= $data['KategoriID']; ?>"
                                                    class="btn btn-danger btn-sm fw-bold px-3 rounded-pill"
                                                    onclick="return confirm('PERINGATAN: Menghapus kategori ini akan melepas status kategori pada buku yang terkait. Lanjutkan?')">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    $sql_modal = mysqli_query($conn, "SELECT * FROM kategoribuku");
    while ($m = mysqli_fetch_array($sql_modal)) {
    ?>
        <div class="modal fade" id="editModalKategori<?= $m['KategoriID']; ?>" tabindex="-1" aria-labelledby="modalLabel<?= $m['KategoriID']; ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow-lg">
                    <form method="post">
                        <div class="modal-body p-4">
                            <h5 class="fw-bold text-primary mb-4"><i class="bi bi-pencil-square"></i> Edit Kategori</h5>
                            <input type="hidden" name="KategoriID" value="<?= $m['KategoriID']; ?>">
                            <div class="mb-3">
                                <label class="small fw-bold text-secondary mb-1">NAMA KATEGORI</label>
                                <input type="text" name="NamaKategori" class="form-control bg-dark border-secondary text-white" value="<?= $m['NamaKategori']; ?>" required>
                            </div>
                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" name="edit_kategori" class="btn btn-primary w-100 rounded-pill fw-bold">UPDATE</button>
                                <button type="button" class="btn btn-outline-secondary w-100 rounded-pill fw-bold" data-bs-dismiss="modal">BATAL</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php } ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>