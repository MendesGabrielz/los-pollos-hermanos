<?php include __DIR__ . '/../layout/header.php'; ?>
<section class="vitrine" data-vitrine aria-labelledby="vitrine-titulo">
    <div class="vitrine-camada vitrine-fachada">
        <div class="container vitrine-grade">
            <div class="vitrine-texto">
                <p class="vitrine-selo">Segurança digital desde 1986</p>
                <h1 id="vitrine-titulo" class="vitrine-titulo">Seus dados.<br>Nossa receita secreta.</h1>
                <p class="vitrine-apoio">Protegemos informações com a discrição de um negócio de família e a precisão de um laboratório. Você toca a empresa. Nós cuidamos do que acontece nos fundos.</p>
                <div class="vitrine-acoes">
                    <a class="botao botao-escuro" href="/los-pollos-tech/servicos">Ver serviços</a>
                    <a class="botao botao-contorno" href="/los-pollos-tech/contato">Falar com um representante</a>
                </div>
            </div>
            <div class="vitrine-placa" aria-hidden="true">
                <div class="placa" data-placa>
                    <img class="cristais" src="/los-pollos-tech/views/img/cristais.jpg" alt="" width="678" height="452">
                    <?php include __DIR__ . '/../layout/logo.php'; ?>
                    <p class="placa-linha">Aberto 24 horas</p>
                    <p class="placa-linha placa-linha-menor">Drive-thru de dados</p>
                </div>
            </div>
        </div>
    </div>

    <p class="vitrine-dica" aria-hidden="true"><span class="dica-mouse">Passe o cursor pela placa.</span><span class="dica-toque">Toque na placa.</span> Nem tudo é o que parece.</p>
</section>

<section class="clientes" aria-label="Empresas que confiam em nós">
    <div class="container clientes-faixa">
        <p class="clientes-rotulo">Clientes que confiam em nós (e não fazem perguntas)</p>
        <ul class="clientes-lista">
            <li>Madrigal Elektromotoren</li>
            <li>Lava-Rápido A1A</li>
            <li>Lavandería Brillante</li>
            <li>Vamonos Pest Control</li>
            <li>Gray Matter Technologies</li>
            <li>Beneke Fabricators</li>
        </ul>
    </div>
</section>

<section class="secao apresentacao" aria-labelledby="apresentacao-titulo">
    <div class="container apresentacao-grade">
        <h2 id="apresentacao-titulo" class="titulo-secao">Começamos fritando frango. Hoje protegemos o que as empresas não podem perder.</h2>
        <div class="apresentacao-texto">
            <p>A Los Pollos Hermanos Tech nasceu dentro de uma rede de restaurantes que aprendeu cedo uma lição: quem controla a cozinha controla o negócio. Durante décadas, desenvolvemos internamente sistemas de logística, vigilância e proteção de dados para uma operação que nunca podia parar e nunca podia vazar.</p>
            <p>Em 2010, decidimos oferecer essa experiência ao mercado. Hoje atendemos indústrias, distribuidoras, escritórios de advocacia e lava-rápidos com o mesmo padrão que aplicamos em casa.</p>
            <a class="link-forte" href="/los-pollos-tech/sobre">Conheça nossa história</a>
        </div>
    </div>
</section>

<section class="secao cardapio" aria-labelledby="cardapio-titulo">
    <div class="container">
        <header class="cardapio-topo">
            <h2 id="cardapio-titulo" class="titulo-secao">Cardápio de soluções</h2>
            <p>Seis especialidades da casa. Todas servidas com acordo de confidencialidade.</p>
        </header>
        <ol class="cardapio-lista">
            <?php foreach ($servicos as $s): ?>
                <li class="cardapio-item">
                    <a href="/los-pollos-tech/servicos/ver?slug=<?= $s['slug'] ?>">
                        <span class="cardapio-numero"><?= 'Nº ' . $s['numero'] ?></span>
                        <span class="cardapio-icone"><?php $icone = $s['icone']; include __DIR__ . '/../layout/icone.php'; ?></span>
                        <span class="cardapio-nome">
                            <strong><?= htmlspecialchars($s['nome']) ?></strong>
                            <span><?= htmlspecialchars($s['resumo']) ?></span>
                        </span>
                        <span class="cardapio-preco"><?= htmlspecialchars($s['sla']) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ol>
        <p class="cardapio-nota">Preços sob consulta. Pagamento em qualquer moeda, inclusive as que não deixam recibo.</p>
        <a class="botao botao-amarelo" href="/los-pollos-tech/servicos">Ver o cardápio completo</a>
    </div>
</section>

