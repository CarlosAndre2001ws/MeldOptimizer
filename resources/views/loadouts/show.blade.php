@extends('layouts.app')
@section('title', '{{ $loadout->name }} — MeldOptimizer')

@push('styles')
<style>
/* === Analysis Page === */
.analysis-hero {
    padding: 2.5rem 0 1.5rem;
    position: relative;
}
.analysis-hero::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg,
        transparent, var(--brd-2) 25%, var(--crystal-dim) 50%, var(--brd-2) 75%, transparent);
    opacity: 0.6;
}

.gear-panel {
    background: var(--panel) !important;
    border: 1px solid var(--brd-1) !important;
    border-radius: 3px;
    margin-bottom: 0.75rem;
    overflow: hidden;
    transition: border-color 0.22s;
}
.gear-panel:hover { border-color: var(--brd-2) !important; }

.gear-panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.85rem 1.25rem;
    border-bottom: 1px solid var(--brd-0);
    background: rgba(0,0,0,0.22);
}

.gear-slot-label {
    font-family: 'Cinzel', serif;
    font-size: 0.6rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--t-3);
}

.gear-item-name {
    font-family: 'Cinzel', serif;
    font-size: 0.88rem;
    font-weight: 600;
    color: var(--t-0);
    margin-top: 0.1rem;
}

.summary-table td, .summary-table th { vertical-align: middle; }

.materia-thumb {
    width: 28px; height: 28px;
    object-fit: contain;
    border-radius: 50%;
    border: 1px solid var(--brd-1);
    padding: 2px;
    background: rgba(0,0,0,0.3);
}

.qty-expected {
    font-family: 'Rajdhani', sans-serif;
    font-weight: 600;
    font-size: 1rem;
}

/* Row highlight for overmeld slots */
.row-overmeld-1 td { border-left: 2px solid var(--risky) !important; }
.row-overmeld-2 td { border-left: 2px solid var(--hard)  !important; }
.row-overmeld-3 td { border-left: 2px solid var(--extreme) !important; }
.row-overmeld-invalid td { border-left: 2px solid var(--extreme) !important; background: rgba(232,64,64,0.05); }
.ff-slot-invalid {
    background: rgba(232,64,64,0.12) !important;
    color: var(--extreme) !important;
    border-color: rgba(232,64,64,0.35) !important;
}

/* Grand total section */
.grand-total-box {
    background: var(--abyss);
    border: 1px solid var(--brd-2);
    border-radius: 3px;
    padding: 2rem 2.5rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.grand-total-box::before {
    content: '';
    position: absolute;
    top: 0; left: 15%; right: 15%;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--gold-dim), var(--gold), var(--gold-dim), transparent);
}
.grand-total-label {
    font-family: 'Cinzel', serif;
    font-size: 0.65rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--t-3);
    margin-bottom: 0.6rem;
}

/* Legend strip */
.legend-strip {
    background: rgba(0,0,0,0.2);
    border: 1px solid var(--brd-0);
    border-radius: 3px;
    padding: 0.75rem 1.25rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.85rem 1.4rem;
    margin-top: 1.5rem;
}
.legend-item {
    display: flex;
    align-items: center;
    gap: 0.45rem;
    font-family: 'Cinzel', serif;
    font-size: 0.62rem;
    letter-spacing: 0.08em;
    color: var(--t-2);
}

/* Expected vs worst case toggle */
.view-toggle {
    display: flex;
    gap: 0.3rem;
    background: var(--abyss);
    border: 1px solid var(--brd-1);
    border-radius: 2px;
    padding: 3px;
}
.view-toggle-btn {
    padding: 0.22rem 0.75rem;
    border-radius: 1px;
    font-family: 'Cinzel', serif;
    font-size: 0.62rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    background: transparent;
    border: none;
    color: var(--t-2);
    cursor: pointer;
    transition: all 0.18s ease;
}
.view-toggle-btn.active {
    background: rgba(61,190,245,0.12);
    color: var(--crystal-bright);
}
</style>
@endpush

@section('content')

