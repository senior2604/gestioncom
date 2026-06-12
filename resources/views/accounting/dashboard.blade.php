@extends('layouts.app')

@section('title', 'Tableau de bord Comptable')

@push('styles')
<style>
@@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@300;400;500&display=swap');

:root { --white: #ffffff; --bg: #f7f7f5; --bg-subtle: #f0f0ec; --border: #e4e4de; --border-dark: #ccccc4; --ink: #141412; --ink-2: #4a4a44; --ink-3: #9a9a90; --ink-4: #c8c8c0; --indigo: #3d4eac; --indigo-lt: #eef0fb; --indigo-md: #c5caee; --green: #1a7a4a; --green-lt: #eaf5ef; --green-md: #a8d9bc; --red: #c0392b; --red-lt: #fdf0ee; --red-md: #f0b8b2; --amber: #b05c00; --amber-lt: #fdf4e7; --amber-md: #f2c98a; --purple: #6d28d9; --purple-lt: #f3f0ff; --purple-md: #c4b5fd; --slate: #5b6672; --slate-lt: #f0f2f4; --r: 10px; --r-lg: 16px; --shadow-sm: 0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04); --shadow-md: 0 4px 16px rgba(0,0,0,.07), 0 1px 4px rgba(0,0,0,.04); --shadow-lg: 0 12px 40px rgba(0,0,0,.1), 0 2px 8px rgba(0,0,0,.05); }
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { background: var(--bg); color: var(--ink); font-family: 'DM Sans', sans-serif; font-size: 14px; line-height: 1.5; -webkit-font-smoothing: antialiased; }
.db { max-width: 1480px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }
.db-header { display: grid; grid-template-columns: 1fr auto; align-items: end; gap: 1rem; margin-bottom: 2.5rem; padding-bottom: 2rem; border-bottom: 2px solid var(--ink); }
.db-header-left { display: flex; flex-direction: column; gap: .25rem; }
.db-overline { font-family: 'DM Mono', monospace; font-size: .6875rem; letter-spacing: .18em; text-transform: uppercase; color: var(--ink-3); }
.db-title { font-family: 'Playfair Display', serif; font-size: clamp(2rem, 4vw, 3.25rem); font-weight: 800; letter-spacing: -.02em; line-height: 1; color: var(--ink); }
.db-title em { font-style: italic; color: var(--green); }
.db-header-right { display: flex; align-items: center; gap: .75rem; flex-wrap: wrap; justify-content: flex-end; }
.db-date { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink-3); letter-spacing: .06em; }
.ac-select { font-family: 'DM Mono', monospace; font-size: .75rem; color: var(--ink-2); background: var(--white); border: 1px solid var(--border); border-radius: var(--r); padding: .5rem .875rem; outline: none; transition: border-color .15s, box-shadow .15s; cursor: pointer; min-width: 110px; }
.ac-select:focus { border-color: var(--green); box-shadow: 0 0 0 3px rgba(26,122,74,.1); }
.ac-btn { font-family: 'DM Sans', sans-serif; font-size: .8rem; font-weight: 600; padding: .5rem 1.125rem; border-radius: var(--r); border: none; cursor: pointer; transition: transform .15s, box-shadow .15s; text-decoration: none; display: inline-flex; align-items: center; gap: .375rem; letter-spacing: .01em; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn:active { transform: translateY(0); }
.ac-btn-primary { background: var(--ink); color: var(--white); }
.ac-btn-export { background: var(--red-lt); color: var(--red); border: 1px solid var(--red-md); }

/* ── KPI GRID ── */
.kpi-grid { display: grid; grid-template-columns: 1.6fr 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem; }
.kpi-hero { background: var(--ink); border-radius: var(--r-lg); padding: 2rem 1.75rem 1.5rem; color: #fff; position: relative; overflow: hidden; box-shadow: var(--shadow-lg); }
.kpi-hero::before { content: ''; position: absolute; top: -70px; right: -70px; width: 220px; height: 220px; border-radius: 50%; background: radial-gradient(circle, rgba(26,122,74,.4) 0%, transparent 70%); pointer-events: none; }
.kpi-hero::after { content: ''; position: absolute; bottom: -40px; left: 40px; width: 140px; height: 140px; border-radius: 50%; background: radial-gradient(circle, rgba(61,78,172,.2) 0%, transparent 70%); pointer-events: none; }
.kpi-hero-label { font-family: 'DM Mono', monospace; font-size: .6rem; letter-spacing: .18em; text-transform: uppercase; color: rgba(255,255,255,.4); margin-bottom: .5rem; }
.kpi-hero-value { font-family: 'Playfair Display', serif; font-size: clamp(2rem, 3.5vw, 2.75rem); font-weight: 800; letter-spacing: -.03em; color: #fff; line-height: 1; margin-bottom: .4rem; }
.kpi-hero-unit { font-family: 'DM Mono', monospace; font-size: .625rem; color: rgba(255,255,255,.35); letter-spacing: .1em; text-transform: uppercase; }
.kpi-hero-footer { display: flex; align-items: center; justify-content: space-between; margin-top: 1.75rem; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,.1); }
.kpi-hero-stat { font-family: 'DM Mono', monospace; font-size: .575rem; color: rgba(255,255,255,.3); }
.kpi-badge-hero { font-family: 'DM Mono', monospace; font-size: .575rem; font-weight: 500; letter-spacing: .1em; padding: .25rem .625rem; border-radius: 100px; color: #fff; border: 1px solid; }
.kpi-badge-hero.up { background: rgba(26,122,74,.35); border-color: rgba(110,220,158,.35); }
.kpi-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--r-lg); padding: 1.375rem 1.25rem; box-shadow: var(--shadow-sm); display: flex; flex-direction: column; gap: .875rem; }
.kpi-card-top { display: flex; align-items: flex-start; justify-content: space-between; }
.kpi-icon { width: 2.25rem; height: 2.25rem; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
.kpi-icon svg { width: 1.125rem; height: 1.125rem; }
.ic-green { background: var(--green-lt); color: var(--green); }
.ic-red { background: var(--red-lt); color: var(--red); }
.ic-indigo { background: var(--indigo-lt); color: var(--indigo); }
.ic-purple { background: var(--purple-lt); color: var(--purple); }
.ic-amber { background: var(--amber-lt); color: var(--amber); }
.kpi-pill { font-family: 'DM Mono', monospace; font-size: .575rem; font-weight: 500; letter-spacing: .08em; padding: .2rem .5rem; border-radius: 100px; border: 1px solid; }
.p-green { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }
.p-red { color: var(--red); background: var(--red-lt); border-color: var(--red-md); }
.p-indigo { color: var(--indigo); background: var(--indigo-lt); border-color: var(--indigo-md); }
.p-amber { color: var(--amber); background: var(--amber-lt); border-color: var(--amber-md); }
.kpi-value { font-family: 'Playfair Display', serif; font-size: 1.875rem; font-weight: 700; line-height: 1; color: var(--ink); }
.v-green { color: var(--green); }
.v-red { color: var(--red); }
.v-amber { color: var(--amber); }
.v-purple { color: var(--purple); }
.kpi-label { font-size: .6875rem; font-weight: 500; color: var(--ink-3); }
.kpi-sublabel { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--ink-4); letter-spacing: .05em; text-transform: uppercase; margin-top: .2rem; }

/* ── GLOBAL BADGE dans la KPI dépenses ── */
.kpi-global-badge { display: inline-flex; align-items: center; gap: .35rem; margin-top: .5rem; background: var(--amber-lt); border: 1px solid var(--amber-md); border-radius: var(--r); padding: .3rem .6rem; }
.kpi-global-badge-label { font-family: 'DM Mono', monospace; font-size: .575rem; letter-spacing: .1em; text-transform: uppercase; color: var(--amber); }
.kpi-global-badge-val { font-family: 'Playfair Display', serif; font-size: .8125rem; font-weight: 700; color: var(--amber); }

/* ── NET BANNER ── */
.net-banner { display: flex; align-items: center; gap: 1.25rem; background: var(--white); border: 1px solid var(--border); border-radius: var(--r); padding: 1rem 1.5rem; margin-bottom: 1rem; flex-wrap: wrap; }
.net-left { display: flex; align-items: center; gap: .875rem; }
.net-icon { width: 2.5rem; height: 2.5rem; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
.net-icon svg { width: 1.25rem; height: 1.25rem; }
.net-lbl { font-family: 'DM Mono', monospace; font-size: .6rem; letter-spacing: .14em; text-transform: uppercase; color: var(--ink-3); margin-bottom: .2rem; }
.net-val { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 800; line-height: 1; }
.net-div { width: 1px; height: 2.5rem; background: var(--border); flex-shrink: 0; }
.net-stat { display: flex; flex-direction: column; gap: .15rem; }
.ns-lbl { font-family: 'DM Mono', monospace; font-size: .6rem; letter-spacing: .1em; text-transform: uppercase; color: var(--ink-4); }
.ns-val { font-size: .875rem; font-weight: 600; color: var(--ink-2); }
.ns-sub { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); margin-top: .1rem; }
.net-bar-wrap { flex: 1; min-width: 200px; display: flex; flex-direction: column; gap: .375rem; }
.net-bar-labels { display: flex; justify-content: space-between; font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--ink-3); letter-spacing: .06em; }
.net-bar-track { height: 6px; background: var(--bg-subtle); border-radius: 3px; overflow: hidden; }
.net-bar-fill { height: 100%; border-radius: 3px; background: linear-gradient(90deg, var(--green), #5bc98a); }

/* ── LAYOUT ── */
.db-content { display: grid; grid-template-columns: 1.15fr 1fr; gap: 1rem; }
.db-left, .db-right { display: flex; flex-direction: column; gap: 1rem; }
.panel { background: var(--white); border: 1px solid var(--border); border-radius: var(--r-lg); box-shadow: var(--shadow-sm); overflow: hidden; }
.panel-hd { display: flex; align-items: center; justify-content: space-between; padding: 1.125rem 1.375rem; border-bottom: 1px solid var(--border); }
.panel-ttl-wrap { display: flex; align-items: center; gap: .625rem; }
.pmk { width: 3px; height: 1.125rem; border-radius: 2px; }
.pmk-green { background: var(--green); }
.pmk-amber { background: var(--amber); }
.pmk-indigo { background: var(--indigo); }
.pmk-red { background: var(--red); }
.panel-ttl { font-size: .8125rem; font-weight: 600; color: var(--ink); letter-spacing: -.01em; }
.panel-meta { font-family: 'DM Mono', monospace; font-size: .6rem; letter-spacing: .12em; text-transform: uppercase; color: var(--ink-3); }
.panel-link { font-family: 'DM Mono', monospace; font-size: .6rem; letter-spacing: .1em; text-transform: uppercase; color: var(--indigo); text-decoration: none; }
.chart-wrap { padding: 1.375rem; }

/* ── TIERS ── */
.tiers-row { display: flex; align-items: center; justify-content: space-between; padding: .875rem 1.375rem; border-bottom: 1px solid var(--border); gap: .75rem; }
.tiers-row:last-child { border-bottom: none; }
.tiers-left { display: flex; align-items: center; gap: .75rem; }
.tiers-icon { width: 2.25rem; height: 2.25rem; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
.tiers-icon svg { width: 1.125rem; height: 1.125rem; }
.tiers-name { font-size: .8125rem; font-weight: 600; color: var(--ink); line-height: 1.2; }
.tiers-sub { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--ink-3); letter-spacing: .04em; margin-top: .1rem; }
.tiers-amount { font-family: 'Playfair Display', serif; font-size: 1.125rem; font-weight: 700; letter-spacing: -.02em; }

/* ── TABLE ── */
.tx-table { width: 100%; border-collapse: collapse; }
.tx-head th { padding: .625rem 1.375rem; text-align: left; font-family: 'DM Mono', monospace; font-size: .575rem; letter-spacing: .14em; text-transform: uppercase; color: var(--ink-3); background: var(--bg); border-bottom: 1px solid var(--border); font-weight: 500; }
.tx-body tr { border-bottom: 1px solid var(--border); }
.tx-body td { padding: .75rem 1.375rem; font-size: .8125rem; color: var(--ink-2); white-space: nowrap; }
.tx-body td.td-ref { font-family: 'DM Mono', monospace; font-size: .725rem; color: var(--ink); font-weight: 500; }
.tx-body td.td-lib { white-space: normal; max-width: 16rem; }
.tx-body td.td-date { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink-3); }
.tx-body td.td-amt { font-family: 'Playfair Display', serif; font-size: .9375rem; font-weight: 700; color: var(--ink); }
.tx-tag { font-family: 'DM Mono', monospace; font-size: .575rem; font-weight: 500; letter-spacing: .1em; text-transform: uppercase; padding: .2rem .55rem; border-radius: 100px; border: 1px solid; }
.tag-ok { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }
.tag-wait { color: var(--amber); background: var(--amber-lt); border-color: var(--amber-md); }

/* ── RÉCAP ── */
.stat-group { background: var(--white); border: 1px solid var(--border); border-radius: var(--r-lg); box-shadow: var(--shadow-sm); overflow: hidden; }
.sg-hd { padding: 1rem 1.25rem .75rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: .5rem; }
.sg-title { font-family: 'DM Mono', monospace; font-size: .6rem; letter-spacing: .15em; text-transform: uppercase; color: var(--ink-3); }
.sg-body { padding: .375rem 0; }
.sg-row { display: flex; align-items: center; justify-content: space-between; padding: .625rem 1.25rem; border-bottom: 1px solid var(--border); }
.sg-row:last-child { border-bottom: none; }
.sg-row-left { display: flex; align-items: center; gap: .625rem; }
.sg-dot { width: 8px; height: 8px; border-radius: 2px; flex-shrink: 0; }
.sg-lbl { font-size: .8125rem; font-weight: 500; color: var(--ink-2); }
.sg-val { font-family: 'Playfair Display', serif; font-size: 1.125rem; font-weight: 700; color: var(--ink); }
.sg-sub { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); margin-top: .1rem; }

