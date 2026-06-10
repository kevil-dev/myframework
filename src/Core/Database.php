<?php

namespace App\Core;


class Database
{
    private static ?Database $instance = null;
    private ?\mysqli $connection;

    private function __construct()
    {
        $this->connection = new \mysqli('localhost', 'root', '', 'myframework');

        if ($this->connection->connect_error) {
            throw new \RuntimeException('Database connection failed: ' . $this->connection->connect_error);
        }
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function getConnection(): \mysqli
    {
        return $this->connection;
    }
}
