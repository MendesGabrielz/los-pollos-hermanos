<?php

class EquipeController
{

    private $model;

    public function __construct()
    {
        $this->model = new Executivo();
    }

    public function index()
    {

        $tituloPagina = 'Equipe executiva';
        $descricao = 'Conheça a diretoria da Los Pollos Hermanos Tech.';

        $executivos = $this->model->listar();
        require_once __DIR__ . '/../views/equipe/index.php';
    }
}
