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