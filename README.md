# Trabalho Prático — DS122 (2026/2)

Repositório-base do Sistema Web de Catálogo de Produtos, trabalho prático individual de Desenvolvimento de Aplicações Web 1 (DS122), 2026/2.

## Como usar este repositório

Faça o **fork** deste repositório para o seu grupo do GitLab e desenvolva nele as três entregas. É um único fork para o semestre inteiro: não crie um fork novo a cada entrega, o histórico de commits deste mesmo repositório é o que sustenta o diário de bordo.

O procedimento de fork e configuração do grupo é o mesmo usado nas tarefas da disciplina, descrito em [Instruções para submissão de tarefas](https://tads-ufpr-alexkutzke.github.io/ds122-alexkutzke/instrucoes_submissao_tarefas_e_trabalhos.html).

O enunciado completo — requisitos de cada entrega, prazos e critérios de avaliação — está na [Especificação do trabalho prático](https://tads-ufpr-alexkutzke.github.io/ds122-alexkutzke/especificacao_trabalho_02_26.html).

## Diário de bordo

Substitua esta seção pelo diário de bordo pedido no enunciado.

### Descrição do sistema

A Raiz Local é um sistema web de catálogo de produtos artesanais e sustentáveis, desenvolvido para divulgar produtos de pequenos produtores e valorizar o consumo local.

A aplicação está organizada em quatro páginas HTML: index.html, que apresenta o sistema e alguns produtos em destaque; catalogo.html, que apresenta o catálogo completo; sobre.html, que contém informações sobre a empresa e o desenvolvedor; e contato.html, que possui um formulário de contato.

Os estilos das páginas estão centralizados em uma folha de estilo CSS externa, responsável pela identidade visual, organização dos elementos e responsividade da aplicação.

### Entrega 1 — Front-end estático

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

### Entrega 2 — Interatividade com JavaScript

### Entrega 2 — Interatividade com JavaScript

Nesta entrega foram implementadas as funcionalidades dinâmicas e de interatividade do sistema utilizando JavaScript.

Os produtos do catálogo deixaram de ser estáticos no HTML e passaram a ser carregados a partir do arquivo `produtos.json` utilizando a API `fetch()`, sendo renderizados dinamicamente no DOM. Foi implementado um sistema de filtros combináveis que permite ao usuário buscar produtos por nome (evento `input` em tempo real) e por faixa de preço mínimo e máximo. Produtos que possuem desconto superior a 10% recebem destaque visual condicional com borda e etiqueta através da aplicação de classes CSS via JavaScript.

No formulário de contato, foi adicionada validação customizada em JavaScript para interceptar o evento `submit`, impedindo o recarregamento da página com `preventDefault()`, validando o preenchimento dos campos e exibindo mensagens de feedback visual de sucesso ou erro diretamente no DOM.

As principais dificuldades encontradas foram ajustar a manipulação assíncrona do `fetch()` com o tratamento adequado de erros e garantir a combinação harmoniosa dos filtros de busca textual e faixa de preço simultaneamente. Esses problemas foram resolvidos organizando a lógica de filtragem em funções centralizadas e testando as interações no navegador.

### Entrega 3 — Back-end com PHP + MySQL

*(o que foi implementado, dificuldades encontradas e como foram resolvidas)*
