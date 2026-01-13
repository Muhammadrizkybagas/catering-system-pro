<?php
include 'auth.php';
include '../config/database.php';

$id = $_GET['id'];
$status = $_GET['s'];

$update = mysqli_query($conn, "UPDATE pesanan SET status_pesanan = '$status' WHERE id_pesanan = '$id'");

if ($update) {
    header("Location: pesanan.php?status=Semua&notif=updated");
} else {
    echo "Gagal update status: " . mysqli_error($conn);
}
?>