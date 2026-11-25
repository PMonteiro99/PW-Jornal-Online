<?php

/*
 * Conteúdo demonstrativo do Jornal Online (usado por 2026-11-25_conteudo_demo.php).
 *
 * Todas as notícias descrevem cenários FICTÍCIOS passados no município inventado de
 * Ribeira Alta: não há factos, declarações ou números atribuídos a pessoas ou instituições reais.
 * Ordem: da mais antiga para a mais recente (os IDs ficam pela mesma ordem das datas).
 * As imagens estão em public/assets/images/news/ (créditos em CREDITS.md).
 */

const AVISO_DEMO = 'Conteúdo demonstrativo: os factos, pessoas, entidades e locais referidos nesta notícia são fictícios.';

return [
    [
        'category' => 'Economia',
        'published_at' => '2026-11-15 09:30:00',
        'image' => 'assets/images/news/economia-mercado-municipal.jpg',
        'title' => 'Mercado municipal de Ribeira Alta reabre após obras e atrai novos produtores locais',
        'summary' => 'Depois de catorze meses fechado, o mercado reabriu com bancas renovadas, horário alargado ao sábado à tarde e uma lista de espera de agricultores que querem vender diretamente ao consumidor.',
        'content' => <<<'TXT'
O mercado municipal de Ribeira Alta voltou a abrir portas esta semana, depois de catorze meses de obras que substituíram a cobertura, renovaram as bancas e criaram uma zona de cargas e descargas nas traseiras do edifício. Logo na primeira manhã, a afluência obrigou a organizar fila à entrada da nave central.

A principal novidade está do lado de quem vende. Das quarenta bancas disponíveis, onze foram atribuídas a produtores que nunca tinham tido espaço no mercado, sobretudo pequenos horticultores das freguesias do interior do concelho. A autarquia reduziu a taxa mensal para quem venda produção própria, uma medida pensada para trazer de volta quem tinha trocado o mercado pela venda à beira da estrada.

O horário também mudou. Às terças, quintas e sábados de manhã juntam-se agora as tardes de sábado, uma reivindicação antiga de quem trabalha durante a semana. Os comerciantes mais antigos olham para a mudança com alguma cautela, porque receiam que a afluência se disperse em vez de crescer.

Para os novos vendedores, o desafio é outro: garantir produção regular ao longo do ano. Vários admitem que o inverno será o verdadeiro teste, quando a oferta de hortícolas diminui e a concorrência das grandes superfícies se faz sentir com mais força.

A câmara pretende avaliar o funcionamento do novo modelo ao fim de seis meses. Há já uma lista de espera com nove candidatos para as bancas que venham a ficar livres.

TXT . "\n" . AVISO_DEMO, // heredoc já termina em "\n": fica uma linha em branco (parágrafo próprio)
    ],
    [
        'category' => 'Desporto',
        'published_at' => '2026-11-16 11:15:00',
        'image' => 'assets/images/news/desporto-meia-maratona.jpg',
        'title' => 'Meia maratona de Ribeira Alta muda de percurso e passa a terminar junto ao rio',
        'summary' => 'A prova de março troca a meta da praça central pela nova marginal ribeirinha. O traçado fica mais plano, mas obriga a cortar duas pontes ao trânsito durante a manhã.',
        'content' => <<<'TXT'
A meia maratona de Ribeira Alta vai ter um percurso novo na próxima edição, marcada para março. A organização confirmou que a meta deixa a praça central, onde esteve desde a primeira prova, e passa para a marginal ribeirinha inaugurada no verão.

O novo traçado elimina a subida da avenida principal, que todos os anos era apontada pelos atletas como o ponto mais duro da corrida. Com menos desnível acumulado, a prova torna-se mais rápida e mais acessível a quem se estreia na distância dos 21 quilómetros.

A mudança tem um custo para quem vive na cidade. Durante cerca de quatro horas, as duas pontes que ligam as margens vão estar fechadas ao trânsito, e os autocarros urbanos seguirão um desvio pela variante norte. A organização promete divulgar os horários de corte com um mês de antecedência.

Para os clubes de atletismo locais, a alteração era esperada. A marginal oferece mais espaço para a zona de chegada, para os abastecimentos e para o público, que na praça central se acumulava em passeios estreitos.

As inscrições abrem em dezembro. A organização vai manter a prova de dez quilómetros e a caminhada solidária, que partem do mesmo local meia hora depois da meia maratona.

TXT . "\n" . AVISO_DEMO, // heredoc já termina em "\n": fica uma linha em branco (parágrafo próprio)
    ],
    [
        'category' => 'Tecnologia',
        'published_at' => '2026-11-17 08:45:00',
        'image' => 'assets/images/news/tecnologia-bibliotecas-portateis.jpg',
        'title' => 'Bibliotecas municipais passam a emprestar portáteis e kits de robótica',
        'summary' => 'Com o cartão de leitor, qualquer residente pode levar para casa um computador portátil por duas semanas. Os kits de robótica destinam-se a escolas e associações juvenis.',
        'content' => <<<'TXT'
As três bibliotecas municipais de Ribeira Alta passaram a emprestar computadores portáteis, tal como já faziam com livros e filmes. Basta ter o cartão de leitor em dia para levar um equipamento para casa durante duas semanas, com possibilidade de renovação se não houver reservas.

O serviço arranca com trinta portáteis recondicionados, todos com um sistema operativo livre, processador de texto, folha de cálculo e navegador. Os equipamentos são reiniciados a cada devolução, para que nenhum documento ou palavra-passe passe de um utilizador para o seguinte.

A procura nos primeiros dias veio sobretudo de estudantes do secundário e de adultos à procura de emprego, que precisam de preencher candidaturas e preparar currículos. As bibliotecas vão também reforçar as sessões de apoio digital às quartas-feiras à tarde.

Além dos portáteis, a rede de bibliotecas disponibiliza doze kits de robótica educativa. Estes kits só podem ser requisitados por escolas, associações juvenis e centros de atividades de tempos livres, e vêm acompanhados de fichas de atividades em português.

As bibliotecas admitem alargar o número de equipamentos se a lista de espera se mantiver. Para já, a reserva pode ser feita ao balcão ou por telefone.

TXT . "\n" . AVISO_DEMO, // heredoc já termina em "\n": fica uma linha em branco (parágrafo próprio)
    ],
    [
        'category' => 'Política',
        'published_at' => '2026-11-18 14:20:00',
        'image' => 'assets/images/news/politica-orcamento-participativo.jpg',
        'title' => 'Orçamento participativo bate recorde de propostas apresentadas por jovens',
        'summary' => 'Quase metade das ideias submetidas este ano em Ribeira Alta veio de pessoas com menos de 30 anos. Espaços de estudo, ciclovias e melhores transportes noturnos lideram os temas.',
        'content' => <<<'TXT'
O orçamento participativo de Ribeira Alta fechou o período de candidaturas com um número de propostas acima de qualquer edição anterior. Pela primeira vez, quase metade das ideias foi apresentada por pessoas com menos de 30 anos.

A autarquia atribui a mudança a dois fatores: a possibilidade de submeter propostas pelo telemóvel, sem ir aos serviços municipais, e as sessões de apresentação feitas nas escolas secundárias e na residência de estudantes durante o mês de outubro.

Os temas mais frequentes refletem o perfil de quem participou. Há pedidos para abrir salas de estudo até mais tarde em época de exames, para ligar os bairros periféricos à rede de ciclovias e para criar uma carreira de autocarro noturna às sextas e sábados.

Nem todas as propostas vão chegar à votação. Os serviços técnicos têm agora dois meses para verificar se cada ideia cabe nas competências do município e no limite de verba por projeto. As que forem excluídas recebem uma explicação por escrito.

A votação pública está prevista para fevereiro e qualquer residente com mais de 16 anos poderá participar. Os projetos vencedores entram no orçamento do ano seguinte.

TXT . "\n" . AVISO_DEMO, // heredoc já termina em "\n": fica uma linha em branco (parágrafo próprio)
    ],
    [
        'category' => 'Desporto',
        'published_at' => '2026-11-19 10:05:00',
        'image' => 'assets/images/news/desporto-canoagem.jpg',
        'title' => 'Canoísta de 17 anos conquista ouro no regional de juniores',
        'summary' => 'Inês Valadares, do Clube Náutico de Ribeira Alta, venceu a final de K1 500 metros com mais de um segundo de vantagem e garantiu lugar no estágio da seleção regional.',
        'content' => <<<'TXT'
Inês Valadares, de 17 anos, sagrou-se campeã regional de juniores em K1 500 metros, no fim de semana, numa prova disputada em águas calmas e com vento fraco. A atleta do Clube Náutico de Ribeira Alta cortou a meta com mais de um segundo de vantagem sobre a segunda classificada.

A canoísta começou na modalidade aos dez anos, nas férias desportivas organizadas pelo clube no rio da cidade. Treina seis vezes por semana, quase sempre ao início da manhã, antes das aulas do 12.º ano.

A final teve uma partida equilibrada. Valadares manteve-se no grupo da frente nos primeiros 250 metros e só nos últimos 150 conseguiu abrir distância, numa aceleração que o treinador descreveu como o resultado de um inverno inteiro dedicado à resistência.

Com o título, a atleta garante presença no estágio da seleção regional, marcado para janeiro. O clube conquistou ainda uma medalha de bronze em K2 juniores masculinos.

O Clube Náutico aproveitou a ocasião para lembrar que precisa de substituir parte da frota de embarcações de competição, algumas com mais de quinze anos de uso.

TXT . "\n" . AVISO_DEMO, // heredoc já termina em "\n": fica uma linha em branco (parágrafo próprio)
    ],
    [
        'category' => 'Economia',
        'published_at' => '2026-11-20 16:40:00',
        'image' => 'assets/images/news/economia-padarias.jpg',
        'title' => 'Padarias independentes juntam-se para comprar farinha e travar a subida de preços',
        'summary' => 'Sete padarias de Ribeira Alta criaram uma central de compras para negociar farinha, fermento e embalagens em conjunto. O objetivo é segurar o preço do pão até ao verão.',
        'content' => <<<'TXT'
Sete padarias independentes de Ribeira Alta decidiram deixar de comprar matérias-primas cada uma por si. Criaram uma pequena central de compras que, a partir de dezembro, vai negociar em conjunto a farinha, o fermento e as embalagens de que todas precisam.

A ideia nasceu de uma conversa entre proprietários que se cruzavam no mesmo armazém de distribuição. Sozinhas, nenhuma das padarias tinha volume para obter condições melhores. Juntas, passam a encomendar quantidades semelhantes às de uma cadeia regional.

O acordo não mexe no que cada casa produz nem na receita do pão. Cada padaria mantém a sua marca, os seus horários e os seus preços. O que muda é a logística: as entregas passam a ser feitas num só dia da semana, num armazém partilhado, de onde cada uma recolhe a sua parte.

Os proprietários reconhecem que a poupança não vai ser grande, mas consideram que pode ser suficiente para evitar um novo aumento do preço do pão antes do verão. Também contam ganhar margem para negociar com os fornecedores quando os custos da energia voltarem a subir.

A associação comercial do concelho acompanha a experiência e admite propor o mesmo modelo a outros setores, como as mercearias de bairro e as pastelarias.

TXT . "\n" . AVISO_DEMO, // heredoc já termina em "\n": fica uma linha em branco (parágrafo próprio)
    ],
    [
        'category' => 'Tecnologia',
        'published_at' => '2026-11-21 09:10:00',
        'image' => 'assets/images/news/tecnologia-centro-dados-solar.jpg',
        'title' => 'Centro de dados solar no interior vai aproveitar o calor para aquecer a piscina municipal',
        'summary' => 'O projeto, instalado junto a um parque solar em Ribeira Alta, prevê encaminhar o calor libertado pelos servidores para a piscina coberta, a poucas centenas de metros.',
        'content' => <<<'TXT'
Um pequeno centro de dados alimentado por energia solar vai ser construído na zona industrial de Ribeira Alta, ao lado de um parque fotovoltaico já existente. A particularidade do projeto está no que acontece ao calor libertado pelos servidores: em vez de ser dissipado para o exterior, vai aquecer a água da piscina municipal coberta.

Os servidores produzem calor de forma contínua, dia e noite, durante todo o ano. Num centro de dados convencional, uma parte importante da energia consumida serve apenas para os arrefecer. Neste caso, a água aquecida segue por uma conduta enterrada até à piscina, situada a pouco mais de trezentos metros.

Durante o dia, os painéis solares cobrem parte do consumo elétrico. À noite e nos dias encobertos, o centro recorre à rede, com contratos de energia de origem renovável. O promotor estima que a piscina possa reduzir de forma significativa a utilização das caldeiras a gás durante o inverno.

O projeto ainda depende da aprovação do estudo de impacte ambiental e de um acordo com a autarquia sobre a manutenção da conduta. Os moradores da zona pediram garantias sobre o ruído dos sistemas de ventilação, que funcionam sem interrupção.

Se os prazos forem cumpridos, a obra arranca na primavera e o centro entra em funcionamento no ano seguinte.

TXT . "\n" . AVISO_DEMO, // heredoc já termina em "\n": fica uma linha em branco (parágrafo próprio)
    ],
    [
        'category' => 'Desporto',
        'published_at' => '2026-11-22 18:30:00',
        'image' => 'assets/images/news/desporto-futsal.jpg',
        'title' => 'Clube de futsal de bairro sobe à divisão nacional com plantel formado em casa',
        'summary' => 'O Grupo Desportivo da Quinta Nova garantiu a subida a três jornadas do fim. Onze dos catorze jogadores do plantel passaram pelas camadas jovens do clube.',
        'content' => <<<'TXT'
O Grupo Desportivo da Quinta Nova garantiu no sábado a subida à divisão nacional de futsal, a três jornadas do fim do campeonato. A vitória por 4-2 no pavilhão municipal, perante bancadas cheias, confirmou uma época quase sem falhas.

O que distingue esta equipa é a origem dos jogadores. Onze dos catorze atletas do plantel começaram a jogar no clube ainda crianças, no pavilhão da escola básica do bairro, onde o Quinta Nova treinou durante quase vinte anos por não ter instalações próprias.

A subida traz desafios que vão além do campo. A divisão nacional obriga a deslocações mais longas, a um pavilhão com bancada homologada e a um orçamento que o clube ainda está a fazer contas para conseguir garantir. A direção já pediu uma reunião à autarquia para discutir a utilização do pavilhão municipal na próxima época.

O treinador, ele próprio antigo jogador da casa, prefere manter o grupo focado nas últimas jornadas, que ainda decidem o título da série.

Nas redes sociais do clube multiplicaram-se as mensagens de antigos atletas, muitos deles agora treinadores das equipas de formação.

TXT . "\n" . AVISO_DEMO, // heredoc já termina em "\n": fica uma linha em branco (parágrafo próprio)
    ],
    [
        'category' => 'Política',
        'published_at' => '2026-11-24 12:00:00',
        'image' => 'assets/images/news/politica-passe-estudantes.jpg',
        'title' => 'Assembleia municipal aprova passe único para estudantes após cinco horas de debate',
        'summary' => 'O passe dá acesso a todas as carreiras urbanas e intermunicipais que servem Ribeira Alta e entra em vigor em janeiro. A oposição votou a favor, mas critica a forma de financiamento.',
        'content' => <<<'TXT'
A assembleia municipal de Ribeira Alta aprovou, numa sessão que se prolongou até perto da meia-noite, a criação de um passe único para estudantes. O título vai permitir viajar em todas as carreiras urbanas e nas ligações intermunicipais que servem o concelho, com um preço mensal fixo.

O debate durou cerca de cinco horas. A medida acabou por ser aprovada por larga maioria, mas a discussão centrou-se menos no passe e mais na forma de o pagar. A proposta prevê que a diferença entre o preço cobrado e o custo real seja suportada pelo orçamento municipal durante os primeiros dois anos.

As bancadas da oposição votaram a favor, mas apresentaram declarações de voto a pedir que o financiamento seja revisto ao fim do primeiro ano, com base no número real de utilizadores. Um dos grupos municipais propôs ainda estender o passe aos estudantes do ensino profissional que fazem estágios fora do concelho, proposta que baixou à comissão para análise.

Associações de estudantes que assistiram à sessão consideram a aprovação uma vitória, depois de dois anos de reivindicações. Lembram, no entanto, que o passe de pouco serve se as carreiras ao fim do dia continuarem a ter horários escassos.

O passe entra em vigor a 1 de janeiro. A inscrição será feita nas escolas e na loja de mobilidade junto à estação rodoviária.

TXT . "\n" . AVISO_DEMO, // heredoc já termina em "\n": fica uma linha em branco (parágrafo próprio)
    ],
    [
        'category' => 'Tecnologia',
        'published_at' => '2026-11-25 07:30:00',
        'image' => 'assets/images/news/tecnologia-sensor-vinha.jpg',
        'title' => 'Startup de Ribeira Alta cria sensor de baixo custo que avisa quando a vinha precisa de água',
        'summary' => 'O dispositivo mede a humidade do solo a diferentes profundidades e envia um alerta para o telemóvel do agricultor. Vinte viticultores do concelho vão testá-lo na próxima campanha.',
        'content' => <<<'TXT'
Uma startup instalada na incubadora de empresas de Ribeira Alta desenvolveu um sensor de baixo custo que mede a humidade do solo e avisa o viticultor, por mensagem no telemóvel, quando a vinha começa a precisar de água.

O equipamento é uma estaca com cerca de sessenta centímetros, enterrada entre as cepas, que regista a humidade a três profundidades diferentes. Os dados são enviados uma vez por hora através de uma rede de longo alcance e baixo consumo, o que permite que a bateria dure uma campanha inteira sem ser substituída.

A equipa, formada por três antigos alunos de engenharia, começou por testar protótipos nas vinhas das próprias famílias. A principal preocupação foi manter o preço acessível para pequenos produtores, que raramente conseguem investir em sistemas de monitorização profissionais.

Na próxima campanha, vinte viticultores do concelho vão instalar os sensores em parcelas de teste. Os resultados serão comparados com parcelas vizinhas regadas da forma tradicional, para perceber se o sistema permite poupar água sem prejudicar a produção.

A empresa está também a adaptar o sensor a pomares e olivais e procura parceiros para produzir os equipamentos em maior escala.

TXT . "\n" . AVISO_DEMO, // heredoc já termina em "\n": fica uma linha em branco (parágrafo próprio)
    ],
];
