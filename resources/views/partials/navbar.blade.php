<nav>
    <div class="brand">
        <span class="brand-badge">⚙️ MC</span>
        <span>MotoCare Pro</span>
    </div>
    @auth
        <ul>
            <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
            <li><a href="{{ route('spareparts.index') }}" class="{{ request()->routeIs('spareparts.*') ? 'active' : '' }}">Suku Cadang</a></li>
            @if (auth()->user()->role === 'admin')
                <li><a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">Kategori</a></li>
            @endif
            <li><a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">Pelanggan</a></li>
            <li><a href="{{ route('service-orders.index') }}" class="{{ request()->routeIs('service-orders.*') ? 'active' : '' }}">Transaksi Servis</a></li>
            <li><a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">Laporan</a></li>
        </ul>
        <div class="navbar-user">
            <span>{{ auth()->user()->name }} (<strong>{{ ucfirst(auth()->user()->role) }}</strong>)</span>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    @endauth
    @guest
        <a href="{{ route('login') }}" style="color: #fff; text-decoration: none; font-weight: 600;">Login</a>
    @endguest
</nav>