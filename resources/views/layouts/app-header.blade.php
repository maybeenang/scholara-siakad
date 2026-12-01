<header class="scholara-topbar">
    <a href="{{ route('admin.dashboard') }}" class="scholara-brand"><span class="scholara-mark">S</span><span>scholara<small>RUANG AKADEMIK</small></span></a>
    <div class="scholara-topbar-right"><span class="scholara-school">Sekolah Cendekia <span>·</span> Ruang administrasi</span><span class="scholara-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><span class="scholara-account">{{ auth()->user()->name }}<small>Administrator</small></span><form method="POST" action="{{ route('logout') }}">@csrf<button class="scholara-logout" title="Keluar">Keluar</button></form></div>
</header>
