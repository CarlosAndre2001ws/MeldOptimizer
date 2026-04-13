{{--
    Shared form partial for loadout create/edit.
    Expects: $loadout (null for create), $gearSlots, $materiaByType, $servers, $gearBySlot
--}}

@push('styles')
<style>
/* === Loadout Form Styles === */
.slot-panel {
    background: var(--abyss) !important;
    border: 1px solid var(--brd-1) !important;
    border-radius: 3px;
    margin-bottom: 0.5rem;
    overflow: hidden;
    transition: border-color 0.22s;
}
.slot-panel.has-data {
    border-color: var(--brd-2) !important;
}
.slot-panel:focus-within {
    border-color: var(--brd-3) !important;
}

.slot-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.9rem 1.2rem;
    cursor: pointer;
    background: transparent;
    border: none;
    width: 100%;
    text-align: left;
    color: var(--t-1);
    font-family: 'Cinzel', serif;
    font-size: 0.82rem;
    letter-spacing: 0.05em;
    transition: color 0.2s, background 0.2s;
    user-select: none;
}

.slot-header:hover { background: rgba(61,190,245,0.04); color: var(--t-0); }
.slot-panel.open > .slot-header { color: var(--crystal-bright); background: rgba(61,190,245,0.05); }

.slot-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: var(--brd-2);
    flex-shrink: 0;
    transition: background 0.22s, box-shadow 0.22s;
}
.slot-panel.has-data .slot-dot {
    background: var(--crystal);
    box-shadow: 0 0 8px var(--crystal-glow);
}

.slot-chevron {
    margin-left: auto;
    font-size: 0.6rem;
    color: var(--t-3);
    transition: transform 0.25s ease;
}
.slot-panel.open .slot-chevron { transform: rotate(180deg); }

.slot-body {
    display: none;
    padding: 1rem 1.2rem 1.4rem;
    border-top: 1px solid var(--brd-0);
    background: rgba(0,0,0,0.15);
}
.slot-panel.open .slot-body { display: block; }

/* Materia position rows */
.meld-row {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.5rem;
}

.meld-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 135px;
    padding: 0.2rem 0.6rem;
    border-radius: 2px;
    font-family: 'Cinzel', serif;
    font-size: 0.62rem;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    font-weight: 600;
    flex-shrink: 0;
    transition: all 0.2s ease;
}

.meld-badge-safe    { background: rgba(56,204,120,0.10); color: var(--safe);    border: 1px solid rgba(56,204,120,0.26); }
.meld-badge-risky   { background: rgba(232,180,40,0.10); color: var(--risky);   border: 1px solid rgba(232,180,40,0.26); }
.meld-badge-hard    { background: rgba(232,120,48,0.10); color: var(--hard);    border: 1px solid rgba(232,120,48,0.26); }
.meld-badge-extreme { background: rgba(232,64,64,0.10);  color: var(--extreme); border: 1px solid rgba(232,64,64,0.26); }

