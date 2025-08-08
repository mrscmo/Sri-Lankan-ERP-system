<?php
// filepath: c:\xampp2\htdocs\sri_lanka_erp\core\Database.php

class Database {
    private $host;
    private $username;
    private $password;
    private $dbname;
    private $connection;

    public function __construct() {
        // Load database configuration
        $this->host = DB_HOST;
        $this->username = DB_USERNAME;
        $this->password = DB_PASSWORD;
        $this->dbname = DB_NAME;
    }

    public function connect() {
        $this->connection = new mysqli($this->host, $this->username, $this->password, $this->dbname);

        if ($this->connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        }

        return $this->connection;
    }

    public function close() {
        if ($this->connection) {
            $this->connection->close();
        }
    }

    public function query($sql) {
        return $this->connection->query($sql);
    }

    public function escape($string) {
        return $this->connection->real_escape_string($string);
    }
}
?>