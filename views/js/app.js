const caixaAvisos = document.querySelector('[data-avisos]');

function avisar(titulo, texto, textoBotao, acaoBotao) {
    if (!caixaAvisos) {
        return;
    }

    const aviso = document.createElement('div');
    aviso.className = 'aviso-flutuante';

    const forte = document.createElement('strong');
    forte.textContent = titulo;
    aviso.appendChild(forte);

    const span = document.createElement('span');
    span.textContent = texto;
    aviso.appendChild(span);

    function fecharAviso() {
        aviso.classList.add('saindo');
        setTimeout(function () {
            aviso.remove();
        }, 260);
    }

    if (textoBotao) {
        const botao = document.createElement('button');
        botao.type = 'button';
        botao.textContent = textoBotao;
        botao.addEventListener('click', function () {
            acaoBotao();
            fecharAviso();
        });
        aviso.appendChild(botao);
    }

    caixaAvisos.appendChild(aviso);

    if (textoBotao) {
        setTimeout(fecharAviso, 7000);
    } else {
        setTimeout(fecharAviso, 4200);
    }
}


const botaoMenu = document.querySelector('[data-menu-botao]');
const menu = document.querySelector('[data-menu]');

if (botaoMenu && menu) {
    botaoMenu.addEventListener('click', function () {
        menu.classList.toggle('aberto');
        const textoBotao = botaoMenu.querySelector('.visualmente-oculto');

        if (menu.classList.contains('aberto')) {
            botaoMenu.setAttribute('aria-expanded', 'true');
            textoBotao.textContent = 'Fechar menu';
        } else {
            botaoMenu.setAttribute('aria-expanded', 'false');
            textoBotao.textContent = 'Abrir menu';
        }
    });
}


const placa = document.querySelector('[data-placa]');
let usandoToque = false;

function moverLanterna(x, y) {
    placa.style.setProperty('--x', x + 'px');
    placa.style.setProperty('--y', y + 'px');
    placa.style.setProperty('--r', placa.offsetWidth * 0.35 + 'px');
}

if (placa) {
    placa.addEventListener('mousemove', function (e) {
        if (usandoToque) {
            return;
        }
        const caixa = placa.getBoundingClientRect();
        placa.classList.add('lanterna-ativa');
        moverLanterna(e.clientX - caixa.left - 9, e.clientY - caixa.top - 9);
    });

    placa.addEventListener('mouseleave', function () {
        placa.classList.remove('lanterna-ativa');
        placa.style.setProperty('--r', '0px');
    });

    placa.addEventListener('touchstart', function (e) {
        usandoToque = true;
        const caixa = placa.getBoundingClientRect();
        const toque = e.touches[0];
        placa.classList.toggle('lanterna-ativa');

        if (placa.classList.contains('lanterna-ativa')) {
            moverLanterna(toque.clientX - caixa.left - 9, toque.clientY - caixa.top - 9);
        } else {
            placa.style.setProperty('--r', '0px');
        }
    }, { passive: true });

    setTimeout(function () {
        placa.style.setProperty('--r', placa.offsetWidth * 0.35 + 'px');
    }, 700);

    setTimeout(function () {
        if (!placa.classList.contains('lanterna-ativa')) {
            placa.style.setProperty('--r', '0px');
        }
    }, 2300);
}


const telaHeisenberg = document.querySelector('[data-heisenberg]');
let digitado = '';

function abrirHeisenberg() {
    telaHeisenberg.hidden = false;
    document.body.style.overflow = 'hidden';

    const chuva = telaHeisenberg.querySelector('.heisenberg-cristais');
    chuva.innerHTML = '';

    for (let i = 0; i < 40; i++) {
        const cristal = document.createElement('i');
        cristal.style.left = Math.random() * 100 + '%';
        cristal.style.animationDuration = 2.5 + Math.random() * 3 + 's';
        cristal.style.animationDelay = Math.random() * 2 + 's';
        chuva.appendChild(cristal);
    }

    telaHeisenberg.querySelector('[data-fechar-heisenberg]').focus();
}

function fecharHeisenberg() {
    telaHeisenberg.hidden = true;
    document.body.style.overflow = '';
}

