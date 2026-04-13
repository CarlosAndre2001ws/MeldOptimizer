@extends('layouts.app')
@section('title', 'Materia — MeldOptimizer')

@push('styles')
<style>
.materia-card {
    background: var(--panel) !important;
    border: 1px solid var(--brd-1) !important;
    border-radius: 3px;
    padding: 1.8rem 1.2rem 1.4rem;
    text-align: center;
    position: relative;
    overflow: hidden;
    transition: border-color 0.26s, transform 0.26s, box-shadow 0.26s;
    text-decoration: none !important;
    display: block;
    color: inherit;
}
.materia-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: var(--materia-color, var(--crystal));
    opacity: 0;
    transition: opacity 0.26s;
}
.materia-card:hover {
    border-color: var(--brd-3) !important;
    transform: translateY(-5px);
    box-shadow: 0 16px 40px rgba(0,0,0,0.55), 0 0 30px var(--materia-glow, var(--crystal-glow)) !important;
    color: var(--t-0);
}
.materia-card:hover::before { opacity: 1; }
.materia-card:hover .materia-ring { border-color: var(--materia-color, var(--crystal)); }
.materia-name {
    font-family: 'Cinzel', serif;
    font-size: 0.85rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    color: var(--t-1);
    transition: color 0.22s;
}
.materia-card:hover .materia-name { color: var(--t-0); }
.view-prices {
    font-family: 'Cinzel', serif;
    font-size: 0.6rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--t-3);
    margin-top: 0.6rem;
    transition: color 0.22s;
}
.materia-card:hover .view-prices { color: var(--materia-color, var(--crystal)); }
</style>
@endpush

@section('content')

<div class="pt-4 pb-2 anim-1">
    <h2 class="mb-1" style="font-size: 1.5rem; letter-spacing: 0.08em;">Materia</h2>
    <p style="color: var(--t-2); font-style: italic; font-size: 0.95rem;">
        Select a materia type to view market prices across all grades.
    </p>
    <hr class="ff-divider">
</div>

@php
$typeColors = [
    'heavens_eye'  => ['color' => '#3dbef5', 'glow' => 'rgba(61,190,245,0.18)',  'bg' => 'rgba(61,190,245,0.08)'],
    'savage_aim'   => ['color' => '#f57070', 'glow' => 'rgba(245,112,112,0.18)', 'bg' => 'rgba(245,112,112,0.08)'],
    'savage_might' => ['color' => '#f5a030', 'glow' => 'rgba(245,160,48,0.18)',  'bg' => 'rgba(245,160,48,0.08)'],
    'quickarm'     => ['color' => '#38d494', 'glow' => 'rgba(56,212,148,0.18)',  'bg' => 'rgba(56,212,148,0.08)'],
    'quicktongue'  => ['color' => '#a080f5', 'glow' => 'rgba(160,128,245,0.18)', 'bg' => 'rgba(160,128,245,0.08)'],
    'battledance'  => ['color' => '#f070a8', 'glow' => 'rgba(240,112,168,0.18)', 'bg' => 'rgba(240,112,168,0.08)'],
    'piety'        => ['color' => '#60aaf5', 'glow' => 'rgba(96,170,245,0.18)',  'bg' => 'rgba(96,170,245,0.08)'],
];
@endphp

@if(empty($materiaList))
    <div class="alert alert-warning text-center mt-4">
        {{ config('materia.message.error.no-data') }}
    </div>
@else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        @foreach($materiaList as $i => $materia)
            @php
                $type    = $materia['type'] ?? 'heavens_eye';
                $tc      = $typeColors[$type] ?? $typeColors['heavens_eye'];
                $animCls = 'anim-' . min($i + 2, 5);
            @endphp
            <div class="col {{ $animCls }}">
                <a href="{{ route('materia.prices', ['server' => 'Crystal', 'id' => $materia['id']]) }}"
                   class="materia-card ff-corners"
                   style="--materia-color:{{ $tc['color'] }}; --materia-glow:{{ $tc['glow'] }};">

                    <div class="materia-ring"
                         style="--ring-border:{{ $tc['color'] }}40; --ring-glow:{{ $tc['glow'] }}; --ring-bg:{{ $tc['bg'] }}; --ring-color:{{ $tc['color'] }};">
                        @if($materia['icon'])
                            <img src="{{ $materia['icon'] }}" alt="{{ $materia['name'] }}"
                                 style="width:40px; height:40px; object-fit:contain;">
                        @else
                            <span style="font-size:1.6rem;">💎</span>
                        @endif
                    </div>

                    <div class="materia-name">
                        {{ rtrim($materia['name'], 'I') }}
                    </div>
                    <div class="view-prices">View Prices →</div>
                </a>
            </div>
        @endforeach
    </div>
@endif

@endsection
