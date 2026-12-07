<?php include __DIR__ . '/../layout/header.php'; ?>
<?php
$titulo = 'Fale com um representante'; $texto = 'Conte o que precisa proteger. Respondemos em até um dia útil, pelo e-mail que você informar.'; $trilha = 'Contato';
include __DIR__ . '/../layout/cabecalho.php';
?>

<section class="secao contato" aria-label="Formulário de contato">
    <div class="container contato-grade">
        <div id="formulario" class="contato-formulario">
            <?php if ($enviado): ?>
                <div class="confirmacao confirmacao-normal" role="status">
                    <?php $icone = 'escudo'; include __DIR__ . '/../layout/icone.php'; ?>
                    <div>
                        <h2>Mensagem recebida.</h2>
                        <p>Um representante responde em até um dia útil, pelo e-mail informado.</p>
                        <a class="link-forte" href="/los-pollos-tech/contato">Enviar outra mensagem</a>
                    </div>
                </div>
            <?php else: ?>
                <form class="formulario" method="POST" action="/los-pollos-tech/contato" data-formulario>
                    <div class="campo">
                        <label for="nome">Nome completo</label>
                        <input id="nome" name="nome" type="text" required maxlength="100">
                    </div>

                    <div class="campo">
                        <label for="email">E-mail para retorno</label>
                        <input id="email" name="email" type="email" required maxlength="150">
                    </div>

                    <div class="campo">
                        <label for="assunto">Assunto</label>
                        <select id="assunto" name="assunto" required>
                            <option value="">Escolha um assunto</option>
                            <optgroup label="Serviços">
                                <?php foreach ($servicos as $s): ?>
                                    <option value="<?= $s['slug'] ?>"<?= $assunto === $s['slug'] ? ' selected' : '' ?>><?= htmlspecialchars($s['nome']) ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                            <optgroup label="Outros">
                                <option value="parcerias">Parcerias e distribuição</option>
                                <option value="trabalhe-conosco"<?= $assunto === 'trabalhe-conosco' ? ' selected' : '' ?>>Trabalhe conosco</option>
                                <option value="imprensa">Imprensa</option>
                                <option value="outro">Outro assunto (discrição garantida)</option>
                            </optgroup>
                        </select>
                    </div>

                    <div class="campo">
                        <label for="mensagem">Mensagem</label>
                        <textarea id="mensagem" name="mensagem" rows="7" required maxlength="2000"></textarea>
                        <div class="campo-rodape">
                            <span class="campo-contador" data-contador>0 / 2000</span>
                        </div>
                    </div>

                    <p class="formulario-privacidade">Usamos seus dados apenas para responder esta mensagem. Eles ficam guardados com a mesma criptografia que oferecemos aos clientes.</p>
                    <button type="submit" class="botao botao-escuro" data-enviar>Enviar mensagem</button>
                </form>
            <?php endif; ?>
        </div>

        <aside class="contato-info" aria-label="Informações da empresa">
            <ul class="info">
                <li><?php $icone = 'pino'; include __DIR__ . '/../layout/icone.php'; ?><div><strong>Sede</strong>Rua Central Sudoeste, 1986<br>Albuquerque, Novo México</div></li>
                <li><?php $icone = 'telefone'; include __DIR__ . '/../layout/icone.php'; ?><div><strong>Telefone</strong>(505) 555-0199<br>Atendimento humano, sem gravação. Oficialmente.</div></li>
                <li><?php $icone = 'envelope'; include __DIR__ . '/../layout/icone.php'; ?><div><strong>E-mail</strong>atendimento@lph-tech.example</div></li>
                <li><?php $icone = 'relogio'; include __DIR__ . '/../layout/icone.php'; ?><div><strong>Horário</strong>Segunda a sábado, das 7h às 22h<br>Centro de operações: 24 horas</div></li>
            </ul>

            <div class="perguntas">
                <h2>Perguntas frequentes</h2>
                <details>
                    <summary>Vocês atendem empresas pequenas?</summary>
                    <p>Sim. Começamos com um único restaurante. Sabemos o valor de quem está começando, e de quem pode crescer junto conosco.</p>
                </details>
                <details>
                    <summary>Posso visitar o centro de operações?</summary>
                    <p>Não. Mas ele pode visitar você, remotamente, a qualquer momento.</p>
                </details>
                <details>
                    <summary>Como funciona a entrega de equipamentos?</summary>
                    <p>Por transportadora própria, em caixas sem identificação externa, sempre deixadas na porta e nunca arremessadas no telhado.</p>
                </details>
                <details>
                    <summary>Vocês emitem nota fiscal?</summary>
                    <p>Sempre. Nossa contabilidade é feita por especialistas que também administram um lava-rápido, então os números fecham com perfeição.</p>
                </details>
            </div>
        </aside>
    </div>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>
