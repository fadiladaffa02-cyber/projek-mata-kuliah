<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'db_akademik';
    private $user = 'root';
    private $pass = '';

    public function getConnection() {
        try {
            return new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4",
                $this->user, $this->pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            die('Koneksi database gagal.');
        }
    }
}