<?php 
include 'auth.php';
include '../config/database.php';

$kategori_query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

if (isset($_POST['simpan'])) {
    $nama_paket  = query_safe($_POST['nama_paket']);
    $id_kategori = query_safe($_POST['id_kategori']);
    $harga       = query_safe($_POST['harga']);
    $deskripsi   = query_safe($_POST['deskripsi']);
    
    $foto      = $_FILES['foto']['name'];
    $tmp_name  = $_FILES['foto']['tmp_name'];
    $ext       = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
    $nama_baru = "MENU_" . time() . "." . $ext;
    $path      = "../assets/img/uploads/" . $nama_baru;

    if (move_uploaded_file($tmp_name, $path)) {
        $query = "INSERT INTO menu (id_kategori, nama_paket, deskripsi, harga, foto) 
                  VALUES ('$id_kategori', '$nama_paket', '$deskripsi', '$harga', '$nama_baru')";
        
        if (mysqli_query($conn, $query)) {
            header("Location: menu_data.php?notif=added");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <title>Tambah Menu - Suling Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="css/menu_tambah.css">

</head>
<body>

    <?php include 'layouts/sidebar.php'; ?>

    <div class="main-content">
        <div class="mb-5">
            <a href="menu_data.php" class="btn btn-sm btn-outline-secondary mb-3"><i class="mdi mdi-arrow-left"></i> Kembali</a>
            <h3 class="fw-bold">Tambah <span class="text-gradient">Paket Baru</span></h3>
            <p class="text-secondary small">Isi formulir di bawah untuk menambahkan menu ke website.</p>
        </div>

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="glass-card p-4 shadow">
                        <div class="mb-3">
                            <label class="form-label small text-secondary text-uppercase fw-bold">Nama Paket</label>
                            <input type="text" name="nama_paket" class="form-control" placeholder="Contoh: Paket Nasi Box Spesial" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label small text-secondary text-uppercase fw-bold">Kategori</label>
                                <select name="id_kategori" class="form-select" required>
                                    <option value="" hidden>Pilih Kategori</option>
                                    <?php while($kat = mysqli_fetch_assoc($kategori_query)): ?>
                                        <option value="<?= $kat['id_kategori'] ?>"><?= $kat['nama_kategori'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary text-uppercase fw-bold">Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control" placeholder="Contoh: 25000" required>
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label small text-secondary text-uppercase fw-bold">Deskripsi Menu</label>
                            <textarea name="deskripsi" class="form-control" rows="5" placeholder="Jelaskan isi paket katering..." required></textarea>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="glass-card p-4 shadow">
                        <label class="form-label small text-secondary text-uppercase fw-bold">Foto Produk</label>
                        <div class="preview-container mb-3" id="dropArea">
                            <img src="" id="imgPreview">
                            <div class="preview-placeholder" id="placeholder">
                                <i class="mdi mdi-image-plus display-4 d-block mb-2"></i>
                                <span class="small">Klik untuk upload foto</span>
                            </div>
                        </div>
                        <input type="file" name="foto" id="fileInput" class="form-control form-control-sm" accept="image/*" required>
                        <p class="text-secondary x-small mt-2" style="font-size: 0.7rem;">* Format: JPG, PNG, JPEG. Rekomendasi 1:1 atau 4:3. <br class="color-warning"> * Maksimal 1 MB</p>
                        
                        <hr class="my-4 opacity-10">
                        
                        <div class="d-flex gap-2">
                            <button type="reset" class="btn btn-outline-secondary w-50">Reset</button>
                            <button type="submit" name="simpan" class="btn btn-primary-glass w-50 py-2">Simpan Menu</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>

        const fileInput = document.getElementById('fileInput');
        const imgPreview = document.getElementById('imgPreview');
        const placeholder = document.getElementById('placeholder');

        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function() {
                    imgPreview.src = reader.result;
                    imgPreview.style.display = 'block';
                    placeholder.style.display = 'none';
                }
                reader.readAsDataURL(file);
            }
        });

        document.getElementById('dropArea').addEventListener('click', function() {
            fileInput.click();
        });
    </script>
</body>
</html>