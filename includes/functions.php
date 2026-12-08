<?php
/**
 * includes/functions.php
 * Shared helper functions: escaping, data fetching, CSRF, validation,
 * file uploads, and contact-form submission.
 *
 * All database access uses PDO prepared statements.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

// ---- Output escaping -----------------------------------------------------
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// ---- CSRF ----------------------------------------------------------------
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function csrf_verify(): bool {
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token) && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

// ---- Validation & sanitisation ------------------------------------------
function clean(string $value): string {
    return trim(strip_tags($value));
}

function is_valid_email(string $email): bool {
    return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

// ---- Data fetchers (all prepared statements) -----------------------------
function get_profile(): array {
    $stmt = db()->query('SELECT * FROM profile WHERE id = 1 LIMIT 1');
    $row = $stmt->fetch();
    return $row ?: [];
}

function get_projects(): array {
    $stmt = db()->query('SELECT * FROM projects ORDER BY sort_order ASC, id ASC');
    return $stmt->fetchAll();
}

function get_skills_grouped(): array {
    $stmt = db()->query('SELECT * FROM skills ORDER BY category ASC, sort_order ASC, id ASC');
    $groups = [];
    foreach ($stmt->fetchAll() as $row) {
        $groups[$row['category']][] = $row;
    }
    return $groups;
}

function get_education(): array {
    $stmt = db()->query('SELECT * FROM education ORDER BY sort_order ASC, id ASC');
    return $stmt->fetchAll();
}

function get_experience(): array {
    $stmt = db()->query('SELECT * FROM experience ORDER BY sort_order ASC, id ASC');
    return $stmt->fetchAll();
}

function get_social_links(): array {
    $stmt = db()->query('SELECT * FROM social_links ORDER BY sort_order ASC, id ASC');
    return $stmt->fetchAll();
}

function get_services(): array {
    // Static list per spec (services are fixed offerings).
    return [
        ['title' => 'Web Development',            'icon' => 'fas fa-globe',             'desc' => 'Complete, end-to-end websites built with HTML5, CSS3, JavaScript, and PHP, optimised for speed and SEO.'],
        ['title' => 'Frontend Development',       'icon' => 'fas fa-laptop-code',       'desc' => 'Modern, responsive, animated user interfaces using semantic HTML, CSS Grid/Flexbox, and JavaScript.'],
        ['title' => 'Backend Development',        'icon' => 'fas fa-server',            'desc' => 'Secure server-side logic with PHP, session handling, RESTful endpoints, and clean application architecture.'],
        ['title' => 'PHP Development',            'icon' => 'fab fa-php',               'desc' => 'Native PHP development with PDO prepared statements, modular structure, and safe error handling.'],
        ['title' => 'Database Management',        'icon' => 'fas fa-database',          'desc' => 'Design and management of MySQL and SQL Server databases, including schema design and optimised queries.'],
        ['title' => 'Responsive Website Design',  'icon' => 'fas fa-mobile-alt',        'desc' => 'Pixel-perfect layouts that adapt flawlessly across desktops, tablets, and mobile devices.'],
        ['title' => 'Mobile Application Development','icon' => 'fas fa-mobile',          'desc' => 'Cross-platform mobile apps using Flutter and Dart, delivering native-like performance and UI.'],
    ];
}

// ---- Contact form submission --------------------------------------------
/**
 * Handles a POSTed contact form. Validates, stores the message in MySQL,
 * and (optionally) sends an email notification.
 *
 * @return array {success: bool, message: string, errors: array}
 */
function handle_contact_submission(): array {
    $result = ['success' => false, 'message' => '', 'errors' => []];

    if (!csrf_verify()) {
        $result['message'] = 'Security token expired. Please refresh and try again.';
        return $result;
    }

    $name    = clean($_POST['name'] ?? '');
    $email   = clean($_POST['email'] ?? '');
    $subject = clean($_POST['subject'] ?? '');
    $message = clean($_POST['message'] ?? '');

    if ($name === '')                         { $result['errors'][] = 'Please enter your name.'; }
    if (!is_valid_email($email))              { $result['errors'][] = 'Please enter a valid email address.'; }
    if (mb_strlen($subject) < 3)              { $result['errors'][] = 'Subject must be at least 3 characters.'; }
    if (mb_strlen($message) < 10)             { $result['errors'][] = 'Message must be at least 10 characters.'; }

    if ($result['errors']) {
        $result['message'] = 'Please fix the errors below.';
        return $result;
    }

    try {
        $stmt = db()->prepare(
            'INSERT INTO contact_messages (name, email, subject, message)
             VALUES (:name, :email, :subject, :message)'
        );
        $stmt->execute([
            ':name'    => mb_substr($name, 0, 100),
            ':email'   => mb_substr($email, 0, 100),
            ':subject' => mb_substr($subject, 0, 200),
            ':message' => $message,
        ]);

        // ---- Email notification (best-effort) ----------------------------
        $to      = defined('CONTACT_EMAIL') ? CONTACT_EMAIL : 'owais.khan@example.com';
        $headers = 'From: Portfolio <no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ">\r\n";
        $headers .= 'Reply-To: ' . $email . "\r\n";
        $headers .= "MIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\n";
        $body = "New message from your portfolio contact form.\n\n"
              . "Name:    {$name}\n"
              . "Email:   {$email}\n"
              . "Subject: {$subject}\n\n"
              . "Message:\n{$message}\n";
        // mail() may be disabled on XAMPP by default — wrapped in @ and ignored on failure.
        @mail($to, '[Portfolio] ' . $subject, $body, $headers);

        $result['success'] = true;
        $result['message'] = 'Thank you! Your message has been received. I will get back to you soon.';
    } catch (Throwable $ex) {
        $result['message'] = 'Something went wrong while sending your message. Please try again later.';
    }
    return $result;
}

// ---- Secure file upload helper ------------------------------------------
function handle_upload(string $field, string $target_dir, array $allowed_exts): ?string {
    if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $original = $_FILES[$field]['name'];
    $tmp      = $_FILES[$field]['tmp_name'];
    $size     = $_FILES[$field]['size'];

    $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_exts, true)) {
        return null; // invalid type
    }
    // 5 MB limit
    if ($size > 5 * 1024 * 1024) {
        return null;
    }

    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0775, true);
    }

    $safe = uniqid('file_', true) . '.' . $ext;
    $dest = rtrim($target_dir, '/') . '/' . $safe;

    if (!move_uploaded_file($tmp, $dest)) {
        return null;
    }
    return $safe; // filename only — caller stores the relative path
}

// ---- Flash message helper (admin) ---------------------------------------
function flash(string $key, ?string $value = null): ?string {
    if ($value !== null) {
        $_SESSION['flash_' . $key] = $value;
        return null;
    }
    $val = $_SESSION['flash_' . $key] ?? '';
    unset($_SESSION['flash_' . $key]);
    return $val;
}

// ---- Session bootstrap ---------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
