<div class="container-fluid" style="padding-top: 20px;">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">🍞 Data Produk Roti</h1>
        <button class="btn btn-warning shadow-sm" style="border-radius: 10px; font-weight: bold; color: #4b2c20;" data-toggle="modal" data-target="#modalTambahRoti">
            <i class="fas fa-plus mr-2"></i>Tambah Menu Baru
        </button>
    </div>

    <?= $this->session->flashdata('message'); ?>

    <div class="card shadow border-0" style="border-radius: 15px;">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr class="text-uppercase small font-weight-bold">
                            <th>#</th>
                            <th>Foto</th>
                            <th>Nama Menu</th>
                            <th>Harga Jual</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($roti as $r) : ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td>
                                <img src="<?= base_url('assets/img/roti/') . $r['image']; ?>" width="50" height="50" style="object-fit: cover;" class="rounded shadow-sm">
                            </td>
                            <td class="font-weight-bold text-dark"><?= $r['nama_roti']; ?></td>
                            <td class="text-success font-weight-bold">Rp <?= number_format($r['harga'], 0, ',', '.'); ?></td>
                            <td>
                                <span class="badge badge-pill badge-warning px-3"><?= $r['stok']; ?> pcs</span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-success rounded-circle" data-toggle="modal" data-target="#modalUpdateStok<?= $r['id_roti']; ?>" title="Update Stok">
                                    <i class="fas fa-boxes"></i>
                                </button>
                                <a href="<?= base_url('roti/hapus/') . $r['id_roti']; ?>" class="btn btn-sm btn-danger rounded-circle" onclick="return confirm('Hapus menu ini?')" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php foreach ($roti as $r) : ?>
<div class="modal fade" id="modalUpdateStok<?= $r['id_roti']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content" style="border-radius: 15px; border: none;">
            <div class="modal-header bg-success text-white" style="border-radius: 15px 15px 0 0;">
                <h6 class="modal-title">Update Stok</h6>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="<?= base_url('roti/update_stok'); ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id_roti" value="<?= $r['id_roti']; ?>">
                    <div class="form-group text-center">
                        <label class="small d-block text-muted">Produk:</label>
                        <h6 class="font-weight-bold"><?= $r['nama_roti']; ?></h6>
                        <hr>
                        <label class="small text-muted">Stok Saat Ini: <b><?= $r['stok']; ?> pcs</b></label>
                        <input type="number" name="stok_baru" class="form-control text-center" placeholder="Isi total stok baru" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-success btn-block font-weight-bold shadow-sm">Update Stok</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<div class="modal fade" id="modalTambahRoti" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 15px; border: none;">
            <div class="modal-header" style="background-color: #4b2c20; color: white; border-radius: 15px 15px 0 0;">
                <h5 class="modal-title">➕ Tambah Menu Roti Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="<?= base_url('roti/tambah_aksi'); ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Roti</label>
                        <input type="text" name="nama_roti" class="form-control" placeholder="Contoh: Roti Cokelat" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" placeholder="Contoh: 15000" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Stok Awal</label>
                        <input type="number" name="stok" class="form-control" placeholder="Contoh: 50" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Foto Produk</label>
                        <input type="file" name="gambar" class="form-control" required>
                        <small class="text-danger">*Format: JPG, PNG. Maks: 2MB</small>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning font-weight-bold" style="color:#4b2c20;">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>