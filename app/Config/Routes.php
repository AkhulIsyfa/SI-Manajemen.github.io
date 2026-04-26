<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/login', 'Auth\LoginController::index');
$routes->post('/login', 'Auth\LoginController::attempt');
$routes->get('/logout', 'Auth\LoginController::logout');

$routes->group('', ['filter' => 'role:admin,user'], function ($routes) {
    $routes->get('/dashboard', 'Dashboard::index');
    $routes->get('/user', 'Dashboard::userView');
    $routes->post('/user/image', 'Dashboard::updateImage');
    $routes->post('/user/username', 'Dashboard::updateFullname');
    $routes->post('user/resetPassword', 'Dashboard::resetPassword');
    $routes->get('panen/deletePanen/(:num)', 'PanenController::deletePanen/$1');

    // Halaman utama dashboard
    $routes->get('/', 'Dashboard::index');
    $routes->post('getDataReport', 'Dashboard::getDataReport');
    $routes->post('getPanenPerKebun', 'Dashboard::getPanenPerKebun');
    $routes->post('getTrenPanen', 'Dashboard::getTrenPanen');
    $routes->post('getGradePanen', 'Dashboard::getGradePanen');
    $routes->get('getMasterData', 'Dashboard::getMasterData');
});
//Update Profil
$routes->post('account/updateProfile/(:num)', 'AccountController::updateProfile/$1');
$routes->post('/account/changePassword', 'AccountController::changePassword');
//Fitur untuk user
$routes->group('', ['filter' => 'role:user'], function ($routes) {
    //absensi
    $routes->get('/absensi', 'AbsensiController::index');
    $routes->post('/absensi/simpan', 'AbsensiController::simpanAbsensi');
    //panen
    $routes->get('/panen', 'PanenController::index');
    $routes->post('/panen/simpan', 'PanenController::simpanPanen');
    $routes->post('/panen/update/(:num)', 'PanenController::updatePanen/$1');
    $routes->post('/panen/delete/(:num)', 'PanenController::deletePanen/$1');
    $routes->get('panen/getSiklusByKebun', 'PanenController::getSiklusByKebun');
    // Siklus Tanam
    $routes->get('/siklus', 'SiklusController::index');
    $routes->post('/siklus/store', 'SiklusController::store');
    $routes->post('/siklus/update/(:num)', 'SiklusController::update/$1');
    $routes->post('/siklus/delete/(:num)', 'SiklusController::delete/$1');
});
//fitur untuk admin
$routes->group('', ['filter' => 'role:admin'], function ($routes) {
    //account
    $routes->get('/account', 'AccountController::index');
    $routes->post('/account/update/(:num)', 'AccountController::update/$1');
    $routes->post('account/resetPassword/(:num)', 'AccountController::resetPassword/$1');
    $routes->post('account/delete/(:num)', 'AccountController::delete/$1');
    $routes->post('/account/save', 'AccountController::save');
    //aset
    $routes->get('/aset', 'AsetController::index');
    $routes->post('/aset/simpan', 'AsetController::saveAset');
    $routes->post('/aset/update/(:num)', 'AsetController::updateAset/$1');
    $routes->post('/aset/delete/(:num)', 'AsetController::deleteAset/$1');
    //kebun
    $routes->get('/kebun', 'KebunController::index');
    $routes->post('/kebun/simpan', 'KebunController::saveKebun');
    $routes->post('/kebun/update/(:num)', 'KebunController::updateKebun/$1');
    $routes->post('/kebun/delete/(:num)', 'KebunController::deleteKebun/$1');
    $routes->get('/kebun/detailBlok/(:num)', 'KebunController::detailBlok/$1');
    //kebun_komoditas
    $routes->get('blok', 'KebunKomoditasController::index');
    $routes->post('kebun_komoditas/store', 'KebunKomoditasController::store');
    $routes->post('kebun_komoditas/update/(:num)', 'KebunKomoditasController::update/$1');
    $routes->post('kebun_komoditas/delete/(:num)', 'KebunKomoditasController::delete/$1');
    //komoditas
    $routes->get('/komoditas', 'KomoditasController::index');
    $routes->post('/komoditas/store', 'KomoditasController::store');
    $routes->post('/komoditas/update/(:num)', 'KomoditasController::update/$1');
    $routes->post('/komoditas/delete/(:num)', 'KomoditasController::delete/$1');
    $routes->get('/komoditas/panen/(:num)', 'KomoditasController::panen/$1');
    $routes->get('/komoditas/laporan', 'KomoditasController::laporanPanen');
    //kategori
    $routes->get('/kategori', 'KategoriController::index');
    $routes->post('/kategori/simpan', 'KategoriController::saveKategori');
    $routes->post('/kategori/update/(:num)', 'KategoriController::updateKategori/$1');
    $routes->post('/kategori/delete/(:num)', 'KategoriController::deleteKategori/$1');
    $routes->post('/dashboard', 'Dashboard::index');
    //satuan
    $routes->get('/satuan', 'SatuanController::index');
    $routes->post('/satuan/simpan', 'SatuanController::saveSatuan');
    $routes->post('/satuan/update/(:num)', 'SatuanController::updateSatuan/$1');
    $routes->post('/satuan/delete/(:num)', 'SatuanController::deleteSatuan/$1');
    //masuk
    $routes->get('/masuk', 'MasukController::index');
    $routes->get('/masuk/addmasuk', 'MasukController::simpanMasuk');
    $routes->post('/masuk/simpan', 'MasukController::storeMasuk');
    $routes->post('/masuk/delete/(:num)', 'MasukController::deleteMasuk/$1');
    $routes->post('masuk/updateMasuk/(:num)', 'MasukController::updateMasuk/$1');
    $routes->post('masuk/update/(:num)', 'MasukController::updateMasuk/$1');
    //keluar
    $routes->get('/keluar', 'KeluarController::index');
    $routes->get('/keluar/addkeluar', 'KeluarController::simpanKeluar');
    $routes->post('/keluar/simpan', 'KeluarController::storeKeluar');
    $routes->post('/keluar/delete/(:num)', 'KeluarController::deleteKeluar/$1');
    $routes->get('keluar/kembalikan/(:num)', 'KeluarController::kembalikan/$1');
    $routes->post('keluar/kembalikan/(:num)', 'KeluarController::kembalikan/$1');
    $routes->get('keluar/formKembalikan/(:num)', 'KeluarController::formKembalikan/$1');
    $routes->get('keluar/hapus/(:num)', 'KeluarController::hapus/$1');
    //karyawan
    $routes->get('/karyawan', 'KaryawanController::index');
    $routes->get('/karyawan/addkaryawan', 'KaryawanController::addKaryawan');
    $routes->post('/karyawan/simpan', 'KaryawanController::simpanKaryawan');
    $routes->get('/karyawan/editkaryawan/(:num)', 'KaryawanController::editKaryawan/$1');
    $routes->post('/karyawan/edit/(:num)', 'KaryawanController::storeKaryawan/$1');
    $routes->post('/karyawan/delete/(:num)', 'KaryawanController::deleteKaryawan/$1');
    $routes->get('/karyawan/print', 'KaryawanController::printKaryawan');
    $routes->post('/karyawan/exportexcel', 'KaryawanController::exportExcel');
    //pekerja_lepas
    $routes->get('/pekerja-lepas', 'PekerjaLepasController::index');
    $routes->get('/pekerja-lepas/create', 'PekerjaLepasController::create');
    $routes->post('/pekerja-lepas/store', 'PekerjaLepasController::store');
    $routes->get('/pekerja-lepas/edit/(:num)', 'PekerjaLepasController::edit/$1');
    $routes->post('/pekerja-lepas/update/(:num)', 'PekerjaLepasController::update/$1');
    $routes->get('/pekerja-lepas/delete/(:num)', 'PekerjaLepasController::delete/$1');
    $routes->post('/karyawan/addPekerjaLepas', 'KaryawanController::addPekerjaLepas');
    $routes->post('/pekerja/update/(:num)', 'PekerjaLepasController::update/$1');
    $routes->post('/pekerja/delete/(:num)', 'PekerjaLepasController::delete/$1');
    //salary
    $routes->get('/salary', 'SalaryController::index');
    $routes->get('/salary/addsalary', 'SalaryController::addSalary');
    $routes->post('/salary/simpan', 'SalaryController::simpanSalary');
    $routes->get('/salary/editsalary/(:num)', 'SalaryController::editSalary/$1');
    $routes->post('/salary/update/(:num)', 'SalaryController::updateSalary/$1');
    $routes->post('salary/delete/(:num)', 'SalaryController::deleteSalary/$1');
    $routes->get('/salary/print', 'SalaryController::printSalary');
    $routes->get('salary/printPDF', 'SalaryController::printPDF');
    $routes->get('salary/print', 'SalaryController::print');
    $routes->get('salary/exportExcel', 'SalaryController::exportExcel');
    $routes->post('/salary/getPresensi', 'SalaryController::getPresensi');
    $routes->get('salary/testAbsensi/(:num)/(:num)/(:num)', 'SalaryController::testAbsensi/$1/$2/$3');
    $routes->post('salary/getPresensiSummary', 'SalaryController::getPresensiSummary');
    $routes->post('salary/getPresensi', 'Salary::getPresensi');
    //absensi
    $routes->get('dataabsensi', 'AbsensiController::dataAbsensi');
    $routes->get('hris/modalAbsensi/detailAbsensi/(:num)/(:num)/(:num)', 'AbsensiController::dataAbsensiDetail/$1/$2/$3');
    $routes->get('/rekapabsensi/tahun', 'AbsensiController::listTahun');
    $routes->get('/rekapabsensi/tahun/(:num)', 'AbsensiController::listBulan/$1');
    $routes->get('/rekapabsensi/tahun/(:num)/(:num)', 'AbsensiController::rekapUserPerBulan/$1/$2');
    $routes->post('absensi/delete/(:num)', 'AbsensiController::deleteAbsensi/$1');
    $routes->get('hris/editUserPresensi/(:num)/(:num)/(:num)', 'AbsensiController::editAbsensiUser/$1/$2/$3');
    $routes->post('absensi/update-user', 'AbsensiController::updateAbsensiUser');
    $routes->post('rekapabsensi/manual/save', 'AbsensiController::saveManual');
    $routes->post('rekapabsensi/delete/(:num)', 'AbsenController::deleteAbsensi/$1');
    //panen
    $routes->get('/datapanen', 'PanenController::index');
    $routes->post('/datapanen/detail', 'PanenController::dataPanenDetail');
    $routes->post('panen/simpan', 'PanenController::simpanPanen');
    $routes->post('panen/update/(:num)', 'PanenController::updatePanen/$1');
    $routes->post('/datapanen/delete/(:num)', 'PanenController::deletePanen/$1');
    //kebun komoditass
    $routes->get('/kebun-komoditas', 'KebunKomoditasController::index');
    $routes->post('/kebun-komoditas/simpan', 'KebunKomoditasController::simpan');
    //penjualan
    $routes->get('penjualan', 'PenjualanController::index');
    $routes->get('penjualan/getPanenTersedia', 'PenjualanController::getPanenTersedia');
    $routes->post('penjualan/simpan', 'PenjualanController::simpan');
    $routes->get('penjualan/edit/(:num)', 'PenjualanController::edit/$1');
    $routes->post('penjualan/update/(:num)', 'PenjualanController::update/$1');
    $routes->get('penjualan/delete/(:num)', 'PenjualanController::delete/$1');
    //pemasukan
    $routes->get('/pemasukan', 'PemasukanController::index');
    $routes->get('/pemasukan/detail/(:any)', 'PemasukanController::detail/$1');
    $routes->get('/pemasukan/delete/(:num)', 'PemasukanController::delete/$1');
    //pengeluaran
    $routes->get('/pengeluaran', 'PengeluaranController::index');
    //penyesuaian keuangan sistem
    $routes->post('transaksi-keuangan/penyesuaianStore', 'TransaksiKeuanganController::penyesuaianStore');
    $routes->post('/penyesuaian/delete/(:num)', 'PenyesuaianKeuanganController::delete/$1');
    $routes->get('/penyesuaian', 'PenyesuaianKeuanganController::index');
    $routes->post('/penyesuaian/store', 'PenyesuaianKeuanganController::store');
    $routes->post('/transaksi-keuangan/sesuaikan', 'TransaksiKeuanganController::sesuaikan');

    //riwayat transaksi
    $routes->get('/riwayat', 'TransaksiKeuanganController::index');
    $routes->get('/riwayat', 'TransaksiKeuanganController::riwayat');
    $routes->get('riwayat', 'RiwayatController::index');
    //laba
    $routes->get('/laba', 'LabaController::index');
    $routes->get('/laba/print', 'LabaController::printAllLaba');
    $routes->post('/laba/printfilter', 'LabaController::printFilterLaba');
    $routes->post('/laba/exportexcel', 'LabaController::excelLaba');
    $routes->post('/laba/excelfilter', 'LabaController::excelLabaFilter');
    $routes->post('laba/delete/(:num)', 'LabaController::delete/$1');
    //cost
    $routes->get('/cost', 'CostController::index');
    $routes->get('/cost/print', 'CostController::printAllCost');
    $routes->post('/cost/printfilter', 'CostController::printFilterCost');
    $routes->post('/cost/exportexcel', 'CostController::excelCost');
    $routes->post('/cost/excelfilter', 'CostController::excelCostFilter');
    $routes->post('cost/delete/(:num)', 'CostController::delete/$1');
});


/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
