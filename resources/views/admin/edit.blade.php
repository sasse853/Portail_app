@extends('layouts.app')

@section('title', 'Modifier une application')

@section('styles')
<style>
    .admin-layout {
        min-height: 100vh;
        background: #f4f6f9;
    }
    .topbar {
        background: #1e3a5f;
        padding: 14px 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .topbar-title {
        color: #fff;
        font-size: 16px;
        font-weight: 600;
    }
    .btn-back {
        color: #93b4d4;
        text-decoration: none;
        font-size: 13px;
        transition: color 0.2s;
    }
    .btn-back:hover { color: #fff; }

    .main { padding: 32px; max-width: 640px; margin: 0 auto; }

    .page-title {
        font-size: 20px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 24px;
    }

    .card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 32px;
    }

    .form-group { margin-bottom: 20px; }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: #374151;
        margin-bottom: 6px;
    }
    .form-label span { color: #ef4444; margin-left: 2px; }

    .form-input {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        font-family: 'Inter', sans-serif;
        color: #1f2937;
        outline: none;
        transition: border-color 0.2s;
        background: #fff;
    }
    .form-input:focus { border-color: #2563eb; }
    .form-input.error { border-color: #ef4444; }
    .error-msg {
        font-size: 12px;
        color: #ef4444;
        margin-top: 4px;
    }
    .form-hint {
        font-size: 12px;
        color: #9ca3af;
        margin-top: 4px;
    }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .icon-preview {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 8px;
    }
    .icon-preview-box {
        width: 48px;
        height: 48px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .form-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 28px;
        padding-top: 24px;
        border-top: 1px solid #f3f4f6;
    }
    .btn-cancel {
        padding: 10px 20px;
        background: #f3f4f6;
        color: #374151;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: background 0.2s;
    }
    .btn-cancel:hover { background: #e5e7eb; }
    .btn-submit {
        padding: 10px 24px;
        background: #1e3a5f;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-submit:hover { background: #2563eb; }
</style>
@endsection

@section('content')
<div class="admin-layout">

    <div class="topbar">
        <div class="topbar-title">⚙️ Administration — Portail des Applications</div>
        <a href="{{ route('admin.dashboard') }}" class="btn-back">← Retour au tableau de bord</a>
    </div>

    <div class="main">
        <div class="page-title">Modifier — {{ $application->nom }}</div>

        <div class="card">
            <form method="POST" action="{{ route('admin.applications.update', $application->id) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="nom">
                        Nom de l'application <span>*</span>
                    </label>
                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        class="form-input {{ $errors->has('nom') ? 'error' : '' }}"
                        value="{{ old('nom', $application->nom) }}"
                        placeholder="Ex: Gestion RH"
                    />
                    @if($errors->has('nom'))
                        <div class="error-msg">{{ $errors->first('nom') }}</div>
                    @endif
                </div>

                <div class="form-group">
                    <label class="form-label" for="url">
                        URL de l'application <span>*</span>
                    </label>
                    <input
                        type="text"
                        id="url"
                        name="url"
                        class="form-input {{ $errors->has('url') ? 'error' : '' }}"
                        value="{{ old('url', $application->url) }}"
                        placeholder="https://monapp.entreprise.com"
                    />
                    @if($errors->has('url'))
                        <div class="error-msg">{{ $errors->first('url') }}</div>
                    @endif
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Description</label>
                    <input
                        type="text"
                        id="description"
                        name="description"
                        class="form-input"
                        value="{{ old('description', $application->description) }}"
                        placeholder="Ex: Gestion des employés et contrats"
                    />
                    <div class="form-hint">Courte description affichée sous le nom de l'application</div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="icone">Icône (emoji)</label>
                        <input
                            type="text"
                            id="icone"
                            name="icone"
                            class="form-input"
                            value="{{ old('icone', $application->icone) }}"
                            placeholder="Ex: 👤"
                            maxlength="10"
                        />
                        <div class="icon-preview">
                            <div class="icon-preview-box" id="preview">
                                {{ $application->icone ?? '🔗' }}
                            </div>
                            <span class="form-hint">Aperçu de l'icône</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="categorie">Catégorie</label>
                        <input
                            type="text"
                            id="categorie"
                            name="categorie"
                            class="form-input"
                            value="{{ old('categorie', $application->categorie) }}"
                            placeholder="Ex: Ressources Humaines"
                        />
                        <div class="form-hint">Pour regrouper les applications</div>
                    </div>
                </div>


                <div class="form-footer">
                    <a href="{{ route('admin.dashboard') }}" class="btn-cancel">Annuler</a>
                    <button type="submit" class="btn-submit">Enregistrer les modifications</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const iconeInput = document.getElementById('icone');
    const preview = document.getElementById('preview');

    iconeInput.addEventListener('input', function () {
        preview.textContent = this.value || '🔗';
    });
</script>
@endsection