<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman
if ($_SESSION['user']['Level'] == 'peminjam') {
    header("location:index.php");
    exit;
}

$user = $_SESSION['user'];
$userID = $user['UserID'];
$lvl = $user['Level'];

$query_user = mysqli_query($conn, "SELECT * FROM user WHERE UserID = '$userID'");
$data_profil = mysqli_fetch_array($query_user);

// --- LOGIKA PROGRAM ---
if (isset($_POST['tambah'])) {
    $judul = $_POST['Judul'];
    $penulis = $_POST['Penulis'];
    $penerbit = $_POST['Penerbit'];
    $tahun = $_POST['TahunTerbit'];
    $stok = $_POST['Stok'];
    $kategoriID = $_POST['KategoriID'];
    $foto = $_FILES['Foto']['name'];
    $tmp = $_FILES['Foto']['tmp_name'];
    $lokasi = 'assets/';
    $nama_foto = date('dmYHis') . $foto;
    if (!is_dir($lokasi)) {
        mkdir($lokasi, 0777, true);
    }
    if (move_uploaded_file($tmp, $lokasi . $nama_foto)) {
        $query = mysqli_query($conn, "INSERT INTO buku (Judul, Penulis, Penerbit, TahunTerbit, Foto, Stok) VALUES ('$judul', '$penulis', '$penerbit', '$tahun', '$nama_foto', '$stok')");
        if ($query) {
            $bukuID = mysqli_insert_id($conn);
            if (!empty($kategoriID)) {
                mysqli_query($conn, "INSERT INTO kategoribuku_relasi (BukuID, KategoriID) VALUES ('$bukuID', '$kategoriID')");
            }
            echo "<script>alert('Data Berhasil Ditambah'); window.location='pendataan_buku.php';</script>";
        }
    }
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $data_foto = mysqli_fetch_array(mysqli_query($conn, "SELECT Foto FROM buku WHERE BukuID='$id'"));
    if (!empty($data_foto['Foto'])) {
        @unlink('assets/' . $data_foto['Foto']);
    }
    mysqli_query($conn, "DELETE FROM kategoribuku_relasi WHERE BukuID='$id'");
    mysqli_query($conn, "DELETE FROM koleksipribadi WHERE BukuID='$id'");
    mysqli_query($conn, "DELETE FROM peminjaman WHERE BukuID='$id'");
    mysqli_query($conn, "DELETE FROM ulasanbuku WHERE BukuID='$id'");
    $query = mysqli_query($conn, "DELETE FROM buku WHERE BukuID='$id'");
    if ($query) {
        echo "<script>alert('Data Berhasil Dihapus'); window.location='pendataan_buku.php';</script>";
    }
}

