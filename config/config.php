<?php

define('APP_NAME', 'ClinicDesk');
define('APP_ROOT', dirname(__DIR__));
define('BASE_URL', '/ClinicDesk');
define('APP_URL', BASE_URL);
define('ITEMS_PER_PAGE', 10);
define('DEFAULT_PAGE_SIZE', ITEMS_PER_PAGE);
define('MAX_IMAGE_SIZE', 2 * 1024 * 1024);
define('MAX_DOCTOR_PHOTO_SIZE', 1024 * 1024);
define('MAX_PRESCRIPTION_SIZE', 3 * 1024 * 1024);

date_default_timezone_set('Asia/Gaza');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

spl_autoload_register(function ($class) {
    foreach (['core', 'models', 'controllers'] as $dir) {
        $file = APP_ROOT . '/' . $dir . '/' . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

require_once APP_ROOT . '/core/helpers.php';

function url($path = '')
{
    return rtrim(APP_URL, '/') . '/' . ltrim($path, '/');
}

function route_url($page, array $params = [])
{
    $aliases = [
        'auth/login' => ['auth', 'login'],
        'auth/logout' => ['auth', 'logout'],
        'admin/dashboard' => ['dashboard', 'admin'],
        'doctor/dashboard' => ['dashboard', 'doctor'],
        'patient/dashboard' => ['dashboard', 'patient'],
        'admin/users' => ['users', 'index'],
        'admin/users/create' => ['users', 'create'],
        'admin/users/edit' => ['users', 'edit'],
        'admin/users/toggle' => ['users', 'toggle'],
        'admin/doctors' => ['doctors', 'index'],
        'admin/doctors/create' => ['doctors', 'create'],
        'admin/doctors/edit' => ['doctors', 'edit'],
        'admin/specializations' => ['specializations', 'index'],
        'admin/specializations/save' => ['specializations', 'save'],
        'admin/specializations/delete' => ['specializations', 'delete'],
        'admin/appointments' => ['appointments', 'adminIndex'],
        'admin/appointment-status' => ['appointments', 'adminStatus'],
        'doctor/schedule' => ['appointments', 'doctorSchedule'],
        'doctor/appointment-status' => ['appointments', 'doctorStatus'],
        'patient/book' => ['appointments', 'bookForm'],
        'patient/history' => ['appointments', 'patientHistory'],
        'patient/appointment-cancel' => ['appointments', 'patientCancel'],
        'admin/prescriptions' => ['prescriptions', 'adminIndex'],
        'doctor/prescriptions' => ['prescriptions', 'doctorIndex'],
        'doctor/prescriptions/create' => ['prescriptions', 'create'],
        'patient/prescriptions' => ['prescriptions', 'patientIndex'],
        'prescriptions/download' => ['prescriptions', 'download'],
        'admin/reports' => ['reports', 'appointments'],
    ];

    if (isset($aliases[$page])) {
        [$page, $action] = $aliases[$page];
        $params = array_merge(['action' => $action], $params);
    }

    $query = array_merge(['page' => $page], $params);
    return url('index.php?' . http_build_query($query));
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