if (telaHeisenberg) {
    telaHeisenberg.querySelector('[data-fechar-heisenberg]').addEventListener('click', fecharHeisenberg);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            fecharHeisenberg();
            if (menu) {
                menu.classList.remove('aberto');
            }
            return;
        }

        const campo = e.target.tagName;
        if (campo === 'INPUT' || campo === 'TEXTAREA' || campo === 'SELECT') {
            return;
        }

        if (e.key.length === 1) {
            digitado = digitado + e.key.toLowerCase();
            digitado = digitado.slice(-10);
        }

        if (digitado === 'heisenberg') {
            digitado = '';
            abrirHeisenberg();
        }
    });
}


const logo = document.querySelector('[data-logo]');
let cliquesLogo = 0;
let esperaLogo;

function alternarSubsolo() {
    document.documentElement.classList.toggle('subsolo');

    if (document.documentElement.classList.contains('subsolo')) {
        localStorage.setItem('lph-subsolo', '1');
        avisar('Você desceu ao nível -2.', 'Não deveria estar aqui embaixo. A ventilação é boa, pelo menos.', 'Voltar à superfície', alternarSubsolo);
    } else {
        localStorage.setItem('lph-subsolo', '0');
        avisar('De volta à superfície.', 'Fachada restaurada. Ninguém viu nada.');
    }
}

if (logo) {
    logo.addEventListener('click', function (e) {
        e.preventDefault();
        cliquesLogo++;
        clearTimeout(esperaLogo);

        if (cliquesLogo === 5) {
            cliquesLogo = 0;
            alternarSubsolo();
            return;
        }

        esperaLogo = setTimeout(function () {
            if (cliquesLogo < 3) {
                window.location.href = logo.href;
            }
            cliquesLogo = 0;
        }, 380);
    });
}


const tarjas = document.querySelectorAll('[data-tarja]');
let tarjaAvisada = false;

tarjas.forEach(function (tarja) {
    tarja.addEventListener('click', function () {
        tarja.classList.add('revelada');

        if (!tarjaAvisada) {
            tarjaAvisada = true;
            avisar('Tentativa de leitura registrada.', 'A Segurança Corporativa foi informada de que você removeu uma tarja.');
        }
    });
});


const crachas = document.querySelectorAll('[data-cracha]');

crachas.forEach(function (cracha) {
    const botao = cracha.querySelector('[data-virar]');
    const verso = cracha.querySelector('.cracha-verso');

    botao.addEventListener('click', function () {
        if (verso.hidden) {
            verso.hidden = false;
            botao.textContent = 'Ver crachá';
            botao.setAttribute('aria-expanded', 'true');
        } else {
            verso.hidden = true;
            botao.textContent = 'Ver dossiê';
            botao.setAttribute('aria-expanded', 'false');
        }

        cracha.classList.remove('virado');
        setTimeout(function () {
            cracha.classList.add('virado');
        }, 10);
    });
});


const sinos = document.querySelectorAll('[data-sino]');
const atas = ['Um toque registrado em ata.', 'Dois toques. A proposta foi rejeitada.', 'Três toques. Ninguém sabe o que significa.', 'O conselheiro parece irritado.'];
let toques = 0;

function tocarSino() {
    const audio = new AudioContext();
    const som = audio.createOscillator();
    const volume = audio.createGain();

    som.frequency.value = 1318;
    volume.gain.setValueAtTime(0.25, audio.currentTime);
    volume.gain.exponentialRampToValueAtTime(0.001, audio.currentTime + 1.4);

    som.connect(volume);
    volume.connect(audio.destination);
    som.start();
    som.stop(audio.currentTime + 1.5);
}

sinos.forEach(function (sino) {
    sino.addEventListener('click', function () {
        tocarSino();

        sino.classList.remove('tocando');
        setTimeout(function () {
            sino.classList.add('tocando');
        }, 10);

        if (toques < atas.length) {
            avisar('Ding.', atas[toques]);
        } else {
            avisar('Ding.', atas[atas.length - 1]);
        }
        toques++;
    });
});


