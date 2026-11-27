
<?php

class Database
{
    private static $connection = null;

    public static function connect()
    {
        if (self::$connection === null) {

            try {

                $dsn = "mysql:host=" . DB_HOST .
                       ";dbname=" . DB_NAME .
                       ";charset=utf8mb4";

                self::$connection = new PDO(
                    $dsn,
                    DB_USER,
                    DB_PASS
                );

                self::$connection->setAttribute(
                    PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION
                );

                self::$connection->setAttribute(
                    PDO::ATTR_DEFAULT_FETCH_MODE,
                    PDO::FETCH_ASSOC
                );

                self::$connection->setAttribute(
                    PDO::ATTR_EMULATE_PREPARES,
                    false
                );

            } catch (PDOException $e) {

                die(
                    "Không thể kết nối database: " .
                    $e->getMessage()
                );

            }
        }

        return self::$connection;
    }
}
