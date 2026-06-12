{{-- resources/views/recouvrement/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Modifier créance #' . $receivable->id)

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@300;400;500&display=swap');
:root {
    --white: #ffffff; --bg: #f7f7f5; --bg-subtle: #f0f0ec; --border: #e4e4de; --border-dark: #ccccc4;
    --ink: #141412; --ink-2: #4a4a44; --ink-3: #9a9a90; --ink-4: #c8c8c0;
    --indigo: #3d4eac; --indigo-lt: #eef0fb; --indigo-md: #c5caee;
    --green: #1a7a4a; --green-lt: #eaf5ef; --green-md: #a8d9bc;
    --red: #c0392b; --red-lt: #fdf0ee; --red-md: #f0b8b2;
    --amber: #b05c00; --amber-lt: #fdf4e7; --amber-md: #f2c98a;
    --r: 10px; --r-lg: 16px;
    --shadow-sm: 0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { background: var(--bg); color: var(--ink); font-family: 'DM Sans', sans-serif; font-size: 14px; line-height: 1.5; }
.db { max-width: 900px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }
.db-header { display: grid; grid-template-columns: 1fr auto; align-items: end; gap: 1rem; margin-bottom: 2.5rem; padding-bottom: 2rem; border-bottom: 2px solid var(--ink); }
.db-header-left { display: flex; flex-direction: column; gap: .25rem; }
.db-overline { font-family: 'DM Mono', monospace; font-size: .6875rem; letter-spacing: .18em; text-transform: uppercase; color: var(--ink-3); }
.db-title { font-family: 'Playfair Display', serif; font-size: clamp(2rem, 4vw, 3.25rem); font-weight: 800; letter-spacing: -.02em; line-height: 1; color: var(--ink); }
.db-title em { font-style: italic; color: var(--red); }
.db-header-right { display: flex; align-items: center; gap: .625rem; flex-wrap: wrap; justify-content: flex-end; }
.ac-btn { font-family: 'DM Sans', sans-serif; font-size: .8rem; font-weight: 600; padding: .5rem 1.125rem; border-radius: var(--r); border: none; cursor: pointer; transition: transform .15s, box-shadow .15s; text-decoration: none; display: inline-flex; align-items: center; gap: .375rem; white-space: nowrap; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-sm); }
.ac-btn-ghost { background: var(--bg); color: var(--ink); border: 1px solid var(--border); }
.ac-btn-primary { background: var(--ink); color: var(--white); }
.form-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--r-lg); padding: 1.75rem 2rem; box-shadow: var(--shadow-sm); }
.form-section { margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--border); }
.form-section:last-child { margin-bottom: 0; padding-bottom: 0; border-bottom: none; }
.form-section-title { font-size: 1rem; font-weight: 600; color: var(--ink); margin-bottom: 1rem; display: flex; align-items: center; gap: .5rem; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1rem; }
.form-row.full { grid-template-columns: 1fr; }
.form-group { display: flex; flex-direction: column; gap: .375rem; }
.form-label { font-family: 'DM Mono', monospace; font-size: .65rem; letter-spacing: .12em; text-transform: uppercase; color: var(--ink-3); font-weight: 500; }
.form-label .required { color: var(--red); margin-left: .15rem; }
.form-input, .form-select, .form-textarea { font-family: 'DM Sans', sans-serif; font-size: .875rem; color: var(--ink-2); background: var(--bg); border: 1px solid var(--border); border-radius: var(--r); padding: .625rem .875rem; outline: none; transition: border-color .15s; width: 100%; }
.form-input:focus, .form-select:focus, .form-textarea:focus { border-color: var(--indigo); background: var(--white); }
.form-textarea { min-height: 100px; resize: vertical; }
.form-error { font-size: .75rem; color: var(--red); margin-top: .25rem; font-weight: 500; }
.form-alert { display: flex; align-items: flex-start; gap: .75rem; padding: 1rem 1.25rem; background: var(--red-lt); border: 1px solid var(--red-md); border-radius: var(--r); margin-bottom: 1.5rem; font-size: .8125rem; color: var(--red); }
.form-actions { display: flex; justify-content: flex-end; gap: .75rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border); }
@keyframes fadeUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
.db-header { animation: fadeUp .4s ease both; } .form-card { animation: fadeUp .4s .05s ease both; }
@media (max-width: 700px) { .db { padding: 1.25rem 1rem 3rem; } .db-header { grid-template-columns: 1fr; } .form-row { grid-template-columns: 1fr; } .form-actions { flex-direction: column-reverse; } .ac-btn { width: 100%; justify-content: center; } }
</style>
@endpush

