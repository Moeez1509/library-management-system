<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function is_admin(): bool
{
    return isset($_SESSION['admin_id']);
}

function is_student(): bool
{
    return isset($_SESSION['student_id']);
}

function require_admin(): void
{
    if (!is_admin()) {
        redirect('/admin/login.php');
    }
}

function require_student(): void
{
    if (!is_student()) {
        redirect('/student/login.php');
    }
}

function format_date(?string $date): string
{
    return $date ? date('M d, Y', strtotime($date)) : '-';
}

function calculate_fine(?string $dueDate, ?string $returnDate = null): int
{
    if (!$dueDate) {
        return 0;
    }

    $end = new DateTime($returnDate ?: date('Y-m-d'));
    $due = new DateTime($dueDate);
    if ($end <= $due) {
        return 0;
    }

    return ((int) $due->diff($end)->format('%a')) * FINE_PER_DAY;
}

function book_image_url(?string $image): string
{
    if ($image) {
        return BASE_URL . '/' . ltrim($image, '/');
    }

    return BASE_URL . '/assets/img/book-placeholder.svg';
}

function upload_book_image(array $file, ?string $oldImage = null): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $oldImage;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Image upload failed.');
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $mime = mime_content_type($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Only JPG, PNG, or WEBP images are allowed.');
    }

    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        throw new RuntimeException('Book image must be 2MB or smaller.');
    }

    $directory = __DIR__ . '/../uploads/books';
    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    $filename = 'book_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    $target = $directory . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('Could not save uploaded image.');
    }

    return 'uploads/books/' . $filename;
}

function render_flash(): void
{
    foreach (['success' => 'success', 'error' => 'danger', 'info' => 'info'] as $key => $class) {
        $message = flash($key);
        if ($message) {
            echo '<div class="alert alert-' . $class . ' alert-dismissible fade show" role="alert">'
                . e($message)
                . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }
    }
}