{{-- ░░ HERO HEADER ░░ --}}
<div class="analysis-hero anim-1">
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
        <div>
            <p style="font-family:'Cinzel',serif; font-size:0.62rem; letter-spacing:0.16em; text-transform:uppercase; color:var(--t-3); margin-bottom:0.3rem;">
                Loadout Analysis
            </p>
            <h1 style="font-family:'Cinzel Decorative',serif; font-size:clamp(1.4rem,3vw,2rem); letter-spacing:0.08em; margin-bottom:0.3rem;">
                {{ $loadout->name }}
            </h1>
            @php $dcInfo = \App\Services\LoadoutService::getDcInfo($loadout->server); @endphp
            <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
                @if($dcInfo['region'])
                    <span class="badge bg-secondary" style="font-size:0.65rem; letter-spacing:0.06em;">{{ $dcInfo['region'] }}</span>
                    <span style="color:var(--t-3); font-size:0.75rem;">›</span>
                @endif
                <span class="badge" style="background:rgba(61,190,245,0.15); border:1px solid var(--crystal-dim); color:var(--crystal-bright); font-family:'Cinzel',serif; font-size:0.7rem; letter-spacing:0.06em;">
                    {{ $loadout->server }}
                </span>
                <span style="color:var(--t-3); font-size:0.8rem; font-style:italic;">
                    Updated {{ $loadout->updated_at->diffForHumans() }}
                </span>
            </div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('loadouts.edit', $loadout) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
            <a href="{{ route('loadouts.index') }}" class="btn btn-outline-secondary btn-sm">← Loadouts</a>
            <form action="{{ route('loadouts.destroy', $loadout) }}" method="POST"
                  onsubmit="return confirm('Remove this loadout?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger btn-sm">Remove</button>
            </form>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(empty($analysis['gear']))
    <div class="text-center py-5 mt-4" style="background:var(--abyss); border:1px dashed var(--brd-2); border-radius:3px;">
        <p style="font-family:'Cinzel',serif; color:var(--t-2); letter-spacing:0.06em;">No equipment configured</p>
        <a href="{{ route('loadouts.edit', $loadout) }}" class="btn btn-primary btn-sm mt-2">Configure Gear</a>
    </div>
@else

