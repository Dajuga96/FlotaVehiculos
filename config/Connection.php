<?php

class Connection {

    private $conn;

    public function __construct() {
        $config = json_decode(file_get_contents(__DIR__ . '/config.json'), true);

        $this->conn = new PDO(
            "mysql:host={$config['host']};dbname={$config['db']};charset=utf8",
            $config['userName'],
            $config['password']
        );
    }

    public function getConn() {
        return $this->conn;
    }
}