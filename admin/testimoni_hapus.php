<?php
include 'auth.php';
include '../config/database.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "DELETE FROM testimoni WHERE id_testi = '$id'");

if ($query) {
    header("Location: testimoni.php?status=deleted");
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>