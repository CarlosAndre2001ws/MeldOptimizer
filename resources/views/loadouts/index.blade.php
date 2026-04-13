@extends('layouts.app')
@section('title', 'Loadouts — MeldOptimizer')

@push('styles')
<style>
.loadout-card {
    background: var(--panel) !important;
    border: 1px solid var(--brd-1) !important;
    border-radius: 3px;
    position: relative;
    overflow: visible;
    transition: border-color 0.24s, transform 0.24s, box-shadow 0.24s;
    display: flex;
    flex-direction: column;
    height: 100%;
}
.loadout-card:hover {
    border-color: var(--brd-3) !important;
    transform: translateY(-3px);
    box-shadow: 0 14px 38px rgba(0,0,0,0.55), 0 0 25px var(--crystal-glow) !important;
}
.loadout-card .card-body { flex: 1; padding: 1.4rem 1.4rem 1rem; }
.loadout-card .card-footer { padding: 0.8rem 1.4rem; }
.loadout-name {
    font-family: 'Cinzel', serif;
    font-size: 1rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    color: var(--t-0);
    margin-bottom: 0.4rem;
}
.empty-state {
    background: var(--abyss) !important;
    border: 1px dashed var(--brd-2) !important;
    border-radius: 3px;
    padding: 4rem 2rem;
    text-align: center;
}
.empty-gem {
    font-size: 3.5rem;
    display: block;
    margin-bottom: 1rem;
    opacity: 0.5;
    animation: crystalPulse 3s ease-in-out infinite;
}
</style>
@endpush

@section('content')

<div class="pt-4 pb-2 anim-1">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-2">
        <div>
            <h2 class="mb-0" style="font-size:1.5rem; letter-spacing:0.08em;">Loadouts</h2>
            <p style="color:var(--t-2); font-style:italic; font-size:0.9rem; margin-top:0.2rem;">
                Configure gear sets and estimate materia meld costs
            </p>
        </div>
        <a href="{{ route('loadouts.create') }}" class="btn btn-primary">
            ✦ &nbsp;New Loadout
        </a>
    </div>
    <hr class="ff-divider">
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show anim-2" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($loadouts->isEmpty())
    <div class="empty-state anim-2">
        <span class="empty-gem">💎</span>
        <h5 style="font-family:'Cinzel',serif; color:var(--t-2); letter-spacing:0.06em;">No loadouts yet</h5>
        <p style="color:var(--t-3); font-style:italic; font-size:0.92rem; max-width:380px; margin:0.5rem auto 1.5rem;">
            Create your first loadout to plan your materia melding strategy and estimate the total Gil cost.
        </p>
        <a href="{{ route('loadouts.create') }}" class="btn btn-primary">Create First Loadout</a>
    </div>
@else
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @foreach($loadouts as $i => $loadout)
            @php $animCls = 'anim-' . min($i + 2, 5); @endphp
            <div class="col {{ $animCls }}">
                <div class="loadout-card ff-corners">

                    <div class="card-body">
                        <div class="loadout-name">{{ $loadout->name }}</div>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge bg-secondary">{{ $loadout->server }}</span>
                        </div>
                        <p style="color:var(--t-3); font-size:0.82rem; font-style:italic; margin:0;">
                            Updated {{ $loadout->updated_at->diffForHumans() }}
                        </p>
                    </div>

                    <div class="card-footer d-flex gap-2">
                        <a href="{{ route('loadouts.show', $loadout) }}"
                           class="btn btn-primary btn-sm flex-grow-1">
                            View Analysis
                        </a>
                        <a href="{{ route('loadouts.edit', $loadout) }}"
                           class="btn btn-outline-secondary btn-sm">Edit</a>
                        <form action="{{ route('loadouts.destroy', $loadout) }}" method="POST"
                              onsubmit="return confirm('Remove this loadout?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">✕</button>
                        </form>
                    </div>

                </div>
            </div>
        @endforeach
    </div>
@endif

@endsection
