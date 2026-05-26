<nav class="vintage-nav">
    <a href="{{ route('blogs.index') }}" class="brand">
        The <span>Chronicle</span>
    </a>
    <div class="nav-links" style="display:flex; align-items:center; gap:1rem;">
        @auth
            <a href="{{ route('blogs.index') }}">Arsip</a>
            <a href="{{ route('blogs.create') }}">Tulis Baru</a>
            
            <button id="theme-toggle" style="background:none; border:none; font-size:1.1rem; cursor:pointer; padding:0.2rem;" title="Toggle Dark Mode">🌙</button>
            
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Keluar</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        @else
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}">Daftar</a>
            <button id="theme-toggle" style="background:none; border:none; font-size:1.1rem; cursor:pointer; padding:0.2rem;" title="Toggle Dark Mode">🌙</button>
        @endauth
    </div>
</nav>