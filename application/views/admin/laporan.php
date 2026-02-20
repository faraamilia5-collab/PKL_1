<div class="container-fluid">
    <h1 class="h3 mb-4 font-weight-bold" style="margin-top: -10px; color: #4B2C20;">
        <i class="fas fa-file-invoice-dollar mr-2"></i><?= $title; ?>
    </h1>

    <div class="card shadow border-0 mb-4" style="border-radius: 15px; border-top: 5px solid #4B2C20 !important;">
        <div class="card-body bg-white" style="border-radius: 15px;">
            <form action="<?= base_url('admin/laporan'); ?>" method="get">
                <div class="row align-items-end">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="small font-weight-bold" style="color: #4B2C20;"><i class="fas fa-calendar-alt mr-1"></i> TANGGAL MULAI</label>
                        <input type="date" name="tgl_mulai" class="form-control border-0 shadow-sm" value="<?= $this->input->get('tgl_mulai'); ?>" required style="border-radius: 10px; background-color: #fcfaf8;">
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="small font-weight-bold" style="color: #4B2C20;"><i class="fas fa-calendar-check mr-1"></i> TANGGAL SELESAI</label>
                        <input type="date" name="tgl_selesai" class="form-control border-0 shadow-sm" value="<?= $this->input->get('tgl_selesai'); ?>" required style="border-radius: 10px; background-color: #fcfaf8;">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-block shadow-sm font-weight-bold text-white btn-coklat-tebal" style="border-radius: 10px; padding: 10px;">
                            <i class="fas fa-search mr-2"></i>Tampilkan Laporan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if ($this->input->get('tgl_mulai')) : ?>
        <div class="card shadow border-0" style="border-radius: 20px; overflow: hidden;">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background-color: #4B2C20; border: none;">
                <h6 class="m-0 font-weight-bold text-white">
                    <i class="fas fa- receipts mr-2"></i>Periode: <?= date('d/m/Y', strtotime($this->input->get('tgl_mulai'))); ?> - <?= date('d/m/Y', strtotime($this->input->get('tgl_selesai'))); ?>
                </h6>
                <button onclick="window.print()" class="btn btn-sm btn-light font-weight-bold shadow-sm px-3" style="border-radius: 8px; color: #4B2C20;">
                    <i class="fas fa-print mr-1"></i> Cetak PDF
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="text-uppercase small font-weight-bold" style="background-color: #fcfaf8; color: #4B2C20;">
                            <tr>
                                <th class="pl-4 py-3 border-0">ID Transaksi</th>
                                <th class="border-0">Nama Pelanggan</th>
                                <th class="border-0">Waktu Bayar</th>
                                <th class="border-0">Metode</th>
                                <th class="text-right pr-4 border-0">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($laporan)) : ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fas fa-folder-open fa-3x mb-3 d-block" style="color: #ebdec0;"></i>
                                        Oalah, nggak ada data transaksi yang 'Selesai' di tanggal ini, bebb.
                                    </td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($laporan as $l) : ?>
                                    <tr>
                                        <td class="pl-4 font-weight-bold text-dark">#<?= $l['id_transaksi']; ?></td>
                                        <td class="text-capitalize font-weight-bold text-dark"><?= $l['name']; ?></td>
                                        <td><i class="far fa-clock mr-1 text-muted"></i> <?= date('d M Y, H:i', strtotime($l['tanggal_bayar'])); ?></td>
                                        <td><span class="badge badge-pill border px-3" style="background-color: #fdf5e6; color: #4B2C20; border-color: #ebdec0 !important;"><?= $l['metode_pembayaran']; ?></span></td>
                                        <td class="text-right pr-4 font-weight-bold text-success">
                                            Rp<?= number_format($l['total_bayar'], 0, ',', '.'); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr style="background-color: #fdf5e6;">
                                    <td colspan="4" class="text-right font-weight-bold py-4" style="font-size: 1.1rem; color: #4B2C20;">TOTAL PENDAPATAN :</td>
                                    <td class="text-right pr-4 font-weight-bold py-4" style="font-size: 1.3rem; color: #4B2C20;">
                                        Rp<?= number_format($total_periode, 0, ',', '.'); ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else : ?>
        <div class="text-center py-5 shadow-sm bg-white border-0" style="border-radius: 20px;">
            <img src="https://cdn-icons-png.flaticon.com/512/2649/2649223.png" style="width: 120px; opacity: 0.8; filter: sepia(1) saturate(2) hue-rotate(340deg);">
            <p class="font-weight-bold mt-3" style="color: #4B2C20;">Pilih rentang tanggal di atas untuk melihat laporan laba ya!</p>
        </div>
    <?php endif; ?>
</div>

<style>
    .btn-coklat-tebal {
        background-color: #4B2C20 !important;
        transition: all 0.3s;
    }
    .btn-coklat-tebal:hover {
        background-color: #3d241a !important;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(75, 44, 32, 0.3) !important;
    }
    .table tbody tr:hover {
        background-color: #fffaf0 !important;
    }
    @media print {
        .navbar, .sidebar, .btn, form, footer, .h3 { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
        #content-wrapper { background-color: white !important; }
        .card-header { background-color: #4B2C20 !important; color: white !important; -webkit-print-color-adjust: exact; }
        .table thead th { background-color: #4B2C20 !important; color: white !important; -webkit-print-color-adjust: exact; }
    }
</style>