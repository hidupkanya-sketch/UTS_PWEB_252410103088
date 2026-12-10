@props(['username' => null])

<header style="background:#0f172a;color:#fff;padding:14px 16px;">
    <div style="max-width:1040px;margin:0 auto;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;">
        <strong>Tugas</strong>
        <nav style="display:flex;flex-wrap:wrap;gap:14px;font-size:14px;">
            <a href="{{ route('login') }}" style="color:#e2e8f0;text-decoration:none;">Login</a>
            <a href="{{ route('dashboard', ['username' => $username]) }}" style="color:#e2e8f0;text-decoration:none;">Dashboard</a>
            <a href="{{ route('pengelolaan', ['username' => $username]) }}" style="color:#e2e8f0;text-decoration:none;">Pengelolaan</a>
            <a href="{{ route('profile', ['username' => $username]) }}" style="color:#e2e8f0;text-decoration:none;">Profile</a>
        </nav>
    </div>
</header>
