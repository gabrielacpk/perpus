<nav>
    <strong style="margin-right:auto">PerpusKu</strong>
    @auth
        <a href="{{ route('books.index') }}">Buku</a>
        <a href="{{ route('loans.index') }}">Peminjaman</a>
        <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
        <form class="inline" method="POST" action="{{ route('logout') }}">
            @csrf
            <button>Logout</button>
        </form>
    @else
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Daftar</a>
    @endauth
</nav>