/* ── PENDING ── */
.pending-alert { display: flex; align-items: center; gap: 1rem; padding: 1rem 1.375rem; }
.pending-count { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 800; color: var(--amber); line-height: 1; flex-shrink: 0; }
.pending-text { font-size: .8125rem; color: var(--ink-2); line-height: 1.5; }
.pending-text strong { color: var(--ink); }
.empty { padding: 2rem; text-align: center; font-family: 'DM Mono', monospace; font-size: .65rem; color: var(--ink-4); letter-spacing: .1em; }

/* ── ALERTS ── */
.alert-card { background: var(--white); border: 1px solid var(--border); border-left: 4px solid var(--amber); border-radius: var(--r); padding: 1rem 1.25rem; margin-bottom: 1rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
.alert-card.info { border-left-color: var(--indigo); }
.alert-message { font-size: .875rem; color: var(--ink-2); flex: 1; }
.alert-action { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--indigo); text-decoration: none; font-weight: 600; }
.alert-action:hover { text-decoration: underline; }

/* ── EXPENSES WIDGET ── */
.expenses-widget { background: var(--white); border: 1px solid var(--border); border-radius: var(--r-lg); box-shadow: var(--shadow-sm); overflow: hidden; margin-bottom: 1rem; }
.expenses-widget-hd { display: flex; align-items: center; justify-content: space-between; padding: 1.125rem 1.375rem; border-bottom: 1px solid var(--border); background: var(--red-lt); }
.expenses-widget-ttl { display: flex; align-items: center; gap: .625rem; font-size: .8125rem; font-weight: 600; color: var(--red); }
.expenses-widget-link { font-family: 'DM Mono', monospace; font-size: .6rem; letter-spacing: .1em; text-transform: uppercase; color: var(--red); text-decoration: none; }
.expenses-widget-body { padding: .5rem 0; }
.expenses-widget-row { display: flex; align-items: center; justify-content: space-between; padding: .75rem 1.375rem; border-bottom: 1px solid var(--border); }
.expenses-widget-row:last-child { border-bottom: none; }
.expenses-widget-left { display: flex; flex-direction: column; gap: .25rem; min-width: 0; }
.expenses-widget-desc { font-size: .8125rem; font-weight: 500; color: var(--ink-2); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.expenses-widget-meta { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--ink-4); }
.expenses-widget-amount { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 700; color: var(--indigo); flex-shrink: 0; }
.expenses-widget-actions { display: flex; gap: .5rem; flex-shrink: 0; }
.expenses-widget-btn { font-size: .7rem; color: var(--indigo); text-decoration: none; padding: .25rem .5rem; border-radius: var(--r); }

