<?php include __DIR__ . '/layout/header.php'; ?>
<section class="erro">
    <div class="container erro-grade">
        <p class="erro-codigo" aria-hidden="true">404</p>
        <div>
            <h1 class="cabecalho-titulo">Esta página foi removida com discrição</h1>
            <p class="cabecalho-texto">Não encontramos nada em <code><?= htmlspecialchars($_SERVER['REQUEST_URI']) ?></code>. Pode ter sido um erro de digitação, ou alguém decidiu que este endereço nunca existiu.</p>
            <div class="vitrine-acoes">
                <a class="botao botao-escuro" href="/los-pollos-tech/">Ir para a página inicial</a>
                <a class="botao botao-contorno" href="/los-pollos-tech/servicos">Ver serviços</a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/layout/footer.php'; ?>
