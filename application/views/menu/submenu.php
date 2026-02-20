<div class="container-fluid pt-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom-bakery">
        <div>
            <h1 class="h3 mb-1 font-weight-bold" style="color: #4B2C20;">
                <i class="fas fa-folder-open mr-2"></i><?= $title; ?>
            </h1>
            <p class="text-muted small mb-0">Atur struktur navigasi dan menu sistem toko roti</p>
        </div>
        <button class="btn btn-brown-custom rounded-pill px-4 shadow-sm font-weight-bold" data-toggle="modal" data-target="#newSubmenuModal">
            <i class="fas fa-plus-circle mr-1"></i> Add New Submenu
        </button>
    </div>

    <div class="row">
        <div class="col-lg">
            <?php if (validation_errors()) : ?>
                <div class="alert alert-danger shadow-sm border-0" role="alert" style="border-radius: 12px;">
                    <i class="fas fa-exclamation-circle mr-2"></i><?= validation_errors(); ?>
                </div>
            <?php endif; ?>

            <?= $this->session->flashdata('message'); ?>

            <div class="card shadow border-0 mb-4" style="border-radius: 15px; overflow: hidden;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead style="background-color: #4B2C20; color: #ffffff;">
                                <tr>
                                    <th scope="col" class="text-center py-3">#</th>
                                    <th scope="col" class="py-3">Title</th>
                                    <th scope="col" class="py-3">Menu</th>
                                    <th scope="col" class="py-3">Url</th>
                                    <th scope="col" class="py-3 text-center">Icon</th>
                                    <th scope="col" class="py-3 text-center">Status</th>
                                    <th scope="col" class="text-center py-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; ?>
                                <?php foreach ($subMenu as $sm) : ?>
                                <tr style="background-color: #fffdfa;">
                                    <th scope="row" class="text-center align-middle"><?= $i; ?></th>
                                    <td class="align-middle font-weight-bold" style="color: #4B2C20;"><?= $sm['title']; ?></td>
                                    <td class="align-middle">
                                        <span class="badge badge-light p-2" style="color: #8B5E3C; border: 1px solid #8B5E3C; border-radius: 8px;">
                                            <?= $sm['menu']; ?>
                                        </span>
                                    </td>
                                    <td class="align-middle"><code style="color: #a0522d; background: #fdf2e9; padding: 3px 7px; border-radius: 5px;"><?= $sm['url']; ?></code></td>
                                    <td class="align-middle text-center"><i class="<?= $sm['icon']; ?> text-secondary"></i></td>
                                    <td class="text-center align-middle">
                                        <?php if ($sm['is_active'] == 1) : ?>
                                            <span class="badge badge-success rounded-pill px-3 py-2 shadow-sm">Active</span>
                                        <?php else : ?>
                                            <span class="badge badge-danger rounded-pill px-3 py-2 shadow-sm">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="btn-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                                            <a href="" class="btn btn-sm btn-edit-custom px-3"><i class="fas fa-edit"></i></a>
                                            <a href="" class="btn btn-sm btn-danger px-3"><i class="fas fa-trash-alt"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                <?php $i++; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="newSubmenuModal" tabindex="-1" role="dialog" aria-labelledby="newSubmenuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 25px; border: none; overflow: hidden;">
            <div class="modal-header text-white border-0 p-4" style="background-color: #4B2C20;">
                <h5 class="modal-title font-weight-bold" id="newSubmenuModalLabel">
                    <i class="fas fa-folder-plus mr-2"></i>Add New Submenu
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('menu/submenu'); ?>" method="post">
                <div class="modal-body p-4" style="background-color: #fffdfa;">
                    <div class="form-group mb-3">
                        <label class="font-weight-bold" style="color: #4B2C20;">Submenu Title</label>
                        <input type="text" class="form-control shadow-sm border-0" style="border-radius: 12px; background: #f2e8df;" id="title" name="title" placeholder="e.g. Subscriptions">
                    </div>
                    <div class="form-group mb-3">
                        <label class="font-weight-bold" style="color: #4B2C20;">Parent Menu</label>
                        <select name="menu_id" id="menu_id" class="form-control shadow-sm border-0" style="border-radius: 12px; background: #f2e8df;">
                            <option value="">Select Menu</option>
                            <?php foreach ($menu as $m) : ?>
                                <option value="<?= $m['id']; ?>"><?= $m['menu']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="font-weight-bold" style="color: #4B2C20;">Submenu URL</label>
                        <input type="text" class="form-control shadow-sm border-0" style="border-radius: 12px; background: #f2e8df;" id="url" name="url" placeholder="e.g. admin/subscriptions">
                    </div>
                    <div class="form-group mb-3">
                        <label class="font-weight-bold" style="color: #4B2C20;">Icon Class</label>
                        <input type="text" class="form-control shadow-sm border-0" style="border-radius: 12px; background: #f2e8df;" id="icon" name="icon" placeholder="e.g. fas fa-fw fa-tag">
                    </div>
                    <div class="form-group mb-0">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" value="1" name="is_active" id="is_active" checked>
                            <label class="custom-control-label font-weight-bold text-muted" for="is_active">Active this submenu?</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4" style="background-color: #fffdfa;">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn text-white rounded-pill px-4 shadow-sm font-weight-bold" style="background-color: #4B2C20;">Add Submenu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Tombol Utama Cokelat */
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

    /* Tombol Edit Karamel */
    .btn-edit-custom { 
        background-color: #D4A373; 
        color: white; 
        border: none; 
    }
    .btn-edit-custom:hover { 
        background-color: #8B5E3C; 
        color: white; 
    }

    /* Garis Bawah Header */
    .border-bottom-bakery { 
        border-bottom: 3px solid #f2e8df !important; 
    }

    /* Styling Tabel */
    .table thead th { 
        border: none; 
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 1px;
    }
    .table-hover tbody tr:hover {
        background-color: #fcf8f5 !important;
    }

    /* Custom Checkbox Color */
    .custom-control-input:checked ~ .custom-control-label::before {
        border-color: #4B2C20;
        background-color: #4B2C20;
    }
</style>