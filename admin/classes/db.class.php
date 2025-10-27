<?php

class Database
{

    private $host = "localhost";
    private $db_name = "psblog";
    private $username = "root";
    private $password = "";
    private $connection;



    public function connect()
    {
        try {
            $this->connection = new PDO("mysql:host=$this->host;dbname=$this->db_name;charset=utf8", $this->username, $this->password);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->connection;
        } catch (PDOException $e) {
            die("Veritabanı bağlantısı ile ilgili bir problem mevcut: " . $e->getMessage());
        }
    }
}
