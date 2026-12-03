<?php

session_start();

$_SESSION['nama'] = $_POST['nama'];
$_SESSION['matrik'] = $_POST['matrik'];
$_SESSION['kelas'] = $_POST['kelas'];
$_SESSION['email'] = $_POST['email'];
$_SESSION['umur'] = $_POST['umur'];
$_SESSION['jantina'] = $_POST['jantina'];

header("Location: papar.php");
exit();

?>
