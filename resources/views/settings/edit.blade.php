@extends('layouts.office')
@php $title = 'Settings'; @endphp
@section('content')
<div class="page-head"><h1>Settings</h1></div>
@if (auth()->user()->isOwner())
    <form method="post" action="{{ route('settings.update') }}" class="panel form-grid">
        @csrf
        @method('PUT')
        <label class="wide">Agency name <input class="form-control" name="agency_name" required maxlength="160" value="{{ \App\Models\Setting::value('agency_name') }}"></label>
        <label>City <input class="form-control" name="city" maxlength="80" value="{{ \App\Models\Setting::value('city', 'Mohali') }}"></label>
        <label>Office phone <input class="form-control" name="phone" maxlength="40" value="{{ \App\Models\Setting::value('phone') }}"></label>
        <label class="wide">RA licence <input class="form-control" name="ra_license" maxlength="80" value="{{ \App\Models\Setting::value('ra_license') }}"></label>
        <p class="wide muted">The licence number is shown in the header. This app does not check it with the government.</p>
        <div class="wide"><button class="btn btn-primary btn-sm" type="submit">Save agency</button></div>
    </form>
@else
    <div class="panel">
        <dl class="facts">
            <dt>Agency</dt><dd>{{ \App\Models\Setting::agencyName() }}</dd>
            <dt>City</dt><dd>{{ \App\Models\Setting::value('city') ?: '—' }}</dd>
            <dt>Phone</dt><dd>{{ \App\Models\Setting::value('phone') ?: '—' }}</dd>
            <dt>RA licence</dt><dd>{{ \App\Models\Setting::value('ra_license') ?: '—' }}</dd>
        </dl>
    </div>
@endif
<form method="post" action="{{ route('settings.password') }}" class="panel form-grid" style="margin-top:16px">
    @csrf
    @method('PUT')
    <label class="wide">Current password <input class="form-control" type="password" name="current_password" required autocomplete="current-password"></label>
    <label>New password <input class="form-control" type="password" name="new_password" required minlength="8" autocomplete="new-password"></label>
    <label>Confirm new password <input class="form-control" type="password" name="new_password_confirm" required minlength="8" autocomplete="new-password"></label>
    <div class="wide"><button class="btn btn-primary btn-sm" type="submit">Change password</button></div>
</form>
@endsection
