{{-- resources/views/users/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Modifier ' . $user->name)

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

.db { max-width: 680px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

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
    font-size: clamp(1.75rem, 3.5vw, 2.75rem);
    font-weight: 800;
    letter-spacing: -.02em;
    line-height: 1;
    color: var(--ink);
}

.db-title em { font-style: italic; color: var(--amber); }

.db-subtitle {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    color: var(--ink-4);
    letter-spacing: .08em;
    margin-top: .3rem;
}

/* Badge édition */
.edit-badge {
    display: inline-flex;
    align-items: center;
    gap: .3rem;
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .12em;
    text-transform: uppercase;
    padding: .25rem .625rem;
    background: var(--amber-lt);
    color: var(--amber);
    border: 1px solid var(--amber-md);
    border-radius: 100px;
    margin-bottom: .375rem;
    width: fit-content;
}

.edit-badge::before {
    content: '';
    width: 5px; height: 5px;
    border-radius: 50%;
    background: var(--amber);
}

.back-link {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--ink-3);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: .375rem;
    transition: color .15s, gap .15s;
    white-space: nowrap;
}

.back-link:hover { color: var(--ink); gap: .5rem; }

/* ══ FORM CARD ══ */
.form-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

/* ══ SECTIONS ══ */
.form-section {
    padding: 1.75rem 1.75rem 0;
    border-bottom: 1px solid var(--border);
}

.section-head {
    display: flex;
    align-items: center;
    gap: .75rem;
    margin-bottom: 1.375rem;
}

.section-num {
    font-family: 'DM Mono', monospace;
    font-size: .625rem;
    font-weight: 500;
    color: var(--white);
    background: var(--ink);
    width: 1.375rem; height: 1.375rem;
    border-radius: 4px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}

.section-title { font-size: .875rem; font-weight: 700; color: var(--ink); letter-spacing: -.01em; }

/* ══ CHAMPS ══ */
.fields-stack { display: flex; flex-direction: column; gap: 1.125rem; padding-bottom: 1.75rem; }

.field { display: flex; flex-direction: column; gap: .375rem; }

.field-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
    display: flex; align-items: center; gap: .25rem;
}

.field-required { color: var(--red); font-size: .7rem; line-height: 1; }

.field-input,
.field-select {
    font-family: 'DM Sans', sans-serif;
    font-size: .8125rem;
    color: var(--ink);
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: .5625rem .875rem;
    outline: none;
    transition: border-color .15s, box-shadow .15s, background .15s;
    width: 100%;
    appearance: none;
    -webkit-appearance: none;
}

.field-input:focus,
.field-select:focus {
    border-color: var(--amber);
    box-shadow: 0 0 0 3px rgba(176,92,0,.08);
    background: var(--white);
}

.field-input.is-error,
.field-select.is-error { border-color: var(--red); background: var(--red-lt); }

.field-select-wrap { position: relative; }
.field-select-wrap::after {
    content: '';
    position: absolute;
    right: .875rem; top: 50%; transform: translateY(-50%);
    width: 0; height: 0;
    border-left: 4px solid transparent;
    border-right: 4px solid transparent;
    border-top: 5px solid var(--ink-3);
    pointer-events: none;
}

.field-error {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    color: var(--red);
    letter-spacing: .04em;
}

.field-hint {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .06em;
}

/* ══ CHECKBOX ══ */
.checkbox-wrap {
    display: flex;
    align-items: center;
    gap: .625rem;
    padding: .625rem .875rem;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r);
    cursor: pointer;
    transition: border-color .15s, background .15s;
    user-select: none;
    min-height: 2.5rem;
}

.checkbox-wrap:hover { border-color: var(--amber); background: var(--amber-lt); }
.checkbox-wrap input[type="checkbox"] { width: 1rem; height: 1rem; accent-color: var(--amber); flex-shrink: 0; cursor: pointer; }
.checkbox-label { font-size: .8125rem; font-weight: 500; color: var(--ink-2); }

/* ══ FOOTER ══ */
.form-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
    padding: 1.25rem 1.75rem;
    background: var(--bg);
    border-top: 1px solid var(--border);
}

.form-footer-right { display: flex; gap: .625rem; align-items: center; }

