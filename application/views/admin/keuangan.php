<style>
    /* Background Utama */
    .container-fluid { background-color: #fdfcfb; min-height: 100vh; padding: 25px; }
    
    /* Penyatuan Card dalam satu Wrapper */
    .dashboard-wrapper { border-radius: 20px; background: #ffffff; box-shadow: 0 10px 40px rgba(75, 44, 32, 0.08); overflow: hidden; border: 1px solid #f2e3d5; }
    
    /* Ringkasan Section */
    .summary-box { background: #ffffff; padding: 30px; border-bottom: 1px solid #f2e3d5; display: flex; align-items: center; justify-content: space-between; }
    .income-title { font-size: 0.85rem; font-weight: 800; color: #7b3f00; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 5px; }
    .income-amount { font-size: 2.2rem; font-weight: 800; color: #4b2c20; }
    .icon-circle { background-color: #fdf5e6; width: 80px; height: 80px; border-radius: 20px; display: flex; align-items: center; justify-content: center; color: #d2b48c; transform: rotate(-5deg); transition: 0.3s; }
    .summary-box:hover .icon-circle { transform: rotate(0deg) scale(1.1); }

    /* Filter Bar Section */
    .filter-bar { background-color: #fdfaf7; padding: 20px 30px; border-bottom: 1px solid #f2e3d5; }
    .filter-label { font-weight: 700; color: #4b2c20; margin-right: 15px; font-size: 0.9rem; }
    .input-premium { border-radius: 10px; border: 2px solid #f2e3d5; padding: 8px 15px; font-weight: 600; color: #4b2c20; transition: 0.3s; }
    .input-premium:focus { border-color: #d2b48c; outline: none; box-shadow: 0 0 0 3px rgba(210, 180, 140, 0.2); }

    /* Button Style */
    .btn-update { background-color: #7b3f00; color: #ffffff; border-radius: 10px; padding: 10px 25px; font-weight: 700; border: none; transition: 0.3s; }
    .btn-update:hover { background-color: #4b2c20; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(123, 63, 0, 0.3); }
    
    /* Button Cetak Style */
    .btn-cetak { background-color: #2d6a4f; color: #ffffff; border-radius: 10px; padding: 10px 25px; font-weight: 700; border: none; transition: 0.3s; text-decoration: none; display: inline-block; }
    .btn-cetak:hover { background-color: #1b4332; color: #fff; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(45, 106, 79, 0.3); }

    /* Table Section */
    .table-premium thead { background-color: #4b2c20; color: #fdf5e6; }
    .table-premium th { padding: 20px !important; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; border: none; }
    .table-premium td { padding: 18px !important; vertical-align: middle !important; border-bottom: 1px solid #f8f1eb; }
    .row-hover:hover { background-color: #fffaf5; }

    /* Badge & Text */
    .id-badge { background-color: #d2b48c; color: #4b2c20; font-weight: 700; padding: 5px 12px; border-radius: 8px; font-size: 0.85rem; }
    .nominal-text { color: #2d6a4f; font-weight: 800; font-size: 1.1rem; }
</style>

<div class="container-fluid">
    <div class="mb-4">
        <h1 class="h3 font-weight-bold" style="color: #4b2c20;"><i class="fas fa-chart-pie mr-2"></i>Laporan Keuangan</h1>
        <p class="text-muted">Pantau seluruh aliran kas masuk dalam satu tampilan dashboard. ✨</p>
    </div>

    <div class="dashboard-wrapper">
        
        <div class="summary-box">
            <div>
                <div class="income-title">Total Pemasukan Berhasil</div>
                <div class="income-amount">Rp <?= number_format($total_pemasukan, 0, ',', '.'); ?></div>
                <span class="badge badge-success px-3 py-2 mt-2" style="border-radius: 20px;">
                    <i class="fas fa-check-circle mr-1"></i> Transaksi Selesai
                </span>
            </div>
            <div class="icon-circle shadow-sm">
                <i class="fas fa-money-bill-wave fa-3x"></i>
            </div>
        </div>

        <div class="filter-bar">
            <form action="<?= base_url('admin/keuangan'); ?>" method="get" class="form-inline">
                <span class="filter-label"><i class="fas fa-calendar-alt mr-2 text-karamel"></i>Tentukan Periode:</span>
                
                <div class="form-group mr-3">
                    <input type="date" name="tgl_mulai" class="form-control input-premium shadow-sm" value="<?= $this->input->get('tgl_mulai'); ?>" placeholder="Mulai">
                </div>
                
                <div class="form-group mr-3">
                    <span class="mr-3 text-muted font-weight-bold">s/d</span>
                    <input type="date" name="tgl_selesai" class="form-control input-premium shadow-sm" value="<?= $this->input->get('tgl_selesai'); ?>" placeholder="Sampai">
                </div>

                <button type="submit" class="btn btn-update shadow-sm mr-2">
                    <i class="fas fa-sync-alt mr-2"></i>Update Data
                </button>
                
                <a href="<?= base_url('admin/cetak_keuangan?tgl_mulai=' . $this->input->get('tgl_mulai') . '&tgl_selesai=' . $this->input->get('tgl_selesai')); ?>" target="_blank" class="btn btn-cetak shadow-sm mr-2">
                    <i class="fas fa-print mr-2"></i>Cetak Laporan
                </a>

                <a href="<?= base_url('admin/keuangan'); ?>" class="btn btn-light shadow-sm" style="border-radius: 10px; font-weight: 600; padding: 10px 20px; border: 1px solid #f2e3d5;">
                    <i class="fas fa-undo mr-1"></i>Reset
                </a>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-premium mb-0">
                <thead>
                    <tr class="text-center">
                        <th>No</th>
                        <th class="text-left">Waktu & Tanggal</th>
                        <th class="text-left">Nama Pelanggan</th>
                        <th>ID Referensi</th>
                        <th class="text-right pr-5">Nominal Bersih</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($pemasukan)) : ?>
                        <?php $i = 1; foreach ($pemasukan as $p) : ?>
                        <tr class="row-hover">
                            <td class="text-center font-weight-bold text-karamel"><?= $i++; ?></td>
                            <td>
                                <div class="font-weight-bold text-dark"><?= date('d F Y', strtotime($p['tanggal_bayar'])); ?></div>
                                <small class="text-muted"><i class="far fa-clock mr-1"></i>Pukul <?= date('H:i', strtotime($p['tanggal_bayar'])); ?> WIB</small>
                            </td>
                            <td class="font-weight-bold text-espresso text-uppercase" style="letter-spacing: 0.5px;"><?= $p['name']; ?></td>
                            <td class="text-center">
                                <span class="id-badge">#<?= $p['id_transaksi']; ?></span>
                            </td>
                            <td class="text-right pr-5 nominal-text">
                                Rp <?= number_format($p['total_bayar'], 0, ',', '.'); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-bread-slice fa-4x mb-4" style="color: #f2e3d5;"></i>
                                    <h5 class="text-muted font-weight-bold">Belum ada transaksi di periode ini</h5>
                                    <p class="text-gray-400">Silakan pilih tanggal lain atau cek status pesanan.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>