@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('styles')
<style>
    .admin-layout {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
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
    .topbar-right {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .topbar-user {
        color: #93b4d4;
        font-size: 13px;
    }
    .btn-logout {
        background: transparent;
        border: 1px solid #93b4d4;
        color: #93b4d4;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 13px;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-logout:hover {
        background: #fff;
        color: #1e3a5f;
        border-color: #fff;
    }
    .main { padding: 32px; }

    /* Messages de succès */
    .alert-success {
        background: #f0fdf4;
        border: 1px solid #86efac;
        color: #166534;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 24px;
        font-size: 14px;
    }

    /* Cartes statistiques */
    .stats {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 32px;
    }
    .stat-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
    }
    .stat-label {
        font-size: 12px;
        color: #6b7280;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .stat-value {
        font-size: 32px;
        font-weight: 600;
        color: #1e3a5f;
        margin-top: 8px;
    }

    /* En-tête du tableau */
    .table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }
    .table-title {
        font-size: 16px;
        font-weight: 600;
        color: #1f2937;
    }
    .btn-add {
        background: #1e3a5f;
        color: #fff;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: background 0.2s;
    }
    .btn-add:hover { background: #2563eb; }

    /* Tableau */
    .table-wrap {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    thead {
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
    }
    th {
        padding: 12px 16px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    td {
        padding: 14px 16px;
        font-size: 14px;
        color: #1f2937;
        border-bottom: 1px solid #f3f4f6;
    }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: #f9fafb; }

    .badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 500;
        background: #dbeafe;
        color: #1e40af;
    }
    .app-icon { font-size: 20px; }

    /* Boutons actions */
    .actions { display: flex; gap: 8px; }
    .btn-edit {
        padding: 6px 12px;
        background: #f3f4f6;
        color: #374151;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        transition: background 0.2s;
    }
    .btn-edit:hover { background: #e5e7eb; }
    .btn-delete {
        padding: 6px 12px;
        background: #fef2f2;
        color: #ef4444;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-delete:hover { background: #fee2e2; }

    .empty-table {
        text-align: center;
        padding: 48px;
        color: #6b7280;
    }
    .statut-btn {
    padding: 5px 12px;
    border-radius: 99px;
    font-size: 12px;
    font-weight: 500;
    font-family: 'Inter', sans-serif;
    cursor: pointer;
    border: none;
    transition: opacity 0.2s;
}
.statut-btn:hover { opacity: 0.8; }
.statut-actif {
    background: #f0fdf4;
    color: #166534;
}
.statut-maintenance {
    background: #fef2f2;
    color: #ef4444;
}
</style>
@endsection

@section('content')
<div class="admin-layout">

    <div class="topbar">
        <div class="topbar-title">⚙️ Administration — Portail des Applications</div>
        <div class="topbar-right">
            <span class="topbar-user">{{ Auth::user()->nom }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Déconnexion</button>
            </form>
        </div>
    </div>

    <div class="main">

        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif

        <div class="stats">
            <div class="stat-card">
                <div class="stat-label">Total applications</div>
                <div class="stat-value">{{ $total }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Catégories</div>
                <div class="stat-value">{{ $categories }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total visites</div>
                <div class="stat-value">{{ $totalVisites }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">App la plus visitée</div>
                <div class="stat-value" style="font-size: 16px; margin-top: 12px;">
                    {{ $appPlusVisitee ? $appPlusVisitee->nom : 'Aucune' }}
                    @if($appPlusVisitee)
                        <div style="font-size: 13px; color: #6b7280; font-weight: 400; margin-top: 4px;">
                            {{ $appPlusVisitee->visites }} visites
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="table-header">
            <div class="table-title">Liste des applications</div>
            <a href="{{ route('admin.applications.create') }}" class="btn-add">
                + Ajouter une application
            </a>
        </div>

        <div class="table-wrap">
            @if($applications->isEmpty())
                <div class="empty-table">
                    Aucune application ajoutée pour le moment.
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Icône</th>
                            <th>Nom</th>
                            <th>Catégorie</th>
                            <th>URL</th>
                            <th>Visites</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($applications as $app)
                            <tr>
                                <td class="app-icon">{{ $app->icone ?? '🔗' }}</td>
                                <td>{{ $app->nom }}</td>
                                <td>
                                    <span class="badge">
                                        {{ $app->categorie ?? 'Autres' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ $app->url }}" target="_blank"
                                       style="color: #2563eb; font-size: 13px;">
                                        {{ Str::limit($app->url, 35) }}
                                    </a>
                                </td>
                                <td> 
                                    <span class="badge" style="background: #f0fdf4; color: #166534;">
                                        {{ $app->visites }} 👁️
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.applications.statut', $app->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="statut-btn {{ $app->statut === 'actif' ? 'statut-actif' : 'statut-maintenance' }}">
                                            {{ $app->statut === 'actif' ? '🟢 Actif' : '🔴 Maintenance' }}
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('admin.applications.edit', $app->id) }}"
                                           class="btn-edit">Modifier</a>

                                        <form method="POST"
                                              action="{{ route('admin.applications.destroy', $app->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete"
                                                onclick="return confirm('Supprimer cette application ?')">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

    </div>
</div>
@endsection