{{-- ░░ SUMMARY STATS ░░ --}}
<div class="row g-3 mt-3 anim-2">
    <div class="col-md-4">
        <div class="grand-total-box">
            <div class="grand-total-label">Total Expected Cost</div>
            @if($analysis['total_expected_cost'] > 0)
                <div class="ff-price-xl n">
                    {{ number_format($analysis['total_expected_cost'], 0, ',', '.') }}
                </div>
                <div style="font-family:'Cinzel',serif; font-size:0.58rem; letter-spacing:0.16em; color:var(--gold-dim); margin-top:0.3rem;">GIL</div>
            @else
                <div style="color:var(--t-3); font-style:italic; font-size:0.9rem;">Prices unavailable</div>
            @endif
        </div>
    </div>
    <div class="col-md-4">
        <div class="ff-stat h-100" style="--accent:var(--crystal-dim);">
            <div class="ff-stat-label">Gear Pieces</div>
            <div class="ff-stat-value">{{ count($analysis['gear']) }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="ff-stat h-100" style="--accent:rgba(160,128,245,0.4);">
            <div class="ff-stat-label">Materia Types</div>
            <div class="ff-stat-value" style="color: var(--c-quicktongue);">{{ count($analysis['summary']) }}</div>
        </div>
    </div>
</div>

{{-- ░░ MATERIA SUMMARY TABLE ░░ --}}
@if(!empty($analysis['summary']))
<div class="mt-4 anim-3">
    <div class="ff-section">Materia Summary</div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover summary-table mb-0">
                <thead>
                    <tr>
                        <th>Materia</th>
                        <th class="text-center">Total Qty Expected</th>
                        <th class="text-end">Unit Price</th>
                        <th class="text-end">Expected Cost</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($analysis['summary'] as $row)
                    <tr>
                        <td>
                            <a href="https://universalis.app/market/{{ $row['materia_id'] }}"
                               target="_blank" rel="noopener"
                               class="d-flex align-items-center gap-2 text-decoration-none"
                               style="color:inherit;">
                                @if($row['materia_icon'])
                                    <img src="{{ $row['materia_icon'] }}" alt="" class="materia-thumb">
                                @endif
                                <span style="font-family:'Cinzel',serif; font-size:0.82rem;">
                                    {{ $row['materia_name'] }}
                                </span>
                            </a>
                        </td>
                        <td class="text-center">
                            <span class="qty-expected n" style="color:var(--t-0);">
                                ≈ {{ number_format($row['total_expected_qty'], 1) }}
                            </span>
                        </td>
                        <td class="text-end">
                            @if($row['unit_price'])
                                <span class="n" style="color:var(--t-1);">
                                    {{ number_format($row['unit_price'], 0, ',', '.') }}
                                </span>
                                <span style="font-family:'Cinzel',serif; font-size:0.55rem; letter-spacing:0.1em; color:var(--t-3);"> gil</span>
                            @else
                                <span style="color:var(--t-3);">—</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if($row['total_expected_cost'] > 0)
                                <span class="ff-price n">
                                    {{ number_format($row['total_expected_cost'], 0, ',', '.') }}
                                </span>
                                <span style="font-family:'Cinzel',serif; font-size:0.55rem; letter-spacing:0.1em; color:var(--gold-dim);"> gil</span>
                            @else
                                <span style="color:var(--t-3);">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                @if($analysis['total_expected_cost'] > 0)
                <tfoot>
                    <tr>
                        <td colspan="3"
                            style="font-family:'Cinzel',serif; font-size:0.68rem; letter-spacing:0.12em; text-transform:uppercase; color:var(--t-2); text-align:right;">
                            Total Expected
                        </td>
                        <td class="text-end">
                            <span class="ff-price n" style="font-size:1.1rem;">
                                {{ number_format($analysis['total_expected_cost'], 0, ',', '.') }}
                            </span>
                            <span style="font-family:'Cinzel',serif; font-size:0.58rem; letter-spacing:0.1em; color:var(--gold-dim);"> gil</span>
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endif

{{-- ░░ PER-GEAR BREAKDOWN ░░ --}}
<div class="mt-4 anim-4">
    <div class="ff-section">Slot Breakdown</div>

    @foreach($analysis['gear'] as $gear)
    <div class="gear-panel">
        <div class="gear-panel-header">
            <div>
                <div class="gear-slot-label">{{ $gear['slot_label'] }}</div>
                <div class="gear-item-name">{{ $gear['item_name'] }}</div>
            </div>
            <span class="badge bg-secondary">
                {{ $gear['regular_slots'] }} regular slot{{ $gear['regular_slots'] !== 1 ? 's' : '' }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width:160px;">Slot</th>
                        <th>Materia</th>
                        <th class="text-center">Chance</th>
                        <th class="text-center">Qty Expected</th>
                        <th class="text-end">Unit Price</th>
                        <th class="text-end">Expected Cost</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($gear['slots'] as $slot)
                    @php
                        $pct = round($slot['probability'] * 100);
                        $ordinals = ['', '1st', '2nd', '3rd', '4th', '5th'];
                        if ($slot['is_regular']) {
                            $slotCls  = '';
                            $badgeCls = 'ff-slot ff-slot-safe';
                            $label    = "Slot {$slot['position']} · 100%";
                        } elseif ($slot['invalid_slot']) {
                            $slotCls  = 'row-overmeld-invalid';
                            $badgeCls = 'ff-slot ff-slot-invalid';
                            $oi = $slot['position'] - $gear['regular_slots'];
                            $ord = $ordinals[$oi] ?? "{$oi}th";
                            $label = "{$ord} Overmeld · Restricted";
                        } else {
                            $oi  = $slot['position'] - $gear['regular_slots'];
                            $ord = $ordinals[$oi] ?? "{$oi}th";
                            [$badgeCls, $slotCls] = match(true) {
                                $pct >= 50 => ['ff-slot ff-slot-risky',   'row-overmeld-1'],
                                $pct >= 10 => ['ff-slot ff-slot-hard',    'row-overmeld-2'],
                                default    => ['ff-slot ff-slot-extreme', 'row-overmeld-3'],
                            };
                            $label = "{$ord} Overmeld · {$pct}%";
                        }
                    @endphp
                    <tr class="{{ $slotCls }}">
                        <td>
                            <span class="{{ $badgeCls }}">{{ $label }}</span>
                            @if($slot['is_restricted'] && !$slot['is_regular'])
                                <span style="font-family:'Cinzel',serif; font-size:0.55rem; letter-spacing:0.08em; color:var(--t-3); margin-left:4px;">
                                    Grade {{ $slot['materia_grade'] }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="https://universalis.app/market/{{ $slot['materia_id'] }}"
                               target="_blank" rel="noopener"
                               class="d-flex align-items-center gap-2 text-decoration-none"
                               style="color:inherit;">
                                @if($slot['materia_icon'])
                                    <img src="{{ $slot['materia_icon'] }}" alt="" class="materia-thumb">
                                @endif
                                <span style="font-size:0.88rem;">{{ $slot['materia_name'] }}</span>
                            </a>
                        </td>
                        <td class="text-center">
                            @if($slot['invalid_slot'])
                                <span style="color:var(--extreme); font-family:'Cinzel',serif; font-size:0.7rem; letter-spacing:0.06em;">Forbidden</span>
                            @else
                                <span class="n" style="color: {{ $slot['is_regular'] ? 'var(--safe)' : ($pct >= 17 ? 'var(--risky)' : ($pct >= 10 ? 'var(--hard)' : 'var(--extreme)')) }};">
                                    {{ $pct }}%
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($slot['invalid_slot'])
                                <span style="color:var(--t-3);">—</span>
                            @else
                                <span class="qty-expected n" style="color: {{ $slot['is_regular'] ? 'var(--t-1)' : 'var(--t-0)' }};">
                                    ≈ {{ number_format($slot['expected_qty'], 2) }}
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if($slot['unit_price'])
                                <span class="n" style="color:var(--t-1);">{{ number_format($slot['unit_price'], 0, ',', '.') }}</span>
                                <span style="font-family:'Cinzel',serif; font-size:0.54rem; color:var(--t-3); letter-spacing:0.1em;"> gil</span>
                            @else
                                <span style="color:var(--t-3);">—</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if($slot['invalid_slot'])
                                <span style="color:var(--extreme); font-family:'Cinzel',serif; font-size:0.7rem;">⚠ Invalid slot</span>
                            @elseif($slot['expected_cost'] !== null)
                                <span class="n {{ $slot['is_regular'] ? '' : 'ff-price' }}"
                                      style="{{ $slot['is_regular'] ? 'color:var(--t-1);' : '' }}">
                                    {{ number_format($slot['expected_cost'], 0, ',', '.') }}
                                </span>
                                <span style="font-family:'Cinzel',serif; font-size:0.54rem; color:{{ $slot['is_regular'] ? 'var(--t-3)' : 'var(--gold-dim)' }}; letter-spacing:0.1em;"> gil</span>
                            @else
                                <span style="color:var(--t-3);">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endforeach
</div>

{{-- ░░ LEGEND ░░ --}}
<div class="legend-strip anim-5">
    <span style="font-family:'Cinzel',serif; font-size:0.6rem; letter-spacing:0.14em; text-transform:uppercase; color:var(--t-3);">Grade V+ Rates</span>
    <span class="legend-item"><span class="ff-slot ff-slot-safe">Regular</span> 100% · ≈ 1</span>
    <span class="legend-item"><span class="ff-slot ff-slot-risky">1st Overmeld</span> 17% · ≈ 6</span>
    <span class="legend-item"><span class="ff-slot ff-slot-hard">2nd Overmeld</span> 10% · ≈ 10</span>
    <span class="legend-item"><span class="ff-slot ff-slot-extreme">3rd Overmeld</span> 7% · ≈ 15</span>
    <span class="legend-item"><span class="ff-slot ff-slot-extreme">4th Overmeld</span> 5% · ≈ 20</span>
    <span class="legend-item" style="margin-left:auto; font-style:italic; color:var(--t-3); font-family:'EB Garamond',serif;">
        Grades I–IV have higher rates · Restricted grades (VI/VIII/X/XII) only in 1st overmeld
    </span>
</div>

{{-- ░░ SHOPPING PLANNER ░░ --}}
@if(!empty($plannerData))
<div class="planner-section anim-5" id="shopping-planner">

    {{-- Hero header --}}
    <div class="planner-hero">
        <div class="planner-hero-glyph">✦</div>
        <div class="planner-hero-text">
            <div class="planner-hero-title">Shopping Planner</div>
            <div class="planner-hero-sub">
                Mark what you already own — the planner finds the cheapest route across all data centers in your region.
            </div>
        </div>
        <div class="planner-hero-dc">
            <div class="planner-hero-dc-label">Data Center</div>
            <div class="planner-hero-dc-name">{{ $loadout->server }}</div>
            <div class="planner-hero-dc-region">{{ $dcInfo['region'] ?? '' }}</div>
        </div>
    </div>

    <div class="planner-inner">

        {{-- Confidence selector --}}
        <div class="planner-conf-row">
            <div>
                <div class="planner-conf-label">Meld Success Confidence</div>
                <div class="planner-conf-hint">How certain do you want to be that you'll have enough materia?</div>
            </div>
            <div class="d-flex gap-2 flex-wrap" id="confidence-pills">
                @foreach([
                    ['0.50', 'Expected',  '50%', 'The statistical average — half the time you run short'],
                    ['0.75', 'Safe',      '75%', 'A comfortable buffer for most players'],
                    ['0.90', 'Very Safe', '90%', 'Recommended — rarely short'],
                    ['0.95', 'Paranoid',  '95%', 'Almost guaranteed, but expensive'],
                ] as [$val, $label, $pct, $tip])
                <button type="button"
                        class="confidence-pill {{ $val === '0.90' ? 'active' : '' }}"
                        data-confidence="{{ $val }}"
                        title="{{ $tip }}"
                        onclick="setConfidence('{{ $val }}', this)">
                    {{ $label }}
                    <span class="conf-pct">{{ $pct }}</span>
                </button>
                @endforeach
            </div>
        </div>

        {{-- Materia checklist --}}
        <div class="planner-table-wrap">
            <table class="planner-table" id="planner-table">
                <thead>
                    <tr>
                        <th>Materia</th>
                        <th class="text-center">Needed</th>
                        <th class="text-center">I Own</th>
                        <th class="text-center">Still Need</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plannerData as $row)
                    <tr data-materia-id="{{ $row['materia_id'] }}"
                        data-slot-probs="{{ json_encode($row['slot_probs']) }}">
                        <td>
                            <a href="https://universalis.app/market/{{ $row['materia_id'] }}"
                               target="_blank" rel="noopener"
                               class="d-flex align-items-center gap-2 text-decoration-none"
                               style="color:inherit;">
                                @if($row['materia_icon'])
                                    <img src="{{ $row['materia_icon'] }}" alt="" class="materia-thumb">
                                @endif
                                <span class="planner-materia-name">{{ $row['materia_name'] }}</span>
                            </a>
                        </td>
                        <td class="text-center">
                            <span class="planner-qty-val planner-needed">—</span>
                        </td>
                        <td class="text-center">
                            <input type="number" min="0" value="0"
                                   class="planner-owned-input planner-owned"
                                   data-materia-id="{{ $row['materia_id'] }}"
                                   oninput="updateStillNeed(this)">
                        </td>
                        <td class="text-center">
                            <span class="planner-qty-val planner-still planner-still-val">—</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Find prices CTA --}}
        <div class="planner-cta-row">
            <button type="button" class="planner-cta-btn" onclick="findBestPrices()" id="find-prices-btn">
                <span class="planner-cta-icon">✦</span>
                Find Best Prices Across Data Centers
            </button>
            <span id="planner-loading" style="display:none;" class="planner-loading-text">
                <span class="planner-loading-dot"></span>
                Querying {{ count($regionDcs) }} data center{{ count($regionDcs) !== 1 ? 's' : '' }}…
            </span>
        </div>

        {{-- DC Shopping Map --}}
        <div id="dc-map" style="display:none;">
            <div id="dc-map-content"></div>
        </div>

    </div>{{-- /planner-inner --}}
