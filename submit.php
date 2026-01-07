<?php
$nama  = $_POST['nama'];
$email = $_POST['email'];
$umur  = $_POST['umur'];

// Validasi sederhana
if (empty($nama) || empty($email) || empty($umur)) {
    echo "Semua data wajib diisi!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit</title>
</head>
<body>
    <h1>Data Berhasil Dikirim</h1>

    <p>Nama  : <strong><?php echo htmlspecialchars($nama); ?></strong></p>
    <p>Email : <strong><?php echo htmlspecialchars($email); ?></strong></p>
    <p>Umur  : <strong><?php echo htmlspecialchars($umur); ?></strong></p>

    <a href="index.php">Kembali ke Index</a>
</body>
</html>
