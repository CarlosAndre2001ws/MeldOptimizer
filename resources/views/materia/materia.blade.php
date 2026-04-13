@extends('layouts.app')
@section('title', "Heaven's Eye — MeldOptimizer")

@push('styles')
<style>
.price-card {
    background: var(--panel) !important;
    border: 1px solid var(--brd-1) !important;
    border-radius: 3px;
    padding: 1.4rem 1rem 1.2rem;
    text-align: center;
    position: relative;
    overflow: hidden;
    transition: border-color 0.24s, transform 0.24s, box-shadow 0.24s;
    display: flex;
    flex-direction: column;
    height: 100%;
}
.price-card:hover {
    border-color: var(--crystal-dim) !important;
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(0,0,0,0.5), 0 0 22px var(--crystal-glow) !important;
}
.grade-badge {
    font-family: 'Cinzel', serif;
    font-size: 0.6rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--t-3);
    margin-bottom: 0.6rem;
}
.materia-card-name {
    font-family: 'Cinzel', serif;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--t-1);
    margin: 0.6rem 0 0.8rem;
    letter-spacing: 0.04em;
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}
.price-line { border-top: 1px solid var(--brd-0); padding-top: 0.75rem; }

/* Server selector form */
.server-form select {
    min-width: 180px;
    font-family: 'Cinzel', serif;
    font-size: 0.72rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
}

/* Listing mini-table */
.listing-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.18rem 0;
    border-top: 1px solid var(--brd-0);
    font-size: 0.72rem;
}
.listing-row:first-child { border-top: none; }
.listing-world {
    font-family: 'Cinzel', serif;
    font-size: 0.6rem;
    letter-spacing: 0.07em;
    color: var(--t-3);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 60%;
}
.listing-price {
    color: var(--t-1);
    font-family: 'Rajdhani', sans-serif;
    font-weight: 600;
    white-space: nowrap;
}
</style>
@endpush

@section('content')

<div class="pt-4 pb-2 anim-1">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-2">
        <div>
            <h2 class="mb-0" style="font-size:1.4rem; letter-spacing:0.08em;">Heaven's Eye Materia</h2>
            <p style="color:var(--t-2); font-style:italic; font-size:0.9rem; margin:0.2rem 0 0;">
                Market prices — Data Center: <span style="color:var(--crystal);">{{ $server }}</span>
            </p>
        </div>
        <div class="server-form">
            <div class="d-flex gap-2 align-items-center">
                <select id="dc-select" class="form-select form-select-sm" onchange="changeDc(this.value)">
                    @php
                    $dcGroups = [
                        'North-America' => ['Aether','Crystal','Dynamis','Primal'],
                        'Europe'        => ['Chaos','Light'],
                        'Japan'         => ['Elemental','Gaia','Mana','Meteor'],
                        'Oceania'       => ['Materia'],
                    ];
                    @endphp
                    @foreach($dcGroups as $location => $dcs)
                        <optgroup label="{{ $location }}">
                            @foreach($dcs as $dc)
                                <option value="{{ $dc }}" {{ $server === $dc ? 'selected' : '' }}>{{ $dc }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <hr class="ff-divider">
</div>

@if(empty($materiaList))
    <div class="alert alert-warning text-center">
        {{ config('materia.message.error.no-data') }}
    </div>
@else
    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-3">
        @foreach($materiaList as $i => $materia)
            @php
                $grades = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
                $grade  = $grades[$i] ?? ($i + 1);
                $animCls = 'anim-' . min($i + 2, 5);
            @endphp
            <div class="col {{ $animCls }}" style="display:flex;">
                <a href="https://universalis.app/market/{{ $materia['id'] }}"
                   target="_blank" rel="noopener"
                   class="price-card ff-corners text-decoration-none"
                   style="display:block; color:inherit;">

                    <div class="grade-badge">Grade {{ $grade }}</div>

                    <div class="materia-ring mx-auto"
                         style="width:52px; height:52px; margin-bottom:0;
                                --ring-border: var(--crystal-dim);
                                --ring-glow: var(--crystal-glow);
                                --ring-bg: var(--crystal-faint);">
                        @if($materia['icon'])
                            <img src="{{ $materia['icon'] }}" alt="{{ $materia['name'] }}"
                                 style="width:32px; height:32px; object-fit:contain;">
                        @else
                            <span style="font-size:1.3rem;">💎</span>
                        @endif
                    </div>

                    <div class="materia-card-name">{{ $materia['name'] }}</div>

                    <div class="price-line">
                        @if(isset($materia['minPrice']) && $materia['minPrice'] !== null)
                            <div class="ff-price-sm n">
                                {{ number_format($materia['minPrice'], 0, ',', '.') }}
                            </div>
                            <div style="font-family:'Cinzel',serif; font-size:0.55rem; letter-spacing:0.1em; color:var(--gold-dim); margin-top:0.1rem;">GIL</div>
                        @else
                            <div style="color:var(--t-3); font-size:0.78rem; font-style:italic;">
                                {{ config('materia.message.error.no-price') }}
                            </div>
                        @endif

                        @if(!empty($materia['listings']))
                            <div style="margin-top:0.6rem;">
                                @foreach($materia['listings'] as $listing)
                                    <div class="listing-row">
                                        <span class="listing-world">{{ $listing['world'] ?? '—' }}</span>
                                        <span class="listing-price n">
                                            {{ number_format($listing['price'], 0, ',', '.') }}
                                            <span style="font-family:'Cinzel',serif; font-size:0.6rem; color:var(--t-2); font-weight:400;"> ×{{ $listing['quantity'] }}</span>
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                </a>
            </div>
        @endforeach
    </div>
@endif

@push('scripts')
<script>
function changeDc(dc) {
    const id = {{ (int) $id }};
    window.location.href = `/materia/${dc}/${id}`;
}
</script>
@endpush

@endsection
