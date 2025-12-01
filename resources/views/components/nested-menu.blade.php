{{-- 
    Recursive Menu Component
    Usage: @include('components.nested-menu', ['menus' => $menus, 'level' => 0])
--}}

@foreach($menus as $menu)
    @if($menu->is_active)
        <li class="menu-item menu-level-{{ $level ?? 0 }} {{ $menu->activeChildren->count() > 0 ? 'has-submenu' : '' }}">
            <a href="{{ $menu->actual_url }}" 
               class="menu-link {{ request()->url() == $menu->actual_url ? 'active' : '' }}">
                {{ $menu->title }}
                @if($menu->activeChildren->count() > 0)
                    <i class="fas fa-chevron-down ml-1 text-xs"></i>
                @endif
            </a>
            
            @if($menu->activeChildren->count() > 0)
                <ul class="submenu submenu-level-{{ ($level ?? 0) + 1 }}">
                    @include('components.nested-menu', [
                        'menus' => $menu->activeChildren, 
                        'level' => ($level ?? 0) + 1
                    ])
                </ul>
            @endif
        </li>
    @endif
@endforeach
