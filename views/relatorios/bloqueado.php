<?php include __DIR__ . '/../layout/header.php'; ?>
<?php
$r = $relatorio;
?>
<section class="bloqueio">
    <div class="container bloqueio-grade">
        <div class="bloqueio-documento" aria-hidden="true">
            <span class="carimbo carimbo-<?= str_replace(' ', '-', mb_strtolower($r['classificacao'])) ?> carimbo-grande"><?= htmlspecialchars($r['classificacao']) ?></span>
            <div class="bloqueio-linhas"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
        </div>
        <div class="bloqueio-texto">
            <nav class="trilha" aria-label="Você está em">
                <a href="/los-pollos-tech/">Início</a>
                <span aria-hidden="true">/</span>
                <a href="/los-pollos-tech/relatorios">Relatórios</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page"><?= htmlspecialchars($r['codigo']) ?></span>
            </nav>
            <h1 class="cabecalho-titulo"><?= htmlspecialchars($r['titulo']) ?></h1>
            <p class="cabecalho-texto">Este documento exige nível <?= (int) $r['nivel_acesso'] ?>. Sua sessão tem nível <?= (int) $nivel ?>. A tentativa de leitura foi registrada e encaminhada à Segurança Corporativa.</p>
            <?php include __DIR__ . '/../layout/credencial.php'; ?>
            <a class="link-forte link-forte-claro" href="/los-pollos-tech/relatorios"><?php $icone = 'voltar'; include __DIR__ . '/../layout/icone.php'; ?> Voltar ao arquivo</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>
