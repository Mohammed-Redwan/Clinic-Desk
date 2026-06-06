<?php
require_once __DIR__ . '/config/config.php';

$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

$routes = [
    'auth' => AuthController::class,
    'dashboard' => DashboardController::class,
    'users' => UserController::class,
    'doctors' => DoctorController::class,
    'appointments' => AppointmentController::class,
    'prescriptions' => PrescriptionController::class,
    'reports' => ReportController::class,
    'specializations' => SpecializationController::class,
    'profile' => ProfileController::class,
];

if (!isset($routes[$page])) {
    http_response_code(404);
    require APP_ROOT . '/views/errors/404.php';
    exit;
}

$controller = new $routes[$page]();
if (!method_exists($controller, $action)) {
    http_response_code(404);
    require APP_ROOT . '/views/errors/404.php';
    exit;
}

$controller->$action();
