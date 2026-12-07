<?php include __DIR__ . '/../layout/header.php'; ?>
<?php
$titulo = 'Cardápio de soluções'; $texto = 'Seis especialidades da casa para proteger, vigiar, guardar e, quando necessário, limpar os dados da sua empresa.'; $trilha = 'Serviços';
include __DIR__ . '/../layout/cabecalho.php';
?>

<section class="secao cardapio cardapio-completo" aria-label="Serviços">
    <div class="container">
        <ol class="pratos">
            <?php foreach ($servicos as $s): ?>
                <li class="prato" id="<?= htmlspecialchars($s['slug']) ?>">
                    <div class="prato-cabeca">
                        <span class="cardapio-numero"><?= 'Nº ' . $s['numero'] ?></span>
                        <span class="prato-icone"><?php $icone = $s['icone']; include __DIR__ . '/../layout/icone.php'; ?></span>
                    </div>
                    <div class="prato-corpo">
                        <p class="prato-codinome">Também conhecido como <?= htmlspecialchars($s['codinome']) ?></p>
                        <h2 class="prato-nome"><?= htmlspecialchars($s['nome']) ?></h2>
                        <p><?= htmlspecialchars($s['resumo']) ?></p>
                        <ul class="prato-recursos">
                            <?php foreach (array_slice(explode("
", $s['recursos']), 0, 3) as $r): ?>
                                <li><?= htmlspecialchars($r) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="prato-lado">
                        <p class="prato-metrica"><strong><?= htmlspecialchars($s['metrica_valor']) ?></strong> <?= htmlspecialchars($s['metrica_rotulo']) ?></p>
                        <p class="prato-sla"><?php $icone = 'relogio'; include __DIR__ . '/../layout/icone.php'; ?> <?= htmlspecialchars($s['sla']) ?></p>
                        <a class="botao botao-amarelo" href="/los-pollos-tech/servicos/ver?slug=<?= $s['slug'] ?>">Ver detalhes<span class="visualmente-oculto"> de <?= htmlspecialchars($s['nome']) ?></span></a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="secao processo" aria-labelledby="processo-titulo">
    <div class="container">
        <h2 id="processo-titulo" class="titulo-secao">Como trabalhamos</h2>
        <ol class="etapas">
            <li>
                <span class="etapa-numero">1</span>
                <h3>Diagnóstico</h3>
                <p>Fazemos as perguntas certas. Você responde todas, inclusive as que preferia evitar.</p>
            </li>
            <li>
                <span class="etapa-numero">2</span>
                <h3>Plano</h3>
                <p>Desenhamos a solução, o cronograma e quem terá acesso a quê. Ninguém recebe mais do que precisa saber.</p>
            </li>
            <li>
                <span class="etapa-numero">3</span>
                <h3>Execução</h3>
                <p>Implantação silenciosa, fora do horário comercial, sem interromper o atendimento no salão.</p>
            </li>
            <li>
                <span class="etapa-numero">4</span>
                <h3>Vigilância contínua</h3>
                <p>Depois de entregue, o sistema passa a ser acompanhado 24 horas por dia. Nós nunca paramos de observar.</p>
            </li>
        </ol>
    </div>
</section>

<?php include __DIR__ . '/../layout/chamada.php'; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
