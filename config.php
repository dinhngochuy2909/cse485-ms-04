<?php
// config.php — Ket noi PDO dung chung cho toan bo Phieu 04

declare(strict_types=1);

/**
 * Tra ve 1 PDO instance duy nhat (khong mo ket noi moi moi lan goi).
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $host = '127.0.0.1';
        $dbName = 'minishop_cse485';
        $user = 'root';
        $pass = ''; // XAMPP mac dinh: rong. Doi lai neu MySQL cua ban co pass.

        $dsn = "mysql:host={$host};dbname={$dbName};charset=utf8mb4";

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        $pdo = new PDO($dsn, $user, $pass, $options);
    }

    return $pdo;
}