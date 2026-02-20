<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Rute agar tidak 404
$route['transaksi'] = 'transaksi/index';
$route['transaksi/laporan'] = 'transaksi/laporan';
$route['transaksi/pelanggan'] = 'transaksi/pelanggan';
$route['transaksi/simpan_transaksi'] = 'transaksi/simpan_transaksi';