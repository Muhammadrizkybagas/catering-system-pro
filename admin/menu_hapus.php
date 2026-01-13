<?php
include 'auth.php';
include '../config/database.php';


$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT foto FROM menu WHERE id_menu = '$id'");
$row = mysqli_fetch_assoc($data);
$foto_lama = $row['foto'];

if (file_exists("../assets/img/uploads/" . $foto_lama)) {
    unlink("../assets/img/uploads/" . $foto_lama);
}

if (mysqli_query($conn, "DELETE FROM menu WHERE id_menu = '$id'")) {
    header("Location: menu_data.php?status=deleted");
    exit;
}
?>