<?php

class HomeController
{

    private $servicoModel;
    private $executivoModel;
    private $depoimentoModel;

    public function __construct()
    {
        $this->servicoModel = new Servico();
        $this->executivoModel = new Executivo();
        $this->depoimentoModel = new Depoimento();
    }

    public function index()
    {

        $tituloPagina = 'Segurança digital com receita de família';
        $descricao = 'Los Pollos Hermanos Tech: segurança da informação, criptografia, monitoramento e nuvem com a discrição de um negócio de família.';

        $servicos = $this->servicoModel->listar();
        $executivos = $this->executivoModel->destaques();
        $depoimentos = $this->depoimentoModel->listar();

        require_once __DIR__ . '/../views/home/index.php';
    }
}
