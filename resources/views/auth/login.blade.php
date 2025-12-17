<x-layout.app :title="'Login'">
    <form action="{{ route('login') }}" method="post">
        @csrf
        <input type="email" name="email" required placeholder="Email"/><br/>
        <input type="password" name="password" required placeholder="Password"/><br/>
        Remember me <input type="checkbox" name="remember"/><br/>
        <input type="submit"/><br/>
    </form>
</x-layout.app>