</div>
@endif

@endif {{-- /empty($analysis['gear']) --}}
@endsection

@push('styles')
<style>
/* === Shopping Planner === */
.confidence-pill {
    padding: 0.28rem 0.85rem;
    border-radius: 2px;
    font-family: 'Cinzel', serif;
    font-size: 0.62rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    background: var(--abyss);
    border: 1px solid var(--brd-1);
    color: var(--t-2);
    cursor: pointer;
    transition: all 0.18s ease;
}
.confidence-pill:hover { border-color: var(--brd-3); color: var(--t-1); }
.confidence-pill.active {
    background: rgba(61,190,245,0.12);
    border-color: var(--crystal-dim);
    color: var(--crystal-bright);
    box-shadow: 0 0 10px rgba(61,190,245,0.15);
}

/* ── DC Shopping Map ─────────────────────────────────── */
.shop-map-wrap {
    margin-top: 1.5rem;
}
.shop-map-title {
    font-family: 'Cinzel', serif;
    font-size: 0.62rem;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--t-3);
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.shop-map-title::after {
    content: '';
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, var(--brd-1), transparent);
}

/* Stop card */
.shop-stop {
    background: var(--panel);
    border: 1px solid var(--brd-1);
    border-radius: 4px;
    overflow: hidden;
    position: relative;
}
.shop-stop::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: var(--crystal-dim);
}
.shop-stop-home {
    border-color: rgba(61,190,245,0.3);
    box-shadow: 0 0 24px rgba(61,190,245,0.07);
}
.shop-stop-home::before { background: linear-gradient(90deg, var(--crystal), var(--crystal-dim)); }
.shop-stop-travel::before { background: var(--brd-2); }

