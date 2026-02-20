<!DOCTYPE html>
<html>
<head>
    <title><?= $title; ?></title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #999; padding: 12px 8px; text-align: left; }
        th { background-color: #4B2C20; color: #ffffff; text-transform: uppercase; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px double #4B2C20; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #4B2C20; letter-spacing: 2px; }
        .header p { margin: 5px 0; font-weight: bold; color: #7B3F00; }
        .total { font-weight: bold; text-align: right; font-size: 1.2rem; margin-top: 30px; color: #2D6A4F; border-top: 2px solid #4B2C20; padding-top: 10px; }
        .footer { margin-top: 50px; text-align: right; font-size: 0.9rem; }
        @media print {
            @page { margin: 1cm; }
            body { padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>BAKERY MARKETING</h2>
        <p>LAPORAN PEMASUKAN PENJUALAN ROTI</p>
        <?php if($tgl_mulai): ?>
            <div style="margin-top: 10px; font-size: 14px;">
                Periode: <strong><?= date('d/m/Y', strtotime($tgl_mulai)); ?></strong> s/d <strong><?= date('d/m/Y', strtotime($tgl_selesai)); ?></strong>
            </div>
        <?php endif; ?>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 40px; text-align: center;">No</th>
                <th>Tanggal Transaksi</th>
                <th>Nama Pelanggan</th>
                <th style="text-align: center;">ID Transaksi</th>
                <th style="text-align: right;">Nominal (IDR)</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($pemasukan)) : ?>
                <?php $i=1; $total=0; foreach($pemasukan as $p): ?>
                <tr>
                    <td style="text-align: center;"><?= $i++; ?></td>
                    <td><?= date('d F Y', strtotime($p['tanggal_bayar'])); ?></td>
                    <td style="text-transform: uppercase; font-weight: bold;"><?= $p['nama']; ?></td>
                    <td style="text-align: center;">#<?= $p['id_transaksi']; ?></td>
                    <td style="text-align: right; font-weight: bold;">Rp <?= number_format($p['total_bayar'], 0, ',', '.'); ?></td>
                </tr>
                <?php $total += $p['total_bayar']; endforeach; ?>
                
                <tr>
                    <td colspan="4" style="text-align: right; font-weight: bold; background-color: #f9f9f9;">TOTAL PEMASUKAN BERSIH</td>
                    <td style="text-align: right; font-weight: bold; background-color: #f9f9f9; color: #2D6A4F;">
                        Rp <?= number_format($total, 0, ',', '.'); ?>
                    </td>
                </tr>
            <?php else : ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 30px;">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: <?= date('d/m/Y H:i'); ?> WIB</p>
        <div style="margin-top: 60px;">
            <p style="margin-bottom: 60px;">Hormat Kami,</p>
            <p><strong>( Admin Bakery Marketing )</strong></p>
        </div>
    </div>
</body>
</html>