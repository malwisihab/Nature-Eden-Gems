@php
    $g = $gem ?? null;
    $locked = $g && $g->bids()->exists();

    $incText = old('bid_increments',
        ($g && is_array($g->bid_increments) && count($g->bid_increments))
            ? implode(', ', $g->bid_increments)
            : implode(', ', config('gems.default_increments', [50000, 100000, 300000]))
    );

    $openBidValue = old('open_bid', $g ? ($g->open_bid ?: $g->start_price) : 1000000);

    $familyOf = function ($cat) {
        $h = strtolower(($cat->slug ?? '') . ' ' . ($cat->name ?? ''));
        if (preg_match('/safir|sapphire/', $h)) return 'sapphire';
        if (preg_match('/ruby|rubi/', $h)) return 'ruby';
        if (preg_match('/zamrud|emerald/', $h)) return 'zamrud';
        return '';
    };

    $curType = old('item_type', $g->item_type ?? 'loose');
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
    <div>
        <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Kategori Batu *</label>
        <select name="category_id" id="f_category" required class="w-full border border-zinc-300 rounded-xl p-2.5 bg-white focus:outline-none focus:border-sultan-emerald focus:ring-1 focus:ring-sultan-emerald">
            <option value="" data-family="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" data-family="{{ $familyOf($cat) }}"
                    {{ old('category_id', $g->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Tipe Produk *</label>
        <select name="item_type" id="f_type" required class="w-full border border-zinc-300 rounded-xl p-2.5 bg-white focus:outline-none focus:border-sultan-emerald focus:ring-1 focus:ring-sultan-emerald">
            <option value="loose" {{ $curType === 'loose' ? 'selected' : '' }}>Loose Stone (Batu Lepasan)</option>
            <option value="ring" {{ $curType === 'ring' ? 'selected' : '' }}>Ring + Stone (Sudah Cincin)</option>
        </select>
    </div>
</div>

<div>
    <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">
        Treatment <span id="f_treatment_req_mark">*</span>
        <span id="f_treatment_hint" class="text-zinc-400 normal-case font-semibold">(otomatis sesuai jenis batu)</span>
    </label>

    <!-- Dropdown untuk non-Zamrud -->
    <select name="treatment" id="f_treatment" required class="w-full border border-zinc-300 rounded-xl p-2.5 bg-white focus:outline-none focus:border-sultan-emerald focus:ring-1 focus:ring-sultan-emerald"></select>

    <!-- Input ketik manual khusus Zamrud -->
    <input type="text" name="treatment" id="f_treatment_manual" maxlength="120" disabled
           placeholder="Ketik manual treatment Zamrud (misal: Non Oil / Minor / Insignificant)"
           class="hidden w-full border border-zinc-300 rounded-xl p-2.5 bg-white focus:outline-none focus:border-sultan-emerald focus:ring-1 focus:ring-sultan-emerald">
</div>

<!-- Khusus Ring + Stone -->
<div id="f_ring_box" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3 bg-sultan-emerald-tint/50 border border-sultan-emerald/25 rounded-xl p-3.5">
    <div>
        <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Kadar Silver *</label>
        <select name="silver_purity" id="f_silver" class="w-full border border-zinc-300 rounded-xl p-2.5 bg-white focus:outline-none focus:border-sultan-emerald">
            <option value="">-- Pilih Kadar --</option>
            @foreach(config('gems.silver', []) as $k => $v)
                <option value="{{ $k }}" {{ old('silver_purity', $g->silver_purity ?? '') == $k ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Batu Pendamping *</label>
        <select name="side_stone" id="f_side" class="w-full border border-zinc-300 rounded-xl p-2.5 bg-white focus:outline-none focus:border-sultan-emerald">
            <option value="">-- Pilih Pendamping --</option>
            @foreach(config('gems.side_stones', []) as $k => $v)
                <option value="{{ $k }}" {{ old('side_stone', $g->side_stone ?? '') == $k ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
    </div>
</div>

<!-- Aturan Lelang -->
<div class="bg-sultan-emerald-tint/40 border border-sultan-emerald/25 rounded-xl p-4 space-y-3">
    <span class="font-extrabold uppercase tracking-wider block text-sultan-emerald-deep">
        <i class="fa fa-gavel mr-1 text-sultan-gold"></i> Aturan Lelang
    </span>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Open Bid (Rp) *</label>
            <input type="number" name="open_bid" value="{{ $openBidValue }}" required min="10000" step="10000"
                {{ $locked ? 'readonly' : '' }}
                class="w-full border border-zinc-300 rounded-xl p-2.5 focus:outline-none focus:border-sultan-emerald {{ $locked ? 'bg-zinc-100 text-zinc-400 cursor-not-allowed' : 'bg-white' }}">
            @if($locked)
                <span class="text-[10px] text-sultan-ruby font-bold block mt-1">Terkunci karena sudah ada penawaran masuk.</span>
            @endif
        </div>
        <div>
            <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Buy Now (Rp)</label>
            <input type="number" name="buy_now_price" value="{{ old('buy_now_price', $g->buy_now_price ?? '') }}" min="10000" step="10000" placeholder="Kosongkan jika tidak ada"
                class="w-full border border-zinc-300 rounded-xl p-2.5 focus:outline-none focus:border-sultan-emerald bg-white">
        </div>
    </div>

    <div>
        <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Kelipatan Bid (Rp)</label>
        <input type="text" name="bid_increments" value="{{ $incText }}" placeholder="50000, 100000, 300000"
            class="w-full border border-zinc-300 rounded-xl p-2.5 focus:outline-none focus:border-sultan-emerald bg-white">
        <span class="text-[10px] text-zinc-500 block mt-1">Pisahkan dengan koma. Boleh ditulis singkat: <strong>50, 100, 300</strong> (otomatis jadi Rp 50.000, 100.000, 300.000).</span>
    </div>
</div>

<script>
(function () {
    const TREATMENTS = @json(config('gems.treatments', []));
    const FALLBACK = {
        natural: 'Natural / Alami',
        non_oil: 'Non Oil / Unheated',
        oil: 'Minor Oil / Treated',
        none: 'Tidak Ada Treatment'
    };
    const ZAMRUD_LEGACY_LABELS = {
        non_oil: 'Non Oil',
        insignificant: 'Insignificant',
        minor: 'Minor',
        moderate: 'Moderate'
    };

    const cat = document.getElementById('f_category');
    const type = document.getElementById('f_type');
    const tr = document.getElementById('f_treatment');
    const trManual = document.getElementById('f_treatment_manual');
    const trHint = document.getElementById('f_treatment_hint');
    const trReqMark = document.getElementById('f_treatment_req_mark');
    const ring = document.getElementById('f_ring_box');
    const silver = document.getElementById('f_silver');
    const side = document.getElementById('f_side');

    function fillTreatments(current) {
        const opt = cat.options[cat.selectedIndex];
        const fam = opt ? (opt.dataset.family || '') : '';
        const isZamrud = fam === 'zamrud';

        if (isZamrud) {
            tr.classList.add('hidden');
            tr.disabled = true;
            tr.required = false;

            trManual.classList.remove('hidden');
            trManual.disabled = false;
            if (current && !trManual.value) {
                trManual.value = ZAMRUD_LEGACY_LABELS[current] || current;
            }
            if (trHint) trHint.textContent = '(isi manual khusus Zamrud — opsional)';
            if (trReqMark) trReqMark.classList.add('hidden');
            return;
        }

        trManual.classList.add('hidden');
        trManual.disabled = true;

        tr.classList.remove('hidden');
        tr.disabled = false;
        tr.required = true;
        if (trHint) trHint.textContent = '(otomatis sesuai jenis batu)';
        if (trReqMark) trReqMark.classList.remove('hidden');

        const list = TREATMENTS[fam] || FALLBACK;
        tr.innerHTML = '';
        Object.entries(list).forEach(([k, label]) => {
            const o = document.createElement('option');
            o.value = k;
            o.textContent = label;
            if (k === current) o.selected = true;
            tr.appendChild(o);
        });
        if (current && !Object.prototype.hasOwnProperty.call(list, current)) {
            const custom = document.createElement('option');
            custom.value = current;
            custom.textContent = current.replace(/_/g, ' ').toUpperCase();
            custom.selected = true;
            tr.appendChild(custom);
        }
    }

    function toggleRing() {
        const isRing = type.value === 'ring';
        ring.classList.toggle('hidden', !isRing);
        silver.disabled = !isRing;
        side.disabled = !isRing;
        silver.required = isRing;
        side.required = isRing;
    }

    cat.addEventListener('change', () => fillTreatments(trManual.disabled ? tr.value : trManual.value));
    type.addEventListener('change', toggleRing);

    fillTreatments(@json(old('treatment', $g->treatment ?? '')));
    toggleRing();
})();
</script>