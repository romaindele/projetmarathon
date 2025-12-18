<header>
    <div>
        <img src="{{ Vite::asset('resources/images/LogoSoundwave.png') }}" alt="Logo">
    </div>
    <div><img class="txt" src="{{ Vite::asset('resources/images/SoundWave@4x.png') }}" alt="Code Marathon 2025">
    </div>
        <div class="gap">
        @auth

        <a href="{{ route('profile') }}"><img class="avatar" src="{{asset (Auth::user()->avatar) }}"></a>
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
</div>

</header>