<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const SESSION_LIFETIME = 3600;

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header("Location: {$path}");
    exit;
}

function set_flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function statuses(): array
{
    return ['New', 'Contacted', 'Qualified', 'Proposal', 'Converted', 'Lost'];
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id']) || empty($_SESSION['expires_at'])) {
        return null;
    }

    if (time() > (int) $_SESSION['expires_at']) {
        session_unset();
        session_destroy();
        return null;
    }

    $stmt = db()->prepare('SELECT id, name, email, role FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function require_auth(): array
{
    $user = current_user();

    if (!$user) {
        redirect('login.php');
    }

    return $user;
}

function count_leads_by_status(): array
{
    $counts = array_fill_keys(statuses(), 0);
    $rows = db()->query('SELECT status, COUNT(*) AS total FROM leads GROUP BY status')->fetchAll();

    foreach ($rows as $row) {
        if (array_key_exists($row['status'], $counts)) {
            $counts[$row['status']] = (int) $row['total'];
        }
    }

    return $counts;
}

function active_class(string $current, string $page): string
{
    return $current === $page ? ' active' : '';
}

// CREATE NOTIFICATION FUNCTION
function create_notification(
    $user_id,
    $title,
    $message,
    $type = 'info'
) {

    $stmt = db()->prepare(
        "INSERT INTO notifications
        (user_id, title, message, type)
        VALUES (?, ?, ?, ?)"
    );

    $stmt->execute([
        $user_id,
        $title,
        $message,
        $type
    ]);
}
