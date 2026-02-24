<?php
include 'koneksi.php';
session_start();

// Pastikan pengguna sudah login
if (!isset($_SESSION['user'])) {
    header("location:auth.php");
    exit;
}

$userID = $_SESSION['user']['UserID'];

// Mengambil data terbaru dari tabel user berdasarkan ID sesi
$query_user = mysqli_query($conn, "SELECT * FROM user WHERE UserID = '$userID'");
$data = mysqli_fetch_array($query_user);

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['NamaLengkap']);
    $alamat = mysqli_real_escape_string($conn, $_POST['Alamat']);
    $email = mysqli_real_escape_string($conn, $_POST['Email']);
    $pass_baru = $_POST['Password'];

    // Cek apakah user ingin mengganti password atau hanya data profil
    if (!empty($pass_baru)) {
        $password_fix = md5($pass_baru);
        $sql = "UPDATE user SET NamaLengkap='$nama', Alamat='$alamat', Email='$email', Password='$password_fix' WHERE UserID='$userID'";
    } else {
        $sql = "UPDATE user SET NamaLengkap='$nama', Alamat='$alamat', Email='$email' WHERE UserID='$userID'";
    }

    if (mysqli_query($conn, $sql)) {
        // Update data sesi agar perubahan langsung terlihat di dashboard tanpa logout
        $_SESSION['user']['NamaLengkap'] = $nama;
        echo "<script>alert('Data berhasil diperbarui!'); window.location='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <title>Edit Profil - Digital Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-header bg-dark text-white">
                        <h5>Edit Informasi Akun</h5>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="NamaLengkap" class="form-control" value="<?= $data['NamaLengkap']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="Email" class="form-control" value="<?= $data['Email']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea name="Alamat" class="form-control" rows="3"><?= $data['Alamat']; ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password Baru (Kosongkan jika tidak ganti)</label>
                                <input type="password" name="Password" class="form-control" placeholder="••••••••">
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="index.php" class="btn btn-secondary">Batal</a>
                                <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>