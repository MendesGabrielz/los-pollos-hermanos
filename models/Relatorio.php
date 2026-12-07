<?php

require_once __DIR__ . '/../config/Database.php';

class Relatorio
{

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar()
    {

        $stnt = $this->db->query("SELECT * FROM relatorios ORDER BY ordem");

        return $stnt->fetchAll();
    }

    public function buscarPorSlug(string $slug)
    {

        $sql = "SELECT * FROM relatorios WHERE slug = :slug";
        $stnt = $this->db->prepare($sql);

        $values = ["slug" => $slug];

        $stnt->execute($values);
        return $stnt->fetch();
    }

    public function anterior(int $ordem)
    {

        $sql = "SELECT slug, titulo FROM relatorios WHERE ordem < :ordem ORDER BY ordem DESC LIMIT 1";
        $stnt = $this->db->prepare($sql);

        $values = ["ordem" => $ordem];

        $stnt->execute($values);
        return $stnt->fetch();
    }

    public function proximo(int $ordem)
    {

        $sql = "SELECT slug, titulo FROM relatorios WHERE ordem > :ordem ORDER BY ordem ASC LIMIT 1";
        $stnt = $this->db->prepare($sql);

        $values = ["ordem" => $ordem];

        $stnt->execute($values);
        return $stnt->fetch();
    }
}
