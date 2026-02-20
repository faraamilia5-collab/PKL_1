<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800 font-weight-bold">
        <i class="fas fa-shield-alt mr-2" style="color: #4B2C20;"></i><?= $title; ?>
    </h1>

    <div class="row">
        <div class="col-lg-6">

            <?= $this->session->flashdata('message'); ?>

            <div class="card shadow border-0 mb-4" style="border-radius: 15px; overflow: hidden;">
                <div class="card-header py-3" style="background-color: #4B2C20;">
                    <h6 class="m-0 font-weight-bold text-white">
                        Role : <span class="badge badge-light px-3 py-2 ml-1" style="color: #4B2C20; border-radius: 8px; font-size: 14px;"><?= $role['role']; ?></span>
                    </h6>
                </div>
                
                <div class="card-body" style="background-color: #ffffff;">
                    <div class="table-responsive">
                        <table class="table table-hover border-bottom">
                            <thead style="background-color: #fdfaf8; color: #4B2C20;">
                                <tr>
                                    <th scope="col" class="text-center" width="10%">#</th>
                                    <th scope="col">Menu</th>
                                    <th scope="col" class="text-center" width="20%">Access</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; foreach ($menu as $m) : ?>
                                <tr>
                                    <th scope="row" class="text-center align-middle"><?= $i++; ?></th>
                                    <td class="align-middle font-weight-bold" style="color: #5d4037;"><?= $m['menu']; ?></td>
                                    <td class="text-center align-middle">
                                        <div class="form-check">
                                            <input class="form-check-input custom-checkbox" type="checkbox" 
                                            <?= check_access($role['id'], $m['id']); ?> 
                                            data-role="<?= $role['id']; ?>" 
                                            data-menu="<?= $m['id']; ?>"
                                            style="transform: scale(1.4); cursor: pointer;">
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <a href="<?= base_url('admin/role'); ?>" class="btn text-white shadow-sm mt-3" style="background-color: #8B5E3C; border-radius: 10px; padding: 8px 20px;">
                        <i class="fas fa-fw fa-arrow-left mr-1"></i> Back to Role
                    </a>
                </div>
            </div>

            <div class="alert shadow-sm border-0" style="background-color: #efebe9; color: #4B2C20; border-radius: 12px;">
                <small><i class="fas fa-info-circle mr-1"></i> <b>Tips:</b> Klik pada kotak akses untuk langsung mengaktifkan atau menonaktifkan menu bagi role <b><?= $role['role']; ?></b>.</small>
            </div>

        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.form-check-input').forEach(item => {
        item.addEventListener('click', function() {
            const menuId = this.dataset.menu;
            const roleId = this.dataset.role;

            fetch("<?= base_url('admin/changeaccess'); ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `menuId=${menuId}&roleId=${roleId}`
            })
            .then(response => {
                window.location.href = "<?= base_url('admin/roleaccess/'); ?>" + roleId;
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal mengubah akses!');
            });
        });
    });
</script>

<style>
    .custom-checkbox:checked {
        background-color: #8B5E3C !important;
        border-color: #4B2C20 !important;
    }
    .table-hover tbody tr:hover {
        background-color: #fdfaf8;
    }
</style>