.shop-stop-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.9rem 1.4rem;
    background: rgba(0,0,0,0.25);
    border-bottom: 1px solid var(--brd-0);
    gap: 1rem;
}
.shop-stop-left {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    min-width: 0;
}
.shop-stop-index {
    font-family: 'Cinzel', serif;
    font-size: 0.55rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--t-3);
    white-space: nowrap;
}
.shop-stop-dcname {
    font-family: 'Cinzel', serif;
    font-size: 1rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    color: var(--t-0);
    white-space: nowrap;
}
.shop-stop-home .shop-stop-dcname { color: var(--crystal-bright); }
.shop-stop-badge {
    font-family: 'Cinzel', serif;
    font-size: 0.52rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    padding: 0.18rem 0.55rem;
    border-radius: 2px;
    white-space: nowrap;
}
.shop-badge-home {
    background: rgba(61,190,245,0.14);
    border: 1px solid rgba(61,190,245,0.35);
    color: var(--crystal-bright);
}
.shop-badge-travel {
    background: rgba(255,255,255,0.04);
    border: 1px solid var(--brd-1);
    color: var(--t-3);
}
.shop-stop-subtotal {
    text-align: right;
    white-space: nowrap;
}
.shop-stop-subtotal .n {
    font-family: 'Rajdhani', sans-serif;
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--gold);
}
.shop-stop-subtotal .gil-label {
    font-family: 'Cinzel', serif;
    font-size: 0.52rem;
    letter-spacing: 0.14em;
    color: var(--gold-dim);
    margin-left: 0.2rem;
}

