CREATE DATABASE IF NOT EXISTS los_pollos_tech
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE los_pollos_tech;

SET NAMES utf8mb4;

DROP TABLE IF EXISTS contatos;
DROP TABLE IF EXISTS relatorios;
DROP TABLE IF EXISTS depoimentos;
DROP TABLE IF EXISTS executivos;
DROP TABLE IF EXISTS servicos;
DROP TABLE IF EXISTS marcos;
DROP TABLE IF EXISTS valores;

CREATE TABLE servicos (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  slug           VARCHAR(80)  NOT NULL UNIQUE,
  numero         TINYINT UNSIGNED NOT NULL,
  nome           VARCHAR(120) NOT NULL,
  codinome       VARCHAR(80)  NOT NULL,
  resumo         VARCHAR(255) NOT NULL,
  descricao      TEXT         NOT NULL,
  recursos       TEXT         NOT NULL,
  icone          VARCHAR(30)  NOT NULL,
  metrica_valor  VARCHAR(30)  NOT NULL,
  metrica_rotulo VARCHAR(120) NOT NULL,
  sla            VARCHAR(60)  NOT NULL,
  observacao     VARCHAR(255) NULL,
  ordem          TINYINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE executivos (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  slug          VARCHAR(80)  NOT NULL UNIQUE,
  nome          VARCHAR(120) NOT NULL,
  cargo         VARCHAR(120) NOT NULL,
  departamento  VARCHAR(120) NOT NULL,
  matricula     VARCHAR(20)  NOT NULL,
  nivel_acesso  TINYINT UNSIGNED NOT NULL,
  desde         SMALLINT UNSIGNED NOT NULL,
  iniciais      VARCHAR(3)   NOT NULL,
  icone         VARCHAR(30)  NOT NULL,
  bio           TEXT         NOT NULL,
  citacao       VARCHAR(255) NOT NULL,
  dossie        TEXT         NOT NULL,
  destaque      TINYINT(1)   NOT NULL DEFAULT 0,
  ordem         TINYINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE depoimentos (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  autor      VARCHAR(80)  NOT NULL,
  descricao  VARCHAR(120) NOT NULL,
  texto      TEXT         NOT NULL,
  nota       TINYINT UNSIGNED NOT NULL,
  pedido     VARCHAR(20)  NOT NULL,
  especial   VARCHAR(20)  NULL,
  ordem      TINYINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE relatorios (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  slug          VARCHAR(80)  NOT NULL UNIQUE,
  codigo        VARCHAR(30)  NOT NULL UNIQUE,
  titulo        VARCHAR(120) NOT NULL,
  classificacao VARCHAR(30)  NOT NULL,
  nivel_acesso  TINYINT UNSIGNED NOT NULL,
  status        VARCHAR(40)  NOT NULL,
  departamento  VARCHAR(120) NOT NULL,
  autor         VARCHAR(80)  NOT NULL,
  data_emissao  DATE         NOT NULL,
  paginas       SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  resumo        VARCHAR(255) NOT NULL,
  conteudo      TEXT         NOT NULL,
  ordem         TINYINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE marcos (
  id     INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  ano    SMALLINT UNSIGNED NOT NULL,
  titulo VARCHAR(120) NOT NULL,
  texto  TEXT NOT NULL,
  ordem  TINYINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE valores (
  id        INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nome      VARCHAR(60) NOT NULL,
  descricao VARCHAR(255) NOT NULL,
  ordem     TINYINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE contatos (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nome       VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL,
  assunto    VARCHAR(60)  NOT NULL,
  mensagem   TEXT         NOT NULL,
  ip         VARCHAR(45)  NULL,
  user_agent VARCHAR(255) NULL,
  lido       TINYINT(1)   NOT NULL DEFAULT 0,
  criado_em  DATETIME     NOT NULL,
  INDEX idx_contatos_criado (criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO servicos (slug, numero, nome, codinome, resumo, descricao, recursos, icone, metrica_valor, metrica_rotulo, sla, observacao, ordem) VALUES
('seguranca-da-informacao', 1, 'Segurança da Informação', 'Combo Família',
 'Uma operação inteira protegida por camadas que ninguém de fora consegue enxergar.',
 'Tratamos a segurança da sua empresa como tratamos a nossa: com camadas. Por fora, um atendimento cordial e processos impecáveis. Por dentro, testes de invasão contínuos, controle de acesso por nível de confiança e uma equipe que responde a incidentes antes que eles ganhem nome. Você continua tocando o negócio. Nós cuidamos do que acontece nos fundos.',
 'Testes de invasão contínuos com equipe própria
Políticas de acesso por nível de confiança
Treinamento de funcionários em conduta e discrição
Plano de resposta a incidentes revisado a cada trimestre',
 'escudo', '99,1%', 'das ameaças contidas antes de virarem notícia', 'Resposta em até 15 minutos',
 'A gerência se reserva o direito de recusar clientes que façam perguntas demais.', 1),

('criptografia-de-dados', 2, 'Proteção e Criptografia de Dados', 'Receita Secreta',
 'Criptografia de ponta a ponta com chaves guardadas onde quase ninguém sabe.',
 'Uma boa receita sobrevive décadas porque poucas pessoas a conhecem inteira. Aplicamos o mesmo princípio aos seus dados: criptografia forte em repouso e em trânsito, chaves divididas entre custodiantes diferentes e um cofre físico em instalações que não aparecem em nenhum mapa público. Até nossos técnicos só enxergam a parte que precisam enxergar.',
 'AES-256 em repouso e TLS 1.3 em trânsito
Custódia de chaves dividida entre responsáveis independentes
Tokenização de dados sensíveis de clientes
Descarte certificado de mídias, sem deixar rastros',
 'cadeado', '256 bits', 'de chave. Nem um a menos.', 'Implantação em 10 dias úteis',
 NULL, 2),

('monitoramento-de-sistemas', 3, 'Monitoramento de Sistemas', 'Olhos em Toda Parte',
 'Câmeras, registros e sensores 24 horas por dia. Nós vemos tudo. É para isso que você paga.',
 'Nosso centro de operações acompanha servidores, redes e aplicações sem interrupção, de uma sala sem janelas onde todas as telas convergem para um único monitor principal. Anomalias de comportamento são detectadas em segundos e comunicadas por canal seguro. Nenhum movimento passa despercebido, e nenhum relatório sai sem revisão da diretoria.',
 'Centro de operações 24/7 com analistas dedicados
Alertas em tempo real por canal criptografado
Detecção de anomalias de comportamento de usuários
Relatórios semanais: os públicos e os outros',
 'olho', '24/7', 'de vigilância. Sempre observando.', 'Alertas em menos de 60 segundos',
 NULL, 3),

('infraestrutura-em-nuvem', 4, 'Infraestrutura em Nuvem', 'Céu Azul',
 'Servidores em nuvem com a estabilidade de quem construiu o próprio data center no subsolo.',
 'Combinamos provedores de nuvem pública com instalações próprias climatizadas, ventiladas com filtragem de nível hospitalar e protegidas por acesso biométrico. O resultado é uma infraestrutura que escala sob demanda, isola cada ambiente de cliente e continua de pé mesmo quando o andar de cima pega fogo. Falamos por experiência.',
 'Hospedagem híbrida: nuvem pública e instalações próprias
Escalabilidade sob demanda, sem perguntas
Redundância geográfica no sudoeste americano
Ambientes isolados, ventilados e climatizados',
 'nuvem', '99,99%', 'de disponibilidade contratual', 'Migração assistida em 30 dias',
 'Nossa nuvem é sempre azul. Questão de identidade visual.', 4),

('consultoria-tecnologica', 5, 'Consultoria Tecnológica', 'Plano de Negócios',
 'Diagnóstico, estratégia e execução. Pensamos dez passos à frente para você só dar o próximo.',
 'Antes de qualquer sistema, existe um plano. Nossos consultores mapeiam processos, riscos e pessoas, desenham a arquitetura certa para o seu momento e acompanham a execução de perto. Somos pacientes. Construímos impérios com uma unidade de cada vez e sabemos que a melhor estratégia é aquela que ninguém percebe estar em andamento.',
 'Mapeamento de processos, riscos e dependências
Arquitetura de sistemas sob medida
Avaliação de parceiros, fornecedores e sócios
Planejamento de sucessão: todo império precisa de um',
 'bussola', '10', 'passos à frente da concorrência, em média', 'Diagnóstico inicial em 2 semanas',
 NULL, 5),

('recuperacao-e-auditoria', 6, 'Recuperação e Auditoria de Dados', 'Limpeza Completa',
 'Recuperamos o que foi perdido, auditamos o que foi movido e limpamos o que nunca deveria ter existido.',
 'Discos danificados, servidores comprometidos, transações que ninguém sabe explicar. Nossa equipe forense recupera informações, reconstrói trilhas de auditoria e entrega laudos técnicos que resistem a qualquer escrutínio. Também oferecemos o serviço inverso, para quando o problema é justamente o que ficou registrado. Trabalhamos em parceria com lavanderias e lava-rápidos da região, que entendem bem de limpeza.',
 'Recuperação forense de discos e servidores
Auditoria de trilhas, acessos e transações
Higienização de registros com laudo técnico
Apoio técnico em investigações, de qualquer um dos lados',
 'lupa', '0', 'pontas soltas deixadas para trás', 'Atendimento emergencial em 4 horas',
 'Serviço de limpeza sujeito a análise prévia do departamento jurídico (terceirizado).', 6);

INSERT INTO executivos (slug, nome, cargo, departamento, matricula, nivel_acesso, desde, iniciais, icone, bio, citacao, dossie, destaque, ordem) VALUES
('gustavo-fring', 'Gustavo Fring', 'Fundador e CEO', 'Diretoria Executiva', 'LPH-0001', 5, 1986, 'GF', 'estrela',
 'Empresário chileno radicado em Albuquerque, Gustavo construiu a Los Pollos Hermanos a partir de uma única receita e de uma convicção: confiança se conquista com consistência. Patrocinador de causas comunitárias, presença constante em eventos beneficentes e conhecido por lembrar o nome de cada funcionário. E de cada falha.',
 'Eu guardo minhas melhores ideias à vista de todos. É o único lugar onde ninguém procura.',
 'Nunca levanta a voz. Nunca se atrasa. Mantém uma segunda agenda que não consta neste sistema. Registros anteriores a 1986: <span class="tarja tarja-fixa" title="Removido por ordem da diretoria">█████████████████████</span>. Restrição alimentar: não come o próprio produto.',
 1, 1),

('walter-white', 'Walter White', 'Diretor de Pesquisa e Desenvolvimento', 'P&D e Laboratório', 'LPH-0047', 4, 2009, 'WW', 'frasco',
 'Ex-professor de química do ensino médio, cofundador de uma empresa de tecnologia que ficou bilionária depois que ele saiu. Walter chegou como consultor temporário e se tornou indispensável, fato que faz questão de lembrar em todas as reuniões. É o responsável pelo padrão de pureza que virou a assinatura da empresa.',
 'Química é o estudo da transformação. Eu prefiro chamar de estudo do controle.',
 'Pseudônimo operacional: <button type="button" class="tarja" data-tarja aria-label="Trecho censurado. Ativar para revelar."><span class="tarja-texto">Heisenberg</span></button>. Usa chapéu em visitas de campo. Ego classificado como risco de nível 4. Não aceita ser chamado de consultor. Alergia declarada: a sócios.',
 1, 2),

('mike-ehrmantraut', 'Mike Ehrmantraut', 'Diretor de Segurança', 'Segurança Corporativa', 'LPH-0003', 5, 2002, 'ME', 'escudo',
 'Ex-policial da Filadélfia com décadas de experiência em resolver problemas antes que eles tenham nome. Mike supervisiona segurança física, investigações internas e tudo aquilo que preferimos não colocar por escrito. Também é, segundo pesquisa interna, o avô mais dedicado da empresa.',
 'Em segurança não existe meia medida. Ou o problema foi resolvido, ou ele ainda é um problema.',
 'Prefere trabalhar sozinho. Desconfia de todos, inclusive deste sistema. Ponto fraco conhecido: a neta. Ponto forte conhecido: todo o resto. Histórico na Filadélfia: <span class="tarja tarja-fixa" title="Removido por ordem da diretoria">███████████████████████████</span>.',
 1, 3),

('jesse-pinkman', 'Jesse Pinkman', 'Especialista em Operações', 'Operações de Campo', 'LPH-0048', 2, 2009, 'JP', 'engrenagem',
 'Jovem talento com experiência prática e pouco apreço por formalidades. Jesse domina processos de produção como poucos e tem um instinto para pessoas que nenhum treinamento ensina. Ainda em fase de adaptação à cultura corporativa, especialmente ao código de vestimenta.',
 'Tô seguindo o protocolo, sério. Quase todo.',
 'Assiduidade irregular. Desempenho técnico excepcional quando supervisionado pelo diretor de P&amp;D. Habilidade registrada: marcenaria (fez uma caixa de madeira notável). Recomenda-se não deixá-lo sozinho com o orçamento.',
 0, 4),

('lydia-rodarte-quayle', 'Lydia Rodarte-Quayle', 'Diretora de Logística e Relações Corporativas', 'Logística Global', 'LPH-0112', 4, 2007, 'LR', 'globo',
 'Executiva de logística vinda da Madrigal Elektromotoren, Lydia coordena cadeias de suprimento internacionais com precisão de planilha. Detalhista, meticulosa e permanentemente ansiosa, garante que cada carga chegue ao destino e que ninguém pergunte o que havia dentro.',
 'Eu odeio surpresas. Por isso planejo todas elas com antecedência.',
 'Sempre de salto, nunca de rastro. Exige reuniões em mesas separadas. Adoçante: só stevia. Armazém de Houston: <button type="button" class="tarja" data-tarja aria-label="Trecho censurado. Ativar para revelar."><span class="tarja-texto">inventário com divergências</span></button>. Quantidade de barris extraviados: <span class="tarja tarja-fixa" title="Removido por ordem da diretoria">█████████████</span>.',
 0, 5),

('saul-goodman', 'Saul Goodman', 'Consultor Jurídico Externo', 'Jurídico (terceirizado)', 'LPH-EXT-01', 1, 2008, 'SG', 'balanca',
 'Advogado com escritório em um centro comercial e uma capacidade rara de encontrar saídas onde os outros veem paredes. Saul não é funcionário, oficialmente. Atende por telefone, por anúncio na TV local e, em situações extremas, por meio de um técnico em conserto de aspiradores.',
 'Toda situação tem uma saída. Algumas só custam um pouco mais.',
 'Nome de batismo diferente do nome comercial. Mantém contato com um especialista em realocações que trabalha com aspiradores de pó. Honorários: <button type="button" class="tarja" data-tarja aria-label="Trecho censurado. Ativar para revelar."><span class="tarja-texto">pagos em espécie</span></button>. Escritório: decoração questionável, coluna grega inclusa.',
 0, 6);

INSERT INTO depoimentos (autor, descricao, texto, nota, pedido, especial, ordem) VALUES
('Hank S.', 'Agente federal, Albuquerque',
 'Tentei auditar essa empresa durante meses. Tudo limpo, tudo documentado, tudo no lugar. Limpo demais, se querem minha opinião. Mas admito: o frango é excelente.',
 4, '#0451', NULL, 1),
('Skyler W.', 'Contadora e sócia de um lava-rápido',
 'Como alguém que vive de números, posso afirmar: nunca vi uma operação tão bem organizada. Nem tão difícil de explicar para a Receita.',
 5, '#0727', NULL, 2),
('Hector S.', 'Conselheiro emérito',
 'Depoimento transmitido por sinal sonoro. Toque no sino para ouvir. Tradução: inconclusiva.',
 1, '#0001', 'sino', 3),
('Gale B.', 'Pesquisador de laboratório',
 'Equipamentos de primeira, ambiente impecável e uma máquina de café que eu mesmo calibrei. Meu único arrependimento é ter saído da empresa tão cedo.',
 5, '#1999', NULL, 4),
('Ted B.', 'Empresário do setor de fabricação',
 'Recuperaram registros contábeis que eu jurava ter apagado. Serviço impressionante. Pensando melhor, preferia que não tivessem recuperado.',
 3, '#0310', NULL, 5),
('Huell B.', 'Segurança pessoal autônomo',
 'Muito confortável.',
 5, '#0088', NULL, 6);

INSERT INTO marcos (ano, titulo, texto, ordem) VALUES
(1986, 'A primeira fritadeira',
 'Gustavo Fring abre o primeiro restaurante em Albuquerque, ao lado de um sócio que ele chamava de irmão. A receita veio do Chile. A fachada amarela virou ponto de referência na cidade.', 1),
(1998, 'Catorze unidades e uma frota',
 'A rede chega a catorze restaurantes no sudoeste e monta sua própria logística de distribuição: caminhões refrigerados que nunca atrasam e nunca são parados.', 2),
(2007, 'Sócios alemães',
 'A Madrigal Elektromotoren, conglomerado com sede em Hannover, torna-se acionista. Com ela vêm cadeias de suprimento globais e uma diretora de logística muito pontual.', 3),
(2009, 'O andar de baixo',
 'Inauguramos um centro técnico construído sob uma lavanderia industrial parceira. Ventilação de nível hospitalar, equipamentos importados e nenhuma visita guiada.', 4),
(2010, 'Nasce a Los Pollos Hermanos Tech',
 'A operação técnica se torna uma unidade de negócio própria, dedicada a segurança digital, proteção de dados e monitoramento. O padrão de 99,1% passa a ser contratual.', 5),
(2011, 'Reestruturação',
 'Após um incidente amplamente noticiado em uma casa de repouso, a empresa passou por uma reorganização interna. A diretoria informa que a liderança segue firme e recomenda não acreditar em tudo o que se lê.', 6),
(2026, 'Hoje',
 'Atendemos clientes em três continentes, com um padrão de pureza nos dados que a concorrência continua tentando copiar. Sem sucesso.', 7);

INSERT INTO valores (nome, descricao, ordem) VALUES
('Compromisso', 'Cumprimos o que prometemos, no prazo combinado. Não existe segunda chance para a primeira impressão, nem para a segunda falha.', 1),
('Rigor', 'Cada processo é medido, pesado e repetido até atingir o padrão. Abaixo de 99% não sai pela porta.', 2),
('Integridade', 'A aparência de integridade é inegociável.', 3),
('Sigilo', 'O que acontece dentro da empresa permanece dentro da empresa. E abaixo dela.', 4),
('Tradição', 'Uma receita de família preservada há décadas. Algumas coisas não mudam, e algumas pessoas também não.', 5),
('Agilidade', 'Problemas são resolvidos antes de chegar à sua mesa. Você nunca saberá que eles existiram.', 6),
('Lealdade', 'Valorizamos quem está conosco. E lembramos, com precisão, de quem não está.', 7);

INSERT INTO relatorios (slug, codigo, titulo, classificacao, nivel_acesso, status, departamento, autor, data_emissao, paginas, resumo, conteudo, ordem) VALUES
('protocolo-pollos', 'LPH-PP-001', 'Protocolo Pollos', 'Uso interno', 1, 'Em vigor', 'Operações de Restaurante', 'G. Fring', '2008-03-14', 4,
 'Padrões de atendimento, higiene e conduta para todas as unidades. Leitura obrigatória para novos funcionários.',
 '<h2>1. Objetivo</h2><p>Este protocolo define o padrão de excelência esperado em todas as unidades Los Pollos Hermanos e em suas subsidiárias. Cada cliente deve ser recebido como família. Cada funcionário deve agir como se estivesse sendo observado, porque está.</p><h2>2. Higiene e manuseio</h2><ul><li>Fritadeiras higienizadas ao fim de cada turno, sem exceções.</li><li>Baldes de empanado recebidos do distribuidor são abertos exclusivamente por pessoal autorizado.</li><li>Nenhum contêiner de entrega deve ser pesado, inspecionado ou fotografado por funcionários do salão.</li><li>O freezer da unidade 1 permanece trancado. A chave fica com <button type="button" class="tarja" data-tarja aria-label="Trecho censurado. Ativar para revelar."><span class="tarja-texto">o gerente regional</span></button>.</li></ul><h2>3. Conduta</h2><p>Uniformes passados, cabelo preso, sorriso obrigatório. Perguntas sobre os caminhões de entrega devem ser encaminhadas à gerência regional, que as encaminhará a <span class="tarja tarja-fixa" title="Removido por ordem da diretoria">█████████████</span>. Nenhum funcionário deve comentar sobre reuniões realizadas nos fundos após o expediente.</p><h2>4. Disposições finais</h2><p>O descumprimento deste protocolo resultará em ação disciplinar proporcional. A diretoria lembra que ninguém é insubstituível e que as câmeras do salão gravam em alta definição.</p><blockquote>Novos gerentes: o estilete da cozinha é ferramenta de trabalho. Apenas de trabalho. — G.F.</blockquote>', 1),

('relatorio-madrigal', 'LPH-MDG-2007', 'Relatório Madrigal', 'Confidencial', 2, 'Em auditoria', 'Logística e Relações Corporativas', 'L. Rodarte-Quayle', '2007-11-02', 12,
 'Integração logística com a Madrigal Elektromotoren GmbH e mapeamento das rotas de distribuição internacional.',
 '<h2>Sumário executivo</h2><p>A parceria com a Madrigal Elektromotoren GmbH, sede em Hannover, permite à Los Pollos Hermanos acessar uma cadeia de suprimentos presente em mais de quarenta países. A Madrigal atua em equipamentos industriais, varejo de fast food e outras linhas de negócio que <button type="button" class="tarja" data-tarja aria-label="Trecho censurado. Ativar para revelar."><span class="tarja-texto">não constam no relatório anual</span></button>.</p><h2>Rotas e armazenagem</h2><ul><li>Armazém principal: Houston, Texas. Inventário auditado mensalmente, por nós mesmos.</li><li>Transporte terrestre em caminhões refrigerados identificados como carga alimentícia.</li><li>Cada lote recebe um código de rastreio correto. Alguns códigos são mais corretos que outros.</li><li>Insumos especiais chegam em barris lacrados, registrados como <span class="tarja tarja-fixa" title="Removido por ordem da diretoria">███████████████████</span>.</li></ul><h2>Protocolo de reuniões</h2><p>Encontros presenciais entre representantes devem ocorrer em cafeterias públicas, em mesas separadas, com o mínimo de contato visual. Bolsas não devem ser colocadas sobre a mesa. Celulares ficam desligados. A representante da Madrigal solicita que o chá seja servido com stevia.</p><h2>Riscos identificados</h2><p>Uma auditoria externa poderia identificar <button type="button" class="tarja" data-tarja aria-label="Trecho censurado. Ativar para revelar."><span class="tarja-texto">divergências de inventário no armazém de Houston</span></button>. Recomenda-se que a auditoria externa não ocorra. Caso ocorra, recomenda-se que o auditor seja <span class="tarja tarja-fixa" title="Removido por ordem da diretoria">███████████</span>.</p><blockquote>Por favor, destruam este documento depois de ler. Estou falando sério. — L.R.Q.</blockquote>', 2),

('operacao-blue-sky', 'LPH-OBS-0991', 'Operação Blue Sky', 'Secreto', 3, 'Ativa', 'Pesquisa e Desenvolvimento', 'W. White', '2009-08-17', 7,
 'O padrão de qualidade 99,1%: metodologia, resultados e a origem da assinatura azul do produto principal.',
 '<h2>Contexto</h2><p>A Operação Blue Sky estabelece o padrão de pureza que se tornou a marca registrada da empresa. Nossos dados, e apenas os dados, conforme orientação expressa do departamento jurídico, atingem consistentemente 99,1% de integridade. Nenhum concorrente chegou perto desse número.</p><h2>A assinatura azul</h2><p>Durante os testes de qualidade, observou-se que o produto final apresentava uma tonalidade azul característica. A diretoria decidiu transformar a particularidade em identidade visual: daí a paleta oficial da empresa. O diretor de P&amp;D insiste que a cor é uma prova de excelência e que ela <button type="button" class="tarja" data-tarja aria-label="Trecho censurado. Ativar para revelar."><span class="tarja-texto">não deve ser alterada sob hipótese nenhuma</span></button>.</p><h2>Resultados do último ciclo</h2><ul><li>Pureza média dos lotes: 99,1%.</li><li>Lotes reprovados: zero. Os reprovados foram <span class="tarja tarja-fixa" title="Removido por ordem da diretoria">███████████</span>.</li><li>Concorrentes que tentaram replicar o método: 3. Resultado médio obtido por eles: 70%.</li><li>Clientes que reclamaram da cor: 1. Ele mudou de ideia.</li></ul><h2>Observação da diretoria</h2><p>O sucesso desta operação gerou um efeito colateral inesperado: o diretor de P&amp;D passou a assinar documentos internos com outro nome. O assunto foi encaminhado à Segurança Corporativa. Ver Projeto Heisenberg.</p><blockquote>99,1 não é uma meta. É o mínimo aceitável. — W.W.</blockquote>', 3),

('projeto-heisenberg', 'LPH-PH-0004', 'Projeto Heisenberg', 'Ultrassecreto', 4, 'Sob investigação', 'Segurança Corporativa', 'M. Ehrmantraut', '2010-02-09', 5,
 'Investigação interna sobre uma identidade paralela que opera dentro do departamento de P&D.',
 '<h2>Resumo</h2><p>Um nome começou a circular entre distribuidores independentes do sudoeste: Heisenberg. Não existe funcionário com esse nome na folha de pagamento. Existe, porém, um chapéu.</p><h2>Evidências reunidas</h2><ul><li>Um retrato falado em posse de agentes federais, considerado genérico demais pelo próprio departamento que o produziu.</li><li>Óculos escuros e cavanhaque observados em duas reuniões que não constavam na agenda oficial.</li><li>Uma dedicatória assinada apenas com as iniciais W.W., encontrada em um livro de poesia no apartamento de um ex-pesquisador do laboratório.</li><li>Um aumento súbito de confiança do investigado durante reuniões de diretoria. Classificado como sintoma.</li></ul><h2>Avaliação de risco</h2><p>Ego: elevado. Lealdade: condicional. Talento: insubstituível, por enquanto. Probabilidade de o investigado acreditar que ninguém percebeu: alta.</p><h2>Recomendação</h2><p>Monitorar sem confrontar. Treinar discretamente um <button type="button" class="tarja" data-tarja aria-label="Trecho censurado. Ativar para revelar."><span class="tarja-texto">substituto com o mesmo método</span></button>. Em caso de falha do plano anterior, aplicar <span class="tarja tarja-fixa" title="Removido por ordem da diretoria">█████████████████</span>.</p><blockquote>Ele acha que ninguém percebeu. Todo mundo percebeu. — M.E.</blockquote>', 4),

('projeto-superlab', 'LPH-SL-0001', 'Projeto Superlab', 'Ultrassecreto', 5, 'Encerrado por incêndio', 'Diretoria Executiva', 'G. Fring', '2009-01-05', 3,
 'Especificações das instalações técnicas subterrâneas. Acesso exclusivo da diretoria.',
 '<h2>Localização</h2><p>Sob a Lavandería Brillante, lavanderia industrial parceira em Albuquerque. Acesso por elevador de carga atrás de um rack de uniformes. Endereço registrado: <span class="tarja tarja-fixa" title="Removido por ordem da diretoria">████████</span>. Funcionários da lavanderia acreditam que o elevador leva ao depósito de produtos químicos de limpeza. Tecnicamente, não estão errados.</p><h2>Especificações</h2><ul><li>Profundidade: suficiente.</li><li>Ventilação: filtragem de nível hospitalar, com saída disfarçada no sistema de exaustão das secadoras.</li><li>Equipamentos: importados da Alemanha via Madrigal, todos novos, todos registrados em nome de outra empresa.</li><li>Câmeras: em todos os ângulos, transmitindo para um único monitor, no escritório de um único homem.</li><li>Equipe autorizada: dois técnicos. Atualmente: <button type="button" class="tarja" data-tarja aria-label="Trecho censurado. Ativar para revelar."><span class="tarja-texto">um e meio</span></button>.</li></ul><h2>Incidentes registrados</h2><p>Contaminação por inseto: 1 ocorrência. Tempo de produção perdido: um turno inteiro. O diretor de P&amp;D recusou-se a retomar o trabalho até que o inseto fosse eliminado. O inseto resistiu por várias horas. Medidas preventivas adotadas: nenhuma, porque o inseto nunca foi encontrado.</p><h2>Situação atual</h2><p>As instalações foram <button type="button" class="tarja" data-tarja aria-label="Trecho censurado. Ativar para revelar."><span class="tarja-texto">encerradas após um incêndio de origem acidental</span></button>. Os registros finais foram <span class="tarja tarja-fixa" title="Removido por ordem da diretoria">██████████</span>. Se você está lendo este documento, a diretoria gostaria muito de saber como conseguiu a credencial.</p><blockquote>Algo ainda zumbe aqui embaixo. — anotação sem assinatura</blockquote>', 5);
