<?php

require_once __DIR__ . '/../config/Database.php';

class Servico
{

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar()
    {

        $stnt = $this->db->query("SELECT * FROM servicos ORDER BY ordem");

        return $stnt->fetchAll();
    }

    public function buscarPorSlug(string $slug)
    {

        $sql = "SELECT * FROM servicos WHERE slug = :slug";
        $stnt = $this->db->prepare($sql);

        $values = ["slug" => $slug];

        $stnt->execute($values);
        return $stnt->fetch();
    }

    public function outros(int $id)
    {

        $sql = "SELECT * FROM servicos WHERE id <> :id ORDER BY ordem";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        $stnt->execute($values);
        return $stnt->fetchAll();
    }
}