/* Materia rows */
.shop-item {
    display: grid;
    grid-template-columns: auto 1fr auto;
    align-items: center;
    gap: 0.75rem 1rem;
    padding: 0.75rem 1.4rem;
    border-top: 1px solid var(--brd-0);
    transition: background 0.15s;
}
.shop-item:hover { background: rgba(255,255,255,0.022); }
.shop-item-left {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    min-width: 0;
}
.shop-item-icon {
    width: 36px; height: 36px;
    object-fit: contain;
    border-radius: 50%;
    border: 1px solid var(--brd-1);
    background: rgba(0,0,0,0.35);
    padding: 3px;
    flex-shrink: 0;
}
.shop-item-name {
    font-family: 'Cinzel', serif;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--t-1);
    letter-spacing: 0.03em;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.shop-world-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-family: 'Cinzel', serif;
    font-size: 0.56rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    padding: 0.14rem 0.5rem;
    border-radius: 2px;
    margin-top: 0.25rem;
    white-space: nowrap;
}
.shop-world-single {
    background: rgba(61,190,245,0.08);
    border: 1px solid rgba(61,190,245,0.2);
    color: var(--crystal-bright);
}
.shop-world-multi {
    background: rgba(245,160,48,0.1);
    border: 1px solid rgba(245,160,48,0.3);
    color: #f5a030;
}
.shop-low-stock {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    font-family: 'Cinzel', serif;
    font-size: 0.54rem;
    letter-spacing: 0.1em;
    padding: 0.12rem 0.45rem;
    background: rgba(232,64,64,0.1);
    border: 1px solid rgba(232,64,64,0.3);
    border-radius: 2px;
    color: var(--extreme);
    margin-top: 0.25rem;
}
.shop-item-price {
    text-align: right;
    white-space: nowrap;
}
.shop-item-qty {
    font-family: 'Cinzel', serif;
    font-size: 0.62rem;
    letter-spacing: 0.1em;
    color: var(--t-3);
    margin-bottom: 0.15rem;
}
.shop-item-total {
    font-family: 'Rajdhani', sans-serif;
    font-weight: 700;
    font-size: 1rem;
    color: var(--t-1);
}
.shop-item-unit {
    font-family: 'Cinzel', serif;
    font-size: 0.56rem;
    color: var(--t-3);
    letter-spacing: 0.07em;
    margin-top: 0.15rem;
}

/* Connector between stops */
.shop-connector {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 0.35rem 0;
    color: var(--t-3);
    font-size: 0.7rem;
    gap: 0.1rem;
    opacity: 0.5;
}

/* Grand total */
.shop-grand-total {
    margin-top: 1rem;
    background: var(--abyss);
    border: 1px solid var(--brd-2);
    border-radius: 4px;
    padding: 1.5rem 1.75rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
}
.shop-grand-total::before {
    content: '';
    position: absolute;
    top: 0; left: 10%; right: 10%;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--gold-dim), var(--gold), var(--gold-dim), transparent);
}
.shop-grand-label {
    font-family: 'Cinzel', serif;
    font-size: 0.62rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--t-3);
    margin-bottom: 0.2rem;
}
.shop-grand-note {
    font-family: 'EB Garamond', serif;
    font-size: 0.85rem;
    color: var(--t-3);
    font-style: italic;
}
.shop-grand-amount .n {
    font-family: 'Rajdhani', sans-serif;
    font-size: 2rem;
    font-weight: 700;
    color: var(--gold);
    line-height: 1;
}
.shop-grand-amount .gil-label {
    font-family: 'Cinzel', serif;
    font-size: 0.65rem;
    letter-spacing: 0.18em;
    color: var(--gold-dim);
    margin-left: 0.35rem;
}

