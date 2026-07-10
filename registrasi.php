<?php 
//set session
session_start();
require "../fungsi.php";

if(!isset($_SESSION['login'])){
    header("location: ../login.php");
    exit;
} else if($_SESSION['login'] && $_SESSION['role'] != 'pelamar'){
    echo "<script>
        alert('Anda tidak diijinkan mengakses halaman ini');
        document.location.href = '../panitia/index.php';
        </script>";
    exit;
}

$username = $_SESSION['username'] ?? '';
$alert = '';
$alertClass = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tbl_registrasi'])) {
    $requiredFields = [
        'namaDepan', 'namaBelakang', 'tempatLahir', 'tglLahir',
        'jenisKelamin', 'nisn', 'agama', 'sekolahAsal',
        'alamat', 'telpon'
    ];

    $isIncomplete = false;
    foreach ($requiredFields as $field) {
        if (empty(trim($_POST[$field] ?? ''))) {
            $isIncomplete = true;
            break;
        }
    }

    if ($isIncomplete) {
        $alert = 'Data belum lengkap. Silakan isi semua bidang wajib.';
        $alertClass = 'danger';
    } else {
        if (tambahRegistrasi($_POST) > 0) {
            $alert = 'Data berhasil disimpan.';
            $alertClass = 'success';
        } else {
            $alert = 'Gagal menyimpan data. Silakan coba lagi.';
            $alertClass = 'danger';
        }
    }
}

