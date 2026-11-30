@extends('layouts.office')
@php $title = 'Placements'; @endphp
@section('content')
<div class="page-head"><h1>Placements</h1></div>
@if ($candidates->isNotEmpty() && $openDemands->isNotEmpty())
    <form method="post" action="{{ route('placements.store') }}" class="panel form-grid">
        @csrf
        <label>Candidate
            <select class="form-select" name="candidate_id" required>
                <option value="">Select a candidate</option>
                @foreach ($candidates as $candidate)
                    <option value="{{ $candidate->id }}">{{ $candidate->full_name }} · {{ $candidate->trade }}</option>
                @endforeach
            </select>
        </label>
        <label>Demand
            <select class="form-select" name="demand_id" required>
                <option value="">Select a demand</option>
                @foreach ($openDemands as $demand)
                    <option value="{{ $demand->id }}">{{ $demand->employer->company_name }} · {{ $demand->trade }} · {{ $demand->country }}</option>
                @endforeach
            </select>
        </label>
        <label class="wide">Note <input class="form-control" name="note" maxlength="500"></label>
        <div class="wide"><button class="btn btn-primary btn-sm" type="submit">Assign</button></div>
    </form>
@endif
<form method="get" class="filters" style="margin-top:16px">
    <label>Stage
        <select class="form-select" name="stage">
            <option value="" @selected($stage === '')>Active only</option>
            <option value="all" @selected($stage === 'all')>Every stage</option>
            @foreach (Office::stages() as $value => $label)
                <option value="{{ $value }}" @selected($stage === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <button class="btn btn-primary" type="submit">Filter</button>
</form>
@if ($placements->isEmpty())
    <p class="empty">No placements in this view.</p>
@else
    <div class="table-card">
        <table class="table table-sm crm-table">
            <thead><tr><th>Candidate</th><th>Demand</th><th>Stage</th><th>Update</th></tr></thead>
            <tbody>
            @foreach ($placements as $placement)
                <tr>
                    <td><a href="{{ route('candidates.show', $placement->candidate) }}">{{ $placement->candidate->full_name }}</a><br><span class="muted">{{ Office::phone($placement->candidate->phone) }}</span></td>
                    <td><a href="{{ route('demands.show', $placement->demand) }}">{{ $placement->demand->employer->company_name }}</a><br><span class="muted">{{ $placement->demand->trade }}, {{ $placement->demand->country }}</span></td>
                    <td>{{ Office::stageLabel($placement->stage) }}</td>
                    <td>@include('partials.stage-form', ['placement' => $placement])</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
