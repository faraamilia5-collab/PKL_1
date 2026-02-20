<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Dashboard Toko Roti</h1>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2" style="border-radius: 12px;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Pendapatan Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($pendapatan_hari_ini, 0, ',', '.'); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2" style="border-radius: 12px;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Varian Roti</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_roti; ?> Macam</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-bread-slice fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2" style="border-radius: 12px;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Stok Roti</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($total_stok, 0, ',', '.'); ?> Pcs</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-layer-group fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2" style="border-radius: 12px;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pelanggan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_pelanggan; ?> Orang</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card shadow mb-4" style="border-radius: 15px;">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background-color: #f8f9fc;">
                    <h6 class="m-0 font-weight-bold" style="color: #7B3F00;">Tren Penjualan (7 Hari Terakhir)</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="myAreaChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="card shadow mb-4" style="border-radius: 15px;">
                <div class="card-header py-3" style="background-color: #7B3F00;">
                    <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-history mr-2"></i> 5 Transaksi Terakhir</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Bayar</th>
                                    <th>Kembalian</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_sales as $rs) : ?>
                                    <tr>
                                        <td><?= date('d/m/Y H:i', strtotime($rs['tgl_penjualan'])); ?></td>
                                        <td class="font-weight-bold text-success">Rp <?= number_format($rs['total_bayar'], 0, ',', '.'); ?></td>
                                        <td>Rp <?= number_format($rs['nominal_uang'], 0, ',', '.'); ?></td>
                                        <td>Rp <?= number_format($rs['kembalian'], 0, ',', '.'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card shadow mb-4 text-center py-5" style="background: linear-gradient(135deg, #7B3F00, #D4A373); border: none; border-radius: 15px; color: white;">
                <div class="card-body">
                    <img class="img-profile rounded-circle mb-3 shadow" src="<?= base_url('assets/img/profile/') . $user['image']; ?>" style="width: 100px; height: 100px; object-fit: cover; border: 4px solid rgba(255,255,255,0.3);">
                    <h4 class="font-weight-bold">Halo, <?= isset($user['name']) ? $user['name'] : $user['nama']; ?>!</h4>
                    <p class="small mb-4 px-3">Selamat bekerja di Dashboard Toko Roti. Pantau terus jualanmu hari ini agar target tercapai!</p>
                    <a href="<?= base_url('transaksi'); ?>" class="btn btn-light btn-sm font-weight-bold text-dark px-4 shadow-sm" style="border-radius: 20px;">Buka Kasir Sekarang</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Konfigurasi Grafik Tren Penjualan
    const ctx = document.getElementById('myAreaChart').getContext('2d');
    const myChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"],
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: [120000, 190000, 150000, 250000, 220000, 300000, 450000],
                backgroundColor: 'rgba(123, 63, 0, 0.1)',
                borderColor: 'rgba(123, 63, 0, 1)',
                borderWidth: 3,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>