
<?php

include("koneksi.php");

// Cek apakah tombol daftar sudah diklik
if (isset($_POST['daftar'])) {

    // Ambil data dari formulir
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $jk = $_POST['jenis_kelamin'] ?? '';
    $agama = $_POST['agama'] ?? '';
    $sekolah = trim($_POST['sekolah_asal'] ?? '');

    // Validasi data
    if (
        $nama === '' ||
        $alamat === '' ||
        $jk === '' ||
        $agama === '' ||
        $sekolah === ''
    ) {
        header("Location: form-daftar.php?status=gagal");
        exit;
    }

    // Buat query menggunakan prepared statement
    $sql = "INSERT INTO calon_siswa
            (nama, alamat, jenis_kelamin, agama, sekolah_asal)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $sql);

    // Periksa apakah query berhasil disiapkan
    if (!$stmt) {
        header("Location: form-daftar.php?status=gagal");
        exit;
    }

    // Hubungkan parameter dengan data
    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $nama,
        $alamat,
        $jk,
        $agama,
        $sekolah
    );

    // Jalankan query
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($db);

        header("Location: form-daftar.php?status=sukses");
        exit;
    } else {
        $error = mysqli_stmt_error($stmt);

        mysqli_stmt_close($stmt);
        mysqli_close($db);

        error_log("Gagal menyimpan data: " . $error);

        header("Location: form-daftar.php?status=gagal");
        exit;
    }
} else {
    die("Akses dilarang...");
}
?>