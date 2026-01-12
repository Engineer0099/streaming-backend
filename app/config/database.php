<?php

class Database {
    private static $conn = null;

    public static function connect() {
        if (self::$conn === null) {
            $host = "localhost";
            $dbname = "streaming_platform";
            $user = "root";
            $pass = "";

            try {
                self::$conn = new PDO(
                    "mysql:host=$host;dbname=$dbname;charset=utf8",
                    $user,
                    $pass
                );
                self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Database connection failed");
            }
        }
        return self::$conn;
    }
}
