@extends('layouts.app')

@section('content')
<div class="card">
    <h1 style="font-size:22px;margin-bottom:6px;">Selamat datang, {{ $username }}</h1>
    <p style="font-size:14px;color:#4b5563;">
        Progres Tugas.
    </p>
</div>

<div class="grid-3">
    <div class="card">
        <div style="font-size:13px;color:#6b7280;">Belum selesai</div>
        <div style="font-size:26px;font-weight:700;margin-top:4px;">{{ $summary['belum_selesai'] }}</div>
    </div>
    <div class="card">
        <div style="font-size:13px;color:#6b7280;">Tugas Selesai</div>
        <div style="font-size:26px;font-weight:700;margin-top:4px;">{{ $summary['selesai'] }}</div>
    </div>
    <div class="card">
        <div style="font-size:13px;color:#6b7280;">Sedang Berjalan</div>
        <div style="font-size:26px;font-weight:700;margin-top:4px;">{{ $summary['berjalan'] }}</div>
    </div>
</div>

<div class="card">
    <h2 style="font-size:17px;margin-bottom:10px;">Tugas</h2>
    @foreach ($highlights as $item)
        <div style="padding:10px 0;border-bottom:1px solid #f1f5f9;">
            <strong>{{ $item['kode'] }} — {{ $item['tugas'] }}</strong>
            <div style="font-size:13px;color:#6b7280;">
                {{ $item['mata kuliah'] }} &bull; {{ $item['durasi'] }} &bull; Status: {{ $item['status'] }}
            </div>
        </div>
    @endforeach
</div>

    
</div>
@endsection
