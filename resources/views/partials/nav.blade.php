<header class="navbar wishflix-shell__navbar" aria-label="Navigation principale">

    <div class="navbar-start">
        <a class="wishflix-shell__brand" href="{{ route('home') }}">WishFlix</a>
        <span class="wishflix-shell__tagline">Gaming catalog</span>
    </div>

    <nav class="navbar-center wishflix-shell__menu" aria-label="Liens principaux">
        <a class="wishflix-shell__link wishflix-shell__link--active" href="{{ route('home') }}">
            Accueil
        </a>
        @auth
            <a href="{{ route('wishlist') }}" class="btn btn-ghost btn-sm">
                Wishlist
                <span class="badge badge-sm">{{ Auth::user()->wishlist()->count() }}</span>
            </a>
        @endauth
        @can('admin')
        <a class="wishflix-shell__link" href="{{ route('games.create') }}">
            Nouveau jeu
        </a>
        @endcan
    </nav>

    <div class="navbar-end wishflix-shell__user">
        @guest
        <span class="wishflix-shell__user-label">Invité</span>
        <a class="btn btn-primary btn-sm" href="{{ route('login') }}">Se connecter</a>
        @endguest
        @auth
        <span class="wishflix-shell__user-label">{{ Auth::user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            <button type="submit" class="btn btn-ghost btn-sm">Déconnexion</button>
        </form>
        @csrf
        @endauth
    </div>
</header>
