<?php

function redirect($page, array $params = [])
{
    header('Location: ' . route_url($page, $params));
    exit;
}

function sanitize($value)
{
    return trim((string) $value);
}

function formatDate($date)
{
    return date('Y-m-d', strtotime($date));
}

function formatTime($time)
{
    return date('H:i', strtotime($time));
}

function render($view, array $data = [])
{
    extract($data);
    $viewFile = APP_ROOT . '/views/' . $view . '.php';
    if (!is_file($viewFile)) {
        http_response_code(404);
        require APP_ROOT . '/views/errors/404.php';
        return;
    }

    require $viewFile;
}

function flash_success($message)
{
    $_SESSION['flash_success'] = $message;
}

function flash_error($message)
{
    $_SESSION['flash_error'] = $message;
}

function flash_get($key)
{
    $value = $_SESSION[$key] ?? null;
    unset($_SESSION[$key]);
    return $value;
}

function appointment_time_slots(): array
{
    $slots = [];
    $start = strtotime('09:00');
    $end = strtotime('16:00');

    for ($time = $start; $time <= $end; $time += 30 * 60) {
        $slots[] = date('H:i', $time);
    }

    return $slots;
}

function normalize_days($days): string
{
    if (is_array($days)) {
        return implode(',', array_values(array_filter($days)));
    }

    return trim((string) $days);
}

function is_doctor_available_on(array $doctor, string $date): bool
{
    $available = array_map('trim', explode(',', $doctor['available_days'] ?? ''));
    $day = date('D', strtotime($date));
    return in_array($day, $available, true);
}

function current_page(): int
{
    return max(1, (int) ($_GET['p'] ?? 1));
}

function pagination_url(int $page): string
{
    $query = $_GET;
    $query['p'] = $page;
    return url('index.php?' . http_build_query($query));
}

function render_pagination(Paginator $paginator): void
{
    if ($paginator->totalPages() <= 1) {
        return;
    }

    echo '<nav class="pagination">';
    if ($paginator->hasPrev()) {
        echo '<a class="btn secondary" href="' . e(pagination_url($paginator->currentPage() - 1)) . '">Previous</a>';
    }

    echo '<span>Page ' . e($paginator->currentPage()) . ' of ' . e($paginator->totalPages()) . '</span>';

    if ($paginator->hasNext()) {
        echo '<a class="btn secondary" href="' . e(pagination_url($paginator->currentPage() + 1)) . '">Next</a>';
    }
    echo '</nav>';
}

function delete_upload($folder, $fileName): void
{
    if (!$fileName) {
        return;
    }

    $path = APP_ROOT . '/public/uploads/' . $folder . '/' . basename($fileName);
    if (is_file($path)) {
        unlink($path);
    }
}

function store_image($field, $folder, $maxSize = MAX_IMAGE_SIZE)
{
    if (empty($_FILES[$field]['name'])) {
        return null;
    }

    if (!getimagesize($_FILES[$field]['tmp_name'])) {
        throw new RuntimeException('Only valid image files are allowed.');
    }

    return store_upload($field, $folder, ['image/jpeg', 'image/png'], $maxSize);
}

function store_prescription($field, $appointmentId = null)
{
    if (empty($_FILES[$field]['name'])) {
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES[$field]['tmp_name']);

    if ($mime !== 'application/pdf') {
        throw new RuntimeException('Only PDF prescription files are allowed.');
    }

    $prefix = $appointmentId ? 'prescription_' . (int) $appointmentId . '_' : 'prescription_';
    return store_upload($field, 'prescriptions', ['application/pdf'], MAX_PRESCRIPTION_SIZE, $prefix . time() . '.pdf');
}

function store_upload($field, $folder, array $allowedTypes, $maxSize, $fileName = null)
{
    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed.');
    }
    if ($file['size'] > $maxSize) {
        throw new RuntimeException('Uploaded file is too large.');
    }

    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime, $allowedTypes, true)) {
        throw new RuntimeException('File type is not allowed.');
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $safeName = $fileName ?: bin2hex(random_bytes(16)) . '.' . $extension;
    $directory = APP_ROOT . '/public/uploads/' . $folder;

    if (!is_dir($directory)) {
        mkdir($directory, 0775, true);
    }

    move_uploaded_file($file['tmp_name'], $directory . '/' . $safeName);
    return $safeName;
}
