<?php

require_once __DIR__ . '/../config/Database.php';

class Depoimento
{

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar()
    {

        $stnt = $this->db->query("SELECT * FROM depoimentos ORDER BY ordem");

        return $stnt->fetchAll();
    }
}
