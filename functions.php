<?php
function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function courseTextLength(string $value): int {
    if (function_exists('mb_strlen')) return mb_strlen($value, 'UTF-8');
    $length = preg_match_all('/./us', $value, $matches);
    return $length === false ? strlen($value) : $length;
}

function uploadCourseImage(array $file, array &$errors): ?string {
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $errors[] = 'Image upload failed. Check the server upload size limit and try again.';
        return null;
    }
    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        $errors[] = 'Image must be 2 MB or smaller.';
        return null;
    }
    if (!class_exists('finfo')) {
        $errors[] = 'Server image validation is unavailable. Enable PHP fileinfo.';
        return null;
    }
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        return null;
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $directory = __DIR__ . '/uploads';
    if (!is_dir($directory) && !mkdir($directory, 0755, true)) {
        $errors[] = 'The server cannot write to the uploads folder.';
        return null;
    }
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
        $errors[] = 'Could not save the uploaded image.';
        return null;
    }
    return $filename;
}

function removeCourseImage(?string $filename): void {
    if (!$filename || basename($filename) !== $filename || !preg_match('/^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i', $filename)) return;
    $path = __DIR__ . '/uploads/' . $filename;
    if (is_file($path)) unlink($path);
}

function courseImageSrc(string $image): string {
    if (preg_match('~^https?://~i', $image)) return $image;
    $filename = basename(str_replace('\\', '/', $image));
    return 'uploads/' . rawurlencode($filename);
}