{{-- resources/views/stock/import/products.blade.php --}}
@extends('layouts.app')

@section('title', 'Import Produits')

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@300;400;500&display=swap');

:root {
    --white: #ffffff; --bg: #f7f7f5; --bg-subtle: #f0f0ec;
    --border: #e4e4de; --border-dark: #ccccc4;
    --ink: #141412; --ink-2: #4a4a44; --ink-3: #9a9a90; --ink-4: #c8c8c0;
    --indigo: #3d4eac; --indigo-lt: #eef0fb; --indigo-md: #c5caee;
    --green: #1a7a4a; --green-lt: #eaf5ef; --green-md: #a8d9bc;
    --red: #c0392b; --red-lt: #fdf0ee; --red-md: #f0b8b2;
    --amber: #b05c00; --amber-lt: #fdf4e7; --amber-md: #f2c98a;
    --r: 10px; --r-lg: 16px;
    --shadow-sm: 0 1px 3px rgba(0,0,0,.06);
    --shadow-md: 0 4px 16px rgba(0,0,0,.07);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { background: var(--bg); color: var(--ink); font-family: 'DM Sans', sans-serif; font-size: 14px; line-height: 1.5; }

.db { max-width: 900px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

/* Header */
.db-header { margin-bottom: 2.5rem; padding-bottom: 1.5rem; border-bottom: 2px solid var(--ink); }
.db-overline { font-family: 'DM Mono'; font-size: .6875rem; letter-spacing: .18em; text-transform: uppercase; color: var(--ink-3); display: block; margin-bottom: .25rem; }
.db-title { font-family: 'Playfair Display'; font-size: 2.5rem; font-weight: 800; color: var(--ink); }
.db-title em { color: var(--indigo); font-style: italic; }

/* Cards */
.card { background: var(--white); border: 1px solid var(--border); border-radius: var(--r-lg); padding: 1.5rem; box-shadow: var(--shadow-sm); margin-bottom: 1.5rem; }
.card h3 { font-size: 1.1rem; font-weight: 700; margin-bottom: 0.75rem; color: var(--ink); display: flex; align-items: center; gap: 0.5rem; }
.card p { color: var(--ink-2); font-size: 0.9rem; margin-bottom: 1.25rem; line-height: 1.6; }

/* Info box for pivot explanation */
.info-box {
    background: var(--indigo-lt);
    border: 1px solid var(--indigo-md);
    border-radius: var(--r);
    padding: 1rem 1.25rem;
    margin: 1rem 0;
    display: flex;
    align-items: flex-start;
    gap: .75rem;
    font-size: .8125rem;
    color: var(--ink-2);
}
.info-box svg { width: 1.25rem; height: 1.25rem; color: var(--indigo); flex-shrink: 0; margin-top: .1rem; }
.info-box strong { color: var(--ink); font-weight: 600; }

/* Forms */
.form-group { margin-bottom: 1.25rem; }
.form-group label { display: block; font-family: 'DM Mono'; font-size: .65rem; letter-spacing: .1em; text-transform: uppercase; color: var(--ink-3); margin-bottom: .375rem; font-weight: 600; }
.form-control {
    width: 100%; padding: .625rem .875rem; border: 1px solid var(--border); border-radius: var(--r);
    font-family: 'DM Sans'; font-size: .9rem; color: var(--ink-2); background: var(--bg);
    transition: border-color .15s, box-shadow .15s;
}
.form-control:focus { outline: none; border-color: var(--indigo); box-shadow: 0 0 0 3px rgba(61,78,172,.08); background: var(--white); }

/* Buttons */
.btn {
    font-family: 'DM Sans'; font-size: .85rem; font-weight: 600; padding: .6rem 1.25rem; border-radius: var(--r);
    border: none; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: .5rem;
    transition: all .15s; justify-content: center;
}
.btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.btn-primary { background: var(--ink); color: var(--white); }
.btn-success { background: var(--green); color: var(--white); width: 100%; }
.btn-ghost { background: var(--white); color: var(--ink-2); border: 1px solid var(--border); }

/* Results Grid */
.results-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-top: 1rem; padding: 1rem; background: var(--bg-subtle); border-radius: var(--r); }
.result-item { text-align: center; }
.result-label { font-family: 'DM Mono'; font-size: .65rem; text-transform: uppercase; color: var(--ink-3); display: block; margin-bottom: .25rem; }
.result-value { font-size: 1.25rem; font-weight: 800; color: var(--ink); }
.text-green { color: var(--green); }
.text-indigo { color: var(--indigo); }
.text-red { color: var(--red); }

/* Alert Boxes */
.alert-box {
    padding: 1rem; border-radius: var(--r); margin-bottom: 1.5rem; border: 1px solid;
    display: flex; align-items: start; gap: 0.75rem; font-size: 0.9rem; line-height: 1.5;
}
.alert-success { background: var(--green-lt); border-color: var(--green-md); color: var(--green); }
.alert-error { background: var(--red-lt); border-color: var(--red-md); color: var(--red); }
.alert-error svg { flex-shrink: 0; width: 1.25rem; height: 1.25rem; }

.error-list { margin-top: 1rem; background: var(--red-lt); border: 1px solid var(--red-md); border-radius: var(--r); padding: 1rem; }
.error-list strong { display: block; margin-bottom: 0.5rem; color: var(--red); font-family: 'DM Mono'; font-size: 0.75rem; text-transform: uppercase; }
.error-list ul { list-style: disc; padding-left: 1.25rem; color: var(--ink-2); font-size: 0.85rem; }
.error-list li { margin-bottom: 0.25rem; }

/* Selected magasin badge */
.selected-magasin {
    display: inline-flex;
    align-items: center;
    gap: .375rem;
    padding: .25rem .625rem;
    background: var(--indigo-lt);
    border: 1px solid var(--indigo-md);
    border-radius: 100px;
    font-family: 'DM Mono';
    font-size: .7rem;
    color: var(--indigo);
    margin-top: .5rem;
}
.selected-magasin svg { width: .75rem; height: .75rem; }

@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
.card { animation: fadeIn .4s ease both; }
</style>
@endpush

@section('content')
<div class="db">
    <header class="db-header">
        <span class="db-overline">// Stock — Importation</span>
        <h1 class="db-title">Import de <em>Produits</em></h1>
    </header>

    {{-- ✅ INFO: Explication du stock par magasin --}}
    <div class="info-box">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <div>
            <strong>💡 Stock par magasin :</strong> 
            Les produits importés seront liés au magasin sélectionné ci-dessous. 
            Le stock saisi dans le fichier Excel sera enregistré <strong>uniquement pour ce magasin</strong>. 
            Pour importer le même produit dans plusieurs magasins, répétez la ligne avec un <code>magasin_code</code> différent.
        </div>
    </div>

    {{-- ÉTAPE 1 : TÉLÉCHARGER LE MODÈLE --}}
    <div class="card">
        <h3>
            <svg style="width:1.25rem;height:1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            1. Télécharger le Modèle
        </h3>
        <p>Téléchargez le fichier CSV modèle, remplissez-le avec vos produits (Nom, Référence, Prix, Stock...), puis importez-le ci-dessous.</p>
        <a href="{{ route('stock.import.products.template') }}" class="btn btn-primary">
            <svg style="width:1rem;height:1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Télécharger le Modèle CSV
        </a>
    </div>

    {{-- ÉTAPE 2 : IMPORTER LE FICHIER --}}
    <div class="card">
        <h3>
            <svg style="width:1.25rem;height:1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
            2. Importer le Fichier
        </h3>
        <form action="{{ route('stock.import.products.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="file">Fichier Excel/CSV *</label>
                <input type="file" name="file" id="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                <p style="font-size:0.75rem; color:var(--ink-4); margin-top:0.25rem;">Formats acceptés : .xlsx, .xls, .csv (séparateur point-virgule)</p>
            </div>
            
            <div class="form-group">
                <label for="magasin_id">Magasin de destination</label>
                <select name="magasin_id" id="magasin_id" class="form-control">
                    <option value="">Utiliser mon magasin par défaut ({{ auth()->user()->magasin?->name ?? '—' }})</option>
                    @foreach($magasins as $m)
                    <option value="{{ $m->id }}">{{ $m->name }} ({{ ucfirst($m->type) }})</option>
                    @endforeach
                </select>
                <p style="font-size:0.75rem; color:var(--ink-4); margin-top:0.25rem;">Le stock sera enregistré pour ce magasin uniquement</p>
            </div>

            <button type="submit" class="btn btn-success">
                <svg style="width:1.25rem;height:1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                Lancer l'Importation
            </button>
        </form>
    </div>

    {{-- ✅ MESSAGE DE SUCCÈS AVEC LIEN --}}
    @if(session('success'))
    <div class="card" style="border-color: var(--green-md);">
        <div class="alert-box alert-success">
            <svg style="width:1.25rem;height:1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>
                <strong>✅ {{ session('success') }}</strong><br>
                <a href="{{ route('products.index') }}" style="color: var(--green); font-weight: 600; text-decoration: none;">
                    👉 Voir les produits importés
                </a>
            </div>
        </div>
    </div>
    @endif

    {{-- RÉSULTATS DÉTAILLÉS DE L'IMPORT --}}
    @if(session('import_results'))
    @php
        $results = session('import_results');
        $hasSuccess = ($results['imported'] > 0 || $results['updated'] > 0);
        $totalErrors = count($results['errors']);
        $isTotalFailure = (!$hasSuccess && $results['total'] > 0);
    @endphp

    <div class="card" style="border-color: {{ $hasSuccess ? 'var(--green-md)' : 'var(--red-md)' }};">
        
        {{-- EN-TÊTE DYNAMIQUE --}}
        <h3 style="color: {{ $hasSuccess ? 'var(--green)' : 'var(--red)' }};">
            @if($hasSuccess)
                <svg style="width:1.25rem;height:1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Import Réussi
            @elseif($isTotalFailure)
                <svg style="width:1.25rem;height:1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                ⚠️ L'import a échoué
            @else
                <svg style="width:1.25rem;height:1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                Aucune donnée traitée
            @endif
        </h3>

        {{-- MESSAGE PRINCIPAL SI ÉCHEC TOTAL --}}
        @if($isTotalFailure)
            <div class="alert-box alert-error">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <strong>L'import a échoué.</strong><br>
                    Veuillez corriger votre fichier en vous basant sur les remarques ci-dessous, puis réessayez.
                </div>
            </div>
        @endif
        
        {{-- STATISTIQUES --}}
        <div class="results-grid">
            <div class="result-item">
                <span class="result-label">Total Lignes</span>
                <span class="result-value">{{ $results['total'] }}</span>
            </div>
            <div class="result-item">
                <span class="result-label">Créés</span>
                <span class="result-value {{ $results['imported'] > 0 ? 'text-green' : 'text-red' }}">{{ $results['imported'] }}</span>
            </div>
            <div class="result-item">
                <span class="result-label">Mis à jour</span>
                <span class="result-value {{ $results['updated'] > 0 ? 'text-indigo' : 'text-red' }}">{{ $results['updated'] }}</span>
            </div>
        </div>

        {{-- LISTE DES ERREURS --}}
        @if($totalErrors > 0)
        <div class="error-list" style="margin-top: 1.5rem;">
            <strong>📋 Remarques et Erreurs détectées :</strong>
            <ul>
                @foreach($results['errors'] as $error)
                <li>{!! $error !!}</li>
                @endforeach
            </ul>
        </div>
        
        {{-- 💡 CONSEILS DE DÉPANNAGE --}}
        <div style="margin-top: 1rem; font-size: .8125rem; color: var(--ink-3);">
            <strong>💡 Conseils :</strong>
            <ul style="margin-top: .25rem; padding-left: 1.25rem;">
                <li>Vérifiez que le séparateur est bien le <strong>point-virgule (;)</strong> et non la virgule</li>
                <li>Assurez-vous que les noms de catégories et magasins existent dans votre entité</li>
                <li>Les prix doivent être des nombres sans séparateur de milliers (ex: <code>300000</code> et non <code>300 000</code>)</li>
                <li>Si un produit existe déjà (même référence), il sera mis à jour, pas dupliqué</li>
            </ul>
        </div>
        @endif
    </div>
    @endif

    {{-- ✅ LIEN RAPIDE VERS LES PRODUITS --}}
    <div style="text-align: center; margin-top: 2rem;">
        <a href="{{ route('products.index') }}" class="btn btn-ghost">
            ← Retour au catalogue produits
        </a>
    </div>
</div>
@endsection