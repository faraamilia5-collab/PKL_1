<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title; ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 14px;
            color: #000;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            width: 320px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            text-transform: uppercase;
            color: #4B2C20;
        }
        .header p {
            margin: 2px 0;
            font-size: 11px;
            color: #666;
        }
        .line {
            border-bottom: 1px dashed #000;
            margin: 10px 0;
        }
        .info table {
            width: 100%;
            font-size: 12px;
        }
        .info td {
            vertical-align: top;
            padding: 1px 0;
        }
        .items table {
            width: 100%;
            border-collapse: collapse;
        }
        .items td {
            padding: 5px 0;
            vertical-align: top;
        }
        .text-right {
            text-align: right;
        }
        .total-section {
            font-weight: bold;
            font-size: 16px;
            margin-top: 5px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 11px;
            font-style: italic;
        }
        .no-print {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        .btn {
            padding: 10px 20px;
            cursor: pointer;
            border: none;
            border-radius: 8px;
            background: #4B2C20;
            color: white;
            font-family: Arial, sans-serif;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-secondary {
            background: #6c757d;
        }
        .btn:hover {
            opacity: 0.8;
        }

        @media print {
            .no-print {
                display: none;
            }
            body {
                background-color: #fff;
                padding: 0;
            }
            .container {
                width: 100%;
                box-shadow: none;
                margin: 0;
            }
        }
    </style>
</head>
<body>

<div class="no-print">
    <button class="btn" onclick="window.print()">
        CETAK STRUK
    </button>
    <button class="btn btn-secondary" onclick="window.location.href='<?= base_url('admin/daftar_transaksi'); ?>'">
        KEMBALI
    </button>
</div>

<div class="container">
    <div class="header">
        <h2>BAKERY MARKETING</h2>
        <p>Freshly Baked Everyday</p>
        <p>Jl. Madukismo No. 45, Kasihan</p>
        <p>Telp: 08318746789</p>
    </div>

    <div class="line"></div>

    <div class="info">
        <table>
            <tr>
                <td width="40%">ID Transaksi</td>
                <td>: #<?= $transaksi['id_transaksi']; ?></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>: <?= date('d/m/Y H:i', strtotime($transaksi['tanggal_bayar'])); ?></td>
            </tr>
            <tr>
                <td>Pelanggan</td>
                <td>: <?= !empty($transaksi['nama_pembeli']) ? $transaksi['nama_pembeli'] : 'Pelanggan Umum'; ?></td>
            </tr>
        </table>
    </div>

    <div class="line"></div>

    <div class="items">
        <table>
            <?php foreach ($detail as $item) : ?>
                <tr>
                    <td style="font-size: 13px;">
                        <?= $item['jumlah']; ?>x <?= $item['nama_roti']; ?>
                    </td>
                    <td class="text-right" style="font-size: 13px;">
                        <?php 
                        // Menggunakan harga_roti yang kita ambil dari tabel roti di Controller
                        $harga_tampil = isset($item['harga_roti']) ? $item['harga_roti'] : 0;
                        echo 'Rp' . number_format($harga_tampil * $item['jumlah'], 0, ',', '.'); 
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="line"></div>

    <div class="total-section">
        <table width="100%">
            <tr>
                <td>TOTAL</td>
                <td class="text-right">Rp<?= number_format($transaksi['total_bayar'], 0, ',', '.'); ?></td>
            </tr>
        </table>
    </div>

    <div class="line"></div>

    <div class="footer">
        <p>Metode Bayar: <?= isset($transaksi['metode_pembayaran']) ? strtoupper($transaksi['metode_pembayaran']) : '-'; ?></p>
        <p>Status: LUNAS</p>
        <br>
        <p>Terima kasih sudah belanja<br>Jangan lupa datang lagi ya ✨</p>
    </div>
</div>

</body>
</html>