<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Edit Role</h6>
                </div>
                <div class="card-body">
                    <form action="" method="post">
                        <input type="hidden" name="id" value="<?= $role_item['id']; ?>">

                        <div class="form-group">
                            <label for="role">Role Name</label>
                            <input type="text" class="form-control" id="role" name="role" value="<?= $role_item['role']; ?>">
                            <?= form_error('role', '<small class="text-danger pl-3">', '</small>'); ?>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary shadow-sm">Update Role</button>
                            <a href="<?= base_url('admin/role'); ?>" class="btn btn-secondary shadow-sm">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>