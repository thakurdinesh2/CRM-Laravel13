@extends('layouts.office')
@php $title = 'Staff'; @endphp
@section('content')
<div class="page-head"><h1>Staff</h1></div>
<p class="muted">Recruiters can register candidates, employers, demands, and placements. They cannot add staff.</p>
<form method="post" action="{{ route('staff.store') }}" class="panel form-grid">
    @csrf
    <label>Name <input class="form-control" name="name" required maxlength="120" value="{{ old('name') }}"></label>
    <label>Email <input class="form-control" type="email" name="email" required maxlength="190" value="{{ old('email') }}"></label>
    <label>Password <input class="form-control" type="password" name="password" required autocomplete="new-password" minlength="8"></label>
    <label>Confirm <input class="form-control" type="password" name="password_confirm" required autocomplete="new-password" minlength="8"></label>
    <div class="wide"><button class="btn btn-primary btn-sm" type="submit">Add recruiter</button></div>
</form>
<div class="table-card" style="margin-top:16px">
    <table class="table table-sm crm-table">
        <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach ($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->isOwner() ? 'Owner' : 'Recruiter' }}</td>
                <td>{{ $user->active ? 'Active' : 'Disabled' }}</td>
                <td>
                    @unless ($user->isOwner())
                        <form method="post" action="{{ route('staff.toggle', $user) }}" style="display:inline">
                            @csrf
                            <button class="btn btn-outline-secondary btn-sm" type="submit">{{ $user->active ? 'Disable' : 'Enable' }}</button>
                        </form>
                        <details style="margin-top:8px">
                            <summary>Reset password</summary>
                            <form method="post" action="{{ route('staff.reset', $user) }}" class="form-grid" style="margin-top:8px">
                                @csrf
                                <label>New password <input class="form-control" type="password" name="password" required minlength="8" autocomplete="new-password"></label>
                                <label>Confirm <input class="form-control" type="password" name="password_confirm" required minlength="8" autocomplete="new-password"></label>
                                <div class="wide"><button class="btn btn-primary btn-sm" type="submit">Update password</button></div>
                            </form>
                        </details>
                    @endunless
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
