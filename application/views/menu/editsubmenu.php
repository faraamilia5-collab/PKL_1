<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Edit Submenu</h6>
                </div>
                <div class="card-body">
                    <form action="" method="post">
                        <input type="hidden" name="id" value="<?= $submenu_item['id']; ?>">

                        <div class="form-group">
                            <label for="title">Submenu Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="<?= $submenu_item['title']; ?>">
                            <?= form_error('title', '<small class="text-danger pl-3">', '</small>'); ?>
                        </div>

                        <div class="form-group">
                            <label for="menu_id">Menu Category</label>
                            <select name="menu_id" id="menu_id" class="form-control">
                                <?php foreach ($menu as $m) : ?>
                                    <option value="<?= $m['id']; ?>" <?= ($m['id'] == $submenu_item['menu_id']) ? 'selected' : ''; ?>>
                                        <?= $m['menu']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?= form_error('menu_id', '<small class="text-danger pl-3">', '</small>'); ?>
                        </div>

                        <div class="form-group">
                            <label for="url">Submenu URL</label>
                            <input type="text" class="form-control" id="url" name="url" value="<?= $submenu_item['url']; ?>">
                            <?= form_error('url', '<small class="text-danger pl-3">', '</small>'); ?>
                        </div>

                        <div class="form-group">
                            <label for="icon">Submenu Icon</label>
                            <input type="text" class="form-control" id="icon" name="icon" value="<?= $submenu_item['icon']; ?>">
                            <?= form_error('icon', '<small class="text-danger pl-3">', '</small>'); ?>
                        </div>

                        <div class="form-group">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" name="is_active" id="is_active" <?= ($submenu_item['is_active'] == 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_active">
                                    Active?
                                </label>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">Update Submenu</button>
                            <a href="<?= base_url('menu/submenu'); ?>" class="btn btn-secondary shadow-sm">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>