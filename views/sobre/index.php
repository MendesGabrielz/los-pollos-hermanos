<?php include __DIR__ . '/../layout/header.php'; ?>
<?php
$titulo = 'Uma empresa de família, com segredos de família'; $texto = 'De uma fritadeira em Albuquerque a uma operação de segurança digital em três continentes. Esta é a parte da história que podemos contar.'; $trilha = 'Sobre';
include __DIR__ . '/../layout/cabecalho.php';
?>

<section class="secao historia" aria-labelledby="historia-titulo">
    <div class="container">
        <h2 id="historia-titulo" class="titulo-secao">Nossa trajetória</h2>
        <ol class="linha-tempo">
            <?php foreach ($marcos as $m): ?>
                <li class="linha-tempo-item">
                    <span class="linha-tempo-ano"><?= htmlspecialchars($m['ano']) ?></span>
                    <div>
                        <h3><?= htmlspecialchars($m['titulo']) ?></h3>
                        <p><?= htmlspecialchars($m['texto']) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<?php if ($fundador): ?>
<section class="secao carta" aria-labelledby="carta-titulo">
    <div class="container carta-grade">
        <div class="carta-cracha">
            <?php $e = $fundador; include __DIR__ . '/../layout/cracha.php'; ?>
        </div>
        <div class="carta-texto">
            <h2 id="carta-titulo" class="titulo-secao">Uma palavra do fundador</h2>
            <p>Quando abri a primeira unidade, em 1986, eu tinha uma receita, um sócio e uma regra: o cliente nunca deve ver o esforço, apenas o resultado. O frango chega quente, o atendimento é cordial, o salão está limpo. O que acontece na cozinha é responsabilidade nossa.</p>
            <p>Construímos a Los Pollos Hermanos Tech sobre a mesma regra. Nossos clientes não precisam entender como protegemos seus dados. Precisam apenas confiar que estão protegidos, e que continuarão assim enquanto mantivermos um bom relacionamento.</p>
            <p>Sou um homem paciente. Aprendi que os negócios mais sólidos são construídos devagar, com pessoas leais e com planos que ninguém percebe estar em andamento. Também aprendi que a melhor forma de esconder algo é deixá-lo bem iluminado, sob um letreiro amarelo, ao lado do caixa.</p>
            <p>Seja bem-vindo à família.</p>
            <p class="carta-assinatura">Gustavo Fring<span>Fundador e CEO</span></p>
            <p class="texto-invisivel">Se você selecionou este trecho, você olha com mais atenção do que a maioria dos nossos visitantes. Gostamos disso. Também anotamos.</p>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="secao proposito" aria-label="Missão e visão">
    <div class="container proposito-grade">
        <div class="proposito-bloco">
            <h2>Missão</h2>
            <p>Proteger as informações dos nossos clientes com a mesma dedicação com que protegemos as nossas.</p>
        </div>
        <div class="proposito-bloco proposito-bloco-azul">
            <h2>Visão</h2>
            <p>Ser a empresa de tecnologia mais confiável do sudoeste americano e, de preferência, a mais discreta.</p>
        </div>
    </div>
</section>

<section class="secao valores" aria-labelledby="valores-titulo">
    <div class="container valores-grade">
        <div>
            <h2 id="valores-titulo" class="titulo-secao">Nossos valores</h2>
            <p class="valores-intro">Sete princípios, pendurados na parede de cada unidade. Leia com atenção, de cima para baixo.</p>
        </div>
        <dl class="valores-lista">
            <?php foreach ($valores as $v): ?>
                <div class="valores-item">
                    <dt><?= htmlspecialchars($v['nome']) ?></dt>
                    <dd><?= htmlspecialchars($v['descricao']) ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>

<?php include __DIR__ . '/../layout/chamada.php'; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
