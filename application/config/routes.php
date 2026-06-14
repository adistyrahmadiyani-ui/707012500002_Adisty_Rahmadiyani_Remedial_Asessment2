<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'Auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Auth
$route['login']    = 'Auth/login';
$route['register'] = 'Auth/register';
$route['logout']   = 'Auth/logout';

// Dashboard
$route['dashboard'] = 'Dashboard/index';

// Laporan CRUD
$route['laporan']               = 'Laporan/index';
$route['laporan/tambah']        = 'Laporan/tambah';
$route['laporan/simpan']        = 'Laporan/simpan';
$route['laporan/edit/(:num)']   = 'Laporan/edit/$1';
$route['laporan/update/(:num)'] = 'Laporan/update/$1';
$route['laporan/hapus/(:num)']  = 'Laporan/hapus/$1';

// RESTful API - semua method (GET, POST, PUT, PATCH, DELETE, OPTIONS)
$route['api/laporan']              = 'Api/laporan';
$route['api/laporan/(:num)']       = 'Api/laporan_detail/$1';

// React frontend
$route['react']    = 'React_frontend/index';
$route['react/(:any)'] = 'React_frontend/index';
