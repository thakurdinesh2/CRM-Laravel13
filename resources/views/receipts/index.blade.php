@extends('layouts.office')
@php $title = 'Receipts'; @endphp
@section('content')
<div class="page-head"><h1>Receipts</h1></div>
<p class="muted">Record money the office actually received. This list is not an invoice.</p>
<form method="post" action="{{ route('receipts.store') }}" class="panel form-grid" id="receipt-form">
    @csrf
    <label>Demand
        <select class="form-select" name="demand_id" required>
            <option value="">Select a demand</option>
            @foreach ($demands as $demand)
                <option value="{{ $demand->id }}" @selected((string) old('demand_id') === (string) $demand->id)>{{ $demand->employer->company_name }} · {{ $demand->trade }} · {{ $demand->country }}</option>
            @endforeach
        </select>
    </label>
    <label>Who paid
        <select class="form-select" name="party" id="party">
            <option value="employer" @selected(old('party', 'employer') === 'employer')>Employer</option>
            <option value="candidate" @selected(old('party') === 'candidate')>Candidate</option>
        </select>
    </label>
    <label>Candidate
        <select class="form-select" name="candidate_id" id="candidate">
            <option value="">Not linked</option>
            @foreach ($candidates as $candidate)
                <option value="{{ $candidate->id }}" @selected((string) old('candidate_id') === (string) $candidate->id)>{{ $candidate->full_name }}</option>
            @endforeach
        </select>
    </label>
    <label>Amount <input class="form-control" name="amount" required inputmode="decimal" value="{{ old('amount') }}"></label>
    <label>Currency
        <select class="form-select" name="currency">
            @foreach (Office::currencies() as $currency)
                <option value="{{ $currency }}" @selected(old('currency', 'INR') === $currency)>{{ $currency }}</option>
            @endforeach
        </select>
    </label>
    <label>Received on <input class="form-control" type="date" name="received_on" required value="{{ old('received_on', today()->toDateString()) }}"></label>
    <label>Note <input class="form-control" name="note" maxlength="255" value="{{ old('note') }}"></label>
    <div class="wide"><button class="btn btn-primary btn-sm" type="submit">Record receipt</button></div>
</form>
<script>
    (function () {
        var party = document.getElementById('party');
        var candidate = document.getElementById('candidate');
        function sync() { candidate.disabled = party.value !== 'candidate'; }
        party.addEventListener('change', sync);
        sync();
    })();
</script>
@if ($receipts->isEmpty())
    <p class="empty">No receipts yet.</p>
@else
    <div class="table-card" style="margin-top:16px">
        <table class="table table-sm crm-table">
            <thead><tr><th>Date</th><th>Demand</th><th>Who paid</th><th>Amount</th><th>Note</th></tr></thead>
            <tbody>
            @foreach ($receipts as $receipt)
                <tr>
                    <td class="nowrap">{{ Office::date($receipt->received_on?->toDateString()) }}</td>
                    <td><a href="{{ route('demands.show', $receipt->demand) }}">{{ $receipt->demand->employer->company_name }}</a></td>
                    <td>{{ ucfirst($receipt->party) }}@if ($receipt->candidate) · {{ $receipt->candidate->full_name }}@endif</td>
                    <td class="nowrap">{{ Office::money($receipt->amount, $receipt->currency) }}</td>
                    <td>{{ $receipt->note }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
