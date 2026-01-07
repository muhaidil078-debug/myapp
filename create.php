<!DOCTYPE html>
<html>
<head>
    <title>Create Data</title>
</head>
<body>
    <h1>Form Tambah Data</h1>

    <form action="submit.php" method="POST">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Umur:</label><br>
        <input type="number" name="umur" min="1" required><br><br>

        <button type="submit">Simpan</button>
    </form>

    <br>
    <a href="index.php">Kembali</a>
</body>
</html>
