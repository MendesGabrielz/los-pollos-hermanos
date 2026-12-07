<?php

class ContatoController
{

    private $model;
    private $servicoModel;

    public function __construct()
    {
        $this->model = new Contato();
        $this->servicoModel = new Servico();
    }

    public function index()
    {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $assunto = filter_input(INPUT_POST, 'assunto', FILTER_SANITIZE_SPECIAL_CHARS);
            $mensagem = filter_input(INPUT_POST, 'mensagem', FILTER_SANITIZE_SPECIAL_CHARS);

            if ($nome && $email && $assunto && $mensagem) {

                $this->model->salvar($nome, $email, $assunto, $mensagem);

                header('Location: /los-pollos-tech/contato?enviado=1');
                exit;
            }
        }

        $tituloPagina = 'Contato';
        $descricao = 'Fale com um representante da Los Pollos Hermanos Tech.';

        $servicos = $this->servicoModel->listar();
        $assunto = filter_input(INPUT_GET, 'assunto', FILTER_SANITIZE_SPECIAL_CHARS);
        $enviado = filter_input(INPUT_GET, 'enviado', FILTER_VALIDATE_INT);

        require_once __DIR__ . '/../views/contato/index.php';
    }
}
