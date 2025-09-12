<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Cadastro - Bleed To Save</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.11.2/css/all.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: #f8f9fa;
        }
        .navbar {
            background: #fff;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .navbar-brand img {
            height: 50px;
        }
        .section-heading {
            color: #dc3545;
            font-weight: 700;
            margin-top: 100px;
        }
        .register-card {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background: #dc3545;
            border: none;
            font-size: 18px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background: #b52a36;
        }
        .modal-header {
            background: #dc3545;
            color: #fff;
        }
        .modal-footer .btn-secondary {
            background: #6c757d;
            border: none;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #dc3545;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a href="{{ url('/') }}" class="navbar-brand">
            <img src="{{ asset('v/imgs/nav-logo.png') }}" alt="Logo">
        </a>
    </div>
</nav>

<!-- Formulário Principal (envolve tudo) -->
<div class="container">
    <h1 class="text-center section-heading">Cadastro</h1>
    <div class="col-lg-6 col-md-8 mx-auto register-card mt-4">

        @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <strong>Erros encontrados:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
        <form id="full-form" method="POST" action="{{ route('cadastro.store') }}">
            @csrf
            <!-- Campos principais -->
            <div class="form-group">
                <label for="name">Nome</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="role">Tipo de Conta</label>
                <select id="role" name="role" class="form-control">
                    <option value="doador" selected>Doador</option>
                    <option value="centro">Centro de Saúde</option>
                </select>
            </div>

            <!-- Botão para abrir modal -->
            <div class="text-right">
                <button type="button" class="btn btn-primary btn-lg" data-toggle="modal" data-target="#extraModal">
                    Próximo
                </button>
            </div>

            <!-- Modal -->
            <div class="modal fade" id="extraModal" tabindex="-1" aria-labelledby="extraModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="extraModalLabel">Informações Adicionais</h5>
                            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <!-- Campos DOADOR -->
                            <div id="doador-fields">
                                <div class="form-group">
                                    <label>Data de Nascimento</label>
                                    <input type="date" name="data_nascimento" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Sexo</label>
                                    <select name="sexo" class="form-control">
                                        <option value="M">Masculino</option>
                                        <option value="F">Feminino</option>
                                        <option value="O">Outro</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Tipo Sanguíneo</label>
                                    <select name="tipo_sanguineo" class="form-control">
                                        <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
                                        <option>AB+</option><option>AB-</option><option>O+</option><option>O-</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Telefone</label>
                                    <input type="text" name="telefone" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Endereço</label>
                                    <input type="text" name="endereco" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Peso (kg)</label>
                                    <input type="number" name="peso_kg" class="form-control" step="0.01">
                                </div>
                            </div>

                            <!-- Campos CENTRO -->
                            <div id="centro-fields" style="display:none;">
                                <div class="form-group">
                                    <label>Nome do Centro</label>
                                    <input type="text" name="nome_centro" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Endereço</label>
                                    <input type="text" name="endereco_centro" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Telefone</label>
                                    <input type="text" name="telefone_centro" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>E-mail do Centro</label>
                                    <input type="email" name="email_centro" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Responsável</label>
                                    <input type="text" name="responsavel" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Voltar</button>
                            <!-- SUBMITE TODO FORM -->
                            <button type="submit" class="btn btn-primary">Finalizar Cadastro</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    // Mostra os campos corretos ao abrir o modal
    $('#extraModal').on('show.bs.modal', function () {
        const role = $('#role').val();
        $('#doador-fields').toggle(role === 'doador');
        $('#centro-fields').toggle(role === 'centro');
    });
</script>
</body>
</html>
