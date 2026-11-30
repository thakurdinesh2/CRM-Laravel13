@extends('layouts.office')
@php $title = $employer->exists ? 'Edit employer' : 'Add employer'; @endphp
@section('content')
<p class="back"><a href="{{ route('employers.index') }}">All employers</a></p>
<div class="page-head"><h1>{{ $employer->exists ? 'Edit employer' : 'Add employer' }}</h1></div>
<form method="post" action="{{ $employer->exists ? route('employers.update', $employer) : route('employers.store') }}" class="stack" autocomplete="off">
    @csrf
    @if ($employer->exists) @method('PUT') @endif
    <fieldset>
        <legend>Sponsor</legend>
        <div class="form-grid">
            <label class="wide">Company <input class="form-control" name="company_name" required maxlength="180" value="{{ old('company_name', $employer->company_name) }}"></label>
            <label>Country
                <select class="form-select" name="country" required>
                    <option value="">Select country</option>
                    @foreach (Office::countries() as $country)
                        <option value="{{ $country }}" @selected(old('country', $employer->country) === $country)>{{ $country }}</option>
                    @endforeach
                </select>
            </label>
            <label>City <input class="form-control" name="city" maxlength="80" value="{{ old('city', $employer->city) }}" placeholder="Dubai"></label>
            <label>Contact <input class="form-control" name="contact_name" maxlength="120" value="{{ old('contact_name', $employer->contact_name) }}"></label>
            <label>Phone <input class="form-control" name="phone" maxlength="40" value="{{ old('phone', $employer->phone) }}"></label>
            <label>Email <input class="form-control" type="email" name="email" maxlength="190" value="{{ old('email', $employer->email) }}"></label>
            <label>Sponsor reference <input class="form-control" name="sponsor_ref" maxlength="80" value="{{ old('sponsor_ref', $employer->sponsor_ref) }}"></label>
            <label class="wide">Notes <textarea class="form-control" name="notes" rows="3" maxlength="4000">{{ old('notes', $employer->notes) }}</textarea></label>
        </div>
    </fieldset>
    <button class="btn btn-primary" type="submit">Save employer</button>
</form>
@endsection
