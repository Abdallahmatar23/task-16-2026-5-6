<?php

namespace Abdallah\Pms\Classes;

use PDO;
use PDOException;


class Database
{
    private string $host = "localhost";
    private ?string $dbName = "pms_test";
    private string $username = "root";
    private string $password = "";
    private static ?PDO $conn = null;

    public function connect()
    {

        if (self::$conn === null) {
            try {
                self::$conn = new PDO("mysql:host={$this->host};dbname={$this->dbName};charset=utf8mb4", $this->username, $this->password);
                self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                echo $e->getMessage();
            }
        }
        return self::$conn;
    }
    public function close()
    {
        self::$conn = null;
        return null;
    }
}


// var_dump((new Database())->connect());

// sql statement..........
// CREATE DATABASE IF NOT EXISTS `pms_test`;