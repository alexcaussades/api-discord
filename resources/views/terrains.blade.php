@extends('layouts.app')

@section('title', 'Suivi des terrains')

@section('content')
@php
    $terrainList = collect($terrains ?? []);
    $statusOf = static function ($terrain) {
        $raw = strtolower(trim((string) (data_get($terrain, 'statut') ?? data_get($terrain, 'status') ?? 'libre')));

        return match ($raw) {
            'acheté', 'achete', 'vendu', 'vendue', 'purchased', 'sold' => 'achete',
            'réservé', 'reserve', 'réservée', 'reserved' => 'reserve',
            default => 'libre',
        };
    };
    $counts = [
        'tous' => $terrainList->count(),
        'libre' => $terrainList->filter(fn ($terrain) => $statusOf($terrain) === 'libre')->count(),
        'reserve' => $terrainList->filter(fn ($terrain) => $statusOf($terrain) === 'reserve')->count(),
        'achete' => $terrainList->filter(fn ($terrain) => $statusOf($terrain) === 'achete')->count(),
    ];
@endphp

<style>
    .terrains-page { --ink:#172b3b; --muted:#6b7b88; --line:#e5ebef; --soft:#f5f8fa; color:var(--ink); max-width:1180px; margin:0 auto; padding:36px 24px 56px; font-family:inherit; }
    .terrains-page * { box-sizing:border-box; }
    .terrains-header { display:flex; align-items:flex-end; justify-content:space-between; gap:20px; margin-bottom:26px; }
    .terrains-eyebrow { margin:0 0 8px; color:#287a68; font-size:12px; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
    .terrains-header h1 { margin:0; font-size:clamp(28px,4vw,38px); letter-spacing:-.04em; }
    .terrains-subtitle { margin:9px 0 0; color:var(--muted); }
    .terrains-total { flex:0 0 auto; padding:10px 14px; border:1px solid var(--line); border-radius:12px; background:white; color:var(--muted); font-size:14px; }
    .terrains-total strong { color:var(--ink); font-size:17px; }
    .terrains-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; margin-bottom:24px; }
    .terrain-stat { padding:17px 18px; border:1px solid var(--line); border-radius:15px; background:#fff; }
    .terrain-stat-label { display:flex; align-items:center; gap:9px; color:var(--muted); font-size:13px; }
    .terrain-stat-value { display:block; margin-top:9px; font-size:28px; font-weight:750; letter-spacing:-.04em; }
    .terrain-dot { width:9px; height:9px; border-radius:50%; background:#319374; }
    .terrain-dot.reserve { background:#d59624; }
    .terrain-dot.achete { background:#778694; }
    .terrains-panel { overflow:hidden; border:1px solid var(--line); border-radius:17px; background:#fff; }
    .terrains-toolbar { display:flex; align-items:center; justify-content:space-between; gap:16px; padding:17px 20px; border-bottom:1px solid var(--line); }
    .terrains-toolbar h2 { margin:0; font-size:17px; }
    .terrains-controls { display:flex; align-items:center; gap:10px; }
    .terrains-search { width:min(260px,32vw); padding:10px 12px; border:1px solid var(--line); border-radius:10px; color:var(--ink); font:inherit; outline:none; }
    .terrains-search:focus { border-color:#4d9a83; box-shadow:0 0 0 3px #4d9a8320; }
    .terrains-filter { padding:10px 12px; border:1px solid var(--line); border-radius:10px; background:white; color:var(--ink); font:inherit; }
    .terrains-table-wrap { overflow-x:auto; }
    .terrains-table { width:100%; border-collapse:collapse; text-align:left; }
    .terrains-table th { padding:12px 20px; background:var(--soft); color:var(--muted); font-size:11px; letter-spacing:.08em; text-transform:uppercase; white-space:nowrap; }
    .terrains-table td { padding:16px 20px; border-top:1px solid var(--line); font-size:14px; }
    .terrains-table tbody tr:hover { background:#fbfdfc; }
    .terrain-name { font-weight:700; }
    .terrain-reference { display:block; margin-top:4px; color:var(--muted); font-size:12px; }
    .terrain-status { display:inline-flex; align-items:center; gap:7px; padding:6px 10px; border-radius:999px; font-size:12px; font-weight:700; white-space:nowrap; }
    .terrain-status::before { width:7px; height:7px; border-radius:50%; background:currentColor; content:''; }
    .terrain-status.libre { background:#e9f6ef; color:#23744f; }
    .terrain-status.reserve { background:#fff4dc; color:#9a6710; }
    .terrain-status.achete { background:#edf1f4; color:#596875; }
    .terrain-empty { padding:42px 20px; color:var(--muted); text-align:center; }
    @media (max-width:760px) { .terrains-page{padding:26px 16px 40px}.terrains-header{align-items:flex-start;flex-direction:column}.terrains-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.terrains-toolbar{align-items:flex-start;flex-direction:column}.terrains-controls{width:100%}.terrains-search{width:100%;flex:1}.terrains-filter{max-width:45%} }
</style>

<main class="terrains-page">
    <header class="terrains-header">
        <div>
            <p class="terrains-eyebrow">Gestion immobilière</p>
            <h1>Suivi des terrains</h1>
            <p class="terrains-subtitle">Consultez la disponibilité et le statut de chaque terrain.</p>
        </div>
        <div class="terrains-total"><strong>{{ $counts['tous'] }}</strong> terrain{{ $counts['tous'] > 1 ? 's' : '' }} au total</div>
    </header>

    <section class="terrains-stats" aria-label="Résumé des statuts">
        <div class="terrain-stat"><span class="terrain-stat-label"><span class="terrain-dot"></span>Libres</span><strong class="terrain-stat-value">{{ $counts['libre'] }}</strong></div>
        <div class="terrain-stat"><span class="terrain-stat-label"><span class="terrain-dot reserve"></span>Réservés</span><strong class="terrain-stat-value">{{ $counts['reserve'] }}</strong></div>
        <div class="terrain-stat"><span class="terrain-stat-label"><span class="terrain-dot achete"></span>Achetés</span><strong class="terrain-stat-value">{{ $counts['achete'] }}</strong></div>
        <div class="terrain-stat"><span class="terrain-stat-label">Tous les terrains</span><strong class="terrain-stat-value">{{ $counts['tous'] }}</strong></div>
    </section>

    <section class="terrains-panel" aria-labelledby="terrains-list-title">
        <div class="terrains-toolbar">
            <h2 id="terrains-list-title">Tous les terrains</h2>
            <div class="terrains-controls">
                <input class="terrains-search" id="terrain-search" type="search" placeholder="Rechercher un terrain…" aria-label="Rechercher un terrain">
                <select class="terrains-filter" id="terrain-filter" aria-label="Filtrer par statut">
                    <option value="tous">Tous les statuts</option>
                    <option value="libre">Libres</option>
                    <option value="reserve">Réservés</option>
                    <option value="achete">Achetés</option>
                </select>
            </div>
        </div>

        <div class="terrains-table-wrap">
            <table class="terrains-table">
                <thead>
                    <tr><th>Terrain</th><th>Surface</th><th>Prix</th><th>Statut</th></tr>
                </thead>
                <tbody id="terrain-rows">
                    @forelse ($terrainList as $terrain)
                        @php
                            $status = $statusOf($terrain);
                            $statusLabel = ['libre' => 'Libre', 'reserve' => 'Réservé', 'achete' => 'Acheté'][$status];
                            $name = data_get($terrain, 'nom') ?? data_get($terrain, 'name') ?? 'Terrain';
                            $reference = data_get($terrain, 'reference') ?? data_get($terrain, 'numero') ?? data_get($terrain, 'number');
                            $surface = data_get($terrain, 'surface') ?? data_get($terrain, 'superficie');
                            $price = data_get($terrain, 'prix') ?? data_get($terrain, 'price');
                        @endphp
                        <tr class="terrain-row" data-status="{{ $status }}" data-search="{{ strtolower($name.' '.($reference ?? '')) }}">
                            <td><span class="terrain-name">{{ $name }}</span>@if ($reference)<span class="terrain-reference">Réf. {{ $reference }}</span>@endif</td>
                            <td>{{ $surface ? number_format((float) $surface, 0, ',', ' ').' m²' : '—' }}</td>
                            <td>{{ is_numeric($price) ? number_format((float) $price, 0, ',', ' ').' €' : ($price ?: '—') }}</td>
                            <td><span class="terrain-status {{ $status }}">{{ $statusLabel }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="terrain-empty">Aucun terrain à afficher pour le moment.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="terrain-empty" id="terrain-no-results" hidden>Aucun terrain ne correspond à votre recherche.</p>
    </section>
</main>

<script>
    (() => {
        const search = document.getElementById('terrain-search');
        const filter = document.getElementById('terrain-filter');
        const rows = [...document.querySelectorAll('.terrain-row')];
        const noResults = document.getElementById('terrain-no-results');
        const update = () => {
            const query = search.value.trim().toLocaleLowerCase('fr');
            let visible = 0;
            rows.forEach((row) => {
                const matches = (filter.value === 'tous' || row.dataset.status === filter.value)
                    && row.dataset.search.toLocaleLowerCase('fr').includes(query);
                row.hidden = !matches;
                if (matches) visible++;
            });
            noResults.hidden = visible > 0 || rows.length === 0;
        };
        search.addEventListener('input', update);
        filter.addEventListener('change', update);
    })();
</script>
@endsection
