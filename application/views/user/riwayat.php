<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800 font-weight-bold" style="margin-top: -10px;"><?= $title; ?></h1>

    <?= $this->session->flashdata('message'); ?>

    <div class="card shadow border-0" style="border-radius: 20px; overflow: hidden;">
        <div class="card-header py-3" style="background-color: #7B3F00;">
            <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-history mr-2"></i> Daftar Transaksi Anda</h6>
        </div>
        <div class="card-body bg-light">
            <div class="table-responsive">
                <table class="table table-borderless table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead style="background-color: #F8F4F0;">
                        <tr class="text-uppercase small font-weight-bold text-muted">
                            <th class="py-3">#</th>
                            <th class="py-3">Tanggal Transaksi</th>
                            <th class="py-3 text-center">Total Belanja</th>
                            <th class="py-3 text-center">Metode</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        <?php if (empty($transaksi)) : ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Belum ada transaksi yang tercatat.</td>
                            </tr>
                        <?php else : ?>
                            <?php $i = 1; foreach ($transaksi as $t) : ?>
                                <tr style="border-bottom: 1px solid #eee;">
                                    <td class="align-middle"><?= $i++; ?></td>
                                    <td class="align-middle">
                                        <div class="font-weight-bold text-dark"><?= date('d M Y', strtotime($t['tanggal_bayar'])); ?></div>
                                        <small class="text-muted"><?= date('H:i', strtotime($t['tanggal_bayar'])); ?> WIB</small>
                                    </td>
                                    <td class="align-middle text-center font-weight-bold" style="color: #28a745;">
                                        Rp <?= number_format($t['total_bayar'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="badge badge-light p-2 text-uppercase shadow-sm" style="border-radius: 8px; color: #7B3F00;">
                                            <?= $t['metode_pembayaran']; ?>
                                        </span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <?php if ($t['status'] == 'Pending') : ?>
                                            <span class="badge badge-warning px-3 py-2 shadow-sm text-white" style="border-radius: 20px;">
                                                <i class="fas fa-clock mr-1"></i> Menunggu Verifikasi
                                            </span>
                                        <?php else : ?>
                                            <span class="badge badge-success px-3 py-2 shadow-sm" style="border-radius: 20px;">
                                                <i class="fas fa-check-circle mr-1"></i> <?= $t['status']; ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle text-center">
                                        <div class="d-flex justify-content-center" style="gap: 8px;">
                                            
                                            <?php if ($t['metode_pembayaran'] !== 'Tunai') : ?>
                                                <button type="button" class="btn btn-sm btn-info shadow-sm font-weight-bold" 
                                                    style="border-radius: 10px;" 
                                                    data-toggle="modal" data-target="#viewModal<?= $t['id_transaksi']; ?>" title="Lihat Bukti">
                                                    <i class="fas fa-image"></i> Bukti
                                                </button>
                                            <?php endif; ?>
                                            
                                            <a href="<?= base_url('user/cetak_struk/') . $t['id_transaksi']; ?>" target="_blank" class="btn btn-sm btn-outline-dark shadow-sm font-weight-bold" style="border-radius: 10px; border-color: #7B3F00; color: #7B3F00;">
                                                <i class="fas fa-print"></i> Struk
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="viewModal<?= $t['id_transaksi']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content" style="border-radius: 15px;">
                                            <div class="modal-header" style="background-color: #7B3F00; color: white; border-radius: 15px 15px 0 0;">
                                                <h5 class="modal-title font-weight-bold">Bukti Pembayaran #<?= $t['id_transaksi']; ?></h5>
                                                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                                            </div>
                                            <div class="modal-body text-center bg-light">
                                                <?php 
                                                    // Gunakan 'bukti_foto' atau 'bukti_bayar' sesuaikan dengan kolom DB
                                                    // Kita coba cek file-nya ada atau tidak di folder
                                                    $nama_file = !empty($t['bukti_foto']) ? $t['bukti_foto'] : (!empty($t['bukti_bayar']) ? $t['bukti_bayar'] : '');
                                                    $path_bukti = 'assets/img/bukti_bayar/' . $nama_file;
                                                    
                                                    if (!empty($nama_file) && file_exists(FCPATH . $path_bukti)) : 
                                                ?>
                                                    <img src="<?= base_url($path_bukti); ?>" class="img-fluid rounded shadow-sm" style="max-height: 500px; object-fit: contain;">
                                                <?php else : ?>
                                                    <div class="py-5 text-muted">
                                                        <i class="fas fa-image-slash fa-3x mb-3"></i>
                                                        <p>File gambar tidak ditemukan di folder atau belum diunggah.</p>
                                                        <small>(Cek folder: assets/img/bukti_bayar/)</small>
                                                    </div>
                                                <?php endif; ?>

                                                <div class="mt-3">
                                                    <span class="badge badge-dark p-2 text-uppercase">Metode: <?= $t['metode_pembayaran']; ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .table-hover tbody tr:hover { background-color: #FFF9F3 !important; transition: 0.3s; }
    .badge-warning { background-color: #FFC107 !important; color: #fff; }
    .badge-success { background-color: #28a745 !important; color: #fff; }
    .btn-outline-dark:hover { background-color: #7B3F00 !important; color: white !important; border-color: #7B3F00 !important; }
    .modal-content { border: none; }
</style>