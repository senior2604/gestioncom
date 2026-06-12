{{-- resources/views/recouvrement/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nouvelle créance — Recouvrement')

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@300;400;500&display=swap');

:root {
    --white:       #ffffff;
    --bg:          #f7f7f5;
    --bg-subtle:   #f0f0ec;
    --border:      #e4e4de;
    --border-dark: #ccccc4;
    --ink:         #141412;
    --ink-2:       #4a4a44;
    --ink-3:       #9a9a90;
    --ink-4:       #c8c8c0;
    --indigo:      #3d4eac;
    --indigo-lt:   #eef0fb;
    --indigo-md:   #c5caee;
    --green:       #1a7a4a;
    --green-lt:    #eaf5ef;
    --green-md:    #a8d9bc;
    --red:         #c0392b;
    --red-lt:      #fdf0ee;
    --red-md:      #f0b8b2;
    --amber:       #b05c00;
    --amber-lt:    #fdf4e7;
    --amber-md:    #f2c98a;
    --purple:      #6d28d9;
    --purple-lt:   #f3f0ff;
    --purple-md:   #c4b5fd;
    --slate:       #5b6672;
    --slate-lt:    #f0f2f4;
    --r:           10px;
    --r-lg:        16px;
    --shadow-sm:   0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
    --shadow-md:   0 4px 16px rgba(0,0,0,.07), 0 1px 4px rgba(0,0,0,.04);
    --shadow-lg:   0 12px 40px rgba(0,0,0,.1), 0 2px 8px rgba(0,0,0,.05);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    background: var(--bg);
    color: var(--ink);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    line-height: 1.5;
    -webkit-font-smoothing: antialiased;
}

/* ══ WRAPPER ══ */
.db { max-width: 900px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

/* ══ HEADER ══ */
.db-header {
    display: grid;
    grid-template-columns: 1fr auto;
    align-items: end;
    gap: 1rem;
    margin-bottom: 2.5rem;
    padding-bottom: 2rem;
    border-bottom: 2px solid var(--ink);
}

.db-header-left { display: flex; flex-direction: column; gap: .25rem; }

.db-overline {
    font-family: 'DM Mono', monospace;
    font-size: .6875rem;
    letter-spacing: .18em;
    text-transform: uppercase;
    color: var(--ink-3);
}

.db-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 4vw, 3.25rem);
    font-weight: 800;
    letter-spacing: -.02em;
    line-height: 1;
    color: var(--ink);
}

.db-title em { font-style: italic; color: var(--red); }

.db-header-right { display: flex; align-items: center; gap: .625rem; flex-wrap: wrap; justify-content: flex-end; }

/* ── Boutons ── */
.ac-btn {
    font-family: 'DM Sans', sans-serif;
    font-size: .8rem;
    font-weight: 600;
    padding: .5rem 1.125rem;
    border-radius: var(--r);
    border: none;
    cursor: pointer;
    transition: transform .15s, box-shadow .15s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: .375rem;
    letter-spacing: .01em;
    white-space: nowrap;
}

.ac-btn svg { width: .875rem; height: .875rem; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn:active { transform: translateY(0); }

.ac-btn-primary { background: var(--ink); color: var(--white); }
.ac-btn-green   { background: var(--green-lt); color: var(--green); border: 1px solid var(--green-md); }
.ac-btn-red     { background: var(--red-lt);   color: var(--red);   border: 1px solid var(--red-md); }
.ac-btn-ghost   { background: var(--bg); color: var(--ink); border: 1px solid var(--border); }

/* ══ FORM CARD ══ */
.form-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 1.75rem 2rem;
    box-shadow: var(--shadow-sm);
}

.form-section {
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid var(--border);
}

.form-section:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.form-section-title {
    font-size: 1rem;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    gap: .5rem;
}

/* ── Champs de formulaire ── */
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.25rem;
    margin-bottom: 1rem;
}

.form-row.full { grid-template-columns: 1fr; }

.form-group { display: flex; flex-direction: column; gap: .375rem; }

.form-label {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--ink-3);
    font-weight: 500;
}

.form-label .required { color: var(--red); margin-left: .15rem; }

.form-input,
.form-select,
.form-textarea {
    font-family: 'DM Sans', sans-serif;
    font-size: .875rem;
    color: var(--ink-2);
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: .625rem .875rem;
    outline: none;
    transition: border-color .15s, box-shadow .15s;
    width: 100%;
}

