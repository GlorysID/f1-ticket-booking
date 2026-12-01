<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money_idr(float|int|null $value): string
{
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
}

function number_id(float|int|null $value): string
{
    return number_format((float) $value, 0, ',', '.');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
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

function db_ready(): bool
{
    return db() instanceof mysqli;
}

function fetch_all(string $sql, string $types = '', array $params = []): array
{
    $connection = db();
    if (!$connection) {
        return [];
    }

    if ($types === '') {
        $result = $connection->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    $statement = $connection->prepare($sql);
    if (!$statement) {
        return [];
    }

    $statement->bind_param($types, ...$params);
    $statement->execute();
    $result = $statement->get_result();
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function fetch_one(string $sql, string $types = '', array $params = []): array
{
    $rows = fetch_all($sql, $types, $params);
    return $rows[0] ?? [];
}

function execute_query(string $sql, string $types = '', array $params = []): bool
{
    $connection = db();
    if (!$connection) {
        return false;
    }

    $statement = $connection->prepare($sql);
    if (!$statement) {
        return false;
    }

    if ($types !== '') {
        $statement->bind_param($types, ...$params);
    }

    return $statement->execute();
}

function active_class(string $page, string $currentPage): string
{
    return $page === $currentPage
        ? 'bg-red-600 text-white hover:bg-red-700'
        : 'text-gray-300 hover:bg-gray-700';
}

function selected(string $actual, string $expected): string
{
    return $actual === $expected ? 'selected' : '';
}