if (isset($_POST['edit'])) {
    $id = $_POST['BukuID'];
    $judul = $_POST['Judul'];
    $penulis = $_POST['Penulis'];
    $penerbit = $_POST['Penerbit'];
    $tahun = $_POST['TahunTerbit'];
    $stok = $_POST['Stok'];
    $kategoriID = $_POST['KategoriID'];
    $foto = $_FILES['Foto']['name'];
    $tmp = $_FILES['Foto']['tmp_name'];
    if (!empty($foto)) {
        $nama_foto = date('dmYHis') . $foto;
        move_uploaded_file($tmp, 'assets/' . $nama_foto);
        $lama = mysqli_fetch_array(mysqli_query($conn, "SELECT Foto FROM buku WHERE BukuID='$id'"));
        if (!empty($lama['Foto'])) {
            @unlink('assets/' . $lama['Foto']);
        }
        $query = mysqli_query($conn, "UPDATE buku SET Judul='$judul', Penulis='$penulis', Penerbit='$penerbit', TahunTerbit='$tahun', Foto='$nama_foto', Stok='$stok' WHERE BukuID='$id'");
    } else {
        $query = mysqli_query($conn, "UPDATE buku SET Judul='$judul', Penulis='$penulis', Penerbit='$penerbit', TahunTerbit='$tahun', Stok='$stok' WHERE BukuID='$id'");
    }
    if ($query) {
        $cek = mysqli_query($conn, "SELECT * FROM kategoribuku_relasi WHERE BukuID='$id'");
        if (mysqli_num_rows($cek) > 0) {
            mysqli_query($conn, "UPDATE kategoribuku_relasi SET KategoriID='$kategoriID' WHERE BukuID='$id'");
        } else {
            mysqli_query($conn, "INSERT INTO kategoribuku_relasi (BukuID, KategoriID) VALUES ('$id', '$kategoriID')");
        }
        echo "<script>alert('Data Berhasil Diperbarui'); window.location='pendataan_buku.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendataan Buku - Cyber Library</title>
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

        .custom-table tbody tr {
            transition: all 0.3s ease;
        }

        .custom-table tbody tr:hover {
            background-color: rgba(0, 210, 255, 0.05) !important;
            transform: scale(1.005);
        }

        .text-label {
            color: #888;
            font-size: 0.85rem;
        }

        .badge-dongeng {
            background: #00d2ff;
            color: white;
            border-radius: 10px;
            padding: 5px 12px;
        }

        .form-control,
        .form-select {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            color: #ffffff !important;
            border-radius: 15px;
            padding: 10px 15px;
        }

        .form-select option {
            background-color: #1e293b;
            color: #ffffff;
        }

        .form-select option[value=""] {
            color: #cbd5e1;
        }

        .form-control:focus,
        .form-select:focus {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-color: var(--primary-cyber);
            box-shadow: none;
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
                    <a href="pendataan_buku.php" class="nav-link-custom active"><i class="bi bi-journal-text"></i> Pendataan Buku</a>
                    <a href="kategori.php" class="nav-link-custom"><i class="bi bi-tags"></i> Kategori Buku</a>
                    <a href="laporan.php" class="nav-link-custom"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
                    <a href="laporan_denda.php" class="nav-link-custom text-danger"><i class="bi bi-cash-stack"></i> Laporan Denda</a>
                    <?php if ($lvl == 'administrator'): ?>
                        <a href="manajemen_petugas.php" class="nav-link-custom"><i class="bi bi-shield-check"></i> Manajemen Petugas</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-9">
                <div class="glass-card p-4 mb-4 animasi-float animate__animated animate__fadeInDown">
                    <h5 class="fw-bold text-white mb-4"><i class="bi bi-plus-circle-fill text-primary me-2"></i> Tambah Koleksi Baru</h5>
                    <form method="post" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="small fw-bold text-secondary mb-1">JUDUL BUKU</label>
                                <input type="text" name="Judul" class="form-control" placeholder="Judul Buku" required>
                            </div>
                            <div class="col-md-4">
                                <label class="small fw-bold text-secondary mb-1">KATEGORI</label>
                                <select name="KategoriID" class="form-select" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php
                                    $kats = mysqli_query($conn, "SELECT * FROM kategoribuku");
                                    while ($k = mysqli_fetch_array($kats)) {
                                        echo "<option value='" . $k['KategoriID'] . "'>" . $k['NamaKategori'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="small fw-bold text-secondary mb-1">PENULIS</label>
                                <input type="text" name="Penulis" class="form-control" placeholder="Nama Penulis" required>
                            </div>
                            <div class="col-md-3">
                                <label class="small fw-bold text-secondary mb-1">PENERBIT</label>
                                <input type="text" name="Penerbit" class="form-control" placeholder="Nama Penerbit" required>
                            </div>
                            <div class="col-md-3">
                                <label class="small fw-bold text-secondary mb-1">TAHUN TERBIT</label>
                                <input type="number" name="TahunTerbit" class="form-control" placeholder="Tahun" required>
                            </div>
                            <div class="col-md-3">
                                <label class="small fw-bold text-secondary mb-1">STOK TERSEDIA</label>
                                <input type="number" name="Stok" class="form-control" placeholder="0" required>
                            </div>
                            <div class="col-md-3">
                                <label class="small fw-bold text-secondary mb-1">COVER BUKU</label>
                                <input type="file" name="Foto" class="form-control" accept="image/*" required>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" name="tambah" class="btn btn-primary w-100 rounded-pill fw-bold py-2 shadow">
                                    <i class="bi bi-save2 me-2"></i> SIMPAN
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="glass-card p-4 animate__animated animate__fadeInUp">
                    <h5 class="fw-bold text-white mb-4"><i class="bi bi-table text-primary me-2"></i> Daftar Koleksi Buku</h5>
                    <div class="table-responsive">
                        <table class="table custom-table shadow-sm">
                            <thead>
                                <tr class="text-center">
                                    <th width="50">No</th>
                                    <th width="100">Cover</th>
                                    <th class="text-start">Judul / Kategori</th>
                                    <th class="text-start">Penulis / Penerbit</th>
                                    <th>Tahun</th>
                                    <th>Stok</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $sql_query = "SELECT buku.*, kategoribuku.NamaKategori, kategoribuku.KategoriID 
                                              FROM buku 
                                              LEFT JOIN kategoribuku_relasi ON buku.BukuID = kategoribuku_relasi.BukuID 
                                              LEFT JOIN kategoribuku ON kategoribuku_relasi.KategoriID = kategoribuku.KategoriID 
                                              ORDER BY buku.BukuID DESC";
                                $sql = mysqli_query($conn, $sql_query);
                                while ($data = mysqli_fetch_array($sql)) {
                                    // LOGIKA HITUNG STOK REAL-TIME
                                    $bukuID = $data['BukuID'];
                                    $query_peminjaman = mysqli_query($conn, "SELECT COUNT(*) as jml_pinjam FROM peminjaman WHERE BukuID = '$bukuID' AND StatusPeminjaman = 'Dipinjam'");
                                    $data_pinjam = mysqli_fetch_array($query_peminjaman);
                                    $stok_realtime = $data['Stok'] - $data_pinjam['jml_pinjam'];
                                ?>
                                    <tr>
                                        <td class="text-center fw-bold"><?= $no++; ?></td>
                                        <td class="text-center">
                                            <img src="assets/<?= $data['Foto'] ?>" width="70" class="rounded shadow-sm">
                                        </td>
                                        <td>
                                            <div class="fw-bold fs-5 mb-1"><?= $data['Judul']; ?></div>
                                            <span class="badge-dongeng small"><?= $data['NamaKategori'] ?? 'Tanpa Kategori'; ?></span>
                                        </td>
                                        <td>
                                            <div class="mb-1"><span class="text-label">Penulis:</span> <?= $data['Penulis']; ?></div>
                                            <div><span class="text-label">Penerbit:</span> <?= $data['Penerbit']; ?></div>
                                        </td>
                                        <td class="text-center fs-5 fw-light text-muted"><?= $data['TahunTerbit']; ?></td>
                                        <td class="text-center fw-bold text-primary fs-5">
                                            <?= ($stok_realtime < 0) ? 0 : $stok_realtime; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <button class="btn btn-warning btn-sm fw-bold px-3 text-white" data-bs-toggle="modal" data-bs-target="#editModal<?= $data['BukuID']; ?>">Edit</button>
                                                <a href="pendataan_buku.php?hapus=<?= $data['BukuID']; ?>" class="btn btn-danger btn-sm fw-bold px-3" onclick="return confirm('Hapus buku?')">Hapus</a>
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
    $sql_modal = mysqli_query($conn, $sql_query);
    while ($data = mysqli_fetch_array($sql_modal)) {
    ?>
        <div class="modal fade" id="editModal<?= $data['BukuID']; ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-dark text-white border-primary" style="border-radius: 20px;">
                    <form method="post" enctype="multipart/form-data">
                        <div class="modal-body p-4 text-start">
                            <input type="hidden" name="BukuID" value="<?= $data['BukuID']; ?>">
                            <h6 class="mb-4 text-primary fw-bold">Update Data Buku</h6>
                            <div class="mb-3 small">
                                <label class="mb-1 opacity-75">Judul Buku</label>
                                <input type="text" name="Judul" class="form-control" value="<?= $data['Judul']; ?>" required>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3 small">
                                    <label class="mb-1 opacity-75">Penulis</label>
                                    <input type="text" name="Penulis" class="form-control" value="<?= $data['Penulis']; ?>" required>
                                </div>
                                <div class="col-6 mb-3 small">
                                    <label class="mb-1 opacity-75">Penerbit</label>
                                    <input type="text" name="Penerbit" class="form-control" value="<?= $data['Penerbit']; ?>" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3 small">
                                    <label class="mb-1 opacity-75">Tahun Terbit</label>
                                    <input type="number" name="TahunTerbit" class="form-control" value="<?= $data['TahunTerbit']; ?>" required>
                                </div>
                                <div class="col-6 mb-3 small">
                                    <label class="mb-1 opacity-75">Stok</label>
                                    <input type="number" name="Stok" class="form-control" value="<?= $data['Stok']; ?>" required>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <label class="mb-1 opacity-75">Kategori</label>
                                <select name="KategoriID" class="form-select">
                                    <?php
                                    $kats2 = mysqli_query($conn, "SELECT * FROM kategoribuku");
                                    while ($k2 = mysqli_fetch_array($kats2)) {
                                        $sel = ($k2['KategoriID'] == $data['KategoriID']) ? 'selected' : '';
                                        echo "<option value='" . $k2['KategoriID'] . "' $sel>" . $k2['NamaKategori'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3 small">
                                <label class="mb-1 opacity-75">Ganti Cover (Opsional)</label>
                                <input type="file" name="Foto" class="form-control">
                            </div>
                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" name="edit" class="btn btn-primary w-100 rounded-pill fw-bold">UPDATE DATA</button>
                                <button type="button" class="btn btn-link text-white text-decoration-none" data-bs-dismiss="modal">Batal</button>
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