.form-input:focus,
.form-select:focus,
.form-textarea:focus {
    border-color: var(--indigo);
    box-shadow: 0 0 0 3px rgba(61,78,172,.08);
    background: var(--white);
}

.form-input::placeholder { color: var(--ink-4); }

.form-textarea {
    min-height: 100px;
    resize: vertical;
    line-height: 1.5;
}

.form-hint {
    font-size: .7rem;
    color: var(--ink-4);
    margin-top: .25rem;
    font-family: 'DM Mono', monospace;
}

.form-error {
    font-size: .75rem;
    color: var(--red);
    margin-top: .25rem;
    font-weight: 500;
}

/* ── Alertes ── */
.form-alert {
    display: flex;
    align-items: flex-start;
    gap: .75rem;
    padding: 1rem 1.25rem;
    background: var(--amber-lt);
    border: 1px solid var(--amber-md);
    border-radius: var(--r);
    margin-bottom: 1.5rem;
    font-size: .8125rem;
    color: var(--ink-2);
}

.form-alert-icon {
    width: 1.5rem;
    height: 1.5rem;
    flex-shrink: 0;
    color: var(--amber);
}

/* ── Actions footer ── */
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: .75rem;
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid var(--border);
}

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header  { animation: fadeUp .4s ease both; }
.form-card  { animation: fadeUp .4s .05s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 700px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 2rem; }
    .db-header { grid-template-columns: 1fr; }
    .db-header-right { justify-content: flex-start; }
    .form-row { grid-template-columns: 1fr; }
    .form-card { padding: 1.25rem 1.5rem; }
    .form-actions { flex-direction: column-reverse; }
    .ac-btn { width: 100%; justify-content: center; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- HEADER --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Comptabilité — Nouvelle créance</span>
            <h1 class="db-title">Créer une <em>Créance</em></h1>
        </div>
        <div class="db-header-right">
            <a href="{{ route('recouvrement.index') }}" class="ac-btn ac-btn-ghost">
                ← Annuler
            </a>
        </div>
    </header>

    {{-- ALERTES GÉNÉRALES --}}
    @if(session('error'))
    <div class="form-alert" style="background:var(--red-lt); border-color:var(--red-md); color:var(--red);">
        <svg class="form-alert-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <div>{{ session('error') }}</div>
    </div>
    @endif

    @if($errors->any())
    <div class="form-alert" style="background:var(--red-lt); border-color:var(--red-md); color:var(--red);">
        <svg class="form-alert-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <div>
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul style="list-style:disc; padding-left:1.25rem; margin-top:.5rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    {{-- FORMULAIRE --}}
    <form method="POST" action="{{ route('recouvrement.store') }}" class="form-card" id="receivableForm">
        @csrf

        {{-- SECTION 1: Client & Magasin --}}
        <div class="form-section">
            <div class="form-section-title">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:1.25rem;height:1.25rem;color:var(--indigo);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Client & Magasin
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="client_id">Client <span class="required">*</span></label>
                    <select name="client_id" id="client_id" class="form-select" required>
                        <option value="">— Sélectionner un client —</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                                @if($client->phone) — {{ $client->phone }}@endif
                            </option>
                        @endforeach
                    </select>
                    @error('client_id') <div class="form-error">{{ $message }}</div> @enderror
                    <div class="form-hint">Le client doit exister dans votre base</div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="magasin_id">Magasin</label>
                    <select name="magasin_id" id="magasin_id" class="form-select">
                        <option value="">— Par défaut (votre magasin) —</option>
                        @foreach($magasins as $magasin)
                            <option value="{{ $magasin->id }}" {{ old('magasin_id') == $magasin->id ? 'selected' : '' }}>
                                {{ $magasin->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('magasin_id') <div class="form-error">{{ $message }}</div> @enderror
                    <div class="form-hint">Optionnel — laisse vide pour utiliser votre magasin par défaut</div>
                </div>
            </div>
        </div>

        {{-- SECTION 2: Montant & Échéance --}}
        <div class="form-section">
            <div class="form-section-title">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:1.25rem;height:1.25rem;color:var(--red);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Montant & Échéance
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="amount">Montant de la créance (FCFA) <span class="required">*</span></label>
                    <input type="number" name="amount" id="amount" class="form-input" 
                           value="{{ old('amount') }}" 
                           min="1" step="0.01" placeholder="Ex: 50000" required>
                    @error('amount') <div class="form-error">{{ $message }}</div> @enderror
                    <div class="form-hint">Montant total que le client doit rembourser</div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="due_date">Date d'échéance <span class="required">*</span></label>
                    <input type="date" name="due_date" id="due_date" class="form-input" 
                           value="{{ old('due_date') }}" 
                           min="{{ now()->format('Y-m-d') }}" required>
                    @error('due_date') <div class="form-error">{{ $message }}</div> @enderror
                    <div class="form-hint">Date limite de paiement — ne peut pas être dans le passé</div>
                </div>
            </div>
        </div>

        {{-- SECTION 3: Description & Notes --}}
        <div class="form-section">
            <div class="form-section-title">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:1.25rem;height:1.25rem;color:var(--amber);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Description
            </div>

            <div class="form-row full">
                <div class="form-group">
                    <label class="form-label" for="description">Description courte <span class="required">*</span></label>
                    <input type="text" name="description" id="description" class="form-input" 
                           value="{{ old('description') }}" 
                           maxlength="255" placeholder="Ex: Achat matériel bureau, Prêt personnel..." required>
                    @error('description') <div class="form-error">{{ $message }}</div> @enderror
                    <div class="form-hint">Résumé visible dans la liste des créances</div>
                </div>
            </div>

            <div class="form-row full" style="margin-top:1rem;">
                <div class="form-group">
                    <label class="form-label" for="notes">Notes détaillées (optionnel)</label>
                    <textarea name="notes" id="notes" class="form-textarea" 
                              placeholder="Informations complémentaires : conditions de remboursement, contacts, références, etc.">{{ old('notes') }}</textarea>
                    @error('notes') <div class="form-error">{{ $message }}</div> @enderror
                    <div class="form-hint">Ces notes seront visibles uniquement dans le détail de la créance</div>
                </div>
            </div>
        </div>

        {{-- SECTION 4: Assignation (Admin/Comptable) --}}
        @if(isset($assignedUsers) && $assignedUsers->count() > 0)
        <div class="form-section">
            <div class="form-section-title">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:1.25rem;height:1.25rem;color:var(--purple);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Assignation (optionnel)
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="assigned_to">Responsable du recouvrement</label>
                    <select name="assigned_to" id="assigned_to" class="form-select">
                        <option value="">— Vous-même (par défaut) —</option>
                        @foreach($assignedUsers as $u)
                            <option value="{{ $u->id }}" {{ old('assigned_to') == $u->id ? 'selected' : '' }}>
                                {{ $u->name }} — {{ ucfirst($u->role) }}
                            </option>
                        @endforeach
                    </select>
                    @error('assigned_to') <div class="form-error">{{ $message }}</div> @enderror
                    <div class="form-hint">À qui confier le suivi de cette créance ?</div>
                </div>
            </div>
        </div>
        @endif

        {{-- ACTIONS --}}
        <div class="form-actions">
            <a href="{{ route('recouvrement.index') }}" class="ac-btn ac-btn-ghost">
                Annuler
            </a>
            <button type="submit" class="ac-btn ac-btn-primary">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:1rem;height:1rem">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                Créer la créance
            </button>
        </div>
    </form>

</div>

{{-- Toast de succès --}}
@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toast = document.createElement('div');
    toast.style.cssText = 'position:fixed;bottom:2rem;right:2rem;background:var(--green);color:#fff;padding:1rem 1.5rem;border-radius:16px;box-shadow:var(--shadow-lg);z-index:9999;font-family:var(--font-sans);animation:fadeUp .3s ease;max-width:400px;';
    toast.innerHTML = '<strong>✅ Succès</strong><br><span style="font-size:.875rem;opacity:.9;">{{ session('success') }}</span>';
    document.body.appendChild(toast);
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(10px)';
        setTimeout(() => toast.remove(), 300);
    }, 4000);
});
</script>
@endif

{{-- Script: Formatage montant en FCFA --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const amountInput = document.getElementById('amount');
    if (amountInput) {
        amountInput.addEventListener('blur', function() {
            const val = parseFloat(this.value);
            if (!isNaN(val) && val > 0) {
                this.value = Math.round(val).toLocaleString('fr-FR');
            }
        });
        amountInput.addEventListener('focus', function() {
            const val = this.value.replace(/\s/g, '');
            if (!isNaN(val) && val > 0) {
                this.value = val;
            }
        });
    }

    // Date min = aujourd'hui
    const dueDate = document.getElementById('due_date');
    if (dueDate && !dueDate.value) {
        dueDate.min = new Date().toISOString().split('T')[0];
    }
});
</script>
@endsection