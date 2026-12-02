Trabalho Prático — DS122 (2026/2)

Repositório-base do Sistema Web de Catálogo de Produtos, trabalho prático individual de Desenvolvimento de Aplicações Web 1 (DS122), 2026/2.

Diário de bordo

Descrição do sistema

A Raiz Local é um sistema web de catálogo de produtos artesanais e sustentáveis, desenvolvido para divulgar produtos de pequenos produtores e valorizar o consumo local.

A aplicação está organizada em páginas públicas e restritas: index.html, que apresenta o sistema e produtos em destaque; catalogo.php, que exibe o catálogo completo carregado dinamicamente do banco de dados com filtros de busca; produto.php, que apresenta os detalhes individuais de cada item; sobre.html, que contém informações sobre a empresa e o desenvolvedor; contato.php, que possui um formulário de contato persistido no banco de dados; além de login.php, logout.php e admin.php, que compõem a área administrativa protegida por sessão para gerenciamento dos produtos.

Os estilos das páginas estão centralizados em uma folha de estilo CSS externa (css/style.css), responsável pela identidade visual, organização dos elementos e responsividade da aplicação, enquanto a camada de dados utiliza MySQL (banco.sql) integrado ao PHP via mysqli procedural.

Entrega 1 — Front-end estático

Nesta entrega foram implementadas as quatro páginas principais do sistema utilizando HTML5 e CSS3.

Foram desenvolvidos o cabeçalho com menu de navegação, a página inicial com produtos em destaque, o catálogo com oito produtos, a página sobre e o formulário de contato com validação nativa do HTML5.

No CSS foram utilizados Flexbox e CSS Grid para organização do layout. Também foram implementados estilos para os cards de produtos, formulário, estados de interação e duas breakpoints para adaptação a diferentes tamanhos de tela.

As principais dificuldades encontradas foram compreender a organização dos elementos utilizando Flexbox e CSS Grid, principalmente a diferença entre os eixos do Flexbox e a adaptação do catálogo para diferentes larguras de tela. Também houve dificuldades na estilização dos estados de foco e na organização visual do formulário. Esses problemas foram resolvidos através de testes no navegador e ajustes progressivos no CSS.

Uso de inteligência artificial

Durante o desenvolvimento desta entrega, ferramentas de inteligência artificial foram utilizadas como apoio ao processo de desenvolvimento, principalmente para esclarecimento de dúvidas e organização do trabalho. A IA não foi utilizada para gerar o código da aplicação.

Os usos realizados foram:

Agenda de desenvolvimento do projeto: auxílio na organização das etapas de desenvolvimento e na definição da ordem das tarefas da entrega.

Definições de nome e informações: auxílio na criação do nome fictício da loja, das informações institucionais e dos nomes, descrições e preços dos produtos.

Questões pontuais sobre HTML5 e CSS3: esclarecimento de dúvidas sobre sintaxe, funcionamento de elementos, propriedades, seletores, Flexbox, CSS Grid, responsividade e validação de formulários.

Escolhas de estilo: auxílio como referência para decisões relacionadas à fonte, cores, tamanhos, espaçamentos, organização dos elementos e estrutura do layout.

Composição do diário de bordo: auxílio na organização e redação das informações referentes ao desenvolvimento e às dificuldades encontradas durante a entrega.

O código HTML e CSS foi desenvolvido pelo aluno, utilizando as explicações e orientações obtidas como apoio ao aprendizado e à resolução de dúvidas específicas.

Entrega 2 — Interatividade com JavaScript

Nesta entrega foram implementadas as funcionalidades dinâmicas e de interatividade do sistema utilizando JavaScript.

Os produtos do catálogo deixaram de ser estáticos no HTML e passaram a ser carregados a partir do arquivo produtos.json utilizando a API fetch(), sendo renderizados dinamicamente no DOM. Foi implementado um sistema de filtros combináveis que permite ao usuário buscar produtos por nome (evento input em tempo real) e por faixa de preço mínimo e máximo. Produtos que possuem desconto superior a 10% recebem destaque visual condicional com borda e etiqueta através da aplicação de classes CSS via JavaScript.

