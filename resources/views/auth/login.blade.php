<x-layout.app :title="'Login'">
    <form action="{{ route('login') }}" method="post">
        @csrf
        <input type="email" name="email" required placeholder="Email"/><br/>
        <input type="password" name="password" required placeholder="Password"/><br/>
        <div class="remember">
            <a class="r">Remember me</a> <input type="checkbox" name="remember"/>
        </div>
        <input class="btn" type="submit"/><br/>
        
    </form>
</x-layout.app>
