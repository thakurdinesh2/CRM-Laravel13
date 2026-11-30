@extends('layouts.office')
@php $title = $demand->trade; @endphp
@section('content')
<p class="back"><a href="{{ route('demands.index') }}">All demands</a></p>
<div class="page-head">
    <h1>{{ $demand->trade }}</h1>
    <a class="btn btn-primary" href="{{ route('demands.edit', $demand) }}">Edit</a>
</div>
<div class="panel">
    <dl class="facts">
        <dt>Employer</dt><dd><a href="{{ route('employers.edit', $demand->employer) }}">{{ $demand->employer->company_name }}</a>@if ($demand->employer->city) · {{ $demand->employer->city }}@endif</dd>
        <dt>Country</dt><dd>{{ $demand->country }}</dd>
        <dt>Monthly salary</dt><dd>{{ Office::money($demand->salary_amount, $demand->salary_currency) }}</dd>
        <dt>Contract</dt><dd>{{ $demand->contract_months }} months</dd>
        <dt>Food and stay</dt><dd>{{ Office::amenities($demand) }}</dd>
        <dt>Age</dt><dd>{{ Office::ageRange($demand->age_min, $demand->age_max) }}</dd>
        <dt>Experience</dt><dd>{{ (float) $demand->experience_min > 0 ? 'Min '.Office::years($demand->experience_min) : 'Any experience' }}</dd>
        <dt>Seats</dt><dd>{{ $taken }} / {{ $demand->seats }}</dd>
        <dt>Status</dt><dd>{{ Office::demandStatuses()[$demand->status] ?? $demand->status }}</dd>
        @if ($demand->requirements)
            <dt>Requirements</dt><dd>{!! nl2br(e($demand->requirements)) !!}</dd>
        @endif
    </dl>
</div>
<div class="block">
    <h2>Candidates</h2>
    @if ($demand->status === 'open' && $freeCandidates->isNotEmpty() && $taken < (int) $demand->seats)
        <form method="post" action="{{ route('demands.assign', $demand) }}" class="panel form-grid">
            @csrf
            <label class="wide">Available candidate
                <select class="form-select" name="candidate_id" required>
                    <option value="">Select a candidate</option>
                    @foreach ($freeCandidates as $candidate)
                        <option value="{{ $candidate->id }}">{{ $candidate->full_name }} · {{ $candidate->trade }} · {{ Office::phone($candidate->phone) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="wide">Note <input class="form-control" name="note" maxlength="500"></label>
            <div class="wide"><button class="btn btn-primary btn-sm" type="submit">Assign</button></div>
        </form>
    @elseif ($demand->status !== 'open')
        <p class="muted">This demand is not open, so new candidates cannot be assigned.</p>
    @elseif ($taken >= (int) $demand->seats)
        <p class="muted">All seats are taken. Raise the seat count or cancel a placement to add someone.</p>
    @else
        <p class="muted">Every candidate already has an active placement.</p>
    @endif
    @if ($placements->isEmpty())
        <p class="empty">Nobody is on this demand yet.</p>
    @else
        <div class="table-card" style="margin-top:12px">
            <table class="table table-sm crm-table">
                <thead><tr><th>Candidate</th><th>Phone</th><th>Stage</th><th>Update</th></tr></thead>
                <tbody>
                @foreach ($placements as $placement)
                    <tr>
                        <td><a href="{{ route('candidates.show', $placement->candidate) }}">{{ $placement->candidate->full_name }}</a></td>
                        <td class="nowrap">{{ Office::phone($placement->candidate->phone) }}</td>
                        <td>{{ Office::stageLabel($placement->stage) }}</td>
                        <td>@include('partials.stage-form', ['placement' => $placement])</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
<div class="block">
    <h2>Receipts</h2>
    <p class="muted">Record money the office actually received. This list is not an invoice.</p>
    <form method="post" action="{{ route('demands.receipt', $demand) }}" class="panel form-grid">
        @csrf
        <input type="hidden" name="party" value="employer">
        <label>Amount <input class="form-control" name="amount" required inputmode="decimal"></label>
        <label>Currency
            <select class="form-select" name="currency">
                @foreach (Office::currencies() as $currency)
                    <option value="{{ $currency }}" @selected($currency === 'INR')>{{ $currency }}</option>
                @endforeach
            </select>
        </label>
        <label>Received on <input class="form-control" type="date" name="received_on" required value="{{ today()->toDateString() }}"></label>
        <label>Note <input class="form-control" name="note" maxlength="255"></label>
        <div class="wide"><button class="btn btn-primary btn-sm" type="submit">Record employer receipt</button></div>
    </form>
    @foreach ($receipts as $receipt)
        <p>{{ Office::date($receipt->received_on?->toDateString()) }} · {{ ucfirst($receipt->party) }} · {{ Office::money($receipt->amount, $receipt->currency) }} @if ($receipt->candidate) · {{ $receipt->candidate->full_name }} @endif @if ($receipt->note) · {{ $receipt->note }} @endif</p>
    @endforeach
</div>
@endsection