No formulário de contato, foi adicionada validação customizada em JavaScript para interceptar o evento submit, impedindo o recarregamento da página com preventDefault(), validando o preenchimento dos campos e exibindo mensagens de feedback visual de sucesso ou erro diretamente no DOM.

As principais dificuldades encontradas foram ajustar a manipulação assíncrona do fetch() com o tratamento adequado de erros e garantir a combinação harmoniosa dos filtros de busca textual e faixa de preço simultaneamente. Esses problemas foram resolvidos organizando a lógica de filtragem em funções centralizadas e testando as interações no navegador.

Entrega 3 — Back-end com PHP + MySQL

Nesta entrega foi desenvolvida a camada de back-end e persistência de dados da aplicação utilizando PHP procedural (mysqli) e banco de dados MySQL.

Funcionalidades implementadas

Banco de dados e conexão (banco.sql, config.php, conexao.php): Criação do banco raiz_local com as tabelas produtos, usuarios e mensagens, já populado com os produtos iniciais e um usuário administrador. A conexão foi isolada em arquivos separados com configuração de charset utf8mb4 e tratamento de exceções.

Catálogo dinâmico com filtros (catalogo.php): Substituição da leitura estática em JSON pela consulta direta ao MySQL. Foi implementado um formulário com method="get" permitindo buscar produtos por nome (LIKE) e filtrar por preço mínimo e máximo simultaneamente, preservando os valores digitados nos campos.

Página de detalhes do produto (produto.php): Exibição individual de cada item a partir do parâmetro id recebido via GET, mostrando categoria, imagem, descrição completa e preço formatado, além de tratamento para IDs inexistentes.

Persistência do formulário de contato (contato.php): Processamento de requisições POST com validação no servidor (campos obrigatórios, formato de e-mail e tamanho mínimo da mensagem) e gravação segura na tabela mensagens.

Autenticação e painel administrativo (login.php, logout.php, admin.php): Sistema de login com password_verify(), regeneração de ID e controle de sessão ($_SESSION) para proteger a área administrativa. No painel (admin.php), o administrador autenticado pode listar, cadastrar, editar e excluir produtos do catálogo.

Segurança: Todas as consultas SQL com entrada do usuário utilizam prepared statements (mysqli_prepare e mysqli_stmt_bind_param) contra SQL Injection, e todas as saídas dinâmicas no HTML são sanitizadas com htmlspecialchars() contra XSS.

Credenciais para teste do painel administrativo

E-mail: admin@raizlocal.com

Senha: 123456

Dificuldades encontradas e soluções

As principais dificuldades encontradas foram compreender a transição da lógica executada no navegador (JavaScript) para o processamento no servidor (PHP), especialmente a separação entre o bloco lógico antes do HTML e a renderização dinâmica utilizando laços while com mysqli_fetch_assoc(). Também houve dificuldades iniciais na montagem dinâmica de consultas SQL com filtros opcionais via prepared statements e na correspondência exata entre os nomes das colunas do banco, chaves de arrays ($_GET e $_POST) e variáveis do formulário de edição. Esses problemas foram resolvidos testando cada funcionalidade isoladamente no ambiente local (XAMPP), inspecionando os registros diretamente no phpMyAdmin e ajustando a estrutura das consultas passo a passo.

Uso de inteligência artificial

Assim como nas entregas anteriores, ferramentas de inteligência artificial foram utilizadas exclusivamente como apoio ao aprendizado e organização do desenvolvimento, sem geração direta do código final do projeto. Os usos consistiram em esclarecimento de dúvidas sobre sintaxe do PHP, funcionamento de sessões, prepared statements com mysqli, interpretação de mensagens de erro durante os testes locais e auxílio na organização do diário de bordo.