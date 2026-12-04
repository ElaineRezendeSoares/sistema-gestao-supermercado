<?php
// Página de Vendas (PDV) - Versão sem banco de dados (simulação em memória via JS)
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Vendas | Controle de Estoque</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/cores.css" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="produtos.php">
            <div class="sidebar-brand-icon"><i class="fas fa-boxes"></i></div>
            <div class="sidebar-brand-text mx-3">Controle <sup>Estoque</sup></div>
        </a>

        <hr class="sidebar-divider my-0">

        <li class="nav-item">
            <a class="nav-link" href="produtos.php">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Visão geral</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">Gerenciamento</div>

        <li class="nav-item">
            <a class="nav-link" href="produtos.php">
                <i class="fas fa-fw fa-box"></i>
                <span>Produtos</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="clientes.php">
                <i class="fas fa-fw fa-users"></i>
                <span>Clientes</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="fornecedores.php">
                <i class="fas fa-fw fa-truck"></i>
                <span>Fornecedores</span>
            </a>
        </li>

        <li class="nav-item active">
            <a class="nav-link" href="vendas.php">
                <i class="fas fa-fw fa-shopping-cart"></i>
                <span>Vendas (PDV)</span>
            </a>
        </li>

        <hr class="sidebar-divider d-none d-md-block">
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>
    </ul>
    <!-- End Sidebar -->

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <h1 class="h6 mb-0 text-gray-800">Sistema de Controle de Estoque</h1>

                <ul class="navbar-nav ml-auto">
                    <li class="nav-item no-arrow">
                        <span class="nav-link text-gray-600">
                            <i class="fas fa-user-circle fa-fw"></i> Administrador
                        </span>
                    </li>
                </ul>
            </nav>
            <!-- End Topbar -->

            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800">Registro de Vendas</h1>
                        <p class="mb-0 text-muted">Adicione produtos ao carrinho e finalize pedidos (modo demonstração sem banco de dados).</p>
                    </div>
                </div>

                <!-- Área de alertas dinâmicos -->
                <div id="areaAlertas"></div>

                <!-- Cards de resumo -->
                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Itens no carrinho</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="cardItensCarrinho">0</div>
                                    </div>
                                    <div class="col-auto"><i class="fas fa-shopping-basket fa-2x text-gray-300"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total da venda atual</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="cardTotalAtual">R$ 0,00</div>
                                    </div>
                                    <div class="col-auto"><i class="fas fa-dollar-sign fa-2x text-gray-300"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Vendas realizadas (sessão)</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="cardVendasRealizadas">0</div>
                                    </div>
                                    <div class="col-auto"><i class="fas fa-receipt fa-2x text-gray-300"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Faturamento da sessão</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="cardFaturamentoSessao">R$ 0,00</div>
                                    </div>
                                    <div class="col-auto"><i class="fas fa-cash-register fa-2x text-gray-300"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Formulário de adição de item -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-cart-plus mr-1"></i> Adicionar produto à venda</h6>
                    </div>
                    <div class="card-body">
                        <form id="formAdicionarItem" autocomplete="off">
                            <div class="form-row align-items-end">
                                <div class="form-group col-md-6">
                                    <label for="selectProduto">Produto (Nome / Código de barras)</label>
                                    <select class="form-control" id="selectProduto" required>
                                        <option value="">Selecione um produto ou bipe</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="precoUnitario">Preço unitário</label>
                                    <input type="text" class="form-control" id="precoUnitario" readonly value="R$ 0,00">
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="quantidadeVenda">Quantidade</label>
                                    <input type="number" class="form-control" id="quantidadeVenda" min="1" step="1" value="1" required>
                                </div>
                                <div class="form-group col-md-2">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fas fa-plus mr-1"></i> Adicionar
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tabela do Carrinho Atual -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary mb-2 mb-md-0">Itens da venda atual</h6>
                        <div>
                            <button type="button" class="btn btn-outline-danger btn-sm mr-2" id="btnLimparCarrinho" disabled>
                                <i class="fas fa-trash mr-1"></i> Limpar carrinho
                            </button>
                            <button type="button" class="btn btn-success btn-sm" id="btnFinalizarVenda" disabled>
                                <i class="fas fa-check mr-1"></i> Finalizar venda
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Produto</th>
                                        <th>Código de barras</th>
                                        <th>Preço Unit.</th>
                                        <th>Qtd.</th>
                                        <th>Subtotal</th>
                                        <th style="width: 90px;" class="text-center">Ação</th>
                                    </tr>
                                </thead>
                                <tbody id="listaCarrinho">
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Nenhum item adicionado ao carrinho.</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr class="font-weight-bold bg-light">
                                        <td colspan="4" class="text-right">Total a pagar:</td>
                                        <td colspan="2" class="text-success" id="rodapeTotal">R$ 0,00</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Histórico de Vendas da Sessão -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-history mr-1"></i> Histórico recente (nesta sessão)</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                                <thead class="thead-light">
                                    <tr>
                                        <th># Pedido</th>
                                        <th>Horário</th>
                                        <th>Qtd. de Itens</th>
                                        <th>Valor Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="listaHistorico">
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Nenhuma venda finalizada ainda.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <small class="text-muted"><i class="fas fa-info-circle mr-1"></i> Os dados acima são armazenados apenas na memória do navegador e serão reiniciados ao recarregar a página.</small>
                    </div>
                </div>

            </div>
        </div>

        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Controle de Estoque &copy; <?= date('Y') ?></span>
                </div>
            </div>
        </footer>
    </div>
