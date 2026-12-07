<?php include __DIR__ . '/../layout/header.php'; ?>
<?php
$titulo = 'Equipe executiva'; $texto = 'As pessoas que mantêm a operação funcionando, cada uma no seu nível de acesso. Clique em "Ver dossiê" para ler a ficha interna.'; $trilha = 'Equipe';
include __DIR__ . '/../layout/cabecalho.php';
?>

<section class="secao equipe" aria-label="Diretoria">
    <div class="container">
        <div class="legenda-niveis" aria-label="Legenda dos níveis de acesso">
            <span class="legenda-niveis-item nivel-1"><i aria-hidden="true"></i>Nível 1: Externo</span>
            <span class="legenda-niveis-item nivel-2"><i aria-hidden="true"></i>Nível 2: Operacional</span>
            <span class="legenda-niveis-item nivel-3"><i aria-hidden="true"></i>Nível 3: Gerencial</span>
            <span class="legenda-niveis-item nivel-4"><i aria-hidden="true"></i>Nível 4: Restrito</span>
            <span class="legenda-niveis-item nivel-5"><i aria-hidden="true"></i>Nível 5: Diretoria</span>
        </div>

        <div class="crachas crachas-equipe">
            <?php foreach ($executivos as $e): ?>
                <div class="membro">
                    <?php include __DIR__ . '/../layout/cracha.php'; ?>
                    <div class="membro-texto">
                        <p><?= htmlspecialchars($e['bio']) ?></p>
                        <blockquote class="membro-citacao"><?= htmlspecialchars($e['citacao']) ?></blockquote>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="secao conselho" aria-labelledby="conselho-titulo">
    <div class="container conselho-grade">
        <div>
            <h2 id="conselho-titulo" class="titulo-secao">Conselho consultivo</h2>
            <p>H. Salamanca, conselheiro emérito, participa das reuniões trimestrais e se comunica exclusivamente por meio de um sino de mesa. Suas contribuições são registradas em ata como "um toque" ou "dois toques". Até hoje, nenhuma proposta da diretoria recebeu sua aprovação.</p>
            <button type="button" class="botao botao-contorno" data-sino><?php $icone = 'sino'; include __DIR__ . '/../layout/icone.php'; ?> Registrar um toque</button>
        </div>
        <div class="vaga">
            <h3>Vaga aberta: assistente de laboratório</h3>
            <p>Procuramos profissional com formação em química, apreço por café bem passado e disponibilidade para trabalhar em ambiente subterrâneo. A vaga foi reaberta recentemente. De novo.</p>
            <a class="link-forte" href="/los-pollos-tech/contato?assunto=trabalhe-conosco">Enviar candidatura</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>