/* Complete state */
.shop-complete {
    text-align: center;
    padding: 3rem 2rem;
    background: var(--abyss);
    border: 1px solid rgba(64,196,99,0.25);
    border-radius: 4px;
}
.shop-complete-icon {
    font-size: 2.5rem;
    margin-bottom: 0.75rem;
    color: var(--safe);
}
.shop-complete-text {
    font-family: 'Cinzel', serif;
    font-size: 0.9rem;
    letter-spacing: 0.1em;
    color: var(--safe);
}
</style>
@endpush

@push('scripts')
<script>
// ── Shopping Planner ─────────────────────────────────────────────────────────

const shoppingUrl  = '{{ route("loadouts.shopping", $loadout) }}';
let   currentConf  = 0.90;

// Collect planner rows from the DOM
function getPlannerRows() {
    return Array.from(document.querySelectorAll('#planner-table tbody tr')).map(tr => ({
        materiaId : parseInt(tr.dataset.materiaId),
        probs     : JSON.parse(tr.dataset.slotProbs),
        neededEl  : tr.querySelector('.planner-needed'),
        stillEl   : tr.querySelector('.planner-still'),
        ownedInput: tr.querySelector('.planner-owned'),
    }));
}

function calcNeeded(prob, conf) {
    if (prob >= 1.0) return 1;
    return Math.ceil(Math.log(1 - conf) / Math.log(1 - prob));
}

function totalNeeded(probs, conf) {
    return probs.reduce((s, p) => s + calcNeeded(p, conf), 0);
}

function fmt(n) {
    return n.toLocaleString('en-US');
}

function refreshNeeded() {
    getPlannerRows().forEach(row => {
        const needed = totalNeeded(row.probs, currentConf);
        const owned  = parseInt(row.ownedInput.value) || 0;
        const still  = Math.max(0, needed - owned);

        row.neededEl.textContent = fmt(needed);
        row.stillEl.textContent  = still > 0 ? fmt(still) : '✓';
        row.stillEl.style.color  = still > 0 ? 'var(--crystal-bright)' : 'var(--safe)';
    });
}

function updateStillNeed(input) {
    const tr     = input.closest('tr');
    const probs  = JSON.parse(tr.dataset.slotProbs);
    const needed = totalNeeded(probs, currentConf);
    const owned  = parseInt(input.value) || 0;
    const still  = Math.max(0, needed - owned);

    tr.querySelector('.planner-still').textContent = still > 0 ? fmt(still) : '✓';
    tr.querySelector('.planner-still').style.color = still > 0 ? 'var(--crystal-bright)' : 'var(--safe)';
}

function setConfidence(val, btn) {
    currentConf = parseFloat(val);
    document.querySelectorAll('.confidence-pill').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    refreshNeeded();
}

function togglePlanner() {
    const body = document.getElementById('planner-body');
    const icon = document.getElementById('planner-toggle-icon');
    const open = body.style.display !== 'none';
    body.style.display = open ? 'none' : 'block';
    icon.textContent   = open ? '▶' : '▼';
    if (!open) refreshNeeded();
}

// ── DC Shopping Map ──────────────────────────────────────────────────────────

async function findBestPrices() {
    const btn = document.getElementById('find-prices-btn');
    const loading = document.getElementById('planner-loading');

    // Build owned map
    const owned = {};
    getPlannerRows().forEach(row => {
        const qty = parseInt(row.ownedInput.value) || 0;
        if (qty > 0) owned[row.materiaId] = qty;
    });

    btn.disabled   = true;
    loading.style.display = 'inline';

    const params = new URLSearchParams({ confidence: currentConf });
    Object.entries(owned).forEach(([id, qty]) => params.append(`owned[${id}]`, qty));

    try {
        const res  = await fetch(`${shoppingUrl}?${params}`);
        const data = await res.json();
        renderDcMap(data);
    } catch (e) {
        alert('Failed to fetch prices. Check your connection and try again.');
    } finally {
        btn.disabled      = false;
        loading.style.display = 'none';
    }
}

