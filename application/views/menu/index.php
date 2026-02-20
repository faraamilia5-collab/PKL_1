<div class="container-fluid pt-4">

    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">🍞 <?= $title; ?></h1>
            <p class="text-muted small mb-0">Kelola kategori dan kelompok menu roti kamu di sini.</p>
        </div>
        <button class="btn btn-primary shadow-sm px-4" style="border-radius: 10px;" data-toggle="modal" data-target="#newMenuModal">
            <i class="fas fa-plus-circle mr-2"></i> Tambah Menu Baru
        </button>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <?= form_error('menu', '<div class="alert alert-danger alert-dismissible fade show" role="alert">', '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'); ?>
            
            <?= $this->session->flashdata('message'); ?>

            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light text-dark">
                                <tr>
                                    <th scope="col" class="pl-4 border-0">#</th>
                                    <th scope="col" class="border-0">Nama Menu</th>
                                    <th scope="col" class="border-0 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; ?>
                                <?php foreach ($menu as $m) : ?>
                                <tr>
                                    <th scope="row" class="pl-4 align-middle"><?= $i++; ?></th>
                                    <td class="align-middle font-weight-bold text-dark"><?= $m['menu']; ?></td>
                                    <td class="text-center align-middle">
                                        <div class="btn-group" role="group">
                                            <a href="" class="btn btn-sm btn-outline-success mx-1 rounded-pill px-3">
                                                <i class="fas fa-edit mr-1"></i> Edit
                                            </a>
                                            <a href="<?= base_url('menu/hapusMenu/') . $m['id']; ?>" 
                                               class="btn btn-sm btn-outline-danger mx-1 rounded-pill px-3" 
                                               onclick="return confirm('Yakin ingin menghapus menu ini?');">
                                                <i class="fas fa-trash-alt mr-1"></i> Delete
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
            
            <div class="mt-3 text-muted small">
                <i class="fas fa-info-circle mr-1"></i> Menampilkan <strong><?= count($menu); ?></strong> kategori menu utama.
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="newMenuModal" tabindex="-1" role="dialog" aria-labelledby="newMenuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow" style="border-radius: 15px;">
            <div class="modal-header border-0">
                <h5 class="modal-title font-weight-bold text-dark" id="newMenuModalLabel">✨ Tambah Menu Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <form action="<?= base_url('menu/tambahMenu'); ?>" method="post">
                <div class="modal-body py-4">
                    <div class="form-group">
                        <label for="menu" class="font-weight-bold small">Nama Menu / Kategori</label>
                        <input type="text" class="form-control bg-light border-0" id="menu" name="menu" placeholder="Contoh: Cookies, Roti Manis, dsb." style="border-radius: 10px;" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .table thead th { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; }
    .table tbody tr:hover { background-color: #fdf8f4; }
    .btn-outline-success:hover { background-color: #28a745; color: white; }
    .btn-outline-danger:hover { background-color: #dc3545; color: white; }
</style>