$registrationCompleted = cekRegistrasi($username) == 1;

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Siswa Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">ASPMB - Pelamar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="index.php">Beranda</a>
                    <a class="nav-link active" href="#">Registrasi</a>
                    <a class="nav-link" href="dokumen.php">Dokumen</a>
                    <a class="nav-link" href="kelulusan.php">Kelulusan</a>
                    <a class="nav-link" href="../logout.php">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title mb-2">Formulir Pendaftaran Siswa Baru</h2>
                        <p class="text-muted mb-4">Selamat Datang <strong><?php echo $_SESSION['username']; ?></strong></p>
                        <p class="text-info mb-4">Silahkan isi biodata anda!!</p>
        <?php if ($alert): ?>
            <div class="alert alert-<?php echo $alertClass; ?> alert-dismissible fade show" role="alert">
                <?php echo $alert; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!$registrationCompleted): ?>
        <form id="registrasiForm" action="" method="POST" novalidate>
            <h4 class="mb-3">Data Siswa</h4>
            <div class="mb-3">
                <label for="namaDepan" class="form-label">Nama Depan</label>
                <input type="text" name="namaDepan" id="namaDepan" class="form-control" value="<?php echo htmlspecialchars($_POST['namaDepan'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label for="namaBelakang" class="form-label">Nama Belakang</label>
                <input type="text" name="namaBelakang" id="namaBelakang" class="form-control" value="<?php echo htmlspecialchars($_POST['namaBelakang'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label for="tempatLahir" class="form-label">Tempat Lahir</label>
                <input type="text" name="tempatLahir" id="tempatLahir" class="form-control" value="<?php echo htmlspecialchars($_POST['tempatLahir'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label for="tglLahir" class="form-label">Tanggal Lahir</label>
                <input type="date" name="tglLahir" id="tglLahir" class="form-control" value="<?php echo htmlspecialchars($_POST['tglLahir'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label for="jenisKelamin" class="form-label">Jenis Kelamin</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="jenisKelamin" id="Laki-laki" value="Laki-laki" <?php echo (isset($_POST['jenisKelamin']) && $_POST['jenisKelamin'] === 'Laki-laki') ? 'checked' : ''; ?> required>
                    <label class="form-check-label" for="Laki-laki">Laki-laki</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="jenisKelamin" id="Perempuan" value="Perempuan" <?php echo (isset($_POST['jenisKelamin']) && $_POST['jenisKelamin'] === 'Perempuan') ? 'checked' : ''; ?> required>
                    <label class="form-check-label" for="Perempuan">Perempuan</label>
                </div>
            </div>

            <div class="mb-3">
                <label for="nisn" class="form-label">NISN</label>
                <input type="text" name="nisn" id="nisn" class="form-control" maxlength="10" required>
            </div>

            <div class="mb-3">
                <label for="agama" class="form-label">Agama</label>
                <select name="agama" id="agama" class="form-select" required>
                    <option value="" <?php echo empty($_POST['agama']) ? 'selected' : ''; ?>>Pilih salah Satu</option>
                    <option value="Islam" <?php echo (isset($_POST['agama']) && $_POST['agama'] === 'Islam') ? 'selected' : ''; ?>>Islam</option>
                    <option value="Hindu" <?php echo (isset($_POST['agama']) && $_POST['agama'] === 'Hindu') ? 'selected' : ''; ?>>Hindu</option>
                    <option value="Protestan" <?php echo (isset($_POST['agama']) && $_POST['agama'] === 'Protestan') ? 'selected' : ''; ?>>Protestan</option>
                    <option value="Katholik" <?php echo (isset($_POST['agama']) && $_POST['agama'] === 'Katholik') ? 'selected' : ''; ?>>Katholik</option>
                    <option value="Budha" <?php echo (isset($_POST['agama']) && $_POST['agama'] === 'Budha') ? 'selected' : ''; ?>>Budha</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="asalSekolah" class="form-label">Asal Sekolah</label>
                <input type="text" name="sekolahAsal" id="asalSekolah" class="form-control" value="<?php echo htmlspecialchars($_POST['sekolahAsal'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea name="alamat" id="alamat" class="form-control" rows="4" required><?php echo htmlspecialchars($_POST['alamat'] ?? ''); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="telpon" class="form-label">Telpon/WA</label>
                <input type="text" name="telpon" id="telpon" class="form-control" value="<?php echo htmlspecialchars($_POST['telpon'] ?? ''); ?>" required>
            </div>

            <hr class="my-4">
            <h4 class="mb-3">Data Orang Tua / Wali</h4>

            <!-- Data Ayah -->
            <div class="mb-3">
                <label class="form-label" for="namaAyah">Nama Ayah</label>
                <input type="text" class="form-control" name="namaAyah" id="namaAyah">
            </div>
            <div class="mb-3">
                <label class="form-label" for="pekerjaanAyah">Pekerjaan Ayah</label>
                <input type="text" class="form-control" name="pekerjaanAyah" id="pekerjaanAyah">
            </div>
            <div class="mb-3">
                <label class="form-label" for="penghasilanAyah">Penghasilan Ayah</label>
                <select class="form-select" name="penghasilanAyah" id="penghasilanAyah">
                    <option value="">Pilih Penghasilan</option>
                    <option value="< Rp 1.000.000">< Rp 1.000.000</option>
                    <option value="Rp 1.000.000 - Rp 3.000.000">Rp 1.000.000 - Rp 3.000.000</option>
                    <option value="Rp 3.000.000 - Rp 5.000.000">Rp 3.000.000 - Rp 5.000.000</option>
                    <option value="> Rp 5.000.000">> Rp 5.000.000</option>
                </select>
            </div>

            <!-- Data Ibu -->
            <div class="mb-3">
                <label class="form-label" for="namaIbu">Nama Ibu</label>
                <input type="text" class="form-control" name="namaIbu" id="namaIbu">
            </div>
            <div class="mb-3">
                <label class="form-label" for="pekerjaanIbu">Pekerjaan Ibu</label>
                <input type="text" class="form-control" name="pekerjaanIbu" id="pekerjaanIbu">
            </div>
            <div class="mb-3">
                <label class="form-label" for="penghasilanIbu">Penghasilan Ibu</label>
                <select class="form-select" name="penghasilanIbu" id="penghasilanIbu">
                    <option value="">Pilih Penghasilan</option>
                    <option value="< Rp 1.000.000">< Rp 1.000.000</option>
                    <option value="Rp 1.000.000 - Rp 3.000.000">Rp 1.000.000 - Rp 3.000.000</option>
                    <option value="Rp 3.000.000 - Rp 5.000.000">Rp 3.000.000 - Rp 5.000.000</option>
                    <option value="> Rp 5.000.000">> Rp 5.000.000</option>
                </select>
            </div>

            <!-- Kontak Wali -->
            <div class="mb-4">
                <label class="form-label" for="telponWali">Telpon/WA Wali Aktif</label>
                <input type="text" class="form-control" name="telponWali" id="telponWali" maxlength="15">
            </div>

            <button type="submit" name="tbl_registrasi" class="btn btn-primary w-100">Registrasi</button>


        </form>
        
        <?php 
            else:
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Informasi!</strong> Anda sudah mengisi formulir.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>';
            
            endif;
        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
    
    
