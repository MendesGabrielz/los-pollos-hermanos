<?php

class SobreController
{

    private $model;
    private $executivoModel;

    public function __construct()
    {
        $this->model = new Empresa();
        $this->executivoModel = new Executivo();
    }

    public function index()
    {

        $tituloPagina = 'Sobre a empresa';
        $descricao = 'A história, a missão e os valores da Los Pollos Hermanos Tech, contados pelo fundador.';

        $marcos = $this->model->marcos();
        $valores = $this->model->valores();
        $fundador = $this->executivoModel->buscarPorSlug('gustavo-fring');

        require_once __DIR__ . '/../views/sobre/index.php';
    }
}
