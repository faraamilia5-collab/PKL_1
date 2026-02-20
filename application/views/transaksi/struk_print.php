<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran - Toko Roti</title>
    <style>
        /* Desain khusus agar pas di printer thermal (ukuran kecil) */
        body { 
            font-family: 'Courier New', Courier, monospace; 
            width: 280px; 
            margin: 0; 
            padding: 10px; 
            font-size: 12px;
            color: #000;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .line { border-top: 1px dashed #000; margin: 5px 0; }
        .header { margin-bottom: 10px; }
        .footer { margin-top: 15px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        .bold { font-weight: bold; }
    </style>
</head>
<body onload="window.print(); window.onafterprint = function(){ window.close(); }">

    <div class="header text-center">
        <strong style="font-size: 16px;">TOKO ROTI BARU</strong><br>
        Jl. Manis No. 123, Kota Anda<br>
        Telp: 0812-3456-7890<br>
        <div class="line"></div>
    </div>

    <table>
        <tr>
            <td>ID Trans:</td>
            <td class="text-right">#<?= $transaksi['id_penjualan']; ?></td>
        </tr>
        <tr>
            <td>Kasir:</td>
            <td class="text-right">Admin</td>
        </tr>
        <tr>
            <td>Waktu:</td>
            <td class="text-right"><?= date('d/m/Y H:i', strtotime($transaksi['tgl_penjualan'])); ?></td>
        </tr>
    </table>

    <div class="line"></div>
    
    <table>
        <thead>
            <tr>
                <th align="left">Item</th>
                <th align="right">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Penjualan Roti</td>
                <td class="text-right">Rp <?= number_format($transaksi['total_bayar'], 0, ',', '.'); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td class="bold">TOTAL</td>
            <td class="text-right bold">Rp <?= number_format($transaksi['total_bayar'], 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td>TUNAI</td>
            <td class="text-right">Rp <?= number_format($transaksi['nominal_uang'], 0, ',', '.'); ?></td>
        </tr>
        <tr style="font-size: 14px;">
            <td class="bold">KEMBALI</td>
            <td class="text-right bold">Rp <?= number_format($transaksi['kembalian'], 0, ',', '.'); ?></td>
        </tr>
    </table>

    <div class="footer text-center">
        <div class="line"></div>
        Terima Kasih Atas Kunjungan Anda!<br>
        "Roti Hangat, Hati Senang"<br>
        Barang yang sudah dibeli tidak dapat ditukar.
    </div>

</body>
</html>