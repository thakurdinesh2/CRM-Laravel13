@extends('layouts.office')
@php $title = 'Follow-ups'; @endphp
@section('content')
<div class="page-head"><h1>Follow-ups</h1></div>
<form method="get" class="filters">
    <label>Show
        <select class="form-select" name="filter">
            @foreach (['open' => 'Open', 'done' => 'Done', 'all' => 'All'] as $value => $label)
                <option value="{{ $value }}" @selected($filter === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <button class="btn btn-primary" type="submit">Filter</button>
</form>
<form method="post" action="{{ route('followups.store') }}" class="panel form-grid">
    @csrf
    <label class="wide">Title <input class="form-control" name="title" required maxlength="180" value="{{ old('title') }}"></label>
    <label>Due <input class="form-control" type="date" name="due_at" required value="{{ old('due_at', today()->toDateString()) }}"></label>
    <label>Candidate
        <select class="form-select" name="candidate_id">
            <option value="">No candidate</option>
            @foreach ($candidates as $candidate)
                <option value="{{ $candidate->id }}" @selected((string) old('candidate_id') === (string) $candidate->id)>{{ $candidate->full_name }}</option>
            @endforeach
        </select>
    </label>
    <label>Demand
        <select class="form-select" name="demand_id">
            <option value="">No demand</option>
            @foreach ($demands as $demand)
                <option value="{{ $demand->id }}">{{ $demand->employer->company_name }} · {{ $demand->trade }}</option>
            @endforeach
        </select>
    </label>
    <label class="wide">Notes <input class="form-control" name="notes" maxlength="500" value="{{ old('notes') }}"></label>
    <div class="wide"><button class="btn btn-primary btn-sm" type="submit">Add follow-up</button></div>
</form>
@if ($followups->isEmpty())
    <p class="empty">No follow-ups in this view.</p>
@else
    <div class="table-card" style="margin-top:16px">
        <table class="table table-sm crm-table">
            <thead><tr><th>Due</th><th>Title</th><th>Linked to</th><th></th></tr></thead>
            <tbody>
            @foreach ($followups as $item)
                <tr>
                    <td class="nowrap {{ Office::dateClass($item->due_at?->toDateString()) }}">{{ Office::date($item->due_at?->toDateString()) }}</td>
                    <td>{{ $item->title }}@if ($item->done_at) <span class="muted">done</span>@endif</td>
                    <td>
                        @if ($item->candidate)<a href="{{ route('candidates.show', $item->candidate) }}">{{ $item->candidate->full_name }}</a>@endif
                        @if ($item->demand) · {{ $item->demand->employer->company_name }}@endif
                    </td>
                    <td>
                        @unless ($item->done_at)
                            <form method="post" action="{{ route('followups.done', $item) }}">@csrf<button class="btn btn-outline-secondary btn-sm" type="submit">Done</button></form>
                        @endunless
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
