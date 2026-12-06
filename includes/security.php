<?php
// Shared security helpers, loaded by init.php for every request.

/** Stop unless a user is signed in. */
function hrms_require_login(): void
{
    if (empty($_SESSION['user_logged_in'])) {
        http_response_code(403);
        exit('Please sign in.');
    }
}

/**
 * Stop unless the signed-in user's department is one of $departments.
 * The app uses the department as the role (Admin, HR, Sales).
 */
function hrms_require_department(array $departments): void
{
    hrms_require_login();
    if (!in_array($_SESSION['department'] ?? '', $departments, true)) {
        http_response_code(403);
        exit('You do not have access to this action.');
    }
}

/** True when the signed-in user's department is one of $departments. */
function hrms_has_department(array $departments): bool
{
    return !empty($_SESSION['user_logged_in'])
        && in_array($_SESSION['department'] ?? '', $departments, true);
}

/**
 * Cross-site request check (CSRF): the browser's Origin, or failing that its Referer,
 * must be this site. Browsers always send Origin on cross-site POSTs, so a form on
 * another website that targets this app is refused.
 * $requireHeader: also refuse when neither header is present (used for GET deletes).
 */
function hrms_require_same_origin(bool $requireHeader = false): void
{
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $origin = $_SERVER['HTTP_ORIGIN'] ?? null;
    $referer = $_SERVER['HTTP_REFERER'] ?? null;
    $source = $origin ?? $referer;
    if ($source === null) {
        if ($requireHeader) {
            http_response_code(403);
            exit('Request refused: open this page from the app.');
        }
        return;
    }
    $sourceHost = strtolower((string) parse_url($source, PHP_URL_HOST));
    $sourcePort = parse_url($source, PHP_URL_PORT);
    if ($sourcePort) {
        $sourceHost .= ':' . $sourcePort;
    }
    if ($sourceHost === '' || $sourceHost !== $host) {
        http_response_code(403);
        exit('Request refused: it did not come from this site.');
    }
}

/**
 * Sign-in throttle: at most $max failed attempts per IP in $window seconds.
 * Stored in small files in the system temp folder (no table needed).
 */
function hrms_login_throttle(string $event, int $max = 10, int $window = 900): bool
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'cli';
    $file = sys_get_temp_dir() . '/hrms_login_' . hash('sha256', $ip) . '.json';
    $now = time();
    $fails = is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
    $fails = array_values(array_filter($fails, fn($t) => $t > $now - $window));
    if ($event === 'check') {
        return count($fails) < $max;
    }
    if ($event === 'fail') {
        $fails[] = $now;
    } elseif ($event === 'success') {
        $fails = [];
    }
    file_put_contents($file, json_encode($fails), LOCK_EX);
    return true;
}

/** A random temporary password, shown once to the admin who created the account. */
function hrms_random_password(int $length = 12): string
{
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
    $out = '';
    for ($i = 0; $i < $length; $i++) {
        $out .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    }
    return $out;
}

/** Files that were refused by hrms_save_upload() in this request. */
function hrms_upload_errors(?string $add = null): array
{
    static $errors = [];
    if ($add !== null) {
        $errors[] = $add;
    }
    return $errors;
}

/**
 * Save one uploaded file safely and return its path ($destDir . name),
 * or '' when there was no file or it was refused.
 *
 * Only PDF, JPG, PNG, DOC and DOCX up to 5 MB are kept. The stored name is
 * the original name cleaned to letters, digits, - and _, plus a random
 * suffix, so an upload can never be saved as .php or overwrite another file.
 */
function hrms_save_upload(?array $file, string $destDir): string
{
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE || empty($file['name'])) {
        return '';
    }
    $original = basename((string) $file['name']);
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        hrms_upload_errors("$original could not be uploaded.");
        return '';
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        hrms_upload_errors("$original is larger than 5 MB.");
        return '';
    }

    $allowed = [
        'pdf'  => ['application/pdf'],
        'jpg'  => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png'  => ['image/png'],
        'doc'  => ['application/msword', 'application/vnd.ms-office', 'application/octet-stream'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
    ];
    $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    if (!isset($allowed[$ext])) {
        hrms_upload_errors("$original is not allowed. Use PDF, JPG, PNG, DOC or DOCX.");
        return '';
    }
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, $allowed[$ext], true)) {
            hrms_upload_errors("$original does not look like a real .$ext file.");
            return '';
        }
    }

    $destDir = rtrim($destDir, '/') . '/';
    if (!is_dir($destDir) && !mkdir($destDir, 0755, true) && !is_dir($destDir)) {
        hrms_upload_errors("$original could not be saved.");
        return '';
    }
    $stem = preg_replace('/[^A-Za-z0-9_-]+/', '_', pathinfo($original, PATHINFO_FILENAME));
    $stem = substr(trim($stem, '_'), 0, 40) ?: 'file';
    $target = $destDir . $stem . '_' . bin2hex(random_bytes(4)) . '.' . $ext;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        hrms_upload_errors("$original could not be saved.");
        return '';
    }
    return $target;
}

/** Make a folder-name part safe: letters, digits, - and _ only. */
function hrms_safe_segment(string $value): string
{
    return substr(trim(preg_replace('/[^A-Za-z0-9_-]+/', '_', $value), '_'), 0, 60) ?: 'x';
}

/**
 * Turn a saved embed value (a URL, or a pasted <iframe ...> snippet) into a safe iframe.
 * Only the src URL is kept, and only https:// is allowed; everything else in the
 * snippet (scripts, event handlers) is dropped. Returns '' when no usable URL is found.
 */
function hrms_embed_iframe(string $value): string
{
    $value = trim($value);
    if (preg_match('/\bsrc\s*=\s*["\']([^"\']+)["\']/i', $value, $m)) {
        $value = html_entity_decode($m[1], ENT_QUOTES);
    }
    if (!filter_var($value, FILTER_VALIDATE_URL) || stripos($value, 'https://') !== 0) {
        return '';
    }
    return '<iframe src="' . htmlspecialchars($value) . '" style="border:0;width:100%;height:100%"'
        . ' loading="lazy" referrerpolicy="no-referrer"'
        . ' sandbox="allow-forms allow-scripts allow-same-origin allow-popups"></iframe>';
}

/** Link to a stored upload through the signed-in viewer (uploads/ is not public). */
function hrms_upload_url(string $storedPath, string $prefix = '../includes/'): string
{
    return $prefix . 'view_upload.php?path=' . rawurlencode($storedPath);
}
