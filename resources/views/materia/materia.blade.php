@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="mb-0">Heaven's Eye Materia</h2>
            <p class="text-muted mb-0">Market Analysis - Data Center: <strong>{{ $server }}</strong></p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <form action="{{ route('materia.index') }}" method="GET" class="d-flex justify-content-md-end">
                <select name="server" class="form-select w-auto me-2" onchange="this.form.submit()">
                    <option value="North-America" {{ $server === 'North-America' ? 'selected' : '' }}>North America</option>
                    <option value="Europe" {{ $server === 'Europe' ? 'selected' : '' }}>Europe</option>
                    <option value="Japan" {{ $server === 'Japan' ? 'selected' : '' }}>Japan</option>
                    <option value="Oceania" {{ $server === 'Oceania' ? 'selected' : '' }}>Oceania</option>
                </select>
                <noscript><button type="submit" class="btn btn-secondary">Go</button></noscript>
            </form>
        </div>
    </div>

    @if(empty($materiaList))
        <div class="alert alert-warning text-center">
            {{ config('materia.message.error.no-data') }}
        </div>
    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach($materiaList as $materia)
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 text-center">
                        <div class="card-body">
                            @if($materia['icon'])
                                <img src="{{ $materia['icon'] }}" alt="{{ $materia['name'] }}" class="mb-3" style="width: 48px; height: 48px; object-fit: contain;">
                            @else
                                <div class="mb-3 text-muted d-flex align-items-center justify-content-center" style="height: 48px; font-size: 24px;">
                                    <i class="bi bi-gem"></i>
                                </div>
                            @endif

                            <h5 class="card-title fw-bold" style="font-size: 1rem;">{{ $materia['name'] }}</h5>

                            <hr class="my-3">

                            @if(isset($materia['minPrice']))
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>Minimum Price:</span>
                                    <strong class="text-white">{{ number_format($materia['minPrice'], 0, ',', '.') }} Gil</strong>
                                </div>
                            @else
                                <div class="text-muted small">{{ config('materia.message.error.no-price') }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
