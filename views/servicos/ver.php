<?php include __DIR__ . '/../layout/header.php'; ?>
<?php
$s = $servico;
?>
<header class="servico-topo motivo-<?= htmlspecialchars($s['icone']) ?>">
    <div class="container servico-topo-grade">
        <div>
            <nav class="trilha" aria-label="Você está em">
                <a href="/los-pollos-tech/">Início</a>
                <span aria-hidden="true">/</span>
                <a href="/los-pollos-tech/servicos">Serviços</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page"><?= htmlspecialchars($s['nome']) ?></span>
            </nav>
            <p class="servico-topo-numero"><?= 'Nº ' . $s['numero'] ?> do cardápio · <?= htmlspecialchars($s['codinome']) ?></p>
            <h1 class="cabecalho-titulo"><?= htmlspecialchars($s['nome']) ?></h1>
            <p class="cabecalho-texto"><?= htmlspecialchars($s['resumo']) ?></p>
        </div>
        <div class="servico-topo-emblema" aria-hidden="true">
            <?php $icone = $s['icone']; include __DIR__ . '/../layout/icone.php'; ?>
        </div>
    </div>
</header>

<section class="secao servico" aria-label="Detalhes do serviço">
    <div class="container servico-grade">
        <div class="servico-texto">
            <h2 class="titulo-secao">O que está incluído</h2>
            <p class="servico-descricao"><?= htmlspecialchars($s['descricao']) ?></p>
            <ul class="lista-check">
                <?php foreach (explode("
", $s['recursos']) as $r): ?>
                    <li><?php $icone = 'escudo'; include __DIR__ . '/../layout/icone.php'; ?><span><?= htmlspecialchars($r) ?></span></li>
                <?php endforeach; ?>
            </ul>
            <?php if (!empty($s['observacao'])): ?>
                <p class="servico-observacao"><?= htmlspecialchars($s['observacao']) ?></p>
            <?php endif; ?>
        </div>

        <aside class="ficha" aria-label="Resumo do contrato">
            <p class="ficha-metrica"><strong><?= htmlspecialchars($s['metrica_valor']) ?></strong><span><?= htmlspecialchars($s['metrica_rotulo']) ?></span></p>
            <dl>
                <div><dt>Prazo</dt><dd><?= htmlspecialchars($s['sla']) ?></dd></div>
                <div><dt>Codinome interno</dt><dd><?= htmlspecialchars($s['codinome']) ?></dd></div>
                <div><dt>Confidencialidade</dt><dd>Vitalícia</dd></div>
            </dl>
            <a class="botao botao-escuro botao-largo" href="/los-pollos-tech/contato?assunto=<?= $s['slug'] ?>">Pedir uma proposta</a>
        </aside>
    </div>
</section>

<section class="secao outros" aria-labelledby="outros-titulo">
    <div class="container">
        <h2 id="outros-titulo" class="titulo-secao">Também no cardápio</h2>
        <ul class="outros-lista">
            <?php foreach ($outros as $o): ?>
                <li>
                    <a href="/los-pollos-tech/servicos/ver?slug=<?= $o['slug'] ?>">
                        <?php $icone = $o['icone']; include __DIR__ . '/../layout/icone.php'; ?>
                        <span class="cardapio-numero"><?= 'Nº ' . $o['numero'] ?></span>
                        <strong><?= htmlspecialchars($o['nome']) ?></strong>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>
