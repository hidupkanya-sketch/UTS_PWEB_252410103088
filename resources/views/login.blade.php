@extends('layouts.app')

@section('content')
<div class="card" style="max-width:440px;margin:32px auto;">
    <h1 style="font-size:22px;margin-bottom:8px;">Login</h1>
    <p style="font-size:14px;color:#4b5563;margin-bottom:18px;">
        Masukkan username.
    </p>

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf
        <label for="username" style="display:block;font-size:14px;font-weight:600;margin-bottom:6px;">
            Username
        </label>
        <input
            type="text"
            id="username"
            name="username"
            placeholder=" fathoni"
            required
            style="width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:8px;margin-bottom:16px;font-size:14px;"
        >
        <button type="submit" class="btn" style="width:100%;">Masuk ke Dashboard</button>
    </form>
</div>
@endsection
