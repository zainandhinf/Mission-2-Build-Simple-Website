<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata</title>
    <link rel="stylesheet" href="assets/biodata.css">
</head>
<body>
    <h1>Input Biodata</h1>
    <form method="POST" action="biodata-db.php">
        <div>
            <label for="nim">NIM</label>
            <input type="text" name="nim" required>
        </div>
        <div>
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" required>
        </div>
        <div>
            <label for="jenis_kelamin">Jenis Kelamin</label>
            <select name="jenis_kelamin">
                <option value="L">Laki-Laki</option>
                <option value="P">Perempuan</option>
            </select>
        </div>
        <div>
            <label for="tanggal_lahir">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" required>
        </div>
        <button type="submit">Simpan</button>
    </form>
    <a href="list-mahasiswa.php" class="link">Liat Data Mahasiswa</a>
</body>
</html>