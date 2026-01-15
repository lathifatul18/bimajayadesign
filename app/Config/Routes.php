<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setAutoRoute(false);

/*
|--------------------------------------------------------------------------
| Root
|--------------------------------------------------------------------------
*/
/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

// Root redirect sesuai role
$routes->get('/', function () {
    if (!session()->get('isLoggedIn')) {
        return redirect()->to('/login');
    }

    return session()->get('role') === 'kasir'
        ? redirect()->to('/kasir/dashboard')
        : redirect()->to('/admin/dashboard');
});


// LOGIN
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attempt');
$routes->get('logout', 'AuthController::logout');

//kasir
$routes->group('kasir', ['filter' => ['auth', 'role:kasir']], function ($routes){
    $routes->get('dashboard', 'Kasir\DashboardController::index');
    $routes->get('produk', 'Kasir\ProdukController::index');

    // TRANSAKSI
    $routes->get('transaksi', 'Kasir\TransaksiController::index');
    $routes->get('transaksi/create', 'Kasir\TransaksiController::create');
    $routes->post('transaksi/store', 'Kasir\TransaksiController::store');

    $routes->get('transaksi/detail_transaksi/(:num)', 'Kasir\TransaksiController::detail_transaksi/$1');
    $routes->get('transaksi/(:num)/selesai', 'Kasir\TransaksiController::selesai/$1');
    $routes->get('transaksi/struk/(:num)', 'Kasir\TransaksiController::struk/$1');
    $routes->post('transaksi/(:num)/hapus/(:num)', 'Kasir\TransaksiController::hapus_item/$1/$2');
    $routes->get('transaksi/(:num)/batal', 'Kasir\TransaksiController::batal/$1');

    // DETAIL TRANSAKSI
    $routes->post('detail_transaksi/store', 'Kasir\DetailTransaksiController::store');
});

//admin
$routes->group('admin', ['filter' => ['auth', 'role:admin']], function ($routes){
    $routes->get('produk/search', 'Admin\ProdukController::search');
    $routes->get('search', 'Admin\SearchController::index');

    // Dashboard
    $routes->get('dashboard', 'Admin\DashboardController::index');
    $routes->get('dashboard/laporan-mingguan', 'Admin\DashboardController::laporanMingguan');
    $routes->get('dashboard/laporan-mingguan/export', 'Admin\DashboardController::exportExcel');  


    // ADMIN MANAGEMENT (MIMIN)
    $routes->get('mimin', 'Admin\AdminController::index');
    $routes->get('mimin/create', 'Admin\AdminController::create');
    $routes->post('mimin/store', 'Admin\AdminController::store');
    $routes->get('mimin/edit/(:num)', 'Admin\AdminController::edit/$1');
    $routes->post('mimin/update/(:num)', 'Admin\AdminController::update/$1');
    $routes->get('mimin/delete/(:num)', 'Admin\AdminController::delete/$1');

    // Produk
    $routes->get('produk', 'Admin\ProdukController::index');
    $routes->get('produk/create', 'Admin\ProdukController::create');
    $routes->post('produk/store', 'Admin\ProdukController::store');
    $routes->get('produk/edit/(:num)', 'Admin\ProdukController::edit/$1');
    $routes->post('produk/update/(:num)', 'Admin\ProdukController::update/$1');
    $routes->get('produk/delete/(:num)', 'Admin\ProdukController::delete/$1');

    // Supplier
    $routes->get('supplier', 'Admin\SupplierController::index');
    $routes->get('supplier/create', 'Admin\SupplierController::create');
    $routes->post('supplier/store', 'Admin\SupplierController::store');
    $routes->get('supplier/edit/(:num)', 'Admin\SupplierController::edit/$1');
    $routes->post('supplier/update/(:num)', 'Admin\SupplierController::update/$1');
    $routes->get('supplier/delete/(:num)', 'Admin\SupplierController::delete/$1');

    // Kasir
    $routes->get('kasir', 'Admin\KasirController::index');
    $routes->get('kasir/create', 'Admin\KasirController::create');
    $routes->post('kasir/store', 'Admin\KasirController::store');
    $routes->get('kasir/edit/(:num)', 'Admin\KasirController::edit/$1');
    $routes->post('kasir/update/(:num)', 'Admin\KasirController::update/$1');
    $routes->get('kasir/delete/(:num)', 'Admin\KasirController::delete/$1');

    // Transaksi
    $routes->get('transaksi', 'Admin\TransaksiController::index');
    $routes->get('transaksi/create', 'Admin\TransaksiController::create');
    $routes->post('transaksi/store', 'Admin\TransaksiController::store');
    $routes->get('transaksi/detail_transaksi/(:num)', 'Admin\TransaksiController::detail_transaksi/$1');
    $routes->get('transaksi/selesai/(:num)', 'Admin\TransaksiController::selesai/$1');
    $routes->get('transaksi/preview/(:num)', 'Admin\TransaksiController::preview/$1');
    $routes->get('transaksi/struk/(:num)', 'Admin\TransaksiController::struk/$1');
    $routes->get('transaksi/delete/(:num)', 'Admin\TransaksiController::delete/$1');




    // detail transaksi (item)
    $routes->post('detail_transaksi/store', 'Admin\DetailTransaksiController::store');
    
});
