@extends('layouts.app')

@section('title', 'Portail des Applications')

@section('styles')
<style>
   .header {
    background: #ffffff;
    padding: 16px 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #e5e7eb;
    }
    .header-title { color: #1e3a5f; font-size: 20px; font-weight: 600; }
    .header-sub { color: #6b7280; font-size: 13px; margin-top: 2px; }
    .search-section {
        background: #fff;
        padding: 16px 32px;
        border-bottom: 1px solid #e5e7eb;
    }
    .search-input {
        width: 100%;
        max-width: 450px;
        padding: 10px 16px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        font-family: 'Inter', sans-serif;
        outline: none;
        transition: border-color 0.2s;
    }
    .search-input:focus { border-color: #2563eb; }

    .main { padding: 32px; }

    .category-title {
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 16px;
        margin-top: 32px;
    }
    .category-title:first-of-type { margin-top: 0; }

    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 16px;
    }

    .card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px 16px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: inherit;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .card:hover {
        border-color: #2563eb;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1);
    }

    .card-icon { font-size: 32px; }
    .card-name { font-size: 13px; font-weight: 500; text-align: center; color: #1f2937; }
    .card-desc { font-size: 12px; color: #6b7280; text-align: center; }

    .empty {
        text-align: center;
        padding: 80px 20px;
        color: #6b7280;
    }
    .empty-icon { font-size: 48px; margin-bottom: 16px; }
    .empty-text { font-size: 16px; font-weight: 500; }
    .empty-sub { font-size: 14px; margin-top: 8px; }

    .no-results { display: none; }

    .statut-indicator {
    font-size: 11px;
    font-weight: 500;
    margin-top: 4px;
}
.statut-actif-indicator { color: #16a34a; }
.statut-maintenance-indicator { color: #ef4444; }
.card-maintenance {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 20px 16px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    cursor: not-allowed;
    opacity: 0.7;
}

.nav-categories {
    background: #fff;
    padding: 0 32px;
    display: flex;
    align-items: center;
    gap: 4px;
    border-bottom: 1px solid #e5e7eb;
    overflow-x: auto;
}
.nav-categories::-webkit-scrollbar { display: none; }

.nav-tab {
    padding: 12px 16px;
    font-size: 13px;
    font-weight: 500;
    color: #6b7280;
    cursor: pointer;
    border-bottom: 2px solid transparent;
    white-space: nowrap;
    transition: all 0.2s;
    background: none;
    border-top: none;
    border-left: none;
    border-right: none;
    font-family: 'Inter', sans-serif;
}
.nav-tab:hover { color: #1e3a5f; }
.nav-tab.active {
    color: #1e3a5f;
    border-bottom: 2px solid #1e3a5f;
}


/* Favoris */
.favoris-section {
    padding: 24px 32px 0 32px;
    display: none;
}
.favoris-title {
    font-size: 12px;
    font-weight: 600;
    color: #f59e0b;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.favoris-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}
.favoris-divider {
    height: 1px;
    background: #e5e7eb;
    margin: 8px 32px 0 32px;
    display: none;
}

/* Bouton étoile sur les cartes */
.card-wrapper {
    position: relative;
    display: flex;
    flex-direction: column;
}
.btn-favori {
    position: absolute;
    top: 8px;
    right: 8px;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 16px;
    line-height: 1;
    padding: 2px;
    opacity: 0.4;
    transition: opacity 0.2s, transform 0.2s;
    z-index: 1;
}
.btn-favori:hover { opacity: 1; transform: scale(1.2); }
.btn-favori.epingle { opacity: 1; }

</style>
@endsection

@section('content')
<div class="header">
    <div>
        <div class="header-title">Portail des Applications</div>
        <div class="header-sub">Accédez à toutes vos applications en un clic</div>
    </div>
    <img
        src="{{ asset('images/logo.webp') }}"
        alt="Logo entreprise"
        style="height: 60px; width: auto;"
    />
</div>

<div class="search-section">
    <input
        type="text"
        class="search-input"
        id="search"
        placeholder="Rechercher une application..."
        autocomplete="off"
    />
</div>

<div class="nav-categories" id="nav-categories">
    <button class="nav-tab active" data-categorie="toutes">
        Toutes
    </button>
    @foreach($toutesCategories as $cat)
        <button class="nav-tab" data-categorie="{{ Str::slug($cat) }}">
            {{ $cat }}
        </button>
    @endforeach
</div>

<div class="main">
    <div class="favoris-section" id="favoris-section">
        <div class="favoris-title">⭐ Mes favoris</div>
        <div class="favoris-grid" id="favoris-grid"></div>
    </div>
    <div class="favoris-divider" id="favoris-divider"></div>
    @if($categories->isEmpty())
        <div class="empty">
            <div class="empty-icon">📭</div>
            <div class="empty-text">Aucune application disponible</div>
            <div class="empty-sub">L'administrateur n'a pas encore ajouté d'applications.</div>
        </div>
    @else
        @foreach($categories as $categorie => $apps)
            <div class="category-block" data-slug="{{ Str::slug($categorie) }}">
                <div class="category-title">
                    {{ $categorie ?? 'Autres' }}
                </div>
                <div class="grid">
                    @foreach($apps as $app)
                       <div class="card-wrapper" data-id="{{ $app->id }}">
                            <button class="btn-favori" onclick="toggleFavori({{ $app->id }})" title="Ajouter aux favoris">
                                ☆
                            </button>

                            @if($app->statut === 'actif')
                                <a href="{{ route('portail.visiter', $app->id) }}"
                                target="_blank"
                                class="card"
                                data-nom="{{ strtolower($app->nom) }}">
                                    <div class="card-icon">{{ $app->icone ?? '🔗' }}</div>
                                    <div class="card-name">{{ $app->nom }}</div>
                                    @if($app->description)
                                        <div class="card-desc">{{ $app->description }}</div>
                                    @endif
                                    <div class="statut-indicator statut-actif-indicator">● Disponible</div>
                                </a>
                            @else
                                <div class="card card-maintenance"
                                    data-nom="{{ strtolower($app->nom) }}">
                                    <div class="card-icon" style="opacity: 0.4;">{{ $app->icone ?? '🔗' }}</div>
                                    <div class="card-name" style="opacity: 0.4;">{{ $app->nom }}</div>
                                    @if($app->description)
                                        <div class="card-desc" style="opacity: 0.4;">{{ $app->description }}</div>
                                    @endif
                                    <div class="statut-indicator statut-maintenance-indicator">● Maintenance</div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="empty no-results" id="no-results">
            <div class="empty-icon">🔍</div>
            <div class="empty-text">Aucune application trouvée</div>
            <div class="empty-sub">Essayez un autre mot-clé.</div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // ==============================
    // DONNÉES DES APPLICATIONS
    // On stocke toutes les apps en JS pour pouvoir
    // reconstruire les cartes favoris dynamiquement
    // ==============================
   const appsData = {!! $appsJson !!};
    // ==============================
    // FAVORIS — Fonctions principales
    // ==============================

    function getFavoris() {
        return JSON.parse(localStorage.getItem('favoris') || '[]');
    }

    function saveFavoris(favoris) {
        localStorage.setItem('favoris', JSON.stringify(favoris));
    }

    function toggleFavori(id) {
        let favoris = getFavoris();

        if (favoris.includes(id)) {
            // Retirer des favoris
            favoris = favoris.filter(f => f !== id);
        } else {
            // Ajouter aux favoris
            favoris.push(id);
        }

        saveFavoris(favoris);
        rafraichirFavoris();
        rafraichirEtoiles();
    }

    function rafraichirEtoiles() {
        const favoris = getFavoris();

        document.querySelectorAll('.btn-favori').forEach(btn => {
            const id = parseInt(btn.closest('.card-wrapper').getAttribute('data-id'));
            if (favoris.includes(id)) {
                btn.textContent = '★';
                btn.classList.add('epingle');
                btn.style.color = '#f59e0b';
                btn.title = 'Retirer des favoris';
            } else {
                btn.textContent = '☆';
                btn.classList.remove('epingle');
                btn.style.color = '';
                btn.title = 'Ajouter aux favoris';
            }
        });
    }

    function rafraichirFavoris() {
        const favoris    = getFavoris();
        const section    = document.getElementById('favoris-section');
        const grid       = document.getElementById('favoris-grid');
        const divider    = document.getElementById('favoris-divider');

        grid.innerHTML = '';

        if (favoris.length === 0) {
            section.style.display = 'none';
            divider.style.display = 'none';
            return;
        }

        section.style.display = 'block';
        divider.style.display = 'block';

        favoris.forEach(id => {
            const app = appsData.find(a => a.id === id);
            if (!app) return;

            const wrapper = document.createElement('div');
            wrapper.className = 'card-wrapper';
            wrapper.setAttribute('data-id', app.id);

            if (app.statut === 'actif') {
                wrapper.innerHTML = `
                    <button class="btn-favori epingle"
                            onclick="toggleFavori(${app.id})"
                            style="color: #f59e0b;"
                            title="Retirer des favoris">★</button>
                    <a href="${app.url}" target="_blank" class="card"
                       data-nom="${app.nom.toLowerCase()}">
                        <div class="card-icon">${app.icone}</div>
                        <div class="card-name">${app.nom}</div>
                        ${app.description ? `<div class="card-desc">${app.description}</div>` : ''}
                        <div class="statut-indicator statut-actif-indicator">● Disponible</div>
                    </a>`;
            } else {
                wrapper.innerHTML = `
                    <button class="btn-favori epingle"
                            onclick="toggleFavori(${app.id})"
                            style="color: #f59e0b;"
                            title="Retirer des favoris">★</button>
                    <div class="card card-maintenance"
                         data-nom="${app.nom.toLowerCase()}">
                        <div class="card-icon" style="opacity:0.4">${app.icone}</div>
                        <div class="card-name" style="opacity:0.4">${app.nom}</div>
                        ${app.description ? `<div class="card-desc" style="opacity:0.4">${app.description}</div>` : ''}
                        <div class="statut-indicator statut-maintenance-indicator">● Maintenance</div>
                    </div>`;
            }

            grid.appendChild(wrapper);
        });
    }

    // ==============================
    // RECHERCHE
    // ==============================
    const search   = document.getElementById('search');
    const noResults = document.getElementById('no-results');

    search.addEventListener('input', function () {
        const query = this.value.toLowerCase().trim();
        const blocks = document.querySelectorAll('.category-block');
        let totalVisible = 0;

        document.querySelectorAll('.nav-tab').forEach(t => t.classList.remove('active'));
        document.querySelector('[data-categorie="toutes"]').classList.add('active');

        blocks.forEach(block => {
            let blockVisible = 0;
            block.querySelectorAll('.card, .card-maintenance').forEach(card => {
                const nom = card.getAttribute('data-nom');
                if (nom.includes(query)) {
                    card.style.display = 'flex';
                    blockVisible++;
                    totalVisible++;
                } else {
                    card.style.display = 'none';
                }
            });
            block.style.display = blockVisible > 0 ? 'block' : 'none';
        });

        noResults.style.display = totalVisible === 0 ? 'block' : 'none';
    });

    // ==============================
    // NAVIGATION PAR CATÉGORIE
    // ==============================
    const tabs   = document.querySelectorAll('.nav-tab');
    const blocks = document.querySelectorAll('.category-block');

    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            const categorie = this.getAttribute('data-categorie');
            search.value    = '';
            noResults.style.display = 'none';

            if (categorie === 'toutes') {
                blocks.forEach(block => {
                    block.style.display = 'block';
                    block.querySelectorAll('.card, .card-maintenance').forEach(card => {
                        card.style.display = 'flex';
                    });
                });
            } else {
                blocks.forEach(block => {
                    if (block.getAttribute('data-slug') === categorie) {
                        block.style.display = 'block';
                        block.querySelectorAll('.card, .card-maintenance').forEach(card => {
                            card.style.display = 'flex';
                        });
                    } else {
                        block.style.display = 'none';
                    }
                });
            }

            document.querySelector('.main').scrollIntoView({ behavior: 'smooth' });
        });
    });

    // ==============================
    // INITIALISATION AU CHARGEMENT
    // ==============================
    rafraichirFavoris();
    rafraichirEtoiles();

</script>
@endsection