<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');
$routes->get('/tata-tertib', 'Home::tataTertib');
$routes->get('/galeri', 'Home::galeri');
$routes->get('/tim', 'Home::tim');
$routes->get('/jadwal', 'Home::jadwal');
$routes->get('/unduh', 'Home::unduh');
$routes->get('/berita', 'Home::beritaIndex');
$routes->get('/berita/(:segment)', 'Home::beritaDetail/$1');

// Rute untuk API Kalender dan Pengecekan Jadwal (Harus bisa diakses publik)
$routes->get('/api/bookings', 'Api\ApiBookingController::getEvents');
// DIUBAH: Memanggil nama controller yang benar (ApiBookingController)
$routes->post('/api/bookings/check-conflict', 'Api\ApiBookingController::checkConflict');
$routes->post('/api/bookings/check-conflict-batch', 'Api\ApiBookingController::checkConflictBatch');

// Rute Autentikasi User
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::processLogin');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::processRegister');
$routes->get('/logout', 'AuthController::logout');

// Rute Autentikasi Admin (URL Rahasia)
$routes->get('/secure-admin-login', 'Admin\AuthController::login');
$routes->post('/secure-admin-login', 'Admin\AuthController::processLogin');

// Grup Rute untuk User yang sudah login
$routes->group('', ['filter' => ['auth', 'forceChange']], function ($routes) {
    $routes->get('/dashboard', 'DashboardController::index');
    $routes->get('/booking/new', 'DashboardController::createBooking');
    $routes->post('/booking/store', 'DashboardController::storeBooking');

    $routes->get('/profile', 'DashboardController::profile');
    $routes->post('/profile/update', 'DashboardController::updateProfile');
});

// Grup terpisah untuk halaman ganti password agar tidak terkena filter forceChange
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('change-password', 'DashboardController::changePassword');
    $routes->post('change-password', 'DashboardController::processChangePassword');
});