@section('content')
<div class="db">
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Comptabilité — Modification créance</span>
            <h1 class="db-title">Modifier la <em>Créance #{{ $receivable->id }}</em></h1>
        </div>
        <div class="db-header-right">
            <a href="{{ route('recouvrement.show', $receivable) }}" class="ac-btn ac-btn-ghost">← Annuler</a>
        </div>
    </header>

    @if(session('error') || $errors->any())
    <div class="form-alert">
        <svg style="width:1.25rem;height:1.25rem;flex-shrink:0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div>
            @if($errors->any())<ul style="list-style:disc; padding-left:1.25rem; margin-top:.5rem;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            @else {{ session('error') }} @endif
        </div>
    </div>
    @endif

    <form method="POST" action="{{ route('recouvrement.update', $receivable) }}" class="form-card">
        @csrf @method('PUT')

        {{-- 🔒 CHAMPS VERROUILLÉS --}}
        <div style="background:var(--bg); border-radius:var(--r); padding:1rem; margin-bottom:1.5rem;">
            <div class="form-section-title" style="margin-bottom:.5rem;">🔒 Informations verrouillées (non modifiables)</div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:.75rem; font-size:.85rem; color:var(--ink-2);">
                <div><strong>Client:</strong> {{ $receivable->client?->name ?? '—' }}</div>
                <div><strong>Montant:</strong> {{ number_format($receivable->original_amount, 0, ',', ' ') }} FCFA</div>
                <div><strong>Payé:</strong> {{ number_format($receivable->paid_amount, 0, ',', ' ') }} FCFA</div>
                <div><strong>Reste:</strong> {{ number_format($receivable->remaining_amount, 0, ',', ' ') }} FCFA</div>
            </div>
            <div style="font-size:.75rem; color:var(--ink-4); margin-top:.5rem; font-style:italic;">Pour modifier le montant ou le client, annulez cette créance et créez-en une nouvelle.</div>
        </div>

        {{-- 📝 CHAMPS MODIFIABLES --}}
        <div class="form-section">
            <div class="form-section-title">📝 Modifications autorisées</div>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="due_date">Nouvelle date d'échéance <span class="required">*</span></label>
                    <input type="date" name="due_date" id="due_date" class="form-input" value="{{ old('due_date', $receivable->due_date->format('Y-m-d')) }}" min="{{ now()->format('Y-m-d') }}" required>
                    @error('due_date') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="assigned_to">Responsable du recouvrement</label>
                    <select name="assigned_to" id="assigned_to" class="form-select">
                        <option value="">— Non assigné —</option>
                        @foreach($assignedUsers as $u)
                            <option value="{{ $u->id }}" {{ old('assigned_to', $receivable->assigned_to) == $u->id ? 'selected' : '' }}>
                                {{ $u->name }} ({{ $u->role }})
                            </option>
                        @endforeach
                    </select>
                    @error('assigned_to') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-row full" style="margin-top:1rem;">
                <div class="form-group">
                    <label class="form-label" for="notes">Notes internes</label>
                    <textarea name="notes" id="notes" class="form-textarea">{{ old('notes', $receivable->notes) }}</textarea>
                    @error('notes') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('recouvrement.show', $receivable) }}" class="ac-btn ac-btn-ghost">Annuler</a>
            <button type="submit" class="ac-btn ac-btn-primary">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:1rem;height:1rem"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Enregistrer les modifications
            </button>
        </div>
    </form>
</div>
@endsection