<section class="secao confianca" aria-labelledby="confianca-titulo">
    <div class="container confianca-grade">
        <div>
            <h2 id="confianca-titulo" class="titulo-secao">Por que tanta gente confia em nós</h2>
            <ul class="motivos">
                <li>
                    <?php $icone = 'olho'; include __DIR__ . '/../layout/icone.php'; ?>
                    <div>
                        <h3>Vigilância que nunca dorme</h3>
                        <p>Nosso centro de operações acompanha cada servidor em tempo real. Todas as telas convergem para um único monitor, e alguém está sempre olhando para ele.</p>
                    </div>
                </li>
                <li>
                    <?php $icone = 'frasco'; include __DIR__ . '/../layout/icone.php'; ?>
                    <div>
                        <h3>Padrão de pureza <span class="dica-oculta" tabindex="0" data-dica="Pureza dos dados, naturalmente.">99,1%</span></h3>
                        <p>Medimos a integridade de cada base de dados que passa por nós. Nenhum concorrente alcançou esse número, embora vários tenham tentado.</p>
                    </div>
                </li>
                <li>
                    <?php $icone = 'cadeado'; include __DIR__ . '/../layout/icone.php'; ?>
                    <div>
                        <h3>Sigilo de família</h3>
                        <p>Contratos com cláusula de confidencialidade vitalícia. Nossos funcionários sabem guardar segredos, e os que não sabiam já não trabalham aqui.</p>
                    </div>
                </li>
                <li>
                    <?php $icone = 'escudo'; include __DIR__ . '/../layout/icone.php'; ?>
                    <div>
                        <h3>Nenhum vazamento registrado</h3>
                        <p>Em <?= date('Y') - 1986 ?> anos de operação, nenhum incidente de segurança foi registrado oficialmente.</p>
                    </div>
                </li>
            </ul>
        </div>

        <figure class="monitor" aria-label="Painel de monitoramento">
            <div class="monitor-barra">
                <span class="monitor-luz"></span>
                <span>noc.lph-tech · console principal</span>
            </div>
            <ol class="monitor-log" data-log>
                <li><time>06:00:01</time> Turno iniciado. Câmeras 1 a 48 online.</li>
                <li><time>06:00:04</time> Lavanderia: ventilação em 100%.</li>
                <li><time>06:00:09</time> Pureza do lote verificada: 99,1%.</li>
                <li><time>06:00:15</time> Caminhão 7 saiu do armazém de Houston.</li>
                <li><time>06:00:22</time> Acesso negado: visitante não autorizado no corredor B.</li>
            </ol>
            <figcaption class="monitor-legenda">Simulação do console do nosso centro de operações. Os dados reais ficam lá embaixo.</figcaption>
        </figure>
    </div>
</section>

<section class="secao diretoria" aria-labelledby="diretoria-titulo">
    <div class="container">
        <header class="diretoria-topo">
            <h2 id="diretoria-titulo" class="titulo-secao">Quem cuida de tudo</h2>
            <a class="link-forte" href="/los-pollos-tech/equipe">Conhecer a equipe completa</a>
        </header>
        <div class="crachas">
            <?php foreach ($executivos as $e) {
                include __DIR__ . '/../layout/cracha.php';
            } ?>
        </div>
    </div>
</section>

<section class="secao depoimentos" aria-labelledby="depoimentos-titulo">
    <div class="container">
        <h2 id="depoimentos-titulo" class="titulo-secao">O que dizem nossos clientes</h2>
        <p class="depoimentos-intro">Depoimentos impressos direto do caixa, sem edição. Bem, quase sem edição.</p>
        <div class="comandas">
            <?php foreach ($depoimentos as $d): ?>
                <figure class="comanda<?= $d['especial'] ? ' comanda-' . htmlspecialchars($d['especial']) : '' ?>">
                    <div class="comanda-topo">
                        <span>Los Pollos Hermanos</span>
                        <span>Pedido <?= htmlspecialchars($d['pedido']) ?></span>
                    </div>
                    <p class="comanda-nota" aria-label="Nota <?= (int) $d['nota'] ?> de 5">
                        <?= str_repeat('★', (int) $d['nota']) . str_repeat('☆', 5 - (int) $d['nota']) ?>
                    </p>
                    <blockquote><?= htmlspecialchars($d['texto']) ?></blockquote>
                    <?php if ($d['especial'] === 'sino'): ?>
                        <button type="button" class="comanda-sino" data-sino aria-label="Tocar o sino do conselheiro">
                            <?php $icone = 'sino'; include __DIR__ . '/../layout/icone.php'; ?>
                        </button>
                    <?php endif; ?>
                    <figcaption>
                        <strong><?= htmlspecialchars($d['autor']) ?></strong>
                        <span><?= htmlspecialchars($d['descricao']) ?></span>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../layout/chamada.php'; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