.ac-btn {
    font-family: 'DM Sans', sans-serif;
    font-size: .8rem;
    font-weight: 600;
    padding: .5625rem 1.25rem;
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
.ac-btn-ghost   { background: var(--white); color: var(--ink-2); border: 1px solid var(--border); }
.ac-btn-primary { background: var(--ink); color: var(--white); }
.ac-btn-danger  { background: var(--white); color: var(--red); border: 1px solid var(--red-md); }
.ac-btn-danger:hover { background: var(--red-lt); }

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header { animation: fadeUp .4s ease both; }
.form-card  { animation: fadeUp .4s .08s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 600px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 1.75rem; }
    .db-header { grid-template-columns: 1fr; }
    .form-footer { flex-direction: column; align-items: stretch; }
    .form-footer-right { justify-content: flex-end; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Administration — Accès & permissions</span>
            <span class="edit-badge">Édition</span>
            <h1 class="db-title">Modifier <em>l'utilisateur</em></h1>
            <div class="db-subtitle">{{ $user->name }} · {{ $user->email }}</div>
        </div>
        <a href="{{ route('users.show', $user) }}" class="back-link">← Retour</a>
    </header>

    {{-- ══ FORMULAIRE ══ --}}
    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-card">

            {{-- ── Section 1 : Informations de compte ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">1</span>
                    <span class="section-title">Informations de compte</span>
                </div>
                <div class="fields-stack">

                    {{-- Nom --}}
                    <div class="field">
                        <label for="name" class="field-label">
                            Nom complet <span class="field-required">*</span>
                        </label>
                        <input
                            type="text" name="name" id="name"
                            value="{{ old('name', $user->name) }}"
                            class="field-input @error('name') is-error @enderror"
                            required
                        >
                        @error('name') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Email --}}
                    <div class="field">
                        <label for="email" class="field-label">
                            Adresse e-mail <span class="field-required">*</span>
                        </label>
                        <input
                            type="email" name="email" id="email"
                            value="{{ old('email', $user->email) }}"
                            class="field-input @error('email') is-error @enderror"
                            required
                        >
                        @error('email') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                </div>
            </div>

            {{-- ── Section 2 : Rôle & Permissions ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">2</span>
                    <span class="section-title">Rôle & Permissions</span>
                </div>
                <div class="fields-stack">

                    {{-- Rôle --}}
                    <div class="field">
                        <label for="role" class="field-label">
                            Rôle <span class="field-required">*</span>
                        </label>
                        <div class="field-select-wrap">
                            <select name="role" id="role" class="field-select @error('role') is-error @enderror" required>
                                @foreach($roles as $role)
                                    <option value="{{ $role }}" {{ old('role', $user->role) === $role ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $role)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('role') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Magasin --}}
                    <div class="field">
                        <label for="magasin_id" class="field-label">Magasin assigné</label>
                        <div class="field-select-wrap">
                            <select name="magasin_id" id="magasin_id" class="field-select">
                                <option value="">Tous les magasins (accès global)</option>
                                @foreach($magasins as $magasin)
                                    <option value="{{ $magasin->id }}" {{ old('magasin_id', $user->magasin_id) == $magasin->id ? 'selected' : '' }}>
                                        {{ $magasin->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <span class="field-hint">Laisser vide pour un accès à tous les magasins</span>
                    </div>

                </div>
            </div>

            {{-- ── Section 3 : Statut ── --}}
            <div class="form-section" style="border-bottom:none;">
                <div class="section-head">
                    <span class="section-num">3</span>
                    <span class="section-title">Statut du compte</span>
                </div>
                <div style="padding-bottom:1.75rem;">
                    <div class="field" style="max-width:16rem;">
                        <label class="field-label">Activation</label>
                        <label class="checkbox-wrap" for="is_active">
                            <input
                                type="checkbox" name="is_active" id="is_active" value="1"
                                {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                            >
                            <span class="checkbox-label">Compte actif</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- ── Footer ── --}}
            <div class="form-footer">
                {{-- Désactiver à gauche (si actif et pas soi-même) --}}
                <div>
                    @if($user->is_active && auth()->id() !== $user->id)
                        <button
                            type="button"
                            class="ac-btn ac-btn-danger"
                            onclick="if(confirm('Désactiver {{ $user->name }} ?')) document.getElementById('deactivate-form').submit()"
                        >
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                            </svg>
                            Désactiver
                        </button>
                    @else
                        <span></span>
                    @endif
                </div>
                <div class="form-footer-right">
                    <a href="{{ route('users.show', $user) }}" class="ac-btn ac-btn-ghost">Annuler</a>
                    <button type="submit" class="ac-btn ac-btn-primary">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Mettre à jour
                    </button>
                </div>
            </div>

        </div>
    </form>

    {{-- Form désactivation séparée --}}
    @if($user->is_active && auth()->id() !== $user->id)
    <form id="deactivate-form" action="{{ route('users.destroy', $user) }}" method="POST" style="display:none;">
        @csrf @method('DELETE')
    </form>
    @endif

</div>
@endsection