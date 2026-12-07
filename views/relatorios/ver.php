<?php include __DIR__ . '/../layout/header.php'; ?>
<?php
$r = $relatorio;
?>
<div class="leitura<?= $r['slug'] === 'projeto-superlab' ? ' leitura-superlab' : '' ?>" <?= $r['slug'] === 'projeto-superlab' ? 'data-superlab' : '' ?>>
    <div class="container">
        <div class="leitura-barra nao-imprimir">
            <a class="link-forte link-forte-claro" href="/los-pollos-tech/relatorios"><?php $icone = 'voltar'; include __DIR__ . '/../layout/icone.php'; ?> Voltar ao arquivo</a>
            <button type="button" class="botao botao-contorno-claro" data-imprimir><?php $icone = 'impressora'; include __DIR__ . '/../layout/icone.php'; ?> Imprimir documento</button>
        </div>

        <article class="papel" aria-labelledby="doc-titulo">
            <header class="papel-cabecalho">
                <div class="papel-marca">
                    <?php include __DIR__ . '/../layout/logo.php'; ?>
                    <span>Los Pollos Hermanos Tech<br><small>Documento interno</small></span>
                </div>
                <span class="carimbo carimbo-<?= str_replace(' ', '-', mb_strtolower($r['classificacao'])) ?> carimbo-grande"><?= htmlspecialchars($r['classificacao']) ?></span>
            </header>

            <h1 id="doc-titulo" class="papel-titulo"><?= htmlspecialchars($r['titulo']) ?></h1>
            <p class="papel-resumo"><?= htmlspecialchars($r['resumo']) ?></p>

            <table class="papel-ficha">
                <tbody>
                    <tr><th scope="row">Código</th><td><?= htmlspecialchars($r['codigo']) ?></td><th scope="row">Nível de acesso</th><td><?= (int) $r['nivel_acesso'] ?></td></tr>
                    <tr><th scope="row">Departamento</th><td><?= htmlspecialchars($r['departamento']) ?></td><th scope="row">Status</th><td><?= htmlspecialchars($r['status']) ?></td></tr>
                    <tr><th scope="row">Responsável</th><td><?= htmlspecialchars($r['autor']) ?></td><th scope="row">Emissão</th><td><?= date('d/m/Y', strtotime($r['data_emissao'])) ?></td></tr>
                </tbody>
            </table>

            <div class="papel-corpo">
                <?= $r['conteudo'] ?>
            </div>

            <footer class="papel-rodape">
                <span>Página 1 de <?= (int) $r['paginas'] ?> · as demais foram retidas pela diretoria</span>
                <span>Cópia emitida em <?= htmlspecialchars(date('d/m/Y H:i')) ?> para a sessão <?= strtoupper(substr(session_id(), 0, 8)) ?></span>
            </footer>
        </article>

        <nav class="leitura-vizinhos nao-imprimir" aria-label="Outros relatórios">
            <?php if ($anterior): ?>
                <a href="/los-pollos-tech/relatorios/ver?slug=<?= $anterior['slug'] ?>"><span>Anterior</span><?= htmlspecialchars($anterior['titulo']) ?></a>
            <?php else: ?><span></span><?php endif; ?>
            <?php if ($proximo): ?>
                <a class="leitura-proximo" href="/los-pollos-tech/relatorios/ver?slug=<?= $proximo['slug'] ?>"><span>Próximo</span><?= htmlspecialchars($proximo['titulo']) ?></a>
            <?php endif; ?>
        </nav>
    </div>

    <?php if ($r['slug'] === 'projeto-superlab'): ?>
        <button type="button" class="mosca nao-imprimir" data-mosca aria-label="Há um inseto no documento. Eliminar a contaminação.">
            <svg viewBox="0 0 32 32" aria-hidden="true"><ellipse cx="16" cy="18" rx="4" ry="6"/><circle cx="16" cy="10.5" r="3"/><path class="asa" d="M15 15C9 9 3 11 4 15s7 3 11 1Z"/><path class="asa" d="M17 15c6-6 12-4 11 0s-7 3-11 1Z"/></svg>
        </button>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
