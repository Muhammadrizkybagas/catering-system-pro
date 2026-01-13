<?php
include 'auth.php';
include '../config/database.php';


$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

if ($id != '') {

    $query = mysqli_query($conn, "SELECT detail_pesanan.*, menu.nama_paket 
                                  FROM detail_pesanan 
                                  JOIN menu ON detail_pesanan.id_menu = menu.id_menu 
                                  WHERE id_pesanan = '$id'");

    if (mysqli_num_rows($query) > 0) {
        echo '<div class="table-responsive">';
        echo '<table class="table table-sm table-dark border-secondary border-opacity-25 mb-0">';
        echo '<thead><tr class="text-secondary small"><th>Menu</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr></thead>';
        echo '<tbody>';
        
        while($row = mysqli_fetch_assoc($query)) {
            echo '<tr class="align-middle">';
            echo '<td><span class="fw-bold text-white">' . $row['nama_paket'] . '</span></td>';
            echo '<td class="text-center">' . $row['jumlah'] . 'x</td>';
            echo '<td class="text-end text-gradient fw-bold">' . formatRupiah($row['subtotal']) . '</td>';
            echo '</tr>';
        }
        
        echo '</tbody></table></div>';
    } else {
        echo '<div class="text-center py-3 text-secondary">Rincian menu tidak ditemukan.</div>';
    }
}
?>