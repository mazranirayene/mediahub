<nav class="navigation">
    <a href="{{ route('accueil') }}" @if (request()->routeIs('accueil')) aria-current="page" @endif>MediaHub</a>
    <a class="{{ request()->routeIs('contenus.*') ? 'actif' : '' }}"
        href="{{ route('contenus.index') }}" @if (request()->routeIs('contenus.*')) aria-current="page" @endif>
        Contenus
    </a>
    <a class="{{ request()->routeIs('categories.*') ? 'actif' : '' }}"
        href="{{ route('categories.index') }}" @if (request()->routeIs('categories.*')) aria-current="page" @endif>
        Catégories
    </a>
    <a class="{{ request()->routeIs('a-propos') ? 'actif' : '' }}"
        href="{{ route('a-propos') }}" @if (request()->routeIs('a-propos')) aria-current="page" @endif>
        À propos
    </a>

    @guest
        <a class="{{ request()->routeIs('connexion') ? 'actif' : '' }}"
            href="{{ route('connexion') }}" @if (request()->routeIs('connexion')) aria-current="page" @endif>
            Connexion
        </a>
        <a class="{{ request()->routeIs('inscription') ? 'actif' : '' }}"
            href="{{ route('inscription') }}" @if (request()->routeIs('inscription')) aria-current="page" @endif>
            Inscription
        </a>
    @endguest
    @auth
        <form class="navigation-deconnexion" method="POST" action="{{ route('deconnexion') }}">
            @csrf
            <button class="navigation-bouton-deconnexion" type="submit">Déconnexion</button>
        </form>
    @endauth
</nav>