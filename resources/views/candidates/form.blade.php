@extends('layouts.office')
@php
    $title = $candidate->exists ? 'Edit candidate' : 'Add candidate';
   
@endphp
@section('content')
<p class="back">
    @if ($candidate->exists)
        <a href="{{ route('candidates.show', $candidate) }}">Back to candidate</a>
    @else
        <a href="{{ route('candidates.index') }}">All candidates</a>
    @endif
</p>
<div class="page-head"><h1>{{ $candidate->exists ? 'Edit candidate' : 'Add candidate' }}</h1></div>
<form method="post" action="{{ $candidate->exists ? route('candidates.update', $candidate) : route('candidates.store') }}" class="stack" autocomplete="off">
    @csrf
    @if ($candidate->exists) @method('PUT') @endif
    <fieldset>
        <legend>Person</legend>
        <div class="form-grid">
            <label>Full name <input class="form-control" name="full_name" required maxlength="160" value="{{ old('full_name', $candidate->full_name) }}"></label>
            <label>Father’s name <input class="form-control" name="father_name" required maxlength="160" value="{{ old('father_name', $candidate->father_name) }}"></label>
            <label>Date of birth <input class="form-control" type="date" name="dob" value="{{ old('dob', $candidate->dob?->toDateString()) }}"></label>
            <label>Gender
                <select class="form-select" name="gender" required>
                    <option value="">Select</option>
                    @foreach (Office::genders() as $value => $label)
                        <option value="{{ $value }}" @selected(old('gender', $candidate->gender) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label>Phone <input class="form-control" name="phone" required maxlength="32" inputmode="tel" value="{{ old('phone', $candidate->phone) }}" placeholder="10 digit mobile"></label>
            <label>WhatsApp <input class="form-control" name="whatsapp" maxlength="32" inputmode="tel" value="{{ old('whatsapp', $candidate->whatsapp) }}"></label>
            <label class="wide">Address <input class="form-control" name="address" maxlength="255" value="{{ old('address', $candidate->address) }}"></label>
            <label>District <input class="form-control" name="district" maxlength="80" value="{{ old('district', $candidate->district) }}" placeholder="SAS Nagar"></label>
            <label>State <input class="form-control" name="state" maxlength="80" value="{{ old('state', $candidate->state ?: 'Punjab') }}"></label>
        </div>
    </fieldset>
    <fieldset>
        <legend>Trade and passport</legend>
        <div class="form-grid">
            <label>Trade
                <select class="form-select" name="trade" required>
                    <option value="">Select trade</option>
                    @foreach (Office::trades() as $option)
                        <option value="{{ $option }}" @selected(old('trade', $candidate->trade) === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </label>
            <label>Experience in years <input class="form-control" name="experience_years" inputmode="decimal" value="{{ old('experience_years', Office::yearsInput($candidate->experience_years)) }}" placeholder="2 or 2.5"></label>
            <label>Driving licence <input class="form-control" name="licence_type" maxlength="80" value="{{ old('licence_type', $candidate->licence_type) }}" placeholder="LMV, HMV, or none"></label>
            <label>Languages <input class="form-control" name="languages" maxlength="160" value="{{ old('languages', $candidate->languages) }}" placeholder="Punjabi, Hindi, English"></label>
            <label>Passport number <input class="form-control" name="passport_no" maxlength="32" value="{{ old('passport_no', $candidate->passport_no) }}"></label>
            <label>Passport expiry <input class="form-control" type="date" name="passport_expiry" value="{{ old('passport_expiry', $candidate->passport_expiry?->toDateString()) }}"></label>
            <label>Passport type
                <select class="form-select" name="passport_type">
                    @foreach (['' => 'Not set', 'ECR' => 'ECR', 'ECNR' => 'ECNR'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('passport_type', $candidate->passport_type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="wide">Notes <textarea class="form-control" name="notes" rows="3" maxlength="4000">{{ old('notes', $candidate->notes) }}</textarea></label>
        </div>
    </fieldset>
    <button class="btn btn-primary" type="submit">Save candidate</button>
</form>
@endsection
