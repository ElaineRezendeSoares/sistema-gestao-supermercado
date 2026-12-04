<?php

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Fornecedores | Controle de Estoque</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/cores.css" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">

    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="produtos.php">
            <div class="sidebar-brand-icon"><i class="fas fa-boxes"></i></div>
            <div class="sidebar-brand-text mx-3">Sistema <sup>Supermercado</sup></div>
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

        <li class="nav-item active">
            <a class="nav-link" href="fornecedores.php">
                <i class="fas fa-fw fa-truck"></i>
                <span>Fornecedores</span>
            </a>
        </li>

        <li class="nav-item">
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

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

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

            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800">Gerenciamento de Fornecedores</h1>
                        <p class="mb-0 text-muted">Cadastre, consulte e mantenha os dados dos seus fornecedores.</p>
                    </div>
                </div>
<div class="row">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Fornecedores cadastrados</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                                    </div>
                                    <div class="col-auto"><i class="fas fa-truck fa-2x text-gray-300"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Com e-mail</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                                    </div>
                                    <div class="col-auto"><i class="fas fa-envelope fa-2x text-gray-300"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Com telefone</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                                    </div>
                                    <div class="col-auto"><i class="fas fa-phone fa-2x text-gray-300"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Com CNPJ informado</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                                    </div>
                                    <div class="col-auto"><i class="fas fa-id-card fa-2x text-gray-300"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-plus-circle mr-1"></i> Cadastrar novo fornecedor</h6>
                    </div>
                    <div class="card-body">
                        <form id="formFornecedor" autocomplete="off">
                            <input type="hidden" name="acao" value="cadastrar">
                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="nome">Nome / Razão social</label>
                                    <input type="text" class="form-control" id="nome" name="nome" maxlength="150" required placeholder="Ex.: Distribuidora Central Ltda.">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="cnpj">CNPJ</label>
                                    <input type="text" class="form-control" id="cnpj" name="cnpj" maxlength="18" placeholder="00.000.000/0000-00">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="telefone">Telefone</label>
                                    <input type="text" class="form-control" id="telefone" name="telefone" maxlength="30" placeholder="(00) 00000-0000">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="email">E-mail</label>
                                    <input type="email" class="form-control" id="email" name="email" maxlength="150" placeholder="contato@fornecedor.com">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="contato">Pessoa de contato</label>
                                    <input type="text" class="form-control" id="contato" name="contato" maxlength="120" placeholder="Nome do responsável">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="endereco">Endereço</label>
                                    <input type="text" class="form-control" id="endereco" name="endereco" maxlength="255" placeholder="Rua, número, cidade - UF">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-1"></i> Cadastrar fornecedor
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary mb-2 mb-md-0">Fornecedores cadastrados</h6>
                        <form id="formBusca" class="form-inline">
                            <input type="search" name="busca" value="" class="form-control form-control-sm mr-2" placeholder="Nome, CNPJ, e-mail ou contato">
                            <button class="btn btn-primary btn-sm" type="submit"><i class="fas fa-search"></i> Buscar</button>
                        </form>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Fornecedor</th>
                                        <th>CNPJ</th>
                                        <th>Telefone</th>
                                        <th>E-mail</th>
                                        <th>Contato</th>
                                    </tr>
                                </thead>
                                <tbody id="listaFornecedores">
                                    <tr>
                                        <td>
                                            <div class="font-weight-bold text-gray-800">Distribuidora Central Ltda.</div>
                                            <small class="text-muted">Rua das Flores, 120 - Telêmaco Borba/PR</small>
                                        </td>
                                        <td>12.345.678/0001-90</td>
                                        <td>(42) 99999-0000</td>
                                        <td>contato@distribuidoracentral.com.br</td>
                                        <td>Maria Oliveira</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="font-weight-bold text-gray-800">Comercial São José</div>
                                            <small class="text-muted">Av. Paraná, 450 - Telêmaco Borba/PR</small>
                                        </td>
                                        <td>98.765.432/0001-10</td>
                                        <td>(42) 98888-1111</td>
                                        <td>vendas@comercialsj.com.br</td>
                                        <td>João Santos</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="font-weight-bold text-gray-800">Papelaria Horizonte</div>
                                            <small class="text-muted">Rua XV de Novembro, 85 - Curitiba/PR</small>
                                        </td>
                                        <td>—</td>
                                        <td>(41) 97777-2222</td>
                                        <td>—</td>
                                        <td>—</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <small class="text-muted"><i class="fas fa-info-circle mr-1"></i> Dados fictícios apenas para visualização da interface. A integração com o banco será adicionada posteriormente.</small>
                    </div>
                </div>
            </div>
        </div>

        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Controle de Estoque &copy; 2026</span>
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
// Máscara visual de CNPJ.
document.getElementById('cnpj').addEventListener('input', function (event) {
    let valor = event.target.value.replace(/\\D/g, '').slice(0, 14);
    valor = valor.replace(/^(\\d{2})(\\d)/, '$1.$2');
    valor = valor.replace(/^(\\d{2})\\.(\\d{3})(\\d)/, '$1.$2.$3');
    valor = valor.replace(/\\.(\\d{3})(\\d)/, '.$1/$2');
    valor = valor.replace(/(\\d{4})(\\d)/, '$1-$2');
    event.target.value = valor;
});

// Nesta etapa, o formulário é apenas demonstrativo.
// Nenhum dado é enviado ou salvo.
document.getElementById('formFornecedor').addEventListener('submit', function (event) {
    event.preventDefault();
    alert('Interface demonstrativa: o cadastro será conectado ao banco de dados posteriormente.');
});

// Pesquisa local apenas nas linhas de exemplo.
document.getElementById('formBusca').addEventListener('submit', function (event) {
    event.preventDefault();
    const termo = this.querySelector('input[name="busca"]').value.toLocaleLowerCase('pt-BR');
    document.querySelectorAll('#listaFornecedores tr').forEach(function (linha) {
        linha.hidden = !linha.textContent.toLocaleLowerCase('pt-BR').includes(termo);
    });
});
</script>
</body>
</html>