</div>

<a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>

<script>

const produtosMock = [
    { id: 1, nome: 'Arroz Branco Tipo 1 (5kg)', codigo_barras: '7891000200101', preco: 26.90, estoque: 35 },
    { id: 2, nome: 'Feijão Carioca (1kg)', codigo_barras: '7891000200102', preco: 7.49, estoque: 42 },
    { id: 3, nome: 'Café Torrado e Moído (500g)', codigo_barras: '7891000200103', preco: 18.50, estoque: 18 },
    { id: 4, nome: 'Leite Integral UHT (1L)', codigo_barras: '7891000200104', preco: 4.89, estoque: 60 },
    { id: 5, nome: 'Óleo de Soja (900ml)', codigo_barras: '7891000200105', preco: 6.79, estoque: 4 },
    { id: 6, nome: 'Açúcar Refinado (1kg)', codigo_barras: '7891000200106', preco: 4.50, estoque: 25 },
    { id: 7, nome: 'Macarrão Espaguete (500g)', codigo_barras: '7891000200107', preco: 3.99, estoque: 30 },
    { id: 8, nome: 'Detergente Líquido Neutro (500ml)', codigo_barras: '7891000200108', preco: 2.49, estoque: 50 },
    { id: 9, nome: 'Papel Higiênico Folha Dupla (12 un.)', codigo_barras: '7891000200109', preco: 19.90, estoque: 0 },
    { id: 10, nome: 'Sabão em Pó (1,6kg)', codigo_barras: '7891000200110', preco: 22.40, estoque: 14 }
];

let carrinho = [];
let historicoVendas = [];
let contadorPedidos = 1001;

function formatarMoeda(valor) {
    return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

function mostrarAlerta(mensagem, tipo = 'success') {
    const area = document.getElementById('areaAlertas');
    area.innerHTML = `
        <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
            ${mensagem}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    `;
}

function carregarSelectProdutos() {
    const select = document.getElementById('selectProduto');
    const valorSelecionado = select.value;
    select.innerHTML = '<option value="">Selecione um produto ou bipe</option>';

    produtosMock.forEach(prod => {
        // Calcula estoque disponível descontando o que já está no carrinho
        const itemNoCarrinho = carrinho.find(c => c.id === prod.id);
        const qtdNoCarrinho = itemNoCarrinho ? itemNoCarrinho.quantidade : 0;
        const disponivel = prod.estoque - qtdNoCarrinho;

        const option = document.createElement('option');
        option.value = prod.id;
        option.textContent = `${prod.nome} (${prod.codigo_barras}) - Estoque: ${disponivel}`;
        if (disponivel <= 0) {
            option.disabled = true;
            option.textContent += ' [Indisponível]';
        }
        select.appendChild(option);
    });

    select.value = valorSelecionado;
    atualizarPrecoCampo();
}

function atualizarPrecoCampo() {
    const id = parseInt(document.getElementById('selectProduto').value);
    const produto = produtosMock.find(p => p.id === id);
    document.getElementById('precoUnitario').value = produto ? formatarMoeda(produto.preco) : 'R$ 0,00';
}

document.getElementById('selectProduto').addEventListener('change', atualizarPrecoCampo);

document.getElementById('formAdicionarItem').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = parseInt(document.getElementById('selectProduto').value);
    const qtd = parseInt(document.getElementById('quantidadeVenda').value);

    if (!id || qtd <= 0) return;

    const produto = produtosMock.find(p => p.id === id);
    const itemExistente = carrinho.find(c => c.id === id);
    const qtdAtualNoCarrinho = itemExistente ? itemExistente.quantidade : 0;

    if (qtd + qtdAtualNoCarrinho > produto.estoque) {
        mostrarAlerta(`Estoque insuficiente para <strong>${produto.nome}</strong>. Disponível: ${produto.estoque - qtdAtualNoCarrinho}.`, 'danger');
        return;
    }

    if (itemExistente) {
        itemExistente.quantidade += qtd;
    } else {
        carrinho.push({
            id: produto.id,
            nome: produto.nome,
            codigo_barras: produto.codigo_barras,
            preco: produto.preco,
            quantidade: qtd
        });
    }

    document.getElementById('quantidadeVenda').value = 1;
    document.getElementById('selectProduto').value = '';
    atualizarInterface();
});

