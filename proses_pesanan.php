<?php
session_start();
include 'config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu untuk memesan.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_user = $_SESSION['user_id'];
    $nama    = query_safe($_POST['nama']);
    $wa      = query_safe($_POST['whatsapp']);
    $alamat  = query_safe($_POST['alamat']);
    $map     = query_safe($_POST['map_link']);
    $total   = query_safe($_POST['total_bayar']);
    $metode  = query_safe($_POST['metode']);
    $cart    = $_POST['cart'];
    
    $nama_file_bukti = NULL;

    // Bukti Bayar
    if ($metode == 'QRIS' && isset($_FILES['bukti_file'])) {
        $folder = "assets/img/bukti_bayar/";
        if (!is_dir($folder)) mkdir($folder, 0777, true);

        $file_name = $_FILES['bukti_file']['name'];
        $tmp_name  = $_FILES['bukti_file']['tmp_name'];
        $ext       = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $new_name  = "BUKTI_" . time() . "_" . uniqid() . "." . $ext;
        
        if (move_uploaded_file($tmp_name, $folder . $new_name)) {
            $nama_file_bukti = $new_name;
        }
    }

    $session_token = bin2hex(random_bytes(16));
    
    // Simpan ke Tabel Pesanan
    $query_order = "INSERT INTO pesanan (id_user, nama_pemesan, wa_pemesan, alamat_lengkap, koordinat_map, total_bayar, session_token, status_pesanan, metode_bayar, bukti_bayar, tanggal_pesanan) 
                    VALUES ('$id_user', '$nama', '$wa', '$alamat', '$map', '$total', '$session_token', 'pending', '$metode', '$nama_file_bukti', NOW())";
    
    if (mysqli_query($conn, $query_order)) {
        $id_order = mysqli_insert_id($conn);
        $items = json_decode($cart, true);
        
        // Simpan Detail Pesanan
        foreach ($items as $item) {
            $id_m = $item['id']; 
            $q = $item['qty']; 
            $sub = $item['harga'] * $q;
            mysqli_query($conn, "INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, subtotal) VALUES ('$id_order', '$id_m', '$q', '$sub')");
        }
        
        // Simpan token
        $_SESSION['order_token'] = $session_token;

        echo json_encode(['status' => 'success', 'token' => $session_token]);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
    exit;
}