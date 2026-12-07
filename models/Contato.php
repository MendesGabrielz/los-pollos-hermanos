<?php

require_once __DIR__ . '/../config/Database.php';

class Contato
{

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function salvar(string $nome, string $email, string $assunto, string $mensagem)
    {

        $sql = "INSERT INTO contatos (nome, email, assunto, mensagem, criado_em) VALUES (:nome, :email, :assunto, :mensagem, NOW())";
        $stnt = $this->db->prepare($sql);
        $values = [

            "nome" => $nome,
            "email" => $email,
            "assunto" => $assunto,
            "mensagem" => $mensagem

        ];

        return $stnt->execute($values);
    }
}
