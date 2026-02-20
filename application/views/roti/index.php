<div class="container-fluid pt-4">
    <h1 class="h3 mb-4 text-gray-800 font-weight-bold">🍞 Data Produk Roti</h1>
    
    <?= $this->session->flashdata('message'); ?>

    <button type="button" class="btn mb-3 shadow-sm text-white" style="background-color: #bc8f4f; border-radius: 10px;" data-toggle="modal" data-target="#modalTambahRoti">
        <i class="fas fa-plus-circle mr-1"></i> Tambah Menu Baru
    </button>

    <div class="card shadow mb-4" style="border-radius: 15px;">
        <div class="card-header py-3 bg-white" style="border-radius: 15px 15px 0 0;">
            <h6 class="m-0 font-weight-bold" style="color: #7B3F00;">Daftar Menu Bakery & Harga</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead style="color: #7B3F00;">
                        <tr>
                            <th>#</th>
                            <th>FOTO</th>
                            <th>NAMA MENU</th>
                            <th>HARGA JUAL</th>
                            <th>STOK</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($roti)) : ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data roti.</td>
                            </tr>
                        <?php endif; ?>

                        <?php $i = 1; foreach ($roti as $r) : ?>
                        <tr>
                            <td class="align-middle"><?= $i++; ?></td>
                            <td class="align-middle">
                                <img src="<?= base_url('assets/img/roti/') . $r['image']; ?>" width="60" height="60" class="rounded shadow-sm" style="object-fit: cover;" onerror="this.onerror=null; this.src='<?= base_url('assets/img/roti/default.jpg'); ?>';">
                            </td>
                            <td class="align-middle font-weight-bold text-dark"><?= $r['nama_roti']; ?></td>
                            <td class="align-middle font-weight-bold" style="color: #7B3F00;">Rp <?= number_format($r['harga'], 0, ',', '.'); ?></td>
                            <td class="align-middle">
                                <span class="badge badge-warning p-2" style="border-radius: 8px;"><?= $r['stok']; ?> pcs</span>
                            </td>
                            <td class="text-center align-middle">
                                <div class="btn-group">
                                    <a href="<?= base_url('roti/hapus_roti/') . $r['id_roti']; ?>" class="btn btn-sm btn-outline-danger mx-1 rounded-circle" onclick="return confirm('Yakin mau hapus roti <?= $r['nama_roti']; ?>?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahRoti" tabindex="-1" role="dialog" aria-labelledby="modalTambahRotiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <div class="modal-header" style="background-color: #7B3F00; color: white; border-radius: 20px 20px 0 0;">
                <h5 class="modal-title font-weight-bold" id="modalTambahRotiLabel">Tambah Varian Roti Baru 🥐</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <form action="<?= base_url('roti/tambah_roti_aksi'); ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Nama Roti</label>
                        <input type="text" name="nama_roti" class="form-control border-0 bg-light" placeholder="Contoh: Roti Cokelat Lumer" style="border-radius: 10px;" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Harga Jual (Rp)</label>
                        <input type="number" name="harga" class="form-control border-0 bg-light" placeholder="Masukkan angka tanpa titik" style="border-radius: 10px;" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Stok Awal</label>
                        <input type="number" name="stok" class="form-control border-0 bg-light" placeholder="Contoh: 50" style="border-radius: 10px;" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Foto Roti</label>
                        <input type="file" name="image" class="form-control-file p-2 bg-light" style="border-radius: 10px;">
                        </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius: 10px;">Batal</button>
                    <button type="submit" class="btn text-white px-4 shadow-sm" style="background-color: #7B3F00; border-radius: 10px;">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>