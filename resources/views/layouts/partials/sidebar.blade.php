<a href="{{ route('dashboard') }}" class="d-flex align-items-center mb-3 text-white text-decoration-none brand-logo fs-5">
    <i class="bi bi-bag-fill me-2"></i> {{ config('leather.name') }}
</a>
<hr class="border-secondary mt-0">
<ul class="nav nav-pills flex-column gap-1 mb-auto">
    @foreach ($menu as $item)
        @continue($item['owner'] && ! $user->isOwner())
        <li class="nav-item">
            <a href="{{ route($item['route']) }}" class="nav-link {{ request()->routeIs($item['active']) ? 'active' : '' }}">
                <i class="bi bi-{{ $item['icon'] }} me-2"></i>{{ $item['label'] }}
            </a>
        </li>
    @endforeach
</ul>
<hr class="border-secondary">
<div class="small text-white-50">Masuk sebagai <strong class="text-white">{{ $user->role->label() }}</strong></div>