/* ── CONTEXT BADGE (période/boutique filtrée) ── */
.context-banner { display: flex; align-items: center; gap: .5rem; padding: .5rem 1rem; background: var(--indigo-lt); border: 1px solid var(--indigo-md); border-radius: var(--r); margin-bottom: 1rem; font-family: 'DM Mono', monospace; font-size: .65rem; color: var(--indigo); letter-spacing: .07em; flex-wrap: wrap; }
.context-banner strong { font-weight: 600; }
.context-badge { display: inline-flex; align-items: center; gap: .35rem; background: var(--white); border: 1px solid var(--border); border-radius: var(--r); padding: .25rem .5rem; font-size: .6rem; }

/* ── ANIMATIONS ── */
@keyframes fadeUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
.db-header { animation: fadeUp .45s ease both; }
.kpi-hero { animation: fadeUp .4s .05s ease both; }
.kpi-grid .kpi-card:nth-child(2) { animation: fadeUp .4s .10s ease both; }
.kpi-grid .kpi-card:nth-child(3) { animation: fadeUp .4s .15s ease both; }
.kpi-grid .kpi-card:nth-child(4) { animation: fadeUp .4s .20s ease both; }
.net-banner { animation: fadeUp .4s .25s ease both; }
.db-content { animation: fadeUp .4s .32s ease both; }
.alert-card { animation: fadeUp .4s .38s ease both; }
.expenses-widget { animation: fadeUp .4s .42s ease both; }

