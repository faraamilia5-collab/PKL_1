<?php
// simpan_transaksi.php
$koneksi = mysqli_connect("localhost", "root", "", "db_pkl_1");

if (!$koneksi) {
    die("Koneksi Database Gagal!");
}

// Pastikan data POST ada
if (isset($_POST['total'])) {
    $total   = $_POST['total'];
    $tunai   = $_POST['tunai'];
    $kembali = $_POST['kembali'];
    $tanggal = date('Y-m-d H:i:s'); 

    // Query simpan data
    $sql = "INSERT INTO penjualan (tgl_penjualan, total_bayar, nominal_uang, kembalian) 
            VALUES ('$tanggal', '$total', '$tunai', '$kembali')";

    if (mysqli_query($koneksi, $sql)) {
        echo "SUKSES_SIMPAN";
    } else {
        echo "ERROR_DB: " . mysqli_error($koneksi);
    }
} else {
    echo "DATA_TIDAK_TERIMA";
}
?>