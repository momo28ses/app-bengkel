<nav>
    <div class="brand">🔧 Bengkel Motor Maju Jaya</div>
    <ul>
        <li><a href="{{ route('spareparts.index') }}" class="{{ request()->routeIs('spareparts.*') ? 'active' : '' }}">Suku Cadang</a></li>
        <li><a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">Kategori</a></li>
        <li><a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">Pelanggan</a></li>
        <li><a href="{{ route('service-orders.index') }}" class="{{ request()->routeIs('service-orders.*') ? 'active' : '' }}">Transaksi Servis</a></li>
    </ul>
</nav>