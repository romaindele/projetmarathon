<nav>
    <a href="{{ route('accueil') }}">Accueil</a>
    <a href="{{ route('articles.index') }}">Articles</a>
    <a href="{{ route('articles.create') }}">Créer un article</a>
    <a href="{{route ('users.index')}}">Auteurs</a>

    @auth

        <a href="{{ route('profile') }}">{{ Auth::user()->name }}</a>
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout').submit();">
            Logout
        </a>
        <form id="logout" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    @else
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Register</a>
    @endauth
</nav>
