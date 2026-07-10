<?php
// session_start(); // Pastikan session_start ada di sini jika fungsi butuh $_SESSION
require_once "koneksi.php";

function buatAkun($data){
    global $koneksi;

    $username = strtolower(trim(mysqli_real_escape_string($koneksi, $data['username'] ?? '')));
    $password = mysqli_real_escape_string($koneksi, $data['password'] ?? '');
    $email = strtolower(trim(mysqli_real_escape_string($koneksi, $data['email'] ?? '')));
    $peran = strtolower(trim(mysqli_real_escape_string($koneksi, $data['peran'] ?? 'pelamar')));

    if ($username === '' || $password === '' || $email === '') {
        return 0;
    }

    $queryCekUser = "SELECT username FROM tbl_user WHERE username = '$username'";
    $cekUser = mysqli_query($koneksi, $queryCekUser);

    if (mysqli_num_rows($cekUser) != 0) {
        return -1;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $queryBuatAkun = "INSERT INTO tbl_user (username, password, email, peran)
                      VALUES ('$username', '$passwordHash', '$email', '$peran')";

    mysqli_query($koneksi, $queryBuatAkun);

    return mysqli_affected_rows($koneksi) > 0 ? 1 : 0;
}

//fungsi cek registasi 
function cekRegistrasi($username){
    global $koneksi;
    
    //cek username sudah isi form atau tidak
    $queryCekRegistrasi = "SELECT username FROM tbl_registrasi WHERE username = '$username'";
    $hasilCekRegistrasi = mysqli_query($koneksi, $queryCekRegistrasi);

    if(mysqli_num_rows($hasilCekRegistrasi) != 0){
        return 1;
    }else{
        return 0;
    }
}

function loginUser($data){
    global $koneksi;

    $username = strtolower(trim(mysqli_real_escape_string($koneksi, $data['username'] ?? '')));
    $password = $data['password'] ?? '';

    if ($username === '' || $password === '') {
        return null;
    }

    $query = "SELECT * FROM tbl_user WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            return $user;
        }
    }

    return null;
}

function tambahRegistrasi($data) {
    global $koneksi;

    // Menangkap nilai username dari session (gunakan coalescing operator ?? agar aman jika kosong)
    $username = $_SESSION['username'] ?? ''; 

    // Menangkap data dari formulir wali dengan pengamanan dasar
    $namaAyah = htmlspecialchars($data['namaAyah'] ?? '');
    $pekerjaanAyah = htmlspecialchars($data['pekerjaanAyah'] ?? '');
    $penghasilanAyah = htmlspecialchars($data['penghasilanAyah'] ?? '');
    $namaIbu = htmlspecialchars($data['namaIbu'] ?? '');
    $pekerjaanIbu = htmlspecialchars($data['pekerjaanIbu'] ?? '');
    $penghasilanIbu = htmlspecialchars($data['penghasilanIbu'] ?? '');
    $telponWali = htmlspecialchars($data['telponWali'] ?? '');

    // 1. Nanti query untuk tbl_registrasi akan kita masukkan di sini
    // ...

    // 2. Query untuk memasukkan data orang tua ke tbl_wali
    $queryWali = "INSERT INTO tbl_wali (username, namaAyah, pekerjaanAyah, penghasilanAyah, namaIbu, pekerjaanIbu, penghasilanIbu, telponWali) 
                  VALUES ('$username', '$namaAyah', '$pekerjaanAyah', '$penghasilanAyah', '$namaIbu', '$pekerjaanIbu', '$penghasilanIbu', '$telponWali')";

    mysqli_query($koneksi, $queryWali);
    
    // Mengembalikan nilai 1 jika berhasil, 0 jika gagal
    return mysqli_affected_rows($koneksi);
}
?>