/* ── RESPONSIVE ── */
@media (max-width: 1100px) { .kpi-grid { grid-template-columns: 1fr 1fr; } .kpi-hero { grid-column: span 2; min-height: 160px; } .db-content { grid-template-columns: 1fr; } }
@media (max-width: 600px) { .db { padding: 1.25rem 1rem 3rem; } .db-title { font-size: 2rem; } .db-header { grid-template-columns: 1fr; } .db-header-right { justify-content: flex-start; flex-wrap: wrap; } .net-banner { flex-wrap: wrap; } .expenses-widget-row { flex-wrap: wrap; gap: .5rem; } .expenses-widget-actions { width: 100%; justify-content: flex-end; } }
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══════════════ HEADER ══════════════ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Comptabilité — Suivi financier</span>
            <h1 class="db-title">Tableau <em>Comptable</em></h1>
            
            {{-- ✅ BADGE BOUTIQUE SÉLECTIONNÉE (si filtrage actif) --}}
            @if(isset($selectedMagasinId) && $selectedMagasinId)
                @php $selectedMag = $availableMagasins->firstWhere('id', $selectedMagasinId); @endphp
                @if($selectedMag)
                <span class="context-badge" style="margin-top:.5rem; background:var(--amber-lt); border-color:var(--amber-md); color:var(--amber);">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:.7rem;height:.7rem"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <strong>{{ $selectedMag->name }}</strong>
                    <a href="{{ route('accounting.dashboard', array_merge(request()->except('magasin_id'), ['magasin_id' => null])) }}" style="margin-left:.35rem; color:var(--red); font-weight:700; text-decoration:none;">✖</a>
                </span>
                @endif
            @endif
        </div>

        <div class="db-header-right">
            <form method="GET" style="display:flex; align-items:center; gap:.5rem; flex-wrap:wrap;">
                
                {{-- ✅ SÉLECTEUR BOUTIQUE (Admin/Comptable uniquement) --}}
                @if(auth()->user()->isAdmin() || auth()->user()->isAccountant())
                <select name="magasin_id" class="ac-select" onchange="this.form.submit()" title="Filtrer par boutique" style="min-width:140px;">
                    <option value="">🌐 Toutes</option>
                    @foreach($availableMagasins as $m)
                        <option value="{{ $m->id }}" {{ ($selectedMagasinId ?? '') == $m->id ? 'selected' : '' }}>
                            {{ $m->name }}
                        </option>
                    @endforeach
                </select>
                <div style="width:1px; height:24px; background:var(--border);"></div>
                @endif

                {{-- Filtre Année --}}
                <select name="year" class="ac-select" onchange="this.form.submit()">
                    <option value="">Toutes années</option>
                    @foreach($availableYears as $year)
                        <option value="{{ $year }}" {{ ($selectedYear ?? '') == $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endforeach
                </select>

                {{-- Filtre Mois --}}
                <select name="month" class="ac-select" onchange="this.form.submit()"
                    {{ !$selectedYear ? 'disabled' : '' }}
                    style="{{ !$selectedYear ? 'opacity:.5;cursor:not-allowed;' : '' }}">
                    <option value="">Tous mois</option>
                    @foreach($availableMonths as $num => $name)
                        <option value="{{ $num }}" {{ ($selectedMonth ?? '') == $num ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>

                <button type="submit" class="ac-btn ac-btn-primary" style="padding:.5rem 1rem;">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:.875rem;height:.875rem">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                    </svg>
                    Filtrer
                </button>

                <a href="{{ route('accounting.dashboard', ['view' => 'all']) }}"
                   class="ac-btn"
                   style="background:var(--bg);color:var(--ink);border:1px solid var(--border);padding:.5rem 1rem;"
                   title="Voir tout l'historique">
                    Tout
                </a>

                @if($selectedYear || $selectedMonth || ($selectedMagasinId ?? null))
                <a href="{{ route('accounting.dashboard') }}"
                   class="ac-btn"
                   style="background:var(--bg);color:var(--ink-3);border:1px dashed var(--border);padding:.5rem 1rem;"
                   title="Réinitialiser tous les filtres">↺</a>
                @endif
            </form>

            <a href="{{ route('accounting.reports.export.pdf', ['type' => 'dashboard']) }}" class="ac-btn ac-btn-export">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:.875rem;height:.875rem">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                </svg>
                Export PDF
            </a>
            <span class="db-date">{{ ($startDate ?? now())->translatedFormat('F Y') }}</span>
        </div>
    </header>

    {{-- ══════════════ BANDEAU CONTEXTE ══════════════ --}}
    @php
        $isFiltered = $selectedYear || $selectedMonth || ($viewAll ?? false) || ($selectedMagasinId ?? null);
        $periodeLabel = ($viewAll ?? false)
            ? 'Tout l\'historique'
            : (($selectedYear && $selectedMonth)
                ? $availableMonths[(int)$selectedMonth] . ' ' . $selectedYear
                : ($selectedYear ? 'Année ' . $selectedYear : 'Mois en cours : ' . now()->translatedFormat('F Y')));
        $boutiqueLabel = ($selectedMagasinId ?? null) 
            ? ($availableMagasins->firstWhere('id', $selectedMagasinId)?->name ?? 'Boutique sélectionnée')
            : 'Toutes les boutiques';
    @endphp
    <div class="context-banner">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:.875rem;height:.875rem;flex-shrink:0"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <span>Période : <strong>{{ $periodeLabel }}</strong></span>
        <span style="color:var(--indigo-md)">•</span>
        <span>Boutique : <strong>{{ $boutiqueLabel }}</strong></span>
        <span style="color:var(--indigo-md)">•</span>
        <span>Dépenses module globales : <strong>{{ number_format($totalModuleExpensesGlobal ?? 0, 0, ',', ' ') }} FCFA</strong></span>
    </div>

    {{-- ══════════════ ALERTE DÉPENSES EN ATTENTE ══════════════ --}}
    @if(($pendingExpenses ?? 0) > 0)
    <div class="alert-card info">
        <span class="alert-message">💸 <strong>{{ $pendingExpenses }}</strong> dépense(s) en attente de validation</span>
        <a href="{{ route('expenses.index', ['status' => 'pending']) }}" class="alert-action">Valider →</a>
    </div>
    @endif

    {{-- ══════════════ KPI GRID ══════════════ --}}
    @php
        $isPositive = ($netIncome ?? 0) >= 0;
        $margin = ($totalRevenue ?? 0) > 0
            ? round((($netIncome ?? 0) / $totalRevenue) * 100, 1)
            : 0;
    @endphp

    <div class="kpi-grid">

        {{-- HERO : Revenus --}}
        <div class="kpi-hero">
            <div>
                <div class="kpi-hero-label">Revenu Total — {{ $periodeLabel }}</div>
                <div class="kpi-hero-value">{{ number_format($totalRevenue ?? 0, 0, ',', ' ') }}</div>
                <div class="kpi-hero-unit">Franc CFA — FCFA</div>
            </div>
            <div class="kpi-hero-footer">
                <span class="kpi-hero-stat">{{ ($startDate ?? now())->format('d/m/Y') }} → {{ ($endDate ?? now())->format('d/m/Y') }}</span>
                <span class="kpi-badge-hero up">Revenus</span>
            </div>
        </div>

        {{-- DÉPENSES MODULE (période + global) --}}
        <div class="kpi-card">
            <div class="kpi-card-top">
                <div class="kpi-icon ic-red">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>
                </div>
                <span class="kpi-pill p-red">Charges</span>
            </div>
            <div>
                <div class="kpi-label">Dépenses Module — période</div>
                <div class="kpi-value v-red">{{ number_format($totalModuleExpenses ?? 0, 0, ',', ' ') }}</div>
                <div class="kpi-sublabel">Journal : {{ number_format($totalAccountingExpenses ?? 0, 0, ',', ' ') }} FCFA</div>
                {{-- ✅ NOUVEAU : total global toutes périodes --}}
                <div class="kpi-global-badge" title="Total toutes périodes confondues">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:.7rem;height:.7rem;color:var(--amber)"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
                    <span class="kpi-global-badge-label">Global :</span>
                    <span class="kpi-global-badge-val">{{ number_format($totalModuleExpensesGlobal ?? 0, 0, ',', ' ') }} FCFA</span>
                </div>
            </div>
        </div>

        {{-- RÉSULTAT NET --}}
        <div class="kpi-card">
            <div class="kpi-card-top">
                <div class="kpi-icon ic-indigo">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <span class="kpi-pill {{ $isPositive ? 'p-green' : 'p-red' }}">{{ ($isPositive ? '+' : '') }}{{ $margin }}%</span>
            </div>
            <div>
                <div class="kpi-label">Résultat Net</div>
                <div class="kpi-value {{ $isPositive ? 'v-green' : 'v-red' }}">{{ ($isPositive ? '+' : '') }}{{ number_format($netIncome ?? 0, 0, ',', ' ') }}</div>
                <div class="kpi-sublabel">FCFA — marge {{ $margin }}%</div>
            </div>
        </div>

        {{-- TRÉSORERIE --}}
        <div class="kpi-card">
            <div class="kpi-card-top">
                <div class="kpi-icon ic-purple">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <span class="kpi-pill p-indigo">Cash</span>
            </div>
            <div>
                <div class="kpi-label">Trésorerie</div>
                <div class="kpi-value v-purple">{{ number_format($cashAccounts ?? 0, 0, ',', ' ') }}</div>
                <div class="kpi-sublabel">FCFA disponible</div>
            </div>
        </div>
    </div>

    {{-- ══════════════ NET BANNER ══════════════ --}}
    @php $marginPct = max(0, min(100, $margin)); @endphp
    <div class="net-banner">
        <div class="net-left">
            <div class="net-icon {{ $isPositive ? 'ic-green' : 'ic-red' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <div>
                <div class="net-lbl">Résultat net</div>
                <div class="net-val {{ $isPositive ? 'v-green' : 'v-red' }}">{{ ($isPositive ? '+' : '') }}{{ number_format($netIncome ?? 0, 0, ',', ' ') }} FCFA</div>
            </div>
        </div>
        <div class="net-div"></div>
        <div class="net-stat">
            <div class="ns-lbl">Revenus</div>
            <div class="ns-val">{{ number_format($totalRevenue ?? 0, 0, ',', ' ') }} FCFA</div>
        </div>
        <div class="net-div"></div>
        <div class="net-stat">
            <div class="ns-lbl">Dépenses Journal</div>
            <div class="ns-val">{{ number_format($totalAccountingExpenses ?? 0, 0, ',', ' ') }} FCFA</div>
        </div>
        <div class="net-div"></div>
        {{-- ✅ Dépenses module : période + global --}}
        <div class="net-stat">
            <div class="ns-lbl">Dépenses Module (période)</div>
            <div class="ns-val">{{ number_format($totalModuleExpenses ?? 0, 0, ',', ' ') }} FCFA</div>
            <div class="ns-sub">Global : {{ number_format($totalModuleExpensesGlobal ?? 0, 0, ',', ' ') }} FCFA</div>
        </div>
        <div class="net-div"></div>
        <div class="net-stat">
            <div class="ns-lbl">Trésorerie</div>
            <div class="ns-val">{{ number_format($cashAccounts ?? 0, 0, ',', ' ') }} FCFA</div>
        </div>
        <div class="net-bar-wrap">
            <div class="net-bar-labels"><span>Marge nette</span><span>{{ $margin }}%</span></div>
            <div class="net-bar-track"><div class="net-bar-fill" style="width:{{ $marginPct }}%"></div></div>
        </div>
    </div>

    {{-- ══════════════ CONTENU PRINCIPAL ══════════════ --}}
    <div class="db-content">

        {{-- ── COLONNE GAUCHE ── --}}
        <div class="db-left">

            {{-- Graphique 6 mois (3 séries : revenus, dépenses journal, dépenses module) --}}
            <div class="panel">
                <div class="panel-hd">
                    <div class="panel-ttl-wrap"><div class="pmk pmk-green"></div><span class="panel-ttl">Évolution sur 6 mois</span></div>
                    <span class="panel-meta">Revenus · Dépenses journal · Dépenses module</span>
                </div>
                <div class="chart-wrap" style="height:17rem;">
                    <canvas id="revenueExpensesChart"></canvas>
                </div>
            </div>

            {{-- Transactions récentes --}}
            <div class="panel">
                <div class="panel-hd">
                    <div class="panel-ttl-wrap"><div class="pmk pmk-indigo"></div><span class="panel-ttl">Transactions récentes</span></div>
                    <a href="{{ route('accounting.journal.index') }}" class="panel-link">Voir tout →</a>
                </div>
                <div style="overflow-x:auto;">
                    <table class="tx-table">
                        <thead class="tx-head">
                            <tr>
                                <th>Date</th>
                                <th>Référence</th>
                                <th>Libellé</th>
                                <th>Magasin</th>
                                <th>Montant</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody class="tx-body">
                            @forelse(($recentTransactions ?? []) as $transaction)
                            <tr>
                                <td class="td-date">{{ \Carbon\Carbon::parse($transaction['date'] ?? now())->format('d/m/Y') }}</td>
                                <td class="td-ref">{{ $transaction['reference'] ?? '' }}</td>
                                <td class="td-lib">{{ $transaction['label'] ?? '' }}</td>
                                <td>{{ $transaction['magasin'] ?? '—' }}</td>
                                <td class="td-amt" style="color:{{ ($transaction['type'] ?? '') === 'income' ? 'var(--green)' : 'var(--red)' }}">
                                    {{ number_format($transaction['amount'] ?? 0, 0, ',', ' ') }}
                                </td>
                                <td><span class="tx-tag {{ ($transaction['status'] ?? '') === 'validated' ? 'tag-ok' : 'tag-wait' }}">{{ ucfirst($transaction['status'] ?? '') }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="empty">// aucune transaction récente</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ── COLONNE DROITE ── --}}
        <div class="db-right">

            {{-- Widget dépenses à valider --}}
            @if(!empty($recentPendingExpenses) && $recentPendingExpenses->count() > 0)
            <div class="expenses-widget">
                <div class="expenses-widget-hd">
                    <div class="expenses-widget-ttl">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:1.125rem;height:1.125rem">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span>Dépenses à valider</span>
                    </div>
                    <a href="{{ route('expenses.index', ['status' => 'pending']) }}" class="expenses-widget-link">Voir tout →</a>
                </div>
                <div class="expenses-widget-body">
                    @foreach($recentPendingExpenses as $expense)
                    <div class="expenses-widget-row">
                        <div class="expenses-widget-left">
                            <div class="expenses-widget-desc">
                                {{ \Str::limit($expense->description ?? '', 25) }}
                                @if(($expense->priority ?? '') === 'urgent')
                                    <span style="color:var(--red);font-size:.65rem;">🔴</span>
                                @endif
                            </div>
                            <div class="expenses-widget-meta">
                                {{ $expense->createdBy?->name ?? '—' }} • {{ ($expense->created_at ?? now())->format('d/m H:i') }}
                            </div>
                        </div>
                        <div class="expenses-widget-amount">{{ number_format($expense->amount ?? 0, 0, ',', ' ') }}</div>
                        <div class="expenses-widget-actions">
                            <a href="{{ route('expenses.show', $expense) }}" class="expenses-widget-btn">Voir</a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Écritures en attente --}}
            <div class="panel">
                <div class="panel-hd">
                    <div class="panel-ttl-wrap"><div class="pmk pmk-amber"></div><span class="panel-ttl">Écritures en attente</span></div>
                    @if(($pendingEntries ?? 0) > 0)
                        <span style="font-family:'DM Mono',monospace; font-size:.6rem; color:var(--amber); background:var(--amber-lt); border:1px solid var(--amber-md); padding:.2rem .625rem; border-radius:100px;">{{ $pendingEntries }}</span>
                    @endif
                </div>
                <div>
                    @if(($pendingEntries ?? 0) > 0)
                        <div class="pending-alert">
                            <div class="pending-count">{{ $pendingEntries }}</div>
                            <div class="pending-text"><strong>écriture{{ ($pendingEntries ?? 0) > 1 ? 's' : '' }}</strong> en attente.</div>
                        </div>
                        <div style="padding:.75rem 1.375rem 1rem; border-top:1px solid var(--border);">
                            <a href="{{ route('accounting.journal.index', ['status' => 'pending']) }}" class="panel-link">Voir →</a>
                        </div>
                    @else
                        <div class="pending-alert">
                            <div style="font-family:'DM Mono',monospace; font-size:.625rem; color:var(--green); background:var(--green-lt); border:1px solid var(--green-md); padding:.375rem .875rem; border-radius:100px; letter-spacing:.08em;">✓ Tout est validé</div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Soldes tiers --}}
            <div class="panel">
                <div class="panel-hd">
                    <div class="panel-ttl-wrap"><div class="pmk pmk-indigo"></div><span class="panel-ttl">Soldes tiers</span></div>
                    <span class="panel-meta">Créances & dettes</span>
                </div>
                <div>
                    <div class="tiers-row">
                        <div class="tiers-left">
                            <div class="tiers-icon ic-indigo">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div><div class="tiers-name">À recevoir</div><div class="tiers-sub">Créances clients</div></div>
                        </div>
                        <div class="tiers-amount v-indigo">{{ number_format($totalReceivables ?? 0, 0, ',', ' ') }}</div>
                    </div>
                    <div class="tiers-row">
                        <div class="tiers-left">
                            <div class="tiers-icon ic-red">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                            </div>
                            <div><div class="tiers-name">À payer</div><div class="tiers-sub">Dettes fournisseurs</div></div>
                        </div>
                        <div class="tiers-amount v-red">{{ number_format($totalPayables ?? 0, 0, ',', ' ') }}</div>
                    </div>
                </div>
            </div>

            {{-- ✅ Récapitulatif mis à jour avec global --}}
            <div class="stat-group">
                <div class="sg-hd"><div class="pmk pmk-green"></div><span class="sg-title">Récapitulatif — {{ $periodeLabel }}</span></div>
                <div class="sg-body">
                    <div class="sg-row">
                        <div class="sg-row-left"><div class="sg-dot" style="background:var(--green)"></div><span class="sg-lbl">Revenus</span></div>
                        <span class="sg-val" style="font-size:.9375rem; color:var(--green)">{{ number_format($totalRevenue ?? 0, 0, ',', ' ') }}</span>
                    </div>
                    <div class="sg-row">
                        <div class="sg-row-left"><div class="sg-dot" style="background:var(--red)"></div><span class="sg-lbl">Dépenses (Journal)</span></div>
                        <span class="sg-val" style="font-size:.9375rem; color:var(--red)">{{ number_format($totalAccountingExpenses ?? 0, 0, ',', ' ') }}</span>
                    </div>
                    <div class="sg-row" style="flex-direction:column; align-items:flex-start; gap:.35rem;">
                        <div style="display:flex;align-items:center;justify-content:space-between;width:100%">
                            <div class="sg-row-left"><div class="sg-dot" style="background:var(--amber)"></div><span class="sg-lbl">Dépenses (Module) — période</span></div>
                            <span class="sg-val" style="font-size:.9375rem; color:var(--amber)">{{ number_format($totalModuleExpenses ?? 0, 0, ',', ' ') }}</span>
                        </div>
                        {{-- ✅ Ligne global --}}
                        <div style="display:flex;align-items:center;justify-content:space-between;width:100%;padding-left:1.25rem;">
                            <span style="font-family:'DM Mono',monospace;font-size:.6rem;color:var(--ink-4);letter-spacing:.07em;">↳ Global (toutes périodes)</span>
                            <span style="font-family:'Playfair Display',serif;font-size:.875rem;font-weight:700;color:var(--ink-3)">{{ number_format($totalModuleExpensesGlobal ?? 0, 0, ',', ' ') }}</span>
                        </div>
                    </div>
                    <div class="sg-row">
                        <div class="sg-row-left"><div class="sg-dot" style="background:var(--purple)"></div><span class="sg-lbl">Trésorerie</span></div>
                        <span class="sg-val" style="font-size:.9375rem; color:var(--purple)">{{ number_format($cashAccounts ?? 0, 0, ',', ' ') }}</span>
                    </div>
                    <div class="sg-row" style="background:{{ $isPositive ? 'var(--green-lt)' : 'var(--red-lt)' }}; border-radius:0 0 var(--r-lg) var(--r-lg)">
                        <div class="sg-row-left">
                            <div class="sg-dot" style="background:{{ $isPositive ? 'var(--green)' : 'var(--red)' }}; border-radius:50%"></div>
                            <span class="sg-lbl" style="font-weight:700; color:var(--ink)">Résultat net</span>
                        </div>
                        <span class="sg-val" style="font-size:1rem; color:{{ $isPositive ? 'var(--green)' : 'var(--red)' }}">
                            {{ ($isPositive ? '+' : '') }}{{ number_format($netIncome ?? 0, 0, ',', ' ') }}
                        </span>
                    </div>
                </div>
            </div>

        </div>{{-- /db-right --}}
    </div>{{-- /db-content --}}
</div>{{-- /db --}}
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('revenueExpensesChart');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    if (window.accountingChart instanceof Chart) {
        window.accountingChart.destroy();
    }

    const monthlyData      = {!! json_encode($monthlyData ?? []) !!};
    const labels           = monthlyData.map(d => d.month          || '');
    const revenueData      = monthlyData.map(d => d.revenue        || 0);
    const expensesJournal  = monthlyData.map(d => d.expenses       || 0);
    // ✅ Troisième série : dépenses module par mois
    const expensesModule   = monthlyData.map(d => d.expensesModule || 0);

    window.accountingChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Revenus',
                    data: revenueData,
                    backgroundColor: 'rgba(26, 122, 74, 0.15)',
                    borderColor: 'rgba(26, 122, 74, 0.85)',
                    borderWidth: 2,
                    borderRadius: 6,
                    borderSkipped: false,
                },
                {
                    label: 'Dépenses Journal',
                    data: expensesJournal,
                    backgroundColor: 'rgba(192, 57, 43, 0.12)',
                    borderColor: 'rgba(192, 57, 43, 0.75)',
                    borderWidth: 2,
                    borderRadius: 6,
                    borderSkipped: false,
                },
                {
                    // ✅ Nouvelle série dépenses module
                    label: 'Dépenses Module',
                    data: expensesModule,
                    backgroundColor: 'rgba(176, 92, 0, 0.12)',
                    borderColor: 'rgba(176, 92, 0, 0.80)',
                    borderWidth: 2,
                    borderRadius: 6,
                    borderSkipped: false,
                    borderDash: [4, 3], // tirets pour différencier visuellement
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: { family: "'DM Sans', sans-serif", size: 11, weight: '500' },
                        color: '#4a4a44',
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 20,
                    },
                },
                tooltip: {
                    backgroundColor: '#141412',
                    titleFont: { family: "'DM Mono', monospace", size: 10 },
                    bodyFont: { family: "'DM Sans', sans-serif", size: 12, weight: '600' },
                    padding: 10,
                    cornerRadius: 8,
                    callbacks: {
                        label: function (ctx) {
                            return ' ' + ctx.dataset.label + ' : ' +
                                new Intl.NumberFormat('fr-FR').format(ctx.parsed.y) + ' FCFA';
                        },
                    },
                },
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: "'DM Mono', monospace", size: 10 }, color: '#9a9a90' },
                    border: { display: false },
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#e4e4de', lineWidth: 1 },
                    ticks: {
                        font: { family: "'DM Mono', monospace", size: 10 },
                        color: '#9a9a90',
                        callback: v => new Intl.NumberFormat('fr-FR', { notation: 'compact' }).format(v),
                    },
                    border: { display: false },
                },
            },
        },
    });
});
</script>
@endpush