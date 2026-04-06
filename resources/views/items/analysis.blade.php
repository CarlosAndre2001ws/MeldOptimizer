@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <h2 class="text-center mb-4">Análise de Itens</h2>

            {{-- Formulário de Busca --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <form action="" method="GET">
                        <div class="input-group">
                            <input type="text" 
                                   name="search" 
                                   id="search" 
                                   class="form-control form-control-lg" 
                                   placeholder="Digite o nome ou ID do item..." 
                                   aria-label="Buscar item">
                            <button class="btn btn-primary btn-lg px-4" type="submit">
                                Buscar
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Área de Resultados (Vazia inicialmente) --}}
            <div class="card shadow-sm border-0" id="resultados-area">
                <div class="card-body text-center text-muted py-5">
                    <p class="mb-0">Os resultados da análise serão exibidos aqui.</p>
                    
                    {{-- 
                        Exemplo de onde o conteúdo será injetado futuramente:
                        <div class="resultado-item mt-3">...</div> 
                    --}}
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection
