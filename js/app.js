let produtos = [];

const containerProdutos = document.getElementById('lista-produtos');
const inputBusca = document.getElementById('busca-nome');
const inputPrecoMin = document.getElementById('preco-min');
const inputPrecoMax = document.getElementById('preco-max');

if (containerProdutos) {
    fetch('produtos.json')
        .then(response => {
            if (!response.ok) {
                throw new Error('Erro ao carregar o arquivo JSON');
            }
            return response.json();
        })
        .then(data => {
            produtos = data;
            renderizarProdutos(produtos);
        })
        .catch(error => {
            console.error('Erro na requisição Fetch:', error);
            containerProdutos.innerHTML = '<p>Erro ao carregar o catálogo de produtos</p>';
        });

    inputBusca.addEventListener('input', filtrarProdutos);
    inputPrecoMin.addEventListener('input', filtrarProdutos);
    inputPrecoMax.addEventListener('input', filtrarProdutos);
}

function renderizarProdutos(lista) {
    containerProdutos.innerHTML = '';

    if (lista.length === 0) {
        containerProdutos.innerHTML = '<p>Nenhum produto encontrado com os filtros aplicados</p>';
        return;
    }

    lista.forEach(produto => {
        const article = document.createElement('article');

        const temDestaque = produto.desconto > 10;
        if (temDestaque) {
            article.classList.add('produto-destaque');
        }

        const tagDescontoHTML = temDestaque
            ? `<span class="tag-desconto"> ${produto.desconto}% OFF</span>`
            : '';

        const precoFormatado = produto.preco.toLocaleString('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        });

        article.innerHTML = `
            <h3>${produto.nome}</h3>
            ${tagDescontoHTML}
            <figure>
                <img src="${produto.imagem}" alt="${produto.nome}">
                <figcaption>${produto.descricao}</figcaption>
            </figure>
            <p>${precoFormatado}</p>
        `;

        containerProdutos.appendChild(article);
    });
}

function filtrarProdutos() {
    const termoBusca = inputBusca.value.toLowerCase().trim();
    const min = parseFloat(inputPrecoMin.value) || 0;
    const max = parseFloat(inputPrecoMax.value) || Infinity;

    const produtosFiltrados = produtos.filter(produto => {
        const atendeNome = produto.nome.toLowerCase().includes(termoBusca);
        const atendePreco = produto.preco >= min && produto.preco <= max;
        return atendeNome && atendePreco;
    });

    renderizarProdutos(produtosFiltrados);
}

const formContato = document.getElementById('form-contato');

if (formContato) {
    const feedbackDiv = document.createElement('div');
    feedbackDiv.id = 'mensagem-feedback';
    formContato.parentNode.insertBefore(feedbackDiv, formContato);

    formContato.addEventListener('submit', function(event) {
        event.preventDefault();

        const nome = document.getElementById('nome').value.trim();
        const email = document.getElementById('email').value.trim();
        const assunto = document.getElementById('assunto').value;
        const mensagem = document.getElementById('mensagem').value.trim();

        if (!nome || !email || !assunto || !mensagem) {
            feedbackDiv.style.color = '#c0392b';
            feedbackDiv.style.backgroundColor = '#f9ebea';
            feedbackDiv.style.border = '1px solid #e74c3c';
            feedbackDiv.style.padding = '0.75rem';
            feedbackDiv.style.borderRadius = '8px';
            feedbackDiv.style.marginBottom = '1rem';
            feedbackDiv.style.fontWeight = 'bold';
            feedbackDiv.textContent = 'Por favor, preencha todos os campos obrigatórios.';
            return;
        }

        feedbackDiv.style.color = '#27ae60';
        feedbackDiv.style.backgroundColor = '#eafaf1';
        feedbackDiv.style.border = '1px solid #2ecc71';
        feedbackDiv.style.padding = '0.75rem';
        feedbackDiv.style.borderRadius = '8px';
        feedbackDiv.style.marginBottom = '1rem';
        feedbackDiv.style.fontWeight = 'bold';
        feedbackDiv.textContent = 'Mensagem enviada com sucesso! Obrigado pelo contato.';

        formContato.reset();
    });
}