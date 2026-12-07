<?php

class ServicosController
{

    private $model;

    public function __construct()
    {
        $this->model = new Servico();
    }

    public function index()
    {

        $tituloPagina = 'Serviços';
        $descricao = 'Cardápio de soluções: segurança da informação, criptografia, monitoramento, nuvem, consultoria e auditoria de dados.';

        $servicos = $this->model->listar();
        require_once __DIR__ . '/../views/servicos/index.php';
    }

    public function ver()
    {

        $slug = filter_input(INPUT_GET, 'slug', FILTER_SANITIZE_SPECIAL_CHARS);

        if (!$slug) {
            header('Location: /los-pollos-tech/servicos');
            exit;
        }

        $servico = $this->model->buscarPorSlug($slug);

        if (!$servico) {
            header('Location: /los-pollos-tech/servicos');
            exit;
        }

        $tituloPagina = $servico['nome'];
        $descricao = $servico['resumo'];
        $outros = $this->model->outros($servico['id']);

        require_once __DIR__ . '/../views/servicos/ver.php';
    }
}
