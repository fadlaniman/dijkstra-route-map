<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dijkstra";

class Database
{
    private $conn;

    // Konstruktor untuk membuat koneksi
    public function __construct($servername, $username, $password, $dbname)
    {
        $this->conn = new mysqli($servername, $username, $password, $dbname);

        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }

    // Fungsi untuk mendapatkan koneksi database
    public function getConnection()
    {
        return $this->conn;
    }

    // Menutup koneksi
    public function close()
    {
        $this->conn->close();
    }
}
