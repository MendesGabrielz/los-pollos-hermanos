<?php

class RelatoriosController
{

    private $model;

    public function __construct()
    {
        $this->model = new Relatorio();
    }

    public function index()
    {

        $tituloPagina = 'Relatórios confidenciais';
        $descricao = 'Arquivo de documentos corporativos restritos.';

        $relatorios = $this->model->listar();
        $nivel = $_SESSION['nivel_acesso'] ?? 3;

        require_once __DIR__ . '/../views/relatorios/index.php';
    }

    public function ver()
    {

        $slug = filter_input(INPUT_GET, 'slug', FILTER_SANITIZE_SPECIAL_CHARS);

        if (!$slug) {
            header('Location: /los-pollos-tech/relatorios');
            exit;
        }

        $relatorio = $this->model->buscarPorSlug($slug);

        if (!$relatorio) {
            header('Location: /los-pollos-tech/relatorios');
            exit;
        }

        $nivel = $_SESSION['nivel_acesso'] ?? 3;
        $tituloPagina = $relatorio['titulo'];
        $descricao = $relatorio['resumo'];

        if ($relatorio['nivel_acesso'] > $nivel) {
            require_once __DIR__ . '/../views/relatorios/bloqueado.php';
            return;
        }

        $anterior = $this->model->anterior($relatorio['ordem']);
        $proximo = $this->model->proximo($relatorio['ordem']);

        require_once __DIR__ . '/../views/relatorios/ver.php';
    }

    public function acesso()
    {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $credencial = filter_input(INPUT_POST, 'credencial', FILTER_SANITIZE_SPECIAL_CHARS);

            if ($credencial && strtoupper($credencial) === 'CRISTAL') {

                $_SESSION['nivel_acesso'] = 5;
            }
        }

        header('Location: /los-pollos-tech/relatorios');
        exit;
    }

    public function sair()
    {

        unset($_SESSION['nivel_acesso']);

        header('Location: /los-pollos-tech/relatorios');
        exit;
    }
}
