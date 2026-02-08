<?php


class Database
{
    private $host = "localhost";
    private $username = "root";
    private $password = ""; //if mac you have "root" as password
    private $database = "the_company";
    protected $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->database);
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
        return $this->conn;
    }
}
