@extends('layouts.app')

@section('title', 'Connexion Admin')

@section('styles')
<style>
    body {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f4f6f9;
    }
    .login-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 40px;
        width: 100%;
        max-width: 420px;
    }
    .login-header {
        text-align: center;
        margin-bottom: 32px;
    }
    .login-icon {
        font-size: 40px;
        margin-bottom: 12px;
    }
    .login-title {
        font-size: 20px;
        font-weight: 600;
        color: #1e3a5f;
    }
    .login-sub {
        font-size: 13px;
        color: #6b7280;
        margin-top: 4px;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: #374151;
        margin-bottom: 6px;
    }
    .form-input {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        font-family: 'Inter', sans-serif;
        outline: none;
        transition: border-color 0.2s;
        color: #1f2937;
    }
    .form-input:focus { border-color: #2563eb; }
    .form-input.error { border-color: #ef4444; }
    .error-msg {
        font-size: 12px;
        color: #ef4444;
        margin-top: 4px;
    }
    .btn-login {
        width: 100%;
        padding: 12px;
        background: #1e3a5f;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 500;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-login:hover { background: #2563eb; }
</style>
@endsection

@section('content')
<div class="login-card">
    <div class="login-header">
        <div class="login-icon">🔐</div>
        <div class="login-title">Espace Administrateur</div>
        <div class="login-sub">Connectez-vous pour gérer le portail</div>
    </div>

    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="email">Adresse email</label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-input {{ $errors->has('email') ? 'error' : '' }}"
                value="{{ old('email') }}"
                placeholder="admin@entreprise.com"
                autocomplete="off"
            />
            @if($errors->has('email'))
                <div class="error-msg">{{ $errors->first('email') }}</div>
            @endif
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Mot de passe</label>
            <input
                type="password"
                id="password"
                name="password"
                class="form-input"
                placeholder="••••••••"
            />
        </div>

        <button type="submit" class="btn-login">Se connecter</button>
    </form>
</div>
@endsection