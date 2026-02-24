<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman
if ($_SESSION['user']['Level'] != 'administrator') {
    header("location:index.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM user WHERE UserID='$id' AND Level='petugas'");
$data = mysqli_fetch_array($query);

// Jika ID tidak ditemukan
if (!$data) {
    header("location:manajemen_user.php");
    exit;
}

// LOGIKA UPDATE
if (isset($_POST['update_petugas'])) {
    $username = mysqli_real_escape_string($conn, $_POST['Username']);
    $email = mysqli_real_escape_string($conn, $_POST['Email']);
    $nama = mysqli_real_escape_string($conn, $_POST['NamaLengkap']);
    $alamat = mysqli_real_escape_string($conn, $_POST['Alamat']);
    $password = $_POST['Password'];

    // Cek apakah ganti password atau tidak
    if (!empty($password)) {
        $pass_fix = md5($password);
        $sql = "UPDATE user SET Username='$username', Password='$pass_fix', Email='$email', NamaLengkap='$nama', Alamat='$alamat' WHERE UserID='$id'";
    } else {
        $sql = "UPDATE user SET Username='$username', Email='$email', NamaLengkap='$nama', Alamat='$alamat' WHERE UserID='$id'";
    }

    $update = mysqli_query($conn, $sql);
    if ($update) {
        echo "<script>alert('Data Petugas Berhasil Diperbarui'); window.location='manajemen_user.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Petugas - Digital Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Data Petugas</h5>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-2">
                                <label class="form-label small">Username Petugas</label>
                                <input type="text" name="Username" class="form-control" value="<?= $data['Username'] ?>" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small">Password Baru <span class="text-danger">(Kosongkan jika tidak ingin ganti)</span></label>
                                <input type="password" name="Password" class="form-control">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small">Email</label>
                                <input type="email" name="Email" class="form-control" value="<?= $data['Email'] ?>" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small">Nama Lengkap</label>
                                <input type="text" name="NamaLengkap" class="form-control" value="<?= $data['NamaLengkap'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Alamat</label>
                                <textarea name="Alamat" class="form-control" rows="3" required><?= $data['Alamat'] ?></textarea>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" name="update_petugas" class="btn btn-primary w-100">Simpan Perubahan</button>
                                <a href="manajemen_user.php" class="btn btn-secondary w-100">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>