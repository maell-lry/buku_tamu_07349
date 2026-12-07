<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}
$nama  = htmlspecialchars($_POST["nama"] ?? "", ENT_QUOTES, "UTF-8");
$email = htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, "UTF-8");
$pesan = htmlspecialchars($_POST["pesan"] ?? "", ENT_QUOTES, "UTF-8");
?>

<!doctype html>
<html lang="id">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>Data Buku Tamu Terkirim</title>
 <link rel="stylesheet" href="style.css">
</head>
<body>
<main>

 <h1>Pesan Berhasil Dikirim</h1>

    Nama: <?php echo $nama; ?><br>
    Email:  <?php echo $email; ?><br>   
    Pesan:  <?php echo $pesan; ?><br>

 <p style="margin-top: 24px;">
   <a href="index.php">Kembali ke form</a>
 </p>
</main>
</body>
</html>