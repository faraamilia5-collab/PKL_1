<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Laporan Penjualan 📊</h1>
            <p class="text-muted small d-none d-print-block">Dicetak pada: <?= date('d M Y, H:i'); ?></p>
        </div>
        
        <div class="d-flex align-items-center">
            <button onclick="window.print()" class="btn btn-primary shadow-sm mr-3 d-print-none" style="border-radius: 10px;">
                <i class="fas fa-print fa-sm text-white-50"></i> Cetak Laporan
            </button>
            
            <?php 
                $total_pendapatan = 0;
                foreach($laporan as $l) { $total_pendapatan += $l['total_bayar']; }
            ?>
            <div class="p-3 bg-success text-white rounded shadow-sm font-weight-bold">
                Total Pendapatan: <span>Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></span>
            </div>
        </div>
    </div>

    <div class="card shadow border-0" style="border-radius: 15px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background-color: #7B3F00; color: white;">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="25%">Tanggal Transaksi</th>
                            <th width="20%">Total Bayar</th>
                            <th width="20%">Nominal Uang</th>
                            <th width="20%">Kembalian</th>
                            <th class="text-center d-print-none" width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($laporan)) : $no = 1; ?>
                            <?php foreach ($laporan as $row) : ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= date('d M Y, H:i', strtotime($row['tgl_penjualan'])); ?></td>
                                <td class="font-weight-bold text-success">
                                    Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?>
                                </td>
                                <td>Rp <?= number_format($row['nominal_uang'], 0, ',', '.'); ?></td>
                                <td class="text-danger">
                                    Rp <?= number_format($row['kembalian'], 0, ',', '.'); ?>
                                </td>
                                <td class="text-center d-print-none">
                                    <a href="<?= base_url('transaksi/hapus_laporan/' . $row['id_penjualan']); ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('Yakin ingin menghapus data transaksi ini?')"
                                       style="border-radius: 8px;">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3" style="opacity: 0.2;"></i>
                                    <p>Belum ada transaksi tersimpan</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    /* Sembunyikan elemen yang tidak perlu saat cetak */
    .sidebar, .navbar, .d-print-none, .btn, .topbar, .footer {
        display: none !important;
    }
    
    /* Lebarkan tabel agar memenuhi kertas */
    .container-fluid {
        width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    body {
        background-color: white !important;
        color: black !important;
    }

    .card {
        border: 1px solid #dee2e6 !important;
        box-shadow: none !important;
    }

    table {
        width: 100% !important;
        border: 1px solid #000 !important;
    }

    th {
        background-color: #f8f9fa !important;
        color: black !important;
        border-bottom: 2px solid #000 !important;
    }

    td {
        border-bottom: 1px solid #dee2e6 !important;
    }
}
</style>