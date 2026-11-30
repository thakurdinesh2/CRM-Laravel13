@extends('layouts.office')
@php $title = 'Candidates'; @endphp
@section('content')
<div class="page-head">
    <h1>Candidates</h1>
    <a class="btn btn-primary" href="{{ route('candidates.create') }}">Add candidate</a>
</div>
<form method="get" class="filters">
    <label class="search">Search <input class="form-control" name="q" value="{{ $q }}" maxlength="80" placeholder="Name, phone, passport"></label>
    <label>Trade
        <select class="form-select" name="trade">
            <option value="">Any trade</option>
            @foreach (Office::trades() as $option)
                <option value="{{ $option }}" @selected($trade === $option)>{{ $option }}</option>
            @endforeach
        </select>
    </label>
    <label>Passport
        <select class="form-select" name="passport">
            <option value="">Any</option>
            @foreach (['ECR' => 'ECR', 'ECNR' => 'ECNR', 'none' => 'Not set'] as $value => $label)
                <option value="{{ $value }}" @selected($passport === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <button class="btn btn-primary" type="submit">Filter</button>
    <a href="{{ route('candidates.index') }}">Clear</a>
</form>
@if ($candidates->isEmpty())
    <p class="empty">No candidates match this filter.</p>
@else
    <div class="table-card">
        <table class="table table-sm crm-table">
            <thead><tr><th>Name</th><th>Phone</th><th>Trade</th><th>Passport</th><th>Expiry</th></tr></thead>
            <tbody>
            @foreach ($candidates as $candidate)
                <tr>
                    <td><a href="{{ route('candidates.show', $candidate) }}">{{ $candidate->full_name }}</a><br><span class="muted">{{ $candidate->father_name }}</span></td>
                    <td class="nowrap">{{ Office::phone($candidate->phone) }}</td>
                    <td>{{ $candidate->trade }}</td>
                    <td>{{ $candidate->passport_no !== '' ? $candidate->passport_no : '—' }} {{ $candidate->passport_type }}</td>
                    <td class="nowrap {{ Office::dateClass($candidate->passport_expiry?->toDateString()) }}">{{ Office::date($candidate->passport_expiry?->toDateString()) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
