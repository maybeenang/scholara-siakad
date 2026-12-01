<aside class="scholara-sidebar"><p class="scholara-nav-label">MENU UTAMA</p><nav aria-label="Navigasi akademik"><ul>
@foreach ($dashboardMenu as $menu)
    @if ($menu['route'] !== 'dashboard' && Route::has($menu['route']))
    <li><a href="{{ route($menu['route']) }}" class="scholara-nav-link {{ Route::is($menu['route']) ? 'is-active' : '' }}"><i class="{{ $menu['icon'] }}" aria-hidden="true"></i><span>{{ $menu['label'] }}</span></a></li>
    @endif
@endforeach
</ul></nav><div class="scholara-sidebar-note"><span>✳</span><strong>Semua dalam satu ruang.</strong><p>Kelola kegiatan akademik dengan lebih tertata.</p></div></aside>
