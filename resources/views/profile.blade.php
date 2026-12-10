@extends('layouts.app')

@section('content')
<div class="card" style="max-width:600px;">
    <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px;">
          <div style="width:72px;height:72px;border-radius:50%;background:#1d4ed8;color:#ffffff;display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:700;flex-shrink:0;">
            {{ strtoupper(substr($profile['username'], 0, 1)) }}
        </div>

        <div>
            <h1 style="font-size:22px;margin-bottom:4px;">Profil Pengguna</h1>
            <div style="font-size:14px;color:#6b7280;">{{ $profile['username'] }} &bull; {{ $profile['role'] }}</div>
        </div>
    </div>

    <div style="line-height:1.9;font-size:14px;border-top:1px solid #f1f5f9;padding-top:14px;">
        <div><strong>Username:</strong> {{ $profile['username'] }}</div>
        <div><strong>Peran:</strong> {{ $profile['role'] }}</div>
        <div><strong>Fokus:</strong> {{ $profile['fokus'] }}</div>
        <div><strong>Kesukaan:</strong> {{ $profile['kesukaan'] }}</div>
    </div>
</div>
@endsection
