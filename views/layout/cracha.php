<?php
$nivelCracha = $e['nivel_acesso'];
$niveis = [1 => 'Externo', 2 => 'Operacional', 3 => 'Gerencial', 4 => 'Restrito', 5 => 'Diretoria'];
$idVerso = 'dossie-' . htmlspecialchars($e['slug']);
?>
<article class="cracha nivel-<?= $nivelCracha ?>" data-cracha id="<?= htmlspecialchars($e['slug']) ?>">
    <div class="cracha-furo" aria-hidden="true"></div>
    <div class="cracha-interno">
        <div class="cracha-frente">
            <header class="cracha-cabecalho">
                <?php include __DIR__ . '/logo.php'; ?>
                <span>Los Pollos Hermanos Tech</span>
            </header>
            <div class="cracha-retrato" aria-hidden="true">
                <span class="cracha-iniciais"><?= htmlspecialchars($e['iniciais']) ?></span>
                <?php $icone = $e['icone']; include __DIR__ . '/icone.php'; ?>
            </div>
            <h3 class="cracha-nome"><?= htmlspecialchars($e['nome']) ?></h3>
            <p class="cracha-cargo"><?= htmlspecialchars($e['cargo']) ?></p>
            <dl class="cracha-dados">
                <div><dt>Matrícula</dt><dd><?= htmlspecialchars($e['matricula']) ?></dd></div>
                <div><dt>Na casa desde</dt><dd><?= htmlspecialchars($e['desde']) ?></dd></div>
            </dl>
            <div class="cracha-nivel">
                <span class="visualmente-oculto">Nível de acesso <?= $nivelCracha ?> de 5:</span>
                <span class="cracha-barras" aria-hidden="true">
                    <?php for ($i = 1; $i <= 5; $i++): ?><i class="<?= $i <= $nivelCracha ? 'on' : '' ?>"></i><?php endfor; ?>
                </span>
                <span><?= $niveis[$nivelCracha] ?></span>
            </div>
            <div class="cracha-codigo" aria-hidden="true"></div>
        </div>

        <div class="cracha-verso" id="<?= $idVerso ?>" hidden>
            <p class="cracha-carimbo">Dossiê interno</p>
            <p class="cracha-departamento"><?= htmlspecialchars($e['departamento']) ?></p>
            <p class="cracha-dossie"><?= $e['dossie'] ?></p>
            <p class="cracha-rodape">Uso exclusivo da Segurança Corporativa. Devolver a M.E. se encontrado.</p>
        </div>
    </div>
    <button type="button" class="cracha-virar" aria-expanded="false" aria-controls="<?= $idVerso ?>" data-virar>
        Ver dossiê
    </button>
</article>
