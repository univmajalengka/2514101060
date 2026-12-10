<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Siswa Baru | SMK Coding</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <div class="form-card">
            <header>
                <h2>Formulir Pendaftaran</h2>
                <p>Siswa Baru SMK Coding</p>
            </header>

            <?php if (isset($_GET['status'])): ?>
                <?php if ($_GET['status'] == 'sukses'): ?>
                    <div class="notifikasi sukses">
                        Data berhasil ditambahkan!
                    </div>
                <?php elseif ($_GET['status'] == 'gagal'): ?>
                    <div class="notifikasi gagal">
                        Data gagal ditambahkan!
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <form action="proses-pendaftaran-2.php" method="POST">

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama"
                        placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat"
                        placeholder="Masukkan alamat lengkap"
                        required></textarea>
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="jenis_kelamin"
                                value="laki-laki" required>
                            Laki-laki
                        </label>
                        <label>
                            <input type="radio" name="jenis_kelamin"
                                value="perempuan">
                            Perempuan
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="agama">Agama</label>
                    <select id="agama" name="agama" required>
                        <option value="">-- Pilih Agama --</option>
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Budha">Budha</option>
                        <option value="Atheis">Atheis</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="sekolah_asal">Sekolah Asal</label>
                    <input type="text" id="sekolah_asal"
                        name="sekolah_asal"
                        placeholder="Masukkan nama sekolah"
                        required>
                </div>

                <button type="submit" name="daftar">Daftar Sekarang</button>

            </form>
        </div>
    </div>

</body>

</html>