const log = document.querySelector('[data-log]');

if (log) {
    const eventos = [
        { texto: 'Backup criptografado concluído: 4,2 TB.', alerta: false },
        { texto: 'Câmera 12 reposicionada para o estacionamento.', alerta: false },
        { texto: 'Caminhão 7 chegou ao centro de distribuição.', alerta: false },
        { texto: 'Pureza do lote verificada: 99,1%.', alerta: false },
        { texto: 'Login de diretoria: nível 5, acesso concedido.', alerta: false },
        { texto: 'Tentativa de acesso externo bloqueada. Origem: escritório federal.', alerta: true },
        { texto: 'Lavanderia: ciclo de secagem iniciado. Exaustão em 100%.', alerta: false },
        { texto: 'Movimento detectado no corredor B. Câmeras desligadas.', alerta: true },
        { texto: 'Relatório semanal enviado à diretoria.', alerta: false },
        { texto: 'Inseto detectado no setor 3. Equipe de P&D paralisada.', alerta: true }
    ];
    let posicao = 0;
    let horario = new Date();
    horario.setHours(6, 0, 30);

    setInterval(function () {
        const evento = eventos[posicao % eventos.length];
        posicao++;
        horario = new Date(horario.getTime() + 4000 + Math.random() * 9000);

        const linha = document.createElement('li');
        if (evento.alerta) {
            linha.className = 'alerta';
        }

        const hora = document.createElement('time');
        hora.textContent = horario.toTimeString().slice(0, 8);
        linha.appendChild(hora);
        linha.append(' ' + evento.texto);
        log.appendChild(linha);

        if (log.children.length > 7) {
            log.firstElementChild.remove();
        }
    }, 2600);
}


const filtros = document.querySelector('[data-filtros]');

if (filtros) {
    const botoesFiltro = filtros.querySelectorAll('[data-filtro]');
    const pastas = document.querySelectorAll('.pasta');
    const vazio = document.querySelector('[data-filtros-vazio]');

    botoesFiltro.forEach(function (botao) {
        botao.addEventListener('click', function () {
            botoesFiltro.forEach(function (outro) {
                outro.setAttribute('aria-pressed', 'false');
            });
            botao.setAttribute('aria-pressed', 'true');

            const filtro = botao.dataset.filtro;
            let quantas = 0;

            pastas.forEach(function (pasta) {
                if (filtro === 'todos' || pasta.dataset.classe === filtro) {
                    pasta.hidden = false;
                    quantas++;
                } else {
                    pasta.hidden = true;
                }
            });

            if (vazio) {
                vazio.hidden = quantas > 0;
            }
        });
    });
}


const formulario = document.querySelector('[data-formulario]');

if (formulario) {
    const contador = formulario.querySelector('[data-contador]');
    const mensagem = formulario.elements['mensagem'];

    mensagem.addEventListener('input', function () {
        contador.textContent = mensagem.value.length + ' / 2000';
    });
}

const botaoImprimir = document.querySelector('[data-imprimir]');
if (botaoImprimir) {
    botaoImprimir.addEventListener('click', function () {
        window.print();
    });
}


const mosca = document.querySelector('[data-mosca]');

if (mosca) {
    mosca.parentElement.style.position = 'relative';

    const voo = setInterval(function () {
        mosca.style.left = 5 + Math.random() * 85 + '%';
        mosca.style.top = 5 + Math.random() * 85 + '%';
    }, 1500);

    mosca.addEventListener('click', function () {
        clearInterval(voo);
        mosca.classList.add('eliminada');
        avisar('Contaminação eliminada.', 'A produção pode ser retomada. O diretor de P&D agradece, mas não vai admitir.');
    });
}


console.log('%cLos Pollos Hermanos Tech', 'font-size: 22px; font-weight: bold; color: #0B2545; background: #FFC425; padding: 6px 12px;');
console.log('%cAbrir o console de um site de segurança não é exatamente discreto.\nSe você procura a credencial do arquivo, ela está pendurada na parede de cada unidade. Leia nossos valores de cima para baixo.\n— G.F.', 'color: #4CC9F0; font-size: 13px;');
