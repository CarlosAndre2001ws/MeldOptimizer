@extends('layouts.app')
@section('title', 'MeldOptimizer — Market Board Analysis')

@section('content')

{{-- ░░ HERO ░░ --}}
<div class="ff-hero anim-1">
    <h1 class="ff-hero-title">Meld Optimizer</h1>
    <p class="ff-hero-sub">Navigate the market boards. Master the meld.</p>
    <hr class="ff-divider" style="max-width: 360px; margin: 1.5rem auto 0;">
</div>

{{-- ░░ FEATURE CARDS ░░ --}}
<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 pb-2">

    <div class="col anim-2">
        <a href="{{ route('materia.index') }}" class="feature-card ff-corners"
           style="--feature-color: var(--crystal); --feature-glow: var(--crystal-glow);">
            <span class="feature-icon">💎</span>
            <div class="feature-title">Materia</div>
            <div class="feature-desc">Browse all materia types &amp; grades</div>
        </a>
    </div>

    <div class="col anim-3">
        <a href="{{ route('loadouts.index') }}" class="feature-card ff-corners"
           style="--feature-color: var(--gold); --feature-glow: var(--gold-faint);">
            <span class="feature-icon">⚔️</span>
            <div class="feature-title">Loadouts</div>
            <div class="feature-desc">Plan your gear &amp; estimate meld costs</div>
        </a>
    </div>

    <div class="col anim-4">
        <a href="{{ route('market-prices.index') }}" class="feature-card ff-corners"
           style="--feature-color: var(--c-quickarm); --feature-glow: rgba(56,212,148,0.12);">
            <span class="feature-icon">📊</span>
            <div class="feature-title">Market</div>
            <div class="feature-desc">Live Universalis price boards</div>
        </a>
    </div>

    <div class="col anim-5">
        <a href="{{ route('items.index') }}" class="feature-card ff-corners"
           style="--feature-color: var(--c-quicktongue); --feature-glow: rgba(160,128,245,0.12);">
            <span class="feature-icon">📜</span>
            <div class="feature-title">Items</div>
            <div class="feature-desc">Search the item database</div>
        </a>
    </div>

</div>

{{-- ░░ INFO STRIP ░░ --}}
<div class="row g-3 mt-3">
    <div class="col-md-4 anim-2">
        <div class="ff-stat" style="--accent: var(--crystal-dim);">
            <div class="ff-stat-label">Materia Types</div>
            <div class="ff-stat-value" style="color: var(--crystal);">7</div>
        </div>
    </div>
    <div class="col-md-4 anim-3">
        <div class="ff-stat" style="--accent: var(--gold-dim);">
            <div class="ff-stat-label">Grades per Type</div>
            <div class="ff-stat-value" style="color: var(--gold);">XII</div>
        </div>
    </div>
    <div class="col-md-4 anim-4">
        <div class="ff-stat" style="--accent: rgba(56,204,120,0.4);">
            <div class="ff-stat-label">Data Centers</div>
            <div class="ff-stat-value" style="color: var(--safe);">4</div>
        </div>
    </div>
</div>

{{-- ░░ MELD PROBABILITY LEGEND ░░ --}}
<div class="mt-4 anim-5">
    <div class="ff-section">Meld Success Rates</div>
    <div class="card" style="background: var(--abyss) !important;">
        <div class="card-body py-3">
            <div class="row text-center g-3">
                <div class="col-6 col-md-3">
                    <div class="ff-slot ff-slot-safe d-block mb-1" style="justify-content:center;">Regular Slot</div>
                    <div class="ff-stat-value" style="font-size:1.4rem; color: var(--safe);">100%</div>
                    <small style="color: var(--t-3); font-family: 'Cinzel', serif; font-size: 0.6rem; letter-spacing: 0.1em;">GUARANTEED</small>
                </div>
                <div class="col-6 col-md-3">
                    <div class="ff-slot ff-slot-risky d-block mb-1" style="justify-content:center;">1st Overmeld</div>
                    <div class="ff-stat-value" style="font-size:1.4rem; color: var(--risky);">40%</div>
                    <small style="color: var(--t-3); font-family: 'Cinzel', serif; font-size: 0.6rem; letter-spacing: 0.1em;">≈ 2.5 materia</small>
                </div>
                <div class="col-6 col-md-3">
                    <div class="ff-slot ff-slot-hard d-block mb-1" style="justify-content:center;">2nd Overmeld</div>
                    <div class="ff-stat-value" style="font-size:1.4rem; color: var(--hard);">10%</div>
                    <small style="color: var(--t-3); font-family: 'Cinzel', serif; font-size: 0.6rem; letter-spacing: 0.1em;">≈ 10 materia</small>
                </div>
                <div class="col-6 col-md-3">
                    <div class="ff-slot ff-slot-extreme d-block mb-1" style="justify-content:center;">3rd Overmeld</div>
                    <div class="ff-stat-value" style="font-size:1.4rem; color: var(--extreme);">7%</div>
                    <small style="color: var(--t-3); font-family: 'Cinzel', serif; font-size: 0.6rem; letter-spacing: 0.1em;">≈ 14 materia</small>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
