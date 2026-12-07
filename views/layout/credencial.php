<?php if ($nivel == 5): ?>
    <form class="credencial credencial-ativa" method="POST" action="/los-pollos-tech/relatorios/sair">
        <p><?php $icone = 'cadeado'; include __DIR__ . '/icone.php'; ?> Sessão com nível 5 ativa. Tudo o que você abrir fica registrado.</p>
        <button type="submit" class="botao botao-contorno-claro">Encerrar acesso</button>
    </form>
<?php else: ?>
    <form class="credencial" method="POST" action="/los-pollos-tech/relatorios/acesso" data-credencial>
        <label for="credencial">Credencial de diretoria</label>
        <div class="credencial-linha">
            <input id="credencial" name="credencial" type="password" autocomplete="off" maxlength="40" required>
            <button type="submit" class="botao botao-amarelo">Validar credencial</button>
        </div>
        <p class="credencial-dica">Funcionários de nível 5 encontram a credencial nos valores da empresa.</p>
    </form>
<?php endif; ?>
