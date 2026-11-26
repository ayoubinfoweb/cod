<button class="burger" onclick="toggleSidebar()">☰</button>
<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- ============ SIDEBAR À GAUCHE ============ -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-head">
        <div class="logo-mark">🛍</div>
        <div>
            <div class="brand-name">AdminShop</div>
            <div class="brand-sub">Espace admin</div>
        </div>
    </div>

    <div class="sidebar-user">
        <div class="avatar">AD</div>
        <div>
            <div class="user-name">Admin</div>
            <div class="user-role">Administrateur</div>
        </div>
    </div>

    <ul class="sidebar-menu">
        <div class="label">Menu principal</div>

        <li><a href="{{ route('dashbord.index') }}" class="active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 3v18h18" />
                    <path d="M7 14l4-4 3 3 5-6" />
                </svg>
                <span>Statistiques</span>
            </a></li>

        <li><a href="{{ route('produit.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 7l-8-4-8 4 8 4 8-4z" />
                    <path d="M4 7v10l8 4 8-4V7" />
                </svg>
                <span>Produits</span>
            </a></li>

        <li><a href="{{ route('categorie') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7" rx="1" />
                    <rect x="14" y="3" width="7" height="7" rx="1" />
                    <rect x="3" y="14" width="7" height="7" rx="1" />
                    <rect x="14" y="14" width="7" height="7" rx="1" />
                </svg>
                <span>Catégories</span>
            </a></li>

        <li><a href="{{ route('demande.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 11l3 3L22 4" />
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                </svg>
                <span>Demandes</span>
                <span class="badge-count"> {{ $countd ?? 0 }} </span>
            </a>
        </li>
        <li><a href="{{ route('admin.show', ['id' => session('id')]) }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                </svg>
                <span>Profile</span>
            </a></li>
        <li><a href="{{ route('admin.logout') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    <polyline points="16 17 21 12 16 7" />
                    <line x1="21" y1="12" x2="9" y2="12" />
                </svg>
                <span>logout</span>
            </a></li>
    </ul>

    <div class="sidebar-foot">© 2026 AdminShop</div>
</aside>
