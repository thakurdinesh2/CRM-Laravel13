@extends('layouts.auth')
@section('content')
<div class="auth-card">
    <h1>{{ \App\Models\Setting::agencyName() }}</h1>
    <p class="lead-in">Office sign in for staff in {{ \App\Models\Setting::value('city', 'Mohali') }}.</p>
    @if (session('status'))
        <div class="alert alert-{{ session('status_type', 'success') }}">{{ session('status') }}</div>
    @endif
    <form method="post" action="{{ route('login.store') }}" class="stack">
        @csrf
        <label>Email <input class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus></label>
        <label>Password <input class="form-control" type="password" name="password" required></label>
        <button class="btn btn-primary" type="submit">Sign in</button>
    </form>
</div>
@endsection
