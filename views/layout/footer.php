</main>

<footer class="rodape">
    <div class="container rodape-grade">
        <div class="rodape-marca">
            <a class="marca marca-clara" href="/los-pollos-tech/">
                <?php include __DIR__ . '/logo.php'; ?>
                <span class="marca-nome">Los Pollos Hermanos<span class="marca-tech">Tech</span></span>
            </a>
            <p>Segurança digital, proteção de dados e infraestrutura para empresas que valorizam discrição. Uma empresa do grupo Los Pollos Hermanos, com participação da Madrigal Elektromotoren GmbH.</p>
            <p class="rodape-status"><span class="pulso" aria-hidden="true"></span> Todos os sistemas operando normalmente</p>
        </div>

        <nav aria-label="Institucional">
            <h2 class="rodape-titulo">Empresa</h2>
            <ul>
                <li><a href="/los-pollos-tech/sobre">Nossa história</a></li>
                <li><a href="/los-pollos-tech/equipe">Equipe executiva</a></li>
                <li><a href="/los-pollos-tech/relatorios">Relatórios</a></li>
                <li><a href="/los-pollos-tech/contato?assunto=trabalhe-conosco">Trabalhe conosco</a></li>
            </ul>
        </nav>

        <nav aria-label="Serviços">
            <h2 class="rodape-titulo">Serviços</h2>
            <ul>
                <li><a href="/los-pollos-tech/servicos/seguranca-da-informacao">Segurança da informação</a></li>
                <li><a href="/los-pollos-tech/servicos/criptografia-de-dados">Criptografia de dados</a></li>
                <li><a href="/los-pollos-tech/servicos/monitoramento-de-sistemas">Monitoramento</a></li>
                <li><a href="/los-pollos-tech/servicos/infraestrutura-em-nuvem">Infraestrutura em nuvem</a></li>
                <li><a href="/los-pollos-tech/servicos/consultoria-tecnologica">Consultoria</a></li>
                <li><a href="/los-pollos-tech/servicos/recuperacao-e-auditoria">Recuperação e auditoria</a></li>
            </ul>
        </nav>

        <div>
            <h2 class="rodape-titulo">Sede</h2>
            <address>
                Rua Central Sudoeste, 1986<br>
                Albuquerque, Novo México<br>
                (505) 555-0199<br>
                Seg. a sáb., das 7h às 22h (horário das Montanhas)
            </address>
            <p class="rodape-pequeno">Entregas e coletas pela porta dos fundos, somente com agendamento.</p>
        </div>
    </div>

    <div class="container rodape-base">
        <p>© 1986–<?= date('Y') ?> Los Pollos Hermanos Tech. Todos os direitos, e alguns segredos, reservados.</p>
        <p class="rodape-lote" title="Pureza do lote atual">Lote 99,1 · Servidor <?= htmlspecialchars(strtoupper(substr(md5(date('Y-m-d')), 0, 4))) ?></p>
    </div>
    <p class="container rodape-aviso">Empresa fictícia criada como homenagem de fã. Não tem relação oficial com a série nem com seus produtores.</p>
</footer>

<div class="avisos" role="status" aria-live="polite" data-avisos></div>

<div class="heisenberg" data-heisenberg hidden role="dialog" aria-modal="true" aria-labelledby="heisenberg-titulo">
    <div class="heisenberg-cristais" aria-hidden="true"></div>
    <div class="heisenberg-caixa">
        <p class="heisenberg-codigo">Identidade reconhecida</p>
        <h2 id="heisenberg-titulo">Você digitou um nome que não consta na folha de pagamento.</h2>
        <p>Mesmo assim, ele assina metade dos nossos relatórios. A diretoria agradece sua atenção aos detalhes e pede discrição. Pureza registrada nesta sessão: 99,1%.</p>
        <button type="button" class="botao botao-cristal" data-fechar-heisenberg>Esquecer este nome</button>
    </div>
</div>

<script src="/los-pollos-tech/views/js/app.js" defer></script>
</body>
</html>