// Grup Rute untuk Admin
$routes->group('admin', ['filter' => 'adminAuth'], function ($routes) {
    $routes->get('/', 'Admin\DashboardController::index');
    $routes->get('dashboard', 'Admin\DashboardController::index');
    // ... (rute admin lainnya tidak berubah) ...
    $routes->get('profile', 'Admin\DashboardController::profile');
    $routes->post('profile/update', 'Admin\DashboardController::updateProfile');
    $routes->get('logout', 'Admin\AuthController::logout');

    // CRUD Labs
    $routes->get('labs', 'Admin\LabController::index');
    $routes->get('labs/create', 'Admin\LabController::create');
    $routes->post('labs/store', 'Admin\LabController::store');
    $routes->get('labs/edit/(:num)', 'Admin\LabController::edit/$1');
    $routes->post('labs/update/(:num)', 'Admin\LabController::update/$1');
    $routes->delete('labs/delete/(:num)', 'Admin\LabController::delete/$1');
    
    // CRUD Assets
    $routes->get('assets', 'Admin\AssetController::index');
    $routes->get('assets/create', 'Admin\AssetController::create');
    $routes->post('assets/store', 'Admin\AssetController::store');
    $routes->get('assets/edit/(:num)', 'Admin\AssetController::edit/$1');
    $routes->post('assets/update/(:num)', 'Admin\AssetController::update/$1');
    $routes->delete('assets/delete/(:num)', 'Admin\AssetController::delete/$1');

    // Rute untuk Data Master
    $routes->get('datamaster/jam-pelajaran', 'Admin\DataMasterController::jamPelajaran');
    $routes->get('datamaster/jam-pelajaran/create', 'Admin\DataMasterController::createJamPelajaran');
    $routes->post('datamaster/jam-pelajaran/store', 'Admin\DataMasterController::storeJamPelajaran');
    $routes->get('datamaster/jam-pelajaran/edit/(:num)', 'Admin\DataMasterController::editJamPelajaran/$1');
    $routes->post('datamaster/jam-pelajaran/update/(:num)', 'Admin\DataMasterController::updateJamPelajaran/$1');
    $routes->delete('datamaster/jam-pelajaran/delete/(:num)', 'Admin\DataMasterController::deleteJamPelajaran/$1');
    
    // Manajemen Pengguna
    $routes->get('users', 'Admin\UserController::index');
    $routes->get('users/create', 'Admin\UserController::create');
    $routes->post('users/store', 'Admin\UserController::store');
    $routes->get('users/edit/(:num)', 'Admin\UserController::edit/$1');
    $routes->post('users/update/(:num)', 'Admin\UserController::update/$1');
    $routes->post('users/reset-password/(:num)', 'Admin\UserController::resetPasswordByAdmin/$1');
    $routes->delete('users/delete/(:num)', 'Admin\UserController::delete/$1');
    
    // Manajemen Peminjaman
    $routes->get('bookings', 'Admin\BookingController::index');
    $routes->get('bookings/create', 'Admin\BookingController::create');
    $routes->post('bookings/store', 'Admin\BookingController::store');
    $routes->get('bookings/edit/(:num)', 'Admin\BookingController::edit/$1');
    $routes->post('bookings/update/(:num)', 'Admin\BookingController::update/$1');
    $routes->post('bookings/approve/(:num)', 'Admin\BookingController::approve/$1');
    $routes->post('bookings/reject/(:num)', 'Admin\BookingController::reject/$1');
    $routes->post('bookings/cancel/(:num)', 'Admin\BookingController::cancel/$1');
    $routes->delete('bookings/delete/(:num)', 'Admin\BookingController::delete/$1');
    $routes->post('bookings/delete-multiple', 'Admin\BookingController::deleteMultiple');
    // Tambahkan rute ini untuk approve group
    $routes->post('bookings/approve-group/(:any)', 'Admin\BookingController::approveGroup/$1');
    $routes->post('bookings/reject-group/(:any)', 'Admin\BookingController::rejectGroup/$1');

    // Laporan
    $routes->get('reports', 'Admin\ReportController::index');
    $routes->get('reports/bookings', 'Admin\ReportController::bookings');
    $routes->get('reports/print-bookings', 'Admin\ReportController::printBookings');
    $routes->get('reports/pdf-bookings', 'Admin\ReportController::exportPdfBookings');
    $routes->get('reports/excel-bookings', 'Admin\ReportController::exportExcelBookings');
    $routes->get('reports/labs', 'Admin\ReportController::labs');
    $routes->get('reports/print-labs', 'Admin\ReportController::printLabs');
    $routes->get('reports/pdf-labs', 'Admin\ReportController::exportPdfLabs');
    $routes->get('reports/excel-labs', 'Admin\ReportController::exportExcelLabs');
    $routes->get('reports/assets', 'Admin\ReportController::assets');
    $routes->get('reports/print-assets', 'Admin\ReportController::printAssets');
    $routes->get('reports/pdf-assets', 'Admin\ReportController::exportPdfAssets');
    $routes->get('reports/excel-assets', 'Admin\ReportController::exportExcelAssets');
    $routes->get('reports/users', 'Admin\ReportController::users');
    $routes->get('reports/print-users', 'Admin\ReportController::printUsers');
    $routes->get('reports/pdf-users', 'Admin\ReportController::exportPdfUsers');
    $routes->get('reports/excel-users', 'Admin\ReportController::exportExcelUsers');

    // Manajemen Frontend
    $routes->get('frontend/sliders', 'Admin\FrontendController::sliders');
    $routes->get('frontend/sliders/create', 'Admin\FrontendController::createSlider');
    $routes->post('frontend/sliders/store', 'Admin\FrontendController::storeSlider');
    $routes->get('frontend/sliders/edit/(:num)', 'Admin\FrontendController::editSlider/$1');
    $routes->post('frontend/sliders/update/(:num)', 'Admin\FrontendController::updateSlider/$1');
    $routes->delete('frontend/sliders/delete/(:num)', 'Admin\FrontendController::deleteSlider/$1');
    $routes->get('frontend/settings', 'Admin\FrontendController::settings');
    $routes->post('frontend/settings/update', 'Admin\FrontendController::updateSettings');
    $routes->get('frontend/galleries', 'Admin\FrontendController::galleries');
    $routes->get('frontend/galleries/create', 'Admin\FrontendController::createGallery');
    $routes->post('frontend/galleries/store', 'Admin\FrontendController::storeGallery');
    $routes->delete('frontend/galleries/delete/(:num)', 'Admin\FrontendController::deleteGallery/$1');
    $routes->get('frontend/teams', 'Admin\FrontendController::teams');
    $routes->get('frontend/teams/create', 'Admin\FrontendController::createTeam');
    $routes->post('frontend/teams/store', 'Admin\FrontendController::storeTeam');
    $routes->get('frontend/teams/edit/(:num)', 'Admin\FrontendController::editTeam/$1');
    $routes->post('frontend/teams/update/(:num)', 'Admin\FrontendController::updateTeam/$1');
    $routes->delete('frontend/teams/delete/(:num)', 'Admin\FrontendController::deleteTeam/$1');
    
    // CRUD Services (Manual Routes)
    $routes->get('services', 'Admin\ServiceController::index');
    $routes->get('services/create', 'Admin\ServiceController::create');
    $routes->post('services/store', 'Admin\ServiceController::store');
    $routes->get('services/edit/(:num)', 'Admin\ServiceController::edit/$1');
    $routes->put('services/update/(:num)', 'Admin\ServiceController::update/$1');
    $routes->delete('services/delete/(:num)', 'Admin\ServiceController::delete/$1');

    // CRUD Articles (Manual Routes)
    $routes->get('articles', 'Admin\ArticleController::index');
    $routes->get('articles/create', 'Admin\ArticleController::create');
    $routes->post('articles/store', 'Admin\ArticleController::store');
    $routes->get('articles/edit/(:num)', 'Admin\ArticleController::edit/$1');
    $routes->put('articles/update/(:num)', 'Admin\ArticleController::update/$1');
    $routes->delete('articles/delete/(:num)', 'Admin\ArticleController::delete/$1');
    $routes->post('articles/upload-image', 'Admin\ArticleController::uploadImage');
    
    // Rute untuk Manajemen Unduhan
    $routes->get('documents', 'Admin\DocumentController::index');
    $routes->get('documents/create', 'Admin\DocumentController::create');
    $routes->post('documents/store', 'Admin\DocumentController::store');
    $routes->delete('documents/delete/(:num)', 'Admin\DocumentController::delete/$1');
});