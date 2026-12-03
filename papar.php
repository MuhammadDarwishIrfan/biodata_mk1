<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Paparan Biodata</title>
</head>
<body>

<h2>Biodata Pelajar</h2>

Nama: <?php echo $_SESSION['nama']; ?>
<br><br>

No Matrik: <?php echo $_SESSION['matrik']; ?>
<br><br>

Kelas: <?php echo $_SESSION['kelas']; ?>
<br><br>

Email: <?php echo $_SESSION['email']; ?>
<br><br>

Umur: <?php echo $_SESSION['umur']; ?>
<br><br>

Jantina: <?php echo $_SESSION['jantina']; ?>
<br><br>

<a href="index.php">Kembali</a>

</body>
</html>
