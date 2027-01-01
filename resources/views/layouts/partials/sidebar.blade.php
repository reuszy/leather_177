<a href="{{ route('dashboard') }}" class="site-logo brand-logo sidebar-logo">
    <i class="bi bi-bag-fill" aria-hidden="true"></i> {{ config('leather.name') }}
</a>

<ul class="nav flex-column gap-1 mb-auto">
    @foreach ($menu as $item)
        @continue($item['owner'] && ! $user->isOwner())
        @php $active = request()->routeIs($item['active']); @endphp
        <li class="nav-item">
            <a href="{{ route($item['route']) }}" class="nav-link {{ $active ? 'active' : '' }}" @if ($active) aria-current="page" @endif>
                <i class="bi bi-{{ $item['icon'] }}" aria-hidden="true"></i>{{ $item['label'] }}
            </a>
        </li>
    @endforeach
</ul>

<div class="sidebar-footer">
    <a href="{{ route('catalog.index') }}" target="_blank" class="nav-link">
        <i class="bi bi-shop" aria-hidden="true"></i>Lihat E-Catalog
    </a>
    <div class="sidebar-user">
        <div class="text-truncate">
            <div class="fw-semibold text-truncate" title="{{ $user->name }}">{{ $user->name }}</div>
            <div class="text-muted">{{ $user->role->label() }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm btn-outline-secondary" type="submit">Keluar</button>
        </form>
    </div>
</div>
