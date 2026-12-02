<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 *
 * Auto-routing DIMATIKAN (Config/Routing.php, default CI 4.7) -> hanya route di
 * file ini yang bisa diakses. Ini mencegah method controller "nyasar" terbuka publik.
 */

// ---------- Public ----------
$routes->get('/', 'HomeController::index');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');

// ---------- Authentication ----------
$routes->get('login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('auth/register', 'AuthController::processRegister');
$routes->post('logout', 'AuthController::logout'); // POST (+CSRF), bukan GET -> cegah logout CSRF lewat <img src>
$routes->get('dashboard', 'AuthController::home', ['filter' => 'auth']);
$routes->get('forgot-password', 'AuthController::forgotPassword');
$routes->post('forgot-password', 'AuthController::sendResetLink');
$routes->get('reset-password/(:segment)', 'AuthController::resetPassword/$1');
$routes->post('reset-password', 'AuthController::processReset');

// ---------- Profile (semua role yang login) ----------
$routes->group('profile', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'ProfileController::index');
    $routes->post('/', 'ProfileController::update');
    $routes->post('password', 'ProfileController::password');
});

// ---------- Customer ----------
$routes->group('customer', ['filter' => 'role:customer'], static function ($routes) {
    $routes->get('dashboard', 'CustomerController::index');
    $routes->get('bookings', 'BookingController::index');
    $routes->post('bookings', 'BookingController::store');
    $routes->get('bookings/(:segment)', 'BookingController::show/$1');
    $routes->post('bookings/(:segment)/cancel', 'BookingController::cancel/$1');
    $routes->get('bookings/(:segment)/receipt', 'BookingController::receipt/$1');
    $routes->post('bookings/(:segment)/resend', 'BookingController::resend/$1');
    $routes->post('payments', 'PaymentController::store');
    $routes->get('tickets', 'ETicketController::index');
    $routes->get('tickets/(:segment)', 'ETicketController::show/$1');
    $routes->get('tickets/(:segment)/pdf', 'ETicketController::pdf/$1');
});

// ---------- Simulasi payment gateway (development only) ----------
$routes->get('payment-sim/(:segment)', 'PaymentController::simulator/$1', ['filter' => 'role:customer']);
$routes->post('payment-sim/(:segment)', 'PaymentController::simulate/$1', ['filter' => 'role:customer']);

// ---------- Webhook: tanpa sesi & tanpa CSRF, WAJIB verifikasi signature ----------
$routes->post('webhooks/payment', 'PaymentController::webhook');

// ---------- Management portal: Admin + Organizer ----------
$routes->group('admin', ['filter' => 'role:admin,organizer', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');

    $routes->get('events', 'EventController::index');
    $routes->get('events/new', 'EventController::new');
    $routes->post('events', 'EventController::create');
    $routes->get('events/(:num)/edit', 'EventController::edit/$1');
    $routes->put('events/(:num)', 'EventController::update/$1');
    $routes->delete('events/(:num)', 'EventController::delete/$1');
    $routes->get('events/(:num)/manage', 'EventController::manage/$1');
    $routes->post('events/(:num)/officers', 'EventController::assignOfficers/$1');

    $routes->post('events/(:num)/tickets', 'TicketController::create/$1');
    $routes->put('tickets/(:num)', 'TicketController::update/$1');

    $routes->get('bookings', 'BookingController::index');
    $routes->post('bookings/(:num)/refund', 'BookingController::refund/$1');
    $routes->get('payments', 'BookingController::payments');
    $routes->post('payments/(:num)/verify', 'BookingController::verifyPayment/$1');
    $routes->get('etickets', 'ETicketController::index');

    $routes->get('reports', 'ReportController::index');
    $routes->get('reports/(:segment)/(:segment)', 'ReportController::export/$1/$2');
});

// ---------- Master data & pengaturan: Admin only ----------
$routes->group('admin', ['filter' => 'role:admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('categories', 'CategoryController::index');
    $routes->post('categories', 'CategoryController::create');
    $routes->put('categories/(:num)', 'CategoryController::update/$1');
    $routes->delete('categories/(:num)', 'CategoryController::delete/$1');
    $routes->get('settings', 'SettingController::index');
    $routes->post('settings', 'SettingController::update');
});

// ---------- User management: Admin only ----------
$routes->group('admin/users', ['filter' => 'role:admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'UserController::index');
    $routes->get('new', 'UserController::new');
    $routes->post('/', 'UserController::create');
    $routes->get('(:num)/edit', 'UserController::edit/$1');
    $routes->put('(:num)', 'UserController::update/$1');
    $routes->post('(:num)/toggle', 'UserController::toggle/$1');
});

// ---------- Ticket Officer: check-in ----------
$routes->group('officer', ['filter' => 'role:admin,organizer,officer'], static function ($routes) {
    $routes->get('checkin', 'ValidationController::index');
    $routes->post('checkin', 'ValidationController::scan');
});
