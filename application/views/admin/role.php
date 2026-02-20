<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800 font-weight-bold">
        <i class="fas fa-user-shield mr-2" style="color: #4B2C20;"></i><?= $title; ?>
    </h1>

    <div class="row">
        <div class="col-lg-8">
            <?= $this->session->flashdata('message'); ?>

            <div class="card shadow border-0 mb-4" style="border-radius: 15px; overflow: hidden;">
                <div class="card-header py-3" style="background-color: #4B2C20;">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-table mr-2"></i>Daftar Hak Akses (Role)
                    </h6>
                </div>

                <div class="card-body" style="background-color: #ffffff;">
                    <div class="row mb-3">
                        <div class="col">
                            <a href="" class="btn text-white shadow-sm" style="background-color: #8B5E3C; border-radius: 10px;" data-toggle="modal" data-target="#newRoleModal">
                                <i class="fas fa-plus-circle mr-1"></i> Tambah Role Baru
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover border-bottom">
                            <thead style="background-color: #f8f9fa; color: #4B2C20;">
                                <tr>
                                    <th scope="col" width="10%" class="text-center">#</th>
                                    <th scope="col">Nama Role User</th>
                                    <th scope="col" class="text-center" width="35%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; foreach ($role as $r) : ?>
                                <tr>
                                    <th scope="row" class="text-center align-middle"><?= $i++; ?></th>
                                    <td class="align-middle font-weight-bold" style="color: #5d4037;">
                                        <div class="p-2 d-inline-block rounded-circle mr-2" style="background-color: #efebe9;">
                                            <i class="fas fa-user-tag" style="color: #8B5E3C;"></i>
                                        </div>
                                        <?= $r['role']; ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <a href="<?= base_url('admin/roleaccess/') . $r['id']; ?>" class="btn btn-warning btn-sm shadow-sm text-dark font-weight-bold" style="border-radius: 8px;">
                                            <i class="fas fa-key"></i> Access
                                        </a>
                                        <a href="#" class="btn btn-sm shadow-sm text-white" style="background-color: #A0522D; border-radius: 8px;" data-toggle="modal" data-target="#editRoleModal<?= $r['id']; ?>">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="<?= base_url('admin/hapus_role/') . $r['id']; ?>" class="btn btn-danger btn-sm shadow-sm" style="border-radius: 8px;" onclick="return confirm('Yakin mau hapus role <?= $r['role']; ?>? Tindakan ini tidak bisa dibatalkan.');">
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
    </div>
</div>

<div class="modal fade" id="newRoleModal" tabindex="-1" role="dialog" aria-labelledby="newRoleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <div class="modal-header text-white" style="background-color: #4B2C20; border-radius: 20px 20px 0 0;">
                <h5 class="modal-title font-weight-bold" id="newRoleModalLabel">Tambah Role Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('admin/role'); ?>" method="post">
                <div class="modal-body p-4" style="background-color: #fdfaf8;">
                    <div class="form-group">
                        <label for="role" class="font-weight-bold" style="color: #4B2C20;">Nama Role</label>
                        <input type="text" class="form-control shadow-sm" id="role" name="role" placeholder="Contoh: Manager, Kasir, atau Kurir" style="border-radius: 10px;" required>
                    </div>
                </div>
                <div class="modal-footer border-0" style="background-color: #fdfaf8; border-radius: 0 0 20px 20px;">
                    <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius: 10px;">Batal</button>
                    <button type="submit" class="btn text-white" style="background-color: #4B2C20; border-radius: 10px;">Simpan Role</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php foreach ($role as $r) : ?>
<div class="modal fade" id="editRoleModal<?= $r['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="editRoleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <div class="modal-header text-white" style="background-color: #A0522D; border-radius: 20px 20px 0 0;">
                <h5 class="modal-title font-weight-bold">Edit Role</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('admin/editrole'); ?>" method="post">
                <div class="modal-body p-4" style="background-color: #fdfaf8;">
                    <input type="hidden" name="id" value="<?= $r['id']; ?>">
                    <div class="form-group">
                        <label class="font-weight-bold" style="color: #4B2C20;">Nama Role</label>
                        <input type="text" class="form-control shadow-sm" name="role" value="<?= $r['role']; ?>" style="border-radius: 10px;" required>
                    </div>
                </div>
                <div class="modal-footer border-0" style="background-color: #fdfaf8; border-radius: 0 0 20px 20px;">
                    <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius: 10px;">Batal</button>
                    <button type="submit" class="btn text-white" style="background-color: #A0522D; border-radius: 10px;">Update Role</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>