<?php
include 'koneksi.php';
session_start();

// Logika Registrasi - Tetap sesuai database kamu
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $email = $_POST['email'];
    $nama = $_POST['nama_lengkap'];
    $alamat = $_POST['alamat'];
    $level = $_POST['level'];

    $query = mysqli_query($conn, "INSERT INTO user (Username, Password, Email, NamaLengkap, Alamat, Level) 
                                 VALUES ('$username', '$password', '$email', '$nama', '$alamat', '$level')");

    if ($query) {
        echo "<script>alert('Registrasi Berhasil! Silahkan Login.');</script>";
    } else {
        echo "<script>alert('Registrasi Gagal!');</script>";
    }
}

// Logika Login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM user WHERE Username='$username' AND Password='$password'");
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_array($query);
        $_SESSION['user'] = $data;
        header("location:index.php");
    } else {
        echo "<script>alert('Login Gagal! Username/Password salah.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library - Digicore Auth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --accent-blue: #0095ff;
            --accent-cyan: #00d2ff;
            --blue-gradient: linear-gradient(135deg, #0095ff, #00d2ff);
            --glass-bg: rgba(10, 15, 30, 0.85);
        }

        body {
            font-family: 'Poppins', sans-serif;
            /* GAMBAR BACKGROUND BARU: Lebih Mewah & Selaras dengan Biru/Cyan */
            background: radial-gradient(circle at center, rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.7) 100%),
                url('https://images.unsplash.com/photo-1481627834876-b7833e8f5570?q=80&w=2000');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow-x: hidden;
        }

        @keyframes floating {
            0% {
                transform: translateY(0px);
                box-shadow: 0 25px 50px rgba(0, 0, 0, 0.8);
            }

            50% {
                transform: translateY(-15px);
                box-shadow: 0 35px 60px rgba(0, 149, 255, 0.3);
            }

            100% {
                transform: translateY(0px);
                box-shadow: 0 25px 50px rgba(0, 0, 0, 0.8);
            }
        }

        .auth-container {
            width: 100%;
            max-width: 400px;
            background: var(--glass-bg);
            backdrop-filter: blur(25px);
            /* Efek kaca lebih halus */
            border-radius: 25px;
            border: 1px solid rgba(0, 210, 255, 0.3);
            padding: 15px;
            animation: floating 5s ease-in-out infinite;
        }

        .auth-header {
            text-align: center;
            padding: 15px;
        }

        .auth-header h1 {
            font-weight: 700;
            background: var(--blue-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 2px;
            font-size: 1.6rem;
        }

        .nav-pills {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 5px;
            margin: 0 10px 15px;
        }

        .nav-link {
            color: #aaa !important;
            border-radius: 12px !important;
            font-size: 0.75rem;
        }

        .nav-link.active {
            background: var(--blue-gradient) !important;
            color: #fff !important;
            font-weight: bold;
        }

        label {
            color: var(--accent-cyan);
            font-size: 0.65rem;
            font-weight: 600;
            margin-bottom: 4px;
            letter-spacing: 1px;
        }

        .input-group-text {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid #334155;
            color: var(--accent-cyan);
        }

        .form-control,
        .form-select {
            background: rgba(255, 255, 255, 0.07) !important;
            border: 1px solid #334155;
            color: #fff !important;
            font-size: 0.85rem;
        }

        .level-select {
            background: rgba(0, 149, 255, 0.15) !important;
            border: 1px solid var(--accent-cyan) !important;
            color: #fff !important;
        }

        .level-select option {
            background: #1e293b;
            color: #fff;
        }

        .btn-gold {
            background: var(--blue-gradient);
            border: none;
            border-radius: 12px;
            padding: 10px;
            font-weight: 700;
            color: #fff;
            width: 100%;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .btn-gold:hover {
            transform: scale(1.02);
            filter: brightness(1.2);
            box-shadow: 0 0 20px rgba(0, 149, 255, 0.4);
        }

        .footer-text {
            font-size: 0.65rem;
            color: #64748b;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="auth-container shadow-lg">
        <div class="auth-header">
            <h1 class="animate__animated animate__pulse animate__infinite">DIGICORE</h1>
            <p style="color: #64748b; font-size: 0.55rem; letter-spacing: 3px;">PREMIUM DIGITAL LIBRARY</p>
        </div>

        <ul class="nav nav-pills nav-fill" id="pills-tab" role="tablist">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#login-tab">SIGN IN</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#register-tab">SIGN UP</button></li>
        </ul>

        <div class="tab-content p-3">
            <div class="tab-pane fade show active" id="login-tab">
                <form method="post">
                    <div class="mb-3">
                        <label>USERNAME</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" name="username" class="form-control" placeholder="Your username" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label>PASSWORD</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>
                    <button type="submit" name="login" class="btn btn-gold">ACCESS ACCOUNT</button>
                </form>
            </div>

            <div class="tab-pane fade" id="register-tab">
                <form method="post">
                    <div class="row g-2">
                        <div class="col-6 mb-2">
                            <label>USERNAME</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="col-6 mb-2">
                            <label>PASSWORD</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-12 mb-2">
                            <label>FULL NAME</label>
                            <input type="text" name="nama_lengkap" class="form-control" required>
                        </div>
                        <div class="col-12 mb-2">
                            <label>EMAIL</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-12 mb-2">
                            <label>ADDRESS</label>
                            <textarea name="alamat" class="form-control" rows="1" required></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label>LEVEL ACCESS</label>
                            <select name="level" class="form-select level-select">
                                <option value="peminjam">Peminjam (User)</option>
                                <option value="administrator">Administrator</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" name="register" class="btn btn-gold">CREATE ACCOUNT</button>
                    <div class="footer-text">
                        <i class="fas fa-info-circle"></i> Petugas dilarang registrasi mandiri.
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>