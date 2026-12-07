<?php

require_once __DIR__ . '/../config/Database.php';

class Executivo
{

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar()
    {

        $stnt = $this->db->query("SELECT * FROM executivos ORDER BY ordem");

        return $stnt->fetchAll();
    }

    public function destaques()
    {

        $stnt = $this->db->query("SELECT * FROM executivos WHERE destaque = 1 ORDER BY ordem");

        return $stnt->fetchAll();
    }

    public function buscarPorSlug(string $slug)
    {

        $sql = "SELECT * FROM executivos WHERE slug = :slug";
        $stnt = $this->db->prepare($sql);

        $values = ["slug" => $slug];

        $stnt->execute($values);
        return $stnt->fetch();
    }
}
