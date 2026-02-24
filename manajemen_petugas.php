<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman: Hanya Administrator yang boleh masuk
if ($_SESSION['user']['Level'] != 'administrator') {
    header("location:index.php");
    exit;
}

$user = $_SESSION['user'];
$userID = $user['UserID'];
$lvl = $user['Level'];

// LOGIKA TAMBAH PETUGAS (ASLI)
if (isset($_POST['tambah_petugas'])) {
    $username = mysqli_real_escape_string($conn, $_POST['Username']);
    $password = md5($_POST['Password']);
    $email = mysqli_real_escape_string($conn, $_POST['Email']);
    $nama = mysqli_real_escape_string($conn, $_POST['NamaLengkap']);
    $alamat = mysqli_real_escape_string($conn, $_POST['Alamat']);
    $level = 'petugas';

    $cek = mysqli_query($conn, "SELECT * FROM user WHERE Username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah digunakan!');</script>";
    } else {
        $query = mysqli_query($conn, "INSERT INTO user (Username, Password, Email, NamaLengkap, Alamat, Level) 
                                      VALUES ('$username', '$password', '$email', '$nama', '$alamat', '$level')");
        if ($query) {
            echo "<script>alert('Akun Petugas Berhasil Ditambahkan'); window.location='manajemen_user.php';</script>";
        }
    }
}

// LOGIKA EDIT PETUGAS (POP-UP)
if (isset($_POST['edit_petugas'])) {
    $id = $_POST['UserID'];
    $username = mysqli_real_escape_string($conn, $_POST['Username']);
    $email = mysqli_real_escape_string($conn, $_POST['Email']);
    $nama = mysqli_real_escape_string($conn, $_POST['NamaLengkap']);
    $alamat = mysqli_real_escape_string($conn, $_POST['Alamat']);

    if (!empty($_POST['Password'])) {
        $password = md5($_POST['Password']);
        $query = mysqli_query($conn, "UPDATE user SET Username='$username', Password='$password', Email='$email', NamaLengkap='$nama', Alamat='$alamat' WHERE UserID='$id'");
    } else {
        $query = mysqli_query($conn, "UPDATE user SET Username='$username', Email='$email', NamaLengkap='$nama', Alamat='$alamat' WHERE UserID='$id'");
    }

    if ($query) {
        echo "<script>alert('Data Berhasil Diperbarui'); window.location='manajemen_user.php';</script>";
    }
}

// LOGIKA HAPUS PETUGAS (ASLI)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM user WHERE UserID='$id' AND Level='petugas'");
    echo "<script>alert('Akun Petugas Berhasil Dihapus'); window.location='manajemen_user.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Petugas - DIGICORE</title>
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

        /* SIDEBAR / MENU UTAMA (IDENTIK DENGAN HALAMAN LAIN) */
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

        /* TABEL GAYA DIGICORE */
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
            padding: 12px 15px;
        }

        /* PERBAIKAN INPUT (TEKS PUTIH DAN TERLIHAT JELAS) */
        .form-control {
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid var(--glass-border) !important;
            color: #ffffff !important;
            border-radius: 12px;
        }

        .form-control:focus,
        .form-control:hover {
            background: rgba(255, 255, 255, 0.12) !important;
            color: #ffffff !important;
            border-color: var(--primary-cyber) !important;
            box-shadow: none !important;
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
        <div class="ms-auto">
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
                    <a href="kategori.php" class="nav-link-custom"><i class="bi bi-tags"></i> Kategori Buku</a>
                    <a href="laporan.php" class="nav-link-custom"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
                    <a href="laporan_denda.php" class="nav-link-custom text-danger"><i class="bi bi-cash-stack"></i> Laporan Denda</a>
                    <?php if ($lvl == 'administrator'): ?>
                        <a href="manajemen_user.php" class="nav-link-custom active"><i class="bi bi-shield-check"></i> Manajemen Petugas</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-9">
                <div class="row">
                    <div class="col-lg-5 mb-4">
                        <div class="glass-card p-4 animate__animated animate__fadeInDown">
                            <h5 class="fw-bold text-white mb-4"><i class="bi bi-person-plus-fill text-primary"></i> Tambah Akun</h5>
                            <form method="post">
                                <div class="mb-3">
                                    <label class="small fw-bold text-secondary mb-1">USERNAME</label>
                                    <input type="text" name="Username" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold text-secondary mb-1">PASSWORD</label>
                                    <input type="password" name="Password" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold text-secondary mb-1">EMAIL</label>
                                    <input type="email" name="Email" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold text-secondary mb-1">NAMA LENGKAP</label>
                                    <input type="text" name="NamaLengkap" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold text-secondary mb-1">ALAMAT</label>
                                    <textarea name="Alamat" class="form-control" rows="2" required></textarea>
                                </div>
                                <button type="submit" name="tambah_petugas" class="btn btn-primary w-100 rounded-pill fw-bold py-2 shadow-sm">DAFTARKAN</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="glass-card p-4 animate__animated animate__fadeInUp">
                            <h5 class="fw-bold text-white mb-4"><i class="bi bi-people-fill text-primary"></i> Daftar Petugas</h5>
                            <div class="table-responsive">
                                <table class="table custom-table shadow-sm">
                                    <thead>
                                        <tr class="text-center">
                                            <th>Detail</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query_petugas = "SELECT * FROM user WHERE Level='petugas' ORDER BY UserID DESC";
                                        $sql = mysqli_query($conn, $query_petugas);
                                        while ($data = mysqli_fetch_array($sql)) {
                                        ?>
                                            <tr>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= $data['NamaLengkap']; ?></div>
                                                    <div class="small text-primary">@<?= $data['Username']; ?></div>
                                                </td>
                                                <td class="text-center">
                                                    <button class="btn btn-warning btn-sm text-white px-2" data-bs-toggle="modal" data-bs-target="#editPop<?= $data['UserID']; ?>"><i class="bi bi-pencil-square"></i></button>
                                                    <a href="manajemen_user.php?hapus=<?= $data['UserID']; ?>" class="btn btn-danger btn-sm px-2" onclick="return confirm('Hapus petugas ini?')"><i class="bi bi-trash"></i></a>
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
        </div>
    </div>

    <?php
    $sql_modal = mysqli_query($conn, $query_petugas);
    while ($dm = mysqli_fetch_array($sql_modal)) {
    ?>
        <div class="modal fade" id="editPop<?= $dm['UserID']; ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-dark text-white border-primary" style="border-radius: 20px;">
                    <form method="post">
                        <div class="modal-body p-4">
                            <input type="hidden" name="UserID" value="<?= $dm['UserID']; ?>">
                            <h6 class="mb-4 text-primary fw-bold text-center">Update Data Petugas</h6>
                            <div class="mb-2 small">USERNAME
                                <input type="text" name="Username" class="form-control" value="<?= $dm['Username']; ?>" required>
                            </div>
                            <div class="mb-2 small">EMAIL
                                <input type="email" name="Email" class="form-control" value="<?= $dm['Email']; ?>" required>
                            </div>
                            <div class="mb-2 small">NAMA LENGKAP
                                <input type="text" name="NamaLengkap" class="form-control" value="<?= $dm['NamaLengkap']; ?>" required>
                            </div>
                            <div class="mb-2 small">ALAMAT
                                <textarea name="Alamat" class="form-control" rows="2" required><?= $dm['Alamat']; ?></textarea>
                            </div>
                            <div class="mb-3 small">PASSWORD BARU (Opsional)
                                <input type="password" name="Password" class="form-control">
                            </div>
                            <button type="submit" name="edit_petugas" class="btn btn-primary w-100 rounded-pill fw-bold">SIMPAN PERUBAHAN</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php } ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>