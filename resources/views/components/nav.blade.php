<nav class="site-nav">
    <a href="{{ route('accueil') }}">Accueil</a>
    <a href="{{ route('test-vite') }}">Test Vite</a>
    <a href="{{ route('contact') }}">Contact</a>

    @auth
        <span>{{ Auth::user()->name }}</span>
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    @else
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Register</a>
    @endauth
</nav>
