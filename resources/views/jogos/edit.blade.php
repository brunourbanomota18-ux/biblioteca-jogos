<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Jogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style> 
        body { background-color: #f8f9fa; } 
        .form-label { font-weight: 500; color: #555; }
    </style>
</head>
<body>
    
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header bg-primary text-white py-3">
                        <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Editar Jogo</h4>
                    </div>
                    
                    <div class="card-body p-4">
                        <form action="{{ route('jogos.update', $jogo->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <h5 class="text-primary mb-3 pb-2 border-bottom"><i class="bi bi-info-circle me-1"></i> Informações Básicas</h5>
                            
                            <div class="mb-3">
                                <label class="form-label">Nome do Jogo *</label>
                                <input type="text" name="titulo" class="form-control form-control-lg" value="{{ $jogo->titulo }}" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Desenvolvedora</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-building"></i></span>
                                        <input type="text" name="desenvolvedora" class="form-control" value="{{ $jogo->desenvolvedora }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Ano de Lançamento</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                        <input type="number" name="ano_lancamento" class="form-control" value="{{ $jogo->ano_lancamento }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Gênero</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                        <input type="text" name="genero" class="form-control" value="{{ $jogo->genero }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Plataforma</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-display"></i></span>
                                        <input type="text" name="plataforma" class="form-control" value="{{ $jogo->plataforma }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4 p-3 bg-light rounded border">
                                <label class="form-label text-dark fw-bold mb-3"><i class="bi bi-image me-1"></i> Gerenciar Capa</label>
                                
                                <div class="d-flex align-items-center gap-4">
                                    <div class="text-center">
                                        @if($jogo->capa)
                                            <img src="{{ asset('storage/' . $jogo->capa) }}" class="rounded shadow-sm border" style="width: 80px; height: auto;">
                                            <div class="small text-muted mt-1">Atual</div>
                                        @else
                                            <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center" style="width: 80px; height: 100px;">
                                                <i class="bi bi-camera-video-off fs-4"></i>
                                            </div>
                                            <div class="small text-muted mt-1">Sem capa</div>
                                        @endif
                                    </div>

                                    <div class="flex-grow-1">
                                        <label class="small text-muted mb-1">Trocar imagem (Opcional)</label>
                                        <input type="file" name="capa" class="form-control" accept="image/*">
                                    </div>
                                </div>
                            </div>

                            <h5 class="text-warning mb-3 pb-2 border-bottom"><i class="bi bi-star-fill me-1"></i> Minha Avaliação</h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status Atual</label>
                                    <select name="status" class="form-select" required>
                                        <option value="Quero Jogar" {{ $jogo->status == 'Quero Jogar' ? 'selected' : '' }}>⭐ Quero Jogar</option>
                                        <option value="Jogando" {{ $jogo->status == 'Jogando' ? 'selected' : '' }}>🎮 Jogando</option>
                                        <option value="Concluído" {{ $jogo->status == 'Concluído' ? 'selected' : '' }}>✅ Concluído (Zerado)</option>
                                        <option value="Pausado" {{ $jogo->status == 'Pausado' ? 'selected' : '' }}>⏸ Pausado</option>
                                        <option value="Abandonado" {{ $jogo->status == 'Abandonado' ? 'selected' : '' }}>❌ Abandonado</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nota (0 a 10)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-warning text-dark fw-bold">★</span>
                                        <input type="number" name="nota" class="form-control" min="0" max="10" step="0.1" value="{{ $jogo->nota }}">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Observações / Review</label>
                                <textarea name="observacoes" class="form-control" rows="3">{{ $jogo->observacoes }}</textarea>
                            </div>

                            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                                <a href="{{ route('jogos.index') }}" class="btn btn-outline-secondary px-4">
                                    <i class="bi bi-x-lg"></i> Cancelar
                                </a>
                                <button type="submit" class="btn btn-primary px-4 fw-bold">
                                    <i class="bi bi-save"></i> Salvar Alterações
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>