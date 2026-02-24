<?php
include 'koneksi.php';
session_start();
if (!isset($_SESSION['user'])) {
    header("location:auth.php");
    exit;
}

$user = $_SESSION['user'];
$userID = $user['UserID'];
$lvl = $user['Level'];

$query_user = mysqli_query($conn, "SELECT * FROM user WHERE UserID = '$userID'");
$data_profil = mysqli_fetch_array($query_user);

if (isset($_POST['update_profil'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['NamaLengkap']);
    $alamat = mysqli_real_escape_string($conn, $_POST['Alamat']);
    $email = mysqli_real_escape_string($conn, $_POST['Email']);
    $pass_baru = $_POST['Password'];

    if (!empty($pass_baru)) {
        $password_fix = md5($pass_baru);
        $sql = "UPDATE user SET NamaLengkap='$nama', Alamat='$alamat', Email='$email', Password='$password_fix' WHERE UserID='$userID'";
    } else {
        $sql = "UPDATE user SET NamaLengkap='$nama', Alamat='$alamat', Email='$email' WHERE UserID='$userID'";
    }

    if (mysqli_query($conn, $sql)) {
        $_SESSION['user']['NamaLengkap'] = $nama;
        echo "<script>alert('Profil berhasil diperbarui!'); window.location='index.php';</script>";
    }
}

$labels = [];
$data_peminjaman = [];
$total_buku = 0;
$total_user = 0;
$total_pinjam = 0;

if ($lvl != 'peminjam') {
    $res_buku = mysqli_query($conn, "SELECT COUNT(*) as total FROM buku");
    $total_buku = mysqli_fetch_array($res_buku)['total'];
    $res_user = mysqli_query($conn, "SELECT COUNT(*) as total FROM user WHERE Level = 'peminjam'");
    $total_user = mysqli_fetch_array($res_user)['total'];
    $res_pinjam = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE StatusPeminjaman = 'Dipinjam'");
    $total_pinjam = mysqli_fetch_array($res_pinjam)['total'];
    $tahun_ini = date('Y');
    $query_grafik = mysqli_query($conn, "SELECT MONTHNAME(TanggalPeminjaman) as bulan, COUNT(*) as total 
                                         FROM peminjaman 
                                         WHERE YEAR(TanggalPeminjaman) = '$tahun_ini' 
                                         GROUP BY MONTH(TanggalPeminjaman)");
    while ($row = mysqli_fetch_array($query_grafik)) {
        $labels[] = $row['bulan'];
        $data_peminjaman[] = $row['total'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Library - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
            overflow-x: hidden;
        }

        /* Tanda Mencolok untuk Level User */
        .status-badge-glow {
            background: linear-gradient(90deg, #ff00cc, #3333ff);
            background-size: 200% 200%;
            animation: gradient-shift 3s ease infinite, pulse-glow 2s infinite;
            color: white;
            padding: 5px 15px;
            border-radius: 50px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            display: inline-block;
            box-shadow: 0 0 15px rgba(255, 0, 204, 0.5);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        @keyframes gradient-shift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        @keyframes pulse-glow {
            0% {
                transform: scale(1);
                box-shadow: 0 0 10px rgba(0, 210, 255, 0.5);
            }

            50% {
                transform: scale(1.05);
                box-shadow: 0 0 25px rgba(0, 210, 255, 0.8);
            }

            100% {
                transform: scale(1);
                box-shadow: 0 0 10px rgba(0, 210, 255, 0.5);
            }
        }

        .bg-blob {
            position: fixed;
            width: 400px;
            height: 400px;
            background: linear-gradient(135deg, rgba(0, 210, 255, 0.1), rgba(58, 123, 213, 0.1));
            filter: blur(80px);
            border-radius: 50%;
            z-index: -1;
            animation: float 20s infinite alternate;
        }

        @keyframes float {
            0% {
                transform: translate(0, 0);
            }

            100% {
                transform: translate(100px, 50px);
            }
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

        .welcome-box {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.7), rgba(15, 23, 42, 0.7));
            border-radius: 30px;
            border: 1px solid var(--glass-border);
            position: relative;
            overflow: hidden;
        }

        .stat-card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 25px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            background: rgba(255, 255, 255, 0.05);
            transform: translateY(-10px);
            border-color: var(--primary-cyber);
        }

        .icon-circle {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .peminjam-card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .peminjam-card:hover {
            border-color: var(--primary-cyber);
            box-shadow: 0 0 30px rgba(0, 210, 255, 0.1);
        }
    </style>
</head>

<body>
    <div class="bg-blob" style="top: -10%; right: 0;"></div>
    <div class="bg-blob" style="bottom: -10%; left: -5%; background: rgba(139, 92, 246, 0.1);"></div>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top px-4 animate__animated animate__fadeInDown">
        <a class="navbar-brand fw-extrabold fs-3 d-flex align-items-center" href="#">
            <div class="p-2 bg-primary rounded-3 me-2 d-flex shadow-lg">
                <i class="bi bi-cpu-fill text-white"></i>
            </div>
            <span>DIGI<span class="text-primary">CORE</span></span>
        </a>
        <div class="ms-auto d-flex align-items-center">
            <div class="dropdown me-3">
                <a href="#" class="text-white text-decoration-none d-flex align-items-center bg-white bg-opacity-10 py-1 px-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#modalEditProfil">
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
                    <a href="index.php" class="nav-link-custom active">
                        <i class="bi bi-grid-1x2-fill"></i> Beranda
                    </a>

                    <?php if ($lvl == 'administrator' || $lvl == 'petugas'): ?>
                        <div class="my-3 border-top border-secondary opacity-25"></div>
                        <a href="pendataan_buku.php" class="nav-link-custom"><i class="bi bi-journal-text"></i> Pendataan Buku</a>
                        <a href="kategori.php" class="nav-link-custom"><i class="bi bi-tags"></i> Kategori Buku</a>
                        <a href="laporan.php" class="nav-link-custom"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
                        <a href="laporan_denda.php" class="nav-link-custom text-danger"><i class="bi bi-cash-stack"></i> Laporan Denda</a>
                    <?php endif; ?>

                    <?php if ($lvl == 'administrator'): ?>
                        <a href="manajemen_petugas.php" class="nav-link-custom"><i class="bi bi-shield-check"></i> Manajemen Petugas</a>
                    <?php endif; ?>

                    <?php if ($lvl == 'peminjam'): ?>
                        <div class="my-3 border-top border-secondary opacity-25"></div>
                        <a href="peminjaman.php" class="nav-link-custom"><i class="bi bi-search-heart"></i> Pinjam Buku</a>
                        <a href="koleksi.php" class="nav-link-custom"><i class="bi bi-bookmark-star"></i> Koleksi Saya</a>
                        <a href="riwayat_peminjaman.php" class="nav-link-custom"><i class="bi bi-clock-history"></i> Riwayat Pinjam</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-9">
                <div class="welcome-box p-5 mb-4 animate__animated animate__fadeInRight">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <span class="status-badge-glow mb-3 d-inline-block"><?= strtoupper($lvl) ?></span>
                            <h1 class="fw-bold mb-2">Halo, <span class="text-primary"><?= $user['NamaLengkap'] ?></span>!</h1>
                            <p class="text-secondary">Sistem Perpustakaan Digital siap melayani Anda. Akses diberikan sebagai <span class="text-white fw-bold"><?= $lvl ?></span>.</p>
                        </div>
                        <div class="col-md-4 d-none d-md-block text-end">
                            <i class="bi bi-rocket-takeoff-fill animate__animated animate__pulse animate__infinite" style="font-size: 5rem; color: var(--primary-cyber); filter: drop-shadow(0 0 15px var(--primary-cyber));"></i>
                        </div>
                    </div>
                </div>

                <?php if ($lvl != 'peminjam'): ?>
                    <div class="row g-4 mb-4">
                        <div class="col-md-4 animate__animated animate__zoomIn" style="animation-delay: 0.1s;">
                            <div class="stat-card">
                                <div class="icon-circle bg-primary bg-opacity-10 text-primary">
                                    <i class="bi bi-bookshelf"></i>
                                </div>
                                <h2 class="fw-bold mb-0"><?= number_format($total_buku) ?></h2>
                                <p class="text-secondary small mb-0">Total Buku Tersedia</p>
                            </div>
                        </div>
                        <div class="col-md-4 animate__animated animate__zoomIn" style="animation-delay: 0.2s;">
                            <div class="stat-card">
                                <div class="icon-circle bg-success bg-opacity-10 text-success">
                                    <i class="bi bi-person-bounding-box"></i>
                                </div>
                                <h2 class="fw-bold mb-0"><?= number_format($total_user) ?></h2>
                                <p class="text-secondary small mb-0">Total Anggota Aktif</p>
                            </div>
                        </div>
                        <div class="col-md-4 animate__animated animate__zoomIn" style="animation-delay: 0.3s;">
                            <div class="stat-card">
                                <div class="icon-circle bg-warning bg-opacity-10 text-warning">
                                    <i class="bi bi-arrow-left-right"></i>
                                </div>
                                <h2 class="fw-bold mb-0"><?= number_format($total_pinjam) ?></h2>
                                <p class="text-secondary small mb-0">Sedang Dipinjam</p>
                            </div>
                        </div>
                    </div>

                    <div class="menu-container animate__animated animate__fadeInUp">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold"><i class="bi bi-activity text-primary me-2"></i> Analisis Peminjaman Buku</h5>
                            <span class="badge bg-secondary opacity-50"><?= date('Y') ?></span>
                        </div>
                        <div style="height: 350px;">
                            <canvas id="myChart"></canvas>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="row g-4">
                        <div class="col-md-6 animate__animated animate__fadeInUp">
                            <div class="peminjam-card p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="icon-circle bg-primary bg-opacity-10 text-primary mb-0 me-3">
                                        <i class="bi bi-book-half"></i>
                                    </div>
                                    <h5 class="mb-0 fw-bold">Jelajahi Perpustakaan</h5>
                                </div>
                                <p class="text-secondary small">Temukan berbagai genre buku menarik untuk menemani hari-hari Anda.</p>
                                <a href="peminjaman.php" class="btn btn-primary w-100 rounded-pill">Lihat Katalog Buku</a>
                            </div>
                        </div>
                        <div class="col-md-6 animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                            <div class="peminjam-card p-4 h-100">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="icon-circle bg-info bg-opacity-10 text-info mb-0 me-3">
                                        <i class="bi bi-stars"></i>
                                    </div>
                                    <h5 class="mb-0 fw-bold">Rak Buku Saya</h5>
                                </div>
                                <p class="text-secondary small">Akses cepat ke buku yang sedang Anda pinjam atau simpan di koleksi.</p>
                                <a href="koleksi.php" class="btn btn-info w-100 rounded-pill text-white">Buka Koleksi</a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditProfil" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: #1e293b; border: 1px solid var(--primary-cyber); border-radius: 25px;">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold text-white">Perbarui Profil</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="post">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="small text-primary fw-bold text-uppercase">Nama Lengkap</label>
                            <input type="text" name="NamaLengkap" class="form-control bg-dark border-secondary text-white rounded-pill" value="<?= $data_profil['NamaLengkap']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="small text-primary fw-bold text-uppercase">Email Digital</label>
                            <input type="email" name="Email" class="form-control bg-dark border-secondary text-white rounded-pill" value="<?= $data_profil['Email']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="small text-primary fw-bold text-uppercase">Alamat</label>
                            <textarea name="Alamat" class="form-control bg-dark border-secondary text-white rounded-4" rows="3" required><?= $data_profil['Alamat']; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="small text-danger fw-bold text-uppercase">Kata Sandi Baru</label>
                            <input type="password" name="Password" class="form-control bg-dark border-secondary text-white rounded-pill" placeholder="••••••••">
                            <small class="text-muted">Biarkan kosong jika tidak ingin diubah.</small>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-link text-secondary text-decoration-none" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="update_profil" class="btn btn-primary rounded-pill px-4 shadow">Sinkronkan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <?php if ($lvl != 'peminjam'): ?>
        <script>
            const ctx = document.getElementById('myChart');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: <?= json_encode($labels) ?>,
                    datasets: [{
                        label: 'Jumlah Peminjaman',
                        data: <?= json_encode($data_peminjaman) ?>,
                        borderColor: '#00d2ff',
                        backgroundColor: 'rgba(0, 210, 255, 0.1)',
                        borderWidth: 4,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 6,
                        pointBackgroundColor: '#00d2ff',
                        pointHoverRadius: 10
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(255,255,255,0.05)'
                            },
                            ticks: {
                                color: '#94a3b8'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#94a3b8'
                            }
                        }
                    }
                }
            });
        </script>
    <?php endif; ?>
</body>

</html>