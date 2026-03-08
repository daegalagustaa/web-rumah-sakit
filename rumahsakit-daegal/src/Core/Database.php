<?php

namespace App\Core;

use PDO;
use PDOException;

/**
 * Class Database
 * Singleton PDO connection wrapper.
 * 
 * @package App\Core
 */
class Database
{
    private static ?PDO $instance = null;

    /**
     * Tidak boleh diinstansiasi langsung (singleton).
     */
    private function __construct() {}

    /**
     * Kembalikan koneksi PDO (singleton).
     *
     * @return PDO
     * @throws PDOException
     */
    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $cfg = require __DIR__ . '/../../config/database.php';

            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $cfg['host'],
                $cfg['port'],
                $cfg['database'],
                $cfg['charset']
            );

            self::$instance = new PDO($dsn, $cfg['username'], $cfg['password'], $cfg['options']);
        }

        return self::$instance;
    }
}
