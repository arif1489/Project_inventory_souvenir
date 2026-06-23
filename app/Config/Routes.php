<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Login::login');
$routes->get('auth/login', 'Login::login');
$routes->post('auth/process', 'Login::process');
$routes->get('auth/logout', 'Login::logout');
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    // User
    $routes->get('user', 'User_souvenir::index');
    $routes->post('user/store', 'User_souvenir::store');
    $routes->post('user/update/(:segment)', 'User_souvenir::update/$1');
    $routes->get('user/delete/(:segment)', 'User_souvenir::delete/$1');

    // Kategori
    $routes->get('kategori', 'Kategori::index');
    $routes->post('kategori/store', 'Kategori::store');
    $routes->post('kategori/update/(:segment)', 'Kategori::update/$1');
    $routes->get('kategori/delete/(:segment)', 'Kategori::delete/$1');

    // Supplier
    $routes->get('supplier', 'Supplier::index');
    $routes->post('supplier/store', 'Supplier::store');
    $routes->post('supplier/update/(:segment)', 'Supplier::update/$1');
    $routes->get('supplier/delete/(:segment)', 'Supplier::delete/$1');

    // Barang
    $routes->get('barang', 'Stok_barang::index');
    $routes->post('barang/store', 'Stok_barang::store');
    $routes->post('barang/update/(:segment)', 'Stok_barang::update/$1');
    $routes->get('barang/delete/(:segment)', 'Stok_barang::delete/$1');
    $routes->get('barang/export-excel', 'Stok_barang::exportExcel');
    $routes->get('barang/export-pdf', 'Stok_barang::exportPdf');

    // Barang Masuk
    $routes->get('barang_masuk', 'Barang_masuk::index');
    $routes->post('barang_masuk/store', 'Barang_masuk::store');
    $routes->post('barang_masuk/update/(:segment)', 'Barang_masuk::update/$1');
    $routes->get('barang_masuk/delete/(:segment)', 'Barang_masuk::delete/$1');
    $routes->get('barang_masuk/export/pdf/(:segment)', 'Barang_masuk::exportPdf/$1');
    $routes->get('barang_masuk/export/excel/(:segment)', 'Barang_masuk::exportExcel/$1');

    // Barang Keluar
    $routes->get('barang_keluar', 'Barang_keluar::index');
    $routes->post('barang_keluar/store', 'Barang_keluar::store');
    $routes->post('barang_keluar/update/(:segment)', 'Barang_keluar::update/$1');
    $routes->get('barang_keluar/delete/(:segment)', 'Barang_keluar::delete/$1');
    $routes->get('barang_keluar/export/pdf/(:segment)', 'Barang_keluar::exportPdf/$1');
    $routes->get('barang_keluar/export/excel/(:segment)', 'Barang_keluar::exportExcel/$1');



    // Permintaan Barang
    $routes->get('permintaan', 'Permintaan_barang::index');
    $routes->post('permintaan/store', 'Permintaan_barang::store');
    $routes->post('permintaan/update_status/(:segment)', 'Permintaan_barang::update_status/$1');
    $routes->post('permintaan/update/(:segment)', 'Permintaan_barang::update/$1');
    $routes->get('permintaan/delete/(:segment)', 'Permintaan_barang::delete/$1');

    // Master Data
    $routes->get('masterdata', 'Master_data::index');
    $routes->post('masterdata/store', 'Master_data::store');
    $routes->post('masterdata/update/(:segment)', 'Master_data::update/$1');
    $routes->get('masterdata/delete/(:segment)', 'Master_data::delete/$1');

    // Warna
    $routes->get('warna', 'Warna::index');
    $routes->post('warna/store', 'Warna::store');
    $routes->post('warna/update/(:segment)', 'Warna::update/$1');
    $routes->get('warna/delete/(:segment)', 'Warna::delete/$1');

    // Jenis Bahan
    $routes->get('jenis_bahan', 'JenisBahan::index');
    $routes->post('jenis_bahan/store', 'JenisBahan::store');
    $routes->post('jenis_bahan/update/(:segment)', 'JenisBahan::update/$1');
    $routes->get('jenis_bahan/delete/(:segment)', 'JenisBahan::delete/$1');

    // Profile
    $routes->get('profile', 'Profile_edit::index');
    $routes->post('profile/update', 'Profile_edit::update');
});
