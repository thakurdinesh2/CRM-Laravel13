@extends('layouts.office')
@php $title = 'Employers'; @endphp
@section('content')
<div class="page-head">
    <h1>Employers</h1>
    <a class="btn btn-primary" href="{{ route('employers.create') }}">Add employer</a>
</div>
@if ($employers->isEmpty())
    <p class="empty">No Gulf employers yet.</p>
@else
    <div class="table-card">
        <table class="table table-sm crm-table">
            <thead><tr><th>Company</th><th>Country</th><th>City</th><th>Contact</th><th>Demands</th></tr></thead>
            <tbody>
            @foreach ($employers as $employer)
                <tr>
                    <td><a href="{{ route('employers.edit', $employer) }}">{{ $employer->company_name }}</a></td>
                    <td>{{ $employer->country }}</td>
                    <td>{{ $employer->city }}</td>
                    <td>{{ $employer->contact_name }}</td>
                    <td>{{ $employer->demands_count }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
