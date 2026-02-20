<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800 font-weight-bold"><i class="fas fa-users mr-2 text-coklat"></i><?= $title; ?></h1>
    </div>

    <?= $this->session->flashdata('message'); ?>

    <div class="card shadow mb-4" style="border-radius: 15px; border: none;">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white" style="border-radius: 15px 15px 0 0; border-bottom: 2px solid #f8f9fc;">
            <h6 class="m-0 font-weight-bold text-coklat"><i class="fas fa-address-book mr-2"></i>Data Pelanggan & Riwayat Transaksi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" width="100%" cellspacing="0">
                    <thead>
                        <tr class="text-coklat text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">
                            <th class="border-0">#</th>
                            <th class="border-0"><i class="fas fa-id-card mr-1"></i> Nama Pelanggan</th>
                            <th class="border-0"><i class="fas fa-envelope mr-1"></i> Email / Kontak</th>
                            <th class="border-0 text-center"><i class="fas fa-chart-line mr-1"></i> Total Belanja</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($pelanggan)) : ?>
                            <?php $i = 1; foreach ($pelanggan as $p) : ?>
                            <tr>
                                <td class="align-middle text-muted"><?= $i++; ?></td>
                                <td class="align-middle">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-coklat-muda text-coklat d-flex align-items-center justify-content-center mr-3" style="width: 35px; height: 35px; background-color: #fdf5e6;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <span class="font-weight-bold text-dark"><?= $p['nama']; ?></span>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <span class="text-muted"><i class="fas fa-paper-plane mr-2 fa-xs"></i><?= $p['email']; ?></span>
                                </td>
                                <td class="align-middle text-center">
                                    <span class="badge shadow-sm" style="padding: 10px 15px; border-radius: 30px; background-color: #fdf5e6; color: #4B2C20; border: 1px solid #ebdec0;">
                                        <i class="fas fa-shopping-basket mr-2"></i> <strong><?= $p['total_beli']; ?></strong> <small>Transaksi</small>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <img src="https://illustrations.popsy.co/amber/waiting-list.svg" alt="Empty" style="width: 150px; opacity: 0.6;">
                                    <p class="mt-3 text-muted italic">Belum ada data pelanggan terdaftar.</p>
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
    .table thead th {
        background-color: #fcfaf8;
        border-bottom: 2px solid #f8f9fc !important;
    }
    .table tbody tr {
        transition: 0.3s;
    }
    .table tbody tr:hover {
        background-color: #fffaf0 !important;
        transform: scale(1.002);
    }
    .text-coklat {
        color: #4B2C20 !important;
    }
    .bg-coklat-muda {
        background-color: #fdf5e6 !important;
    }
    .italic {
        font-style: italic;
    }
</style>