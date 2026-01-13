<?php 
session_start();
include 'config/database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-7" data-aos="fade-right">
            <div class="glass-card p-4 h-100">
                <h3 class="fw-bold mb-4"><i class="mdi mdi-account-edit text-gradient"></i> Data <span class="text-gradient">Pengiriman</span></h3>
                
                <form id="formCheckout">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small">Nama Lengkap</label>
                            <input type="text" id="nama" class="form-control bg-dark border-secondary text-white shadow-none" placeholder="Contoh: Muhammad Rizky" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Nomor WhatsApp</label>
                            <input type="tel" id="whatsapp" class="form-control bg-dark border-secondary text-white shadow-none" placeholder="0812xxxxxxxx" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Alamat Lengkap</label>
                            <textarea id="alamat" class="form-control bg-dark border-secondary text-white shadow-none" rows="3" placeholder="Jl. Raya No. 123, Kelurahan, Kecamatan..." required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Link Google Maps (Opsional)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-secondary border-0 text-white"><i class="mdi mdi-map-marker"></i></span>
                                <input type="text" id="map_link" class="form-control bg-dark border-secondary text-white shadow-none" placeholder="Paste link koordinat disini...">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-5" data-aos="fade-left">
            <div class="glass-card p-4 border-primary shadow-lg">
                <h4 class="fw-bold mb-3">Ringkasan <span class="text-gradient">Pesanan</span></h4>
                <div id="order-summary-list">
                    </div>
                
                <hr class="border-secondary">
                <div class="d-flex justify-content-between h5 fw-bold mb-4">
                    <span>Total Bayar</span>
                    <span class="text-gradient" id="total-bayar">Rp 0</span>
                </div>

                <div class="col-12 mt-3">
                    <label class="form-label small">Metode Pembayaran</label>
                    <div class="d-flex gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="metode" id="pay_cash" value="Cash" checked>
                            <label class="form-check-label small" for="pay_cash text-white">Tunai / Cash</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="metode" id="pay_qris" value="QRIS">
                            <label class="form-check-label small" for="pay_qris text-white">QRIS (Otomatis)</label>
                        </div>
                    </div>
                </div>

                <div id="qris_section" class="mt-3 text-center d-none" data-aos="zoom-in">
                    <div class="glass-card p-3">
                        <p class="small text-info mb-2">Scan QRIS di bawah ini:</p>
                        <img src="assets/img/qris_suling.jpg" class="img-fluid rounded mb-2" style="max-width: 200px;">
                        <br>
                        <a href="assets/img/qris_suling.jpg" download class="btn btn-sm btn-outline-light mb-3">
                            <i class="mdi mdi-download"></i> Download QRIS
                        </a>
                        <div class="text-start">
                            <label class="form-label small">Upload Bukti Transfer</label>
                            <input type="file" id="bukti_transfer" class="form-control form-control-sm bg-dark text-white border-secondary">
                        </div>
                    </div>
                </div>

                <button type="button" onclick="prosesPesanan()" class="btn btn-primary-glass w-100 py-3 fw-bold mt-3">
                    KONFIRMASI PESANAN <i class="mdi mdi-whatsapp ms-2"></i>
                </button>
                <p class="text-center text-light small mt-3 mb-0">Pesanan akan langsung diteruskan ke Admin via Database & WhatsApp.</p>
            </div>
        </div>
    </div>
</div>

<div class="text-center py-5 opacity-50">
    <small class="text-muted small">Created with ❤️ by Muhammad Rizky Bagas</small>
</div>

<?php include 'layouts/footer.php'; ?>

<script>
const cartData = JSON.parse(localStorage.getItem('suling_cart')) || [];

function loadSummary() {
    const listContainer = document.getElementById('order-summary-list');
    let total = 0;

    if (cartData.length === 0) {
        window.location.href = 'menu.php';
        return;
    }

    listContainer.innerHTML = cartData.map(item => {
        total += item.harga * item.qty;
        return `
            <div class="d-flex justify-content-between mb-2">
                <span class="text-light small">${item.qty}x ${item.nama}</span>
                <span class="small">Rp ${new Intl.NumberFormat('id-ID').format(item.harga * item.qty)}</span>
            </div>
        `;
    }).join('');

    document.getElementById('total-bayar').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
}

function prosesPesanan() {
    
    const nama = document.getElementById('nama').value;
    const wa = document.getElementById('whatsapp').value;
    const alamat = document.getElementById('alamat').value;
    const map = document.getElementById('map_link').value;
    const totalRaw = cartData.reduce((sum, item) => sum + (item.harga * item.qty), 0);

    const fileInput = document.getElementById('bukti_transfer');
    const metodeInput = document.querySelector('input[name="metode"]:checked');
    
    if (!metodeInput) return; 
    const metode = metodeInput.value;

    if (!nama || !wa || !alamat) {
        Swal.fire({
            icon: 'warning',
            title: 'Data Belum Lengkap',
            text: 'Mohon isi Nama, WhatsApp, dan Alamat Anda.',
            background: '#0f172a',
            color: '#fff'
        });
        return;
    }

    // QRIS kalau belum upload bukti
    if (metode === 'QRIS' && !fileInput.files[0]) {
        Swal.fire({
            icon: 'warning',
            title: 'Bukti Pembayaran',
            text: 'Mohon upload bukti transfer QRIS Anda.',
            background: '#0f172a',
            color: '#fff'
        });
        return;
    }

    Swal.fire({
        title: 'Memproses Pesanan...',
        text: 'Sedang menyimpan data katering Anda',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });

    const formData = new FormData();
    formData.append('nama', nama);
    formData.append('whatsapp', wa);
    formData.append('alamat', alamat);
    formData.append('map_link', map);
    formData.append('total_bayar', totalRaw);
    formData.append('metode', metode);
    formData.append('cart', JSON.stringify(cartData));
    
    if (metode === 'QRIS' && fileInput.files[0]) {
        formData.append('bukti_file', fileInput.files[0]);
    }

    fetch('proses_pesanan.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success') {
            localStorage.removeItem('suling_cart');
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Pesanan Anda telah diterima Admin.',
                background: '#0f172a',
                color: '#fff'
            }).then(() => {
                window.location.href = 'pesanan.php?token=' + data.token;
            });
        } else {
            Swal.fire('Error', data.message, 'error');
        }
    })
    .catch(err => {
        console.error(err);
        Swal.fire('Error', 'Terjadi kesalahan jaringan/server', 'error');
    });
}

loadSummary();

// Section QRIS
document.querySelectorAll('input[name="metode"]').forEach((elem) => {
    elem.addEventListener("change", function(event) {
        const qrisSection = document.getElementById("qris_section");
        if (event.target.value === "QRIS") {
            qrisSection.classList.remove("d-none");
        } else {
            qrisSection.classList.add("d-none");
        }
    });
});
</script>