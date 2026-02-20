<div class="container-fluid pt-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom-bakery">
        <div>
            <h2 class="font-weight-bold mb-1" style="color: #4B2C20;">🎟️ Manajemen Promo</h2>
            <p class="text-muted small mb-0">Kelola voucher diskon untuk pelanggan setia toko roti</p>
        </div>
        <button class="btn btn-brown-custom rounded-pill px-4 shadow-sm font-weight-bold" data-toggle="modal" data-target="#modalTambah">
            <i class="fas fa-plus-circle mr-2"></i> Tambah Promo
        </button>
    </div>

    <?= $this->session->flashdata('message'); ?>

    <div class="row">
        <?php foreach ($promos as $p) : ?>
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-0 shadow-sm card-promo-bakery" style="border-radius: 20px; overflow: hidden; background: #fffdfa;">
                    <div style="height: 8px; background: #4B2C20;"></div>
                    
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="font-weight-bold mb-0" style="min-height: 50px; line-height: 1.4; color: #4B2C20;">
                                <?= $p['judul_promo']; ?>
                            </h5>
                            <a href="<?= base_url('admin/hapus_promo/' . $p['id_promo']); ?>" class="text-danger btn-sm p-2 hover-red" onclick="return confirm('Hapus promo ini?')">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </div>

                        <div class="mb-4 text-center py-3" style="background: #fdf5e6; border: 2px dashed #ebdec0; border-radius: 12px; position: relative;">
                            <span class="font-weight-bold" style="color: #4B2C20; font-family: 'Courier New', monospace; font-size: 1.3rem; letter-spacing: 3px;">
                                <?= $p['kode_promo']; ?>
                            </span>
                        </div>

                        <div class="d-flex align-items-end justify-content-between mt-3">
                            <div>
                                <small class="text-muted d-block mb-1">Potongan Harga</small>
                                <h4 class="font-weight-bold mb-0" style="color: #8B5E3C;">
                                    <?= $p['diskon']; ?>%
                                </h4>
                            </div>
                            <button class="btn btn-brown-custom rounded-lg px-3 shadow-sm" onclick="copyCode('<?= $p['kode_promo']; ?>')">
                                <i class="fas fa-copy mr-1"></i> Salin
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 25px; border: none; overflow: hidden;">
            <div class="modal-header text-white border-0 p-4" style="background-color: #4B2C20;">
                <h5 class="modal-title font-weight-bold" id="modalTambahLabel">
                    <i class="fas fa-ticket-alt mr-2"></i> Buat Promo Baru
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('admin/tambah_promo_aksi'); ?>" method="post">
                <div class="modal-body p-4" style="background-color: #fffdfa;">
                    <div class="form-group mb-3">
                        <label class="font-weight-bold" style="color: #4B2C20;">Nama / Judul Promo</label>
                        <input type="text" name="judul_promo" class="form-control shadow-sm border-0" style="border-radius: 12px; background: #f2e8df;" placeholder="Contoh: Diskon Member Spesial" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="font-weight-bold" style="color: #4B2C20;">Kode Voucher</label>
                        <input type="text" name="kode_promo" class="form-control shadow-sm border-0 text-uppercase" style="border-radius: 12px; background: #f2e8df; letter-spacing: 2px;" placeholder="Contoh: ROTI77" required>
                    </div>
                    <div class="form-group mb-0">
                        <label class="font-weight-bold" style="color: #4B2C20;">Potongan Harga (%)</label>
                        <div class="input-group">
                            <input type="number" name="diskon" class="form-control shadow-sm border-0" style="border-radius: 12px 0 0 12px; background: #f2e8df;" placeholder="10" min="1" max="100" required>
                            <div class="input-group-append">
                                <span class="input-group-text border-0 text-white" style="background: #8B5E3C; border-radius: 0 12px 12px 0;">%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4" style="background-color: #fffdfa;">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white rounded-pill px-4 shadow-sm font-weight-bold" style="background-color: #4B2C20;">
                        <i class="fas fa-save mr-2"></i> Simpan Promo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .btn-brown-custom { 
        background-color: #4B2C20; 
        color: #ffffff; 
        border: none; 
        transition: all 0.3s;
    }
    .btn-brown-custom:hover { 
        background-color: #8B5E3C; 
        color: #ffffff; 
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(75, 44, 32, 0.3);
    }
    .card-promo-bakery { 
        transition: all 0.3s ease; 
        border: 1px solid #f2e8df !important; 
    }
    .card-promo-bakery:hover { 
        transform: translateY(-8px); 
        box-shadow: 0 15px 30px rgba(75, 44, 32, 0.1) !important; 
    }
    .border-bottom-bakery { 
        border-bottom: 3px solid #f2e8df !important; 
    }
    .hover-red:hover {
        background: #fff5f5;
        border-radius: 50%;
    }
</style>

<script>
function copyCode(text) {
    navigator.clipboard.writeText(text).then(() => {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Kode ' + text + ' disalin!',
                showConfirmButton: false,
                timer: 1500
            });
        } else {
            alert("✔️ Kode promo " + text + " berhasil disalin!");
        }
    });
}
</script>