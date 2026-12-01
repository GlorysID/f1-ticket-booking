<?php
declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'f1_ticket_booking';

mysqli_report(MYSQLI_REPORT_OFF);

function db(): ?mysqli
{
    static $connection = null;
    static $failed = false;

    if ($connection instanceof mysqli) {
        return $connection;
    }

    if ($failed) {
        return null;
    }

    $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($connection->connect_errno) {
        $failed = true;
        $GLOBALS['db_error'] = $connection->connect_error;
        $connection = null;
        return null;
    }

    $connection->set_charset('utf8mb4');
    return $connection;
}
