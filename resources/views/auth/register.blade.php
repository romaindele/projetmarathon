<x-layout.app :title="'Register'">
    <form action="{{ route('register') }}" method="post">
        @csrf
        <input type="text" name="name" required placeholder="Name"/><br/>
        <input type="email" name="email" required placeholder="Email"/><br/>
        <input type="password" name="password" required placeholder="Password"/><br/>
        <input type="password" name="password_confirmation" required placeholder="Password"/><br/>
        <input class="btn" type="submit"/><br/>
    </form>
    <a class="j-txt">Déjà un compte ? <a class="j-txt" href="{{ route('login') }}"> &nbsp; Connectez-vous</a></a>
</x-layout.app>
