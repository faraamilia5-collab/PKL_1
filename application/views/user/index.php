<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4" style="border-radius: 15px;">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white" style="border-radius: 15px 15px 0 0;">
                    <h6 class="m-0 font-weight-bold text-primary">Katalog Roti Segar</h6>
                    
                    <form action="<?= base_url('user'); ?>" method="post" class="form-inline">
                        <div class="input-group">
                            <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Cari roti..." autocomplete="off">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fas fa-search"></i>
                                </button>
                                <?php if($this->input->post('keyword')) : ?>
                                    <a href="<?= base_url('user'); ?>" class="btn btn-secondary btn-sm ml-1" title="Tampilkan Semua Menu">
                                        <i class="fas fa-sync-alt mr-1"></i> Semua Menu
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
                
                <div class="card-body">
                    <?= $this->session->flashdata('message'); ?>
                    
                    <?php if (empty($roti)) : ?>
                        <div class="alert alert-warning text-center">
                            Roti yang kamu cari tidak ditemukan. <a href="<?= base_url('user'); ?>" class="font-weight-bold">Lihat semua roti?</a>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <?php foreach ($roti as $r) : ?>
                            <div class="col-md-4 mb-4">
                                <div class="card h-100 shadow-sm border-0" style="border-radius: 20px;">
                                    <div class="p-3">
                                        <img src="<?= base_url('assets/img/roti/') . $r['image']; ?>" class="card-img-top rounded shadow-sm" style="height: 130px; object-fit: cover;">
                                    </div>
                                    <div class="card-body pt-0 text-center">
                                        <h6 class="font-weight-bold mb-1 text-dark"><?= $r['nama_roti']; ?></h6>
                                        <h6 class="text-dark font-weight-bold mb-3">Rp <?= number_format($r['harga'], 0, ',', '.'); ?></h6>
                                        <a href="<?= base_url('user/tambah_keranjang/') . $r['id_roti']; ?>" class="btn btn-block text-white btn-sm" style="background-color: #8D6E63; border-radius: 10px;">
                                            <i class="fas fa-plus mr-1"></i> Tambah
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4 border-0" style="border-radius: 25px; position: sticky; top: 20px;">
                <div class="card-header py-4 bg-white border-0">
                    <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-list-ul mr-2 text-warning"></i> Pesanan Saya</h6>
                </div>
                
                <div class="card-body px-4 py-0" style="max-height: 450px; overflow-y: auto;">
                    <?php if (empty($keranjang)) : ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-shopping-basket fa-3x mb-3 opacity-25"></i>
                            <p class="small">Keranjang masih kosong</p>
                        </div>
                    <?php else : ?>
                        <?php foreach ($keranjang as $item) : ?>
                            <div class="d-flex align-items-center mb-3 p-2 bg-light" style="border-radius: 12px;">
                                <img src="<?= base_url('assets/img/roti/') . $item['image']; ?>" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                <div class="ml-3 flex-grow-1">
                                    <div class="small font-weight-bold text-dark"><?= $item['nama_roti']; ?></div>
                                    <div class="badge badge-pill badge-warning"><?= $item['jumlah']; ?> pcs</div>
                                </div>
                                <a href="<?= base_url('user/hapus_keranjang_index/') . $item['id_keranjang']; ?>" class="text-danger ml-2">
                                    <i class="fas fa-times-circle"></i>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="card-footer bg-white border-0 p-4">
                    <?php if (!empty($keranjang)) : ?>
                        <a href="<?= base_url('user/keranjang'); ?>" class="btn btn-success btn-block py-3 font-weight-bold shadow-sm" style="border-radius: 15px; background-color: #27ae60; border: none;">
                            LIHAT KERANJANG SAYA <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    <?php else : ?>
                        <button class="btn btn-secondary btn-block py-3 disabled" style="border-radius: 15px; opacity: 0.3;">
                            BELUM ADA PILIHAN
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>