function renderDcMap(data) {
    const wrap    = document.getElementById('dc-map');
    const content = document.getElementById('dc-map-content');
    wrap.style.display = 'block';

    if (data.complete) {
        content.innerHTML = `
            <div class="shop-complete">
                <div class="shop-complete-icon">✦</div>
                <div class="shop-complete-text">You already own everything you need.</div>
            </div>`;
        wrap.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        return;
    }

    if (data.error) {
        content.innerHTML = `<div class="alert alert-warning">${data.error}</div>`;
        return;
    }

    if (!data.dcs || Object.keys(data.dcs).length === 0) {
        content.innerHTML = `<div class="alert alert-warning">No market data available for this region right now.</div>`;
        return;
    }

    const dcs     = Object.entries(data.dcs);
    const homeDc  = '{{ $loadout->server }}';

    let html = `<div class="shop-map-wrap">`;
    html += `<div class="shop-map-title">Shopping Route</div>`;

    dcs.forEach(([dcName, dcData], i) => {
        const isHome = dcName === homeDc;

        // ── Items ──────────────────────────────────────────────
        const items = dcData.items.map(item => {
            const worldPill = item.world_name
                ? `<span class="shop-world-pill ${item.multi_world ? 'shop-world-multi' : 'shop-world-single'}">
                       ${item.multi_world ? '⚡' : '◈'} ${item.world_name}
                   </span>`
                : '';
            const lowStock = item.incomplete
                ? `<span class="shop-low-stock">⚠ low stock — estimate</span>`
                : '';
            const unitStr = item.qty > 1
                ? `${item.unit_price.toLocaleString('en-US')} gil × ${item.qty}`
                : `${item.unit_price.toLocaleString('en-US')} gil`;

            return `
            <a href="https://universalis.app/market/${item.materia_id}"
               target="_blank" rel="noopener"
               class="shop-item text-decoration-none">
                <div class="shop-item-left">
                    ${item.materia_icon
                        ? `<img src="${item.materia_icon}" alt="" class="shop-item-icon">`
                        : `<div class="shop-item-icon d-flex align-items-center justify-content-center" style="font-size:1.1rem;">💎</div>`}
                    <div>
                        <div class="shop-item-name">${item.materia_name}</div>
                        <div style="display:flex; gap:0.4rem; flex-wrap:wrap; margin-top:0.2rem;">
                            ${worldPill}${lowStock}
                        </div>
                    </div>
                </div>
                <div></div>
                <div class="shop-item-price">
                    <div class="shop-item-total n">${item.total.toLocaleString('en-US')}
                        <span style="font-family:'Cinzel',serif; font-size:0.52rem; color:var(--gold-dim); letter-spacing:0.1em; font-weight:400;"> gil</span>
                    </div>
                    <div class="shop-item-unit n">${unitStr}</div>
                </div>
            </a>`;
        }).join('');

        // ── Stop card ──────────────────────────────────────────
        if (i > 0) {
            html += `<div class="shop-connector"><span>│</span><span>▼</span></div>`;
        }

        html += `
        <div class="shop-stop ${isHome ? 'shop-stop-home' : 'shop-stop-travel'}">
            <div class="shop-stop-head">
                <div class="shop-stop-left">
                    <span class="shop-stop-index">Stop ${i + 1}</span>
                    <span class="shop-stop-dcname">${dcName}${isHome ? ' ★' : ''}</span>
                    <span class="shop-stop-badge ${isHome ? 'shop-badge-home' : 'shop-badge-travel'}">
                        ${isHome ? 'Your DC' : 'DC Travel'}
                    </span>
                </div>
                <div class="shop-stop-subtotal">
                    <div style="font-family:'Cinzel',serif; font-size:0.52rem; letter-spacing:0.14em; text-transform:uppercase; color:var(--t-3); margin-bottom:0.1rem;">Subtotal</div>
                    <span class="n">${dcData.dc_total.toLocaleString('en-US')}</span>
                    <span class="gil-label">GIL</span>
                </div>
            </div>
            ${items}
        </div>`;
    });

    // ── Grand total ────────────────────────────────────────────
    const stopCount = dcs.length;
    const travelCount = dcs.filter(([dc]) => dc !== homeDc).length;
    const travelNote = travelCount > 0
        ? `${travelCount} DC travel${travelCount > 1 ? 's' : ''} required`
        : 'No DC travel needed';

    html += `
    <div class="shop-grand-total">
        <div>
            <div class="shop-grand-label">Total Shopping Cost</div>
            <div class="shop-grand-note">${stopCount} stop${stopCount !== 1 ? 's' : ''} · ${travelNote} · prices cached 10 min</div>
        </div>
        <div class="shop-grand-amount">
            <span class="n">${data.total_cost.toLocaleString('en-US')}</span>
            <span class="gil-label">GIL</span>
        </div>
    </div>`;

    html += `</div>`; // .shop-map-wrap

    content.innerHTML = html;
    wrap.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}
</script>
@endpush
