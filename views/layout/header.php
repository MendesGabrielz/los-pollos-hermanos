<?php
$tituloAba = isset($tituloPagina) ? $tituloPagina . ' | ' . 'Los Pollos Hermanos Tech' : 'Los Pollos Hermanos Tech';
$menu = [
    '/'           => 'Início',
    '/sobre'      => 'Sobre',
    '/servicos'   => 'Serviços',
    '/equipe'     => 'Equipe',
    '/relatorios' => 'Relatórios',
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($tituloAba) ?></title>
    <meta name="description" content="<?= htmlspecialchars($descricao ?? 'Seus dados. Nossa receita secreta.') ?>">
    <meta name="theme-color" content="#FFC425">
    <link rel="icon" href="/los-pollos-tech/views/img/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:ital,wdth,wght@0,62..125,300..900;1,62..125,300..900&family=Courier+Prime:ital,wght@0,400;0,700;1,400&display=swap">
    <link rel="stylesheet" href="/los-pollos-tech/views/css/style.css">
    <script>
        try { if (localStorage.getItem('lph-subsolo') === '1') document.documentElement.classList.add('subsolo'); } catch (e) {}
    </script>
</head>
<body class="<?= htmlspecialchars($classeCorpo ?? '') ?>">
<a class="pular" href="#conteudo">Pular para o conteúdo</a>

<header class="topo" data-topo>
    <div class="topo-barra container">
        <a class="marca" href="/los-pollos-tech/" data-logo aria-label="Los Pollos Hermanos Tech, página inicial">
            <?php include __DIR__ . '/logo.php'; ?>
            <span class="marca-nome">Los Pollos Hermanos<span class="marca-tech">Tech</span></span>
        </a>

        <button class="topo-alternar" type="button" aria-expanded="false" aria-controls="menu-principal" data-menu-botao>
            <span class="visualmente-oculto">Abrir menu</span>
            <?php $icone = 'menu'; include __DIR__ . '/icone.php'; ?>
        </button>

        <nav class="menu" id="menu-principal" aria-label="Principal" data-menu>
            <ul>
                <?php foreach ($menu as $link => $rotulo): ?>
                    <li><a href="/los-pollos-tech<?= $link ?>"><?= htmlspecialchars($rotulo) ?></a></li>
                <?php endforeach; ?>
            </ul>
            <a class="botao botao-escuro menu-cta" href="/los-pollos-tech/contato">Fale com um representante</a>
        </nav>
    </div>
</header>

<main id="conteudo" tabindex="-1">
