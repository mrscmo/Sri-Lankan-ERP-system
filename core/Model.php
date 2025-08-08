<?php

class Model {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function save($table, $data) {
        // Code to save data to the database
    }

    public function update($table, $data, $conditions) {
        // Code to update data in the database
    }

    public function delete($table, $conditions) {
        // Code to delete data from the database
    }

    public function find($table, $conditions) {
        // Code to find data in the database
    }

    public function all($table) {
        // Code to retrieve all records from a table
    }
}