function removerItem(id) {
    carrinho = carrinho.filter(item => item.id !== id);
    atualizarInterface();
}

document.getElementById('btnLimparCarrinho').addEventListener('click', function() {
    carrinho = [];
    atualizarInterface();
});

document.getElementById('btnFinalizarVenda').addEventListener('click', function() {
    if (carrinho.length === 0) return;

    let totalVenda = 0;
    let totalItens = 0;

    // Dá baixa no estoque em memória
    carrinho.forEach(item => {
        const prod = produtosMock.find(p => p.id === item.id);
        if (prod) {
            prod.estoque -= item.quantidade;
        }
        totalVenda += item.preco * item.quantidade;
        totalItens += item.quantidade;
    });

    const agora = new Date();
    const horario = agora.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit', second: '2-digit' });

    historicoVendas.unshift({
        pedido: contadorPedidos++,
        horario: horario,
        itens: totalItens,
        total: totalVenda
    });

    carrinho = [];
    mostrarAlerta('Venda finalizada com sucesso! O estoque em memória foi atualizado.', 'success');
    atualizarInterface();
});

function atualizarInterface() {
    const tbody = document.getElementById('listaCarrinho');
    let totalGeral = 0;
    let totalUnidades = 0;

    if (carrinho.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Nenhum item adicionado ao carrinho.</td></tr>';
        document.getElementById('btnFinalizarVenda').disabled = true;
        document.getElementById('btnLimparCarrinho').disabled = true;
    } else {
        tbody.innerHTML = '';
        carrinho.forEach(item => {
            const subtotal = item.preco * item.quantidade;
            totalGeral += subtotal;
            totalUnidades += item.quantidade;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${item.nome}</td>
                <td>${item.codigo_barras}</td>
                <td>${formatarMoeda(item.preco)}</td>
                <td>${item.quantidade}</td>
                <td>${formatarMoeda(subtotal)}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm" onclick="removerItem(${item.id})" title="Remover item">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
        });
        document.getElementById('btnFinalizarVenda').disabled = false;
        document.getElementById('btnLimparCarrinho').disabled = false;
    }

    // Atualiza cards e rodapé
    document.getElementById('cardItensCarrinho').textContent = totalUnidades;
    document.getElementById('cardTotalAtual').textContent = formatarMoeda(totalGeral);
    document.getElementById('rodapeTotal').textContent = formatarMoeda(totalGeral);

    const faturamentoTotal = historicoVendas.reduce((acc, v) => acc + v.total, 0);
    document.getElementById('cardVendasRealizadas').textContent = historicoVendas.length;
    document.getElementById('cardFaturamentoSessao').textContent = formatarMoeda(faturamentoTotal);

    // Atualiza tabela de histórico
    const tbodyHistorico = document.getElementById('listaHistorico');
    if (historicoVendas.length > 0) {
        tbodyHistorico.innerHTML = '';
        historicoVendas.forEach(venda => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>#${venda.pedido}</td>
                <td>${venda.horario}</td>
                <td>${venda.itens} un.</td>
                <td>${formatarMoeda(venda.total)}</td>
                <td><span class="badge badge-success">Concluída</span></td>
            `;
            tbodyHistorico.appendChild(tr);
        });
    }

    carregarSelectProdutos();
}

// Inicialização
atualizarInterface();
</script>
</body>
</html>
