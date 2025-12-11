<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Biblioteca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f8f9fa; }
        .capa-jogo { border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: transform 0.2s; }
        .capa-jogo:hover { transform: scale(2.0); } /* Zoom na capa ao passar o mouse */
        .table td { vertical-align: middle; }
    </style>
</head>
<body>
    
    <div class="container mt-5">
        <div class="text-center mb-4">
            <h1 class="display-5 fw-bold text-primary"><i class="bi bi-controller"></i> Minha Biblioteca de Jogos</h1>
            <p class="text-muted">Gerencie sua coleção pessoal</p>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body bg-light">
                <form action="{{ route('jogos.index') }}" method="GET" class="row g-3 align-items-center">
                    
                    <div class="col-md-2">
                        <a href="{{ route('jogos.create') }}" class="btn btn-success w-100 fw-bold">
                            <i class="bi bi-plus-circle"></i> Novo Jogo
                        </a>
                    </div>

                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                            <input type="text" name="busca" class="form-control" placeholder="Pesquisar por nome..." value="{{ request('busca') }}">
                            <button class="btn btn-primary" type="submit">Buscar</button>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text">Ordenar por</span>
                            <select name="ordem" class="form-select" onchange="this.form.submit()">
                                <option value="nota_maior" {{ request('ordem') == 'nota_maior' ? 'selected' : '' }}>⭐ Melhores Avaliados</option>
                                <option value="nota_menor" {{ request('ordem') == 'nota_menor' ? 'selected' : '' }}>🔻 Piores Avaliados</option>
                                <option value="alfabetica" {{ request('ordem') == 'alfabetica' ? 'selected' : '' }}>🔤 Nome (A-Z)</option>
                                <option value="recentes" {{ request('ordem') == 'recentes' ? 'selected' : '' }}>🆕 Mais Recentes</option>
                                <option value="antigos" {{ request('ordem') == 'antigos' ? 'selected' : '' }}>🕰️ Mais Antigos</option>
                            </select>
                        </div>
                    </div>

                </form>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-body p-0">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">Capa</th>
                            <th>Nome</th>
                            <th>Info</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Nota</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
    @foreach($jogos as $jogo)
        <tr>
            <td class="text-center" style="width: 120px;"> @if($jogo->capa)
                    <img src="{{ asset('storage/' . $jogo->capa) }}" 
                         class="capa-jogo shadow" 
                         style="width: 100px; height: auto; border-radius: 5px;">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded shadow-sm" 
                         style="width: 100px; height: 140px; margin: 0 auto;">
                        <i class="bi bi-image fs-1"></i>
                    </div>
                @endif
            </td>
            
            <td class="align-middle">
                <strong class="fs-5">{{ $jogo->titulo }}</strong>
                <div class="text-muted small">{{ $jogo->desenvolvedora }}</div>
            </td>

            <td class="align-middle">
                <span class="badge bg-secondary">{{ $jogo->genero }}</span>
                <span class="badge bg-dark">{{ $jogo->plataforma }}</span>
                <div class="small text-muted mt-1">Lançamento: {{ $jogo->ano_lancamento }}</div>
            </td>

            <td class="text-center align-middle">
                @php
                    $corStatus = match($jogo->status) {
                        'Jogando' => 'primary',
                        'Concluído' => 'success',
                        'Quero Jogar' => 'warning',
                        'Pausado' => 'secondary',
                        'Abandonado' => 'danger',
                        default => 'light'
                    };
                @endphp
                <span class="badge bg-{{ $corStatus }} fs-6">{{ $jogo->status }}</span>
            </td>

            <td class="text-center align-middle">
                <h5 class="m-0 fw-bold">
                    @if($jogo->nota >= 9) <span class="text-warning">★</span>
                    @elseif($jogo->nota >= 7) <span class="text-primary">★</span>
                    @else <span class="text-muted">★</span>
                    @endif
                    {{ $jogo->nota }}
                </h5>
            </td>

            <td class="text-center align-middle">
                <div class="btn-group" role="group">
                    <a href="{{ route('jogos.edit', $jogo->id) }}" class="btn btn-outline-primary" title="Editar">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    
                    <form action="{{ route('jogos.destroy', $jogo->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger" title="Excluir">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </td>
        </tr>
    @endforeach
</tbody>
                </table>
            </div>
        </div>
        
        @if(count($jogos) == 0)
            <div class="alert alert-info mt-4 text-center">
                <i class="bi bi-info-circle"></i> Nenhum jogo encontrado. Que tal cadastrar um novo?
            </div>
        @endif

        <footer class="mt-5 text-center text-muted small mb-3">
            Desenvolvido com Laravel 9 & Bootstrap 5
        </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>