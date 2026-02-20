<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Daftar Pelanggan</h1>
        <button type="button" class="btn btn-primary shadow-sm" data-toggle="modal" data-target="#modalTambahPelanggan" style="border-radius: 10px;">
            <i class="fas fa-user-plus fa-sm text-white-50"></i> Tambah Pelanggan
        </button>
    </div>

    <?= $this->session->flashdata('message'); ?>

    <div class="card shadow border-0 mb-4" style="border-radius: 15px;">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead style="background-color: #7B3F00; color: white;">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th>Nama Pelanggan</th>
                            <th>Alamat</th>
                            <th width="20%">No. Telp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if (!empty($pelanggan)) :
                            foreach($pelanggan as $p) : ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td class="font-weight-bold text-dark"><?= $p['nama_pelanggan']; ?></td>
                                <td><?= $p['alamat'] ? $p['alamat'] : '-'; ?></td>
                                <td><?= $p['no_telp'] ? $p['no_telp'] : '-'; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="fas fa-users fa-3x mb-3"></i><br>
                                    Belum ada data pelanggan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahPelanggan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Input Pelanggan Baru</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <form action="<?= base_url('admin/tambah_pelanggan_aksi'); ?>" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" class="form-control" placeholder="Masukkan nama pelanggan..." required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap..."></textarea>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Nomor Telepon</label>
                        <input type="number" name="no_telp" class="form-control" placeholder="Contoh: 08123456789">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal" style="border-radius: 8px;">Batal</button>
                    <button class="btn btn-primary" type="submit" style="border-radius: 8px;">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>