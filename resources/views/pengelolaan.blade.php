@extends('layouts.app')

@section('content')
<div class="card">
    <h1 style="font-size:22px;margin-bottom:6px;">Halaman Pengelolaan Tugas</h1>
    <p style="font-size:14px;color:#4b5563;">
        Pengguna aktif: <strong>{{ $username }}</strong> 
    </p>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tugas</th>
                    <th>Mata Kuliah</th>
                    <th>Durasi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $item['kode'] }}</td>
                        <td>{{ $item['tugas'] }}</td>
                        <td>{{ $item['mata kuliah'] }}</td>
                        <td>{{ $item['durasi'] }}</td>
                        <td>{{ $item['status'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
