<!DOCTYPE html>
<html>
<head>
    <title>Struk - Bakery Marketing</title>
    <style>
        /* Mengatur ukuran kertas struk */
        @page { size: auto; margin: 0mm; }
        
        body { 
            font-family: 'Courier New', Courier, monospace; 
            width: 300px; 
            margin: auto; 
            padding: 20px;
            color: #000;
            font-size: 14px;
            background-color: #fff;
        }
        .text-center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        .item-row td { padding: 5px 0; }
        .total-row { font-weight: bold; font-size: 16px; }
        .footer { margin-top: 20px; font-size: 12px; line-height: 1.5; }
        
        /* Tombol print tidak akan ikut ter-cetak */
        @media print { 
            .no-print { display: none; } 
            body { padding: 10px; width: 100%; }
        }

        .btn {
            padding: 8px 15px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-family: sans-serif;
            font-weight: bold;
            margin: 5px;
        }
        .btn-print { background: #a06b3e; color: white; }
        .btn-back { background: #666; color: white; }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button class="btn btn-print" onclick="window.print()">Cetak Sekarang</button>
        <button class="btn btn-back" onclick="window.location.href='<?= base_url('user/riwayat'); ?>'">Kembali</button>
    </div>

    <div class="text-center">
        <h2 style="margin:0; letter-spacing: 2px;">BAKERY MARKETING</h2>
        <p style="margin:5px 0;">Freshly Baked Everyday</p>
        <small>Jl. Bakery Marketing No. 123, Kota</small>
    </div>

    <div class="line"></div>

    <table style="font-size: 12px;">
        <tr>
            <td>ID Transaksi</td>
            <td>: #<?= $transaksi['id_transaksi']; ?></td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>: <?= date('d/m/Y H:i', strtotime($transaksi['tanggal_bayar'])); ?></td>
        </tr>
    </table>

    <div class="line"></div>

    <table>
        <?php foreach ($detail as $d) : ?>
        <tr class="item-row">
            <td>
                <?= $d['nama_roti']; ?> <br> 
                <small><?= $d['jumlah']; ?> x <?= number_format($d['subtotal'] / $d['jumlah'], 0, ',', '.'); ?></small>
            </td>
            <td align="right" valign="bottom">Rp<?= number_format($d['subtotal'], 0, ',', '.'); ?></td>
        </tr>
        <?php endforeach; ?>
        
        <tr><td colspan="2"><div class="line"></div></td></tr>
        
        <tr class="total-row">
            <td>TOTAL</td>
            <td align="right">Rp<?= number_format($transaksi['total_bayar'], 0, ',', '.'); ?></td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="text-center footer">
        <p>Metode Bayar: <b><?= strtoupper($transaksi['metode_pembayaran']); ?></b></p>
        <div class="line"></div>
        <p>Terima kasih sudah belanja!<br>✨</p>
    </div>

</body>
</html>