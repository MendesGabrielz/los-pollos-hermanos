<?php include __DIR__ . '/../layout/header.php'; ?>
<header class="cabecalho cabecalho-escuro arquivo-topo">
    <div class="container arquivo-topo-grade">
        <div>
            <nav class="trilha" aria-label="Você está em">
                <a href="/los-pollos-tech/">Início</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Relatórios</span>
            </nav>
            <h1 class="cabecalho-titulo">Arquivo restrito</h1>
            <p class="cabecalho-texto">Documentos internos da Los Pollos Hermanos Tech. Cada abertura é registrada com data, hora e identificador da sessão.</p>
        </div>
        <div class="arquivo-topo-painel">
            <p class="nivel-atual">
                Seu nível de acesso
                <strong><?= (int) $nivel ?></strong>
                <span><?= $nivel == 5 ? 'Diretoria' : 'Gerencial' ?></span>
            </p>
            <?php include __DIR__ . '/../layout/credencial.php'; ?>
        </div>
    </div>
</header>

<section class="secao arquivo" aria-label="Lista de relatórios">
    <div class="container">
        <div class="filtros" role="group" aria-label="Filtrar por classificação" data-filtros>
            <button type="button" class="filtro" aria-pressed="true" data-filtro="todos">Todos</button>
            <button type="button" class="filtro" aria-pressed="false" data-filtro="uso-interno">Uso interno</button>
            <button type="button" class="filtro" aria-pressed="false" data-filtro="confidencial">Confidencial</button>
            <button type="button" class="filtro" aria-pressed="false" data-filtro="secreto">Secreto</button>
            <button type="button" class="filtro" aria-pressed="false" data-filtro="ultrassecreto">Ultrassecreto</button>
        </div>

        <ul class="pastas">
            <?php foreach ($relatorios as $r):
                $liberado = $r['nivel_acesso'] <= $nivel; ?>
                <li class="pasta<?= $liberado ? '' : ' pasta-trancada' ?>" data-classe="<?= str_replace(' ', '-', mb_strtolower($r['classificacao'])) ?>">
                    <a href="/los-pollos-tech/relatorios/ver?slug=<?= $r['slug'] ?>">
                        <span class="pasta-aba"><?= htmlspecialchars($r['codigo']) ?></span>
                        <span class="carimbo carimbo-<?= str_replace(' ', '-', mb_strtolower($r['classificacao'])) ?>"><?= htmlspecialchars($r['classificacao']) ?></span>
                        <strong class="pasta-titulo"><?= htmlspecialchars($r['titulo']) ?></strong>
                        <span class="pasta-resumo"><?= $liberado ? htmlspecialchars($r['resumo']) : 'Resumo disponível apenas para nível ' . (int) $r['nivel_acesso'] . ' ou superior.' ?></span>
                        <dl class="pasta-meta">
                            <div><dt>Nível</dt><dd><?= (int) $r['nivel_acesso'] ?></dd></div>
                            <div><dt>Status</dt><dd><?= htmlspecialchars($r['status']) ?></dd></div>
                            <div><dt>Emissão</dt><dd><?= date('d/m/Y', strtotime($r['data_emissao'])) ?></dd></div>
                        </dl>
                        <span class="pasta-acao">
                            <?php if ($liberado): ?>
                                <?php $icone = 'pasta'; include __DIR__ . '/../layout/icone.php'; ?> Abrir relatório
                            <?php else: ?>
                                <?php $icone = 'cadeado'; include __DIR__ . '/../layout/icone.php'; ?> Acesso restrito
                            <?php endif; ?>
                        </span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="filtros-vazio" data-filtros-vazio hidden>Nenhum relatório com essa classificação. Ou nenhum que possamos mostrar.</p>
    </div>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>
