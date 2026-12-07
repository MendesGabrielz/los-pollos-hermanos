<?php
$tema = $tema ?? 'amarelo';
?>
<header class="cabecalho cabecalho-<?= htmlspecialchars($tema) ?>">
    <div class="container">
        <nav class="trilha" aria-label="Você está em">
            <a href="/los-pollos-tech/">Início</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page"><?= htmlspecialchars($trilha ?? $titulo) ?></span>
        </nav>
        <h1 class="cabecalho-titulo"><?= htmlspecialchars($titulo) ?></h1>
        <?php if (!empty($texto)): ?>
            <p class="cabecalho-texto"><?= htmlspecialchars($texto) ?></p>
        <?php endif; ?>
    </div>
</header>
