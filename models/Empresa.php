<?php

require_once __DIR__ . '/../config/Database.php';

class Empresa
{

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function marcos()
    {

        $stnt = $this->db->query("SELECT * FROM marcos ORDER BY ordem");

        return $stnt->fetchAll();
    }

    public function valores()
    {

        $stnt = $this->db->query("SELECT * FROM valores ORDER BY ordem");

        return $stnt->fetchAll();
    }
}
