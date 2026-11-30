@extends('layouts.office')
@php $title = 'Demands'; @endphp
@section('content')
<div class="page-head">
    <h1>Demands</h1>
    <a class="btn btn-primary" href="{{ route('demands.create') }}">Add demand</a>
</div>
<form method="get" class="filters">
    <label>Status
        <select class="form-select" name="status">
            <option value="">Any status</option>
            @foreach (Office::demandStatuses() as $value => $label)
                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <button class="btn btn-primary" type="submit">Filter</button>
</form>
@if ($demands->isEmpty())
    <p class="empty">No demands in this view.</p>
@else
    <div class="table-card">
        <table class="table table-sm crm-table">
            <thead><tr><th>Employer</th><th>Trade</th><th>Country</th><th>Salary</th><th>Seats</th><th>Status</th></tr></thead>
            <tbody>
            @foreach ($demands as $demand)
                <tr>
                    <td><a href="{{ route('demands.show', $demand) }}">{{ $demand->employer->company_name }}</a></td>
                    <td>{{ $demand->trade }}</td>
                    <td>{{ $demand->country }}</td>
                    <td class="nowrap">{{ Office::money($demand->salary_amount, $demand->salary_currency) }}</td>
                    <td>{{ $demand->taken }} / {{ $demand->seats }}</td>
                    <td>{{ Office::demandStatuses()[$demand->status] ?? $demand->status }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