/* Regular slots selector pills */
.reg-slots-group { display: flex; gap: 0.4rem; }
.reg-slot-pill {
    padding: 0.3rem 0.75rem;
    border-radius: 2px;
    font-family: 'Cinzel', serif;
    font-size: 0.62rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    background: var(--panel-2, #0d1530);
    border: 1px solid var(--brd-1);
    color: var(--t-2);
    cursor: pointer;
    transition: all 0.18s ease;
}
.reg-slot-pill:hover { border-color: var(--brd-3); color: var(--t-1); }
.reg-slot-pill.active {
    background: rgba(61,190,245,0.12);
    border-color: var(--crystal-dim);
    color: var(--crystal-bright);
    box-shadow: 0 0 10px rgba(61,190,245,0.15);
}

/* === Item Autocomplete === */
.ac-wrapper { position: relative; }

.item-icon-preview {
    width: 30px; height: 30px;
    object-fit: contain;
    border-radius: 3px;
    border: 1px solid var(--brd-1);
    background: rgba(0,0,0,0.3);
}

.ac-dropdown {
    position: absolute;
    top: calc(100% + 4px);
    left: 0; right: 0;
    background: var(--abyss, #07091a);
    border: 1px solid var(--brd-2);
    border-radius: 3px;
    z-index: 1050;
    box-shadow: 0 10px 28px rgba(0,0,0,0.7);
    max-height: 300px;
    overflow-y: auto;
}

.ac-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.55rem 0.9rem;
    cursor: pointer;
    border-bottom: 1px solid var(--brd-0);
    transition: background 0.14s;
}
.ac-item:last-child { border-bottom: none; }
.ac-item:hover { background: rgba(61,190,245,0.08); }

.ac-item-icon {
    width: 38px; height: 38px;
    object-fit: contain;
    border-radius: 2px;
    flex-shrink: 0;
    background: rgba(0,0,0,0.35);
}

.ac-item-name {
    font-family: 'Cinzel', serif;
    font-size: 0.8rem;
    color: var(--t-0);
    letter-spacing: 0.03em;
}

.ac-item-slots {
    font-family: 'EB Garamond', serif;
    font-size: 0.76rem;
    color: var(--t-3);
    font-style: italic;
    margin-top: 0.1rem;
}

.ac-loading {
    padding: 0.75rem 1rem;
    font-family: 'EB Garamond', serif;
    font-style: italic;
    color: var(--t-3);
    font-size: 0.88rem;
}

/* Disabled meld row */
.meld-row-disabled {
    opacity: 0.38;
    pointer-events: none;
}
</style>
@endpush

{{-- Name + Server Row --}}
<div class="row g-3 mb-4 anim-2">
    <div class="col-md-6">
        <label class="form-label">Loadout Name</label>
        <input type="text" name="name" class="form-control"
               value="{{ old('name', $loadout->name ?? '') }}"
               placeholder="e.g. BLM BiS 7.2" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Data Center</label>
        <select name="server" class="form-select">
            @foreach($servers as $location => $dcs)
                <optgroup label="{{ $location }}">
                    @foreach($dcs as $dc)
                        <option value="{{ $dc }}"
                            {{ old('server', $loadout->server ?? 'Crystal') === $dc ? 'selected' : '' }}>
                            {{ $dc }}
                        </option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
    </div>
</div>

<hr class="ff-divider anim-3">
<div class="ff-section anim-3">Equipment Slots</div>
<p class="anim-3" style="color:var(--t-2); font-style:italic; font-size:0.9rem; margin-bottom:1.5rem;">
    Expand a slot to configure the item and assign materia. Leave item name blank to skip a slot.
</p>

{{-- Gear Slot Panels --}}
<div class="anim-4" id="gear-panels">
@foreach($gearSlots as $slotKey => $slotLabel)
    @php
        $existingGear     = $gearBySlot[$slotKey] ?? null;
        $existingItemName = old("gear.{$slotKey}.item_name", $existingGear?->item_name ?? '');
        $existingRegSlots = (int) old("gear.{$slotKey}.regular_slots", $existingGear?->regular_slots ?? 2);
        $existingMateria  = [];
        if ($existingGear) {
            foreach ($existingGear->materiaSlots as $ms) {
                $existingMateria[$ms->position] = $ms->materia_id;
            }
        }
        $hasData = !empty($existingItemName);
    @endphp
    <div class="slot-panel {{ $hasData ? 'has-data open' : '' }}" data-slot="{{ $slotKey }}">

        {{-- Slot Header (click to toggle) --}}
        <button type="button" class="slot-header" onclick="toggleSlot('{{ $slotKey }}')">
            <span class="slot-dot"></span>
            <span>{{ $slotLabel }}</span>
            @if($hasData)
                <span class="badge bg-success ms-1">{{ $existingItemName }}</span>
            @endif
            <span class="slot-chevron">▼</span>
        </button>

        {{-- Slot Body --}}
        <div class="slot-body">
            <div class="row g-3 mb-3">
                {{-- Item Name --}}
                <div class="col-md-5">
                    <label class="form-label">Item Name</label>
                    <div class="ac-wrapper">
                        <div class="d-flex align-items-center gap-2">
                            <img id="item_icon_{{ $slotKey }}" src="" alt=""
                                 class="item-icon-preview" style="display:none; flex-shrink:0;">
                            <input type="text"
                                   id="item_name_{{ $slotKey }}"
                                   name="gear[{{ $slotKey }}][item_name]"
                                   class="form-control form-control-sm slot-item-name"
                                   data-slot="{{ $slotKey }}"
                                   value="{{ $existingItemName }}"
                                   placeholder="Search item name…"
                                   autocomplete="off"
                                   oninput="onItemNameChange('{{ $slotKey }}', this.value); triggerSearch('{{ $slotKey }}', this.value)">
                        </div>
                        <div class="ac-dropdown" id="ac_{{ $slotKey }}" style="display:none;"></div>
                    </div>
                </div>

                {{-- Regular Slots (pill selector) --}}
                <div class="col-md-auto">
                    <label class="form-label">Regular Slots (100%)</label>
                    <input type="hidden"
                           name="gear[{{ $slotKey }}][regular_slots]"
                           id="reg_{{ $slotKey }}"
                           value="{{ $existingRegSlots }}">
                    <div class="reg-slots-group" id="pills_{{ $slotKey }}">
                        @foreach([0,1,2] as $n)
                            <span class="reg-slot-pill {{ $existingRegSlots === $n ? 'active' : '' }}"
                                  onclick="setRegSlots('{{ $slotKey }}', {{ $n }})">
                                {{ $n }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Materia Positions --}}
            <div class="mt-1">
                @for($pos = 1; $pos <= 5; $pos++)
                    @php
                        $selectedMateriaId = old("gear.{$slotKey}.materia.{$pos}", $existingMateria[$pos] ?? '');
                    @endphp
                    <div class="meld-row" data-slot="{{ $slotKey }}" data-pos="{{ $pos }}">
                        <span class="meld-badge" id="badge_{{ $slotKey }}_{{ $pos }}">
                            {{-- Updated by JS --}}
                        </span>
                        <select name="gear[{{ $slotKey }}][materia][{{ $pos }}]"
                                class="form-select form-select-sm flex-grow-1"
                                onchange="enforceSequential('{{ $slotKey }}')">
                            <option value="">— No Materia —</option>
                            @foreach($materiaByType as $type => $materias)
                                <optgroup label="{{ ucwords(str_replace('_', ' ', $type)) }}">
                                    @foreach($materias as $mat)
                                        @php
                                            $grades = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
                                            $gradeLabel = $grades[($mat['tier'] ?? 1) - 1] ?? $mat['tier'];
                                        @endphp
                                        <option value="{{ $mat['id'] }}"
                                            {{ (string)$selectedMateriaId === (string)$mat['id'] ? 'selected' : '' }}>
                                            {{ $mat['name'] }} · Grade {{ $gradeLabel }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                @endfor
            </div>
        </div>

    </div>
@endforeach
</div>

@push('scripts')
<script>
// ── Badges ───────────────────────────────────────────────────────────────────

function updateBadges(slotKey, regularSlots) {
    regularSlots = parseInt(regularSlots);
    for (let pos = 1; pos <= 5; pos++) {
        const badge = document.getElementById(`badge_${slotKey}_${pos}`);
        if (!badge) continue;
        let label, cls;
        if (pos <= regularSlots) {
            label = `Slot ${pos} · 100%`;
            cls   = 'meld-badge-safe';
        } else {
            const oi = pos - regularSlots;
            label = ['', '1st Overmeld · 40%', '2nd Overmeld · 10%', '3rd Overmeld · 7%'][oi] || `Overmeld ${oi}`;
            cls   = ['', 'meld-badge-risky', 'meld-badge-hard', 'meld-badge-extreme'][oi] || 'meld-badge-extreme';
        }
        badge.textContent = label;
        badge.className   = `meld-badge ${cls}`;
    }
}

function setRegSlots(slotKey, n) {
    document.getElementById(`reg_${slotKey}`).value = n;
    document.querySelectorAll(`#pills_${slotKey} .reg-slot-pill`).forEach((pill, i) => {
        pill.classList.toggle('active', i === n);
    });
    updateBadges(slotKey, n);
    enforceSequential(slotKey);
}

function toggleSlot(slotKey) {
    const panel = document.querySelector(`.slot-panel[data-slot="${slotKey}"]`);
    if (panel) panel.classList.toggle('open');
}

function onItemNameChange(slotKey, value) {
    const panel = document.querySelector(`.slot-panel[data-slot="${slotKey}"]`);
    if (!panel) return;
    panel.classList.toggle('has-data', value.trim().length > 0);
    // Hide icon preview if name is cleared
    if (!value.trim()) {
        const icon = document.getElementById(`item_icon_${slotKey}`);
        if (icon) icon.style.display = 'none';
    }
}

// ── Sequential Slot Enforcement ───────────────────────────────────────────────

function enforceSequential(slotKey) {
    const regSlots = parseInt(document.getElementById(`reg_${slotKey}`)?.value) || 0;
    const rows     = Array.from(document.querySelectorAll(`.meld-row[data-slot="${slotKey}"]`));
    const selects  = rows.map(r => r.querySelector('select'));

    for (let i = 0; i < selects.length; i++) {
        const pos       = i + 1;
        const isRegular = pos <= regSlots;  // slot nativo do item (100%)
        const isFirst   = i === 0;          // 1.º overmeld sempre disponível

        const enable = isRegular || isFirst || selects[i - 1].value !== '';

        if (enable) {
            selects[i].disabled = false;
            rows[i].classList.remove('meld-row-disabled');
        } else {
            selects[i].value = '';
            selects[i].disabled = true;
            rows[i].classList.add('meld-row-disabled');
        }
    }
}

// ── Item Autocomplete ─────────────────────────────────────────────────────────

const SEARCH_URL  = '{{ route("items.search") }}';
const _acTimers   = {};
const _acResults  = {}; // slotKey → [items]

function triggerSearch(slotKey, query) {
    clearTimeout(_acTimers[slotKey]);
    const dropdown = document.getElementById(`ac_${slotKey}`);

    if (query.trim().length < 2) {
        dropdown.style.display = 'none';
        return;
    }

    dropdown.innerHTML = '<div class="ac-loading">Searching…</div>';
    dropdown.style.display = 'block';

    _acTimers[slotKey] = setTimeout(() => doSearch(slotKey, query.trim()), 420);
}

async function doSearch(slotKey, query) {
    const dropdown = document.getElementById(`ac_${slotKey}`);
    try {
        const res   = await fetch(`${SEARCH_URL}?q=${encodeURIComponent(query)}`);
        const items = await res.json();

        if (!items.length) {
            dropdown.innerHTML = '<div class="ac-loading">No results found.</div>';
            return;
        }

        _acResults[slotKey] = items;

        dropdown.innerHTML = items.map((item, idx) => `
            <div class="ac-item" data-slot="${slotKey}" data-idx="${idx}">
                <img src="${item.icon}" alt="" class="ac-item-icon" onerror="this.style.display='none'">
                <div>
                    <div class="ac-item-name">${escHtml(item.name)}</div>
                    <div class="ac-item-slots">${item.materia_slots} regular slot${item.materia_slots !== 1 ? 's' : ''}</div>
                </div>
            </div>`
        ).join('');

        dropdown.querySelectorAll('.ac-item').forEach(el => {
            el.addEventListener('click', () => {
                const item = _acResults[el.dataset.slot]?.[parseInt(el.dataset.idx)];
                if (item) selectItem(el.dataset.slot, item);
            });
        });

        dropdown.style.display = 'block';
    } catch (e) {
        dropdown.style.display = 'none';
    }
}

function selectItem(slotKey, item) {
    // Fill item name
    const input = document.getElementById(`item_name_${slotKey}`);
    input.value = item.name;
    onItemNameChange(slotKey, item.name);

    // Auto-set regular slots (max 2 from pill selector)
    setRegSlots(slotKey, Math.min(item.materia_slots, 2));

    // Show icon preview
    const icon = document.getElementById(`item_icon_${slotKey}`);
    if (icon) { icon.src = item.icon; icon.style.display = 'inline-block'; }

    // Close dropdown
    document.getElementById(`ac_${slotKey}`).style.display = 'none';

    // Open panel if closed
    const panel = document.querySelector(`.slot-panel[data-slot="${slotKey}"]`);
    if (panel && !panel.classList.contains('open')) panel.classList.add('open');
}

function escHtml(str) {
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// Close dropdowns on outside click
document.addEventListener('click', e => {
    if (!e.target.closest('.ac-wrapper')) {
        document.querySelectorAll('.ac-dropdown').forEach(d => d.style.display = 'none');
    }
});

// ── Init ──────────────────────────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.slot-panel').forEach(panel => {
        const slotKey  = panel.dataset.slot;
        const regInput = document.getElementById(`reg_${slotKey}`);
        if (regInput) updateBadges(slotKey, parseInt(regInput.value));
        enforceSequential(slotKey);
    });
});
</script>
@endpush
