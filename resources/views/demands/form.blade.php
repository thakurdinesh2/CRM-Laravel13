@extends('layouts.office')
@php $title = $demand->exists ? 'Edit demand' : 'Add demand'; @endphp
@section('content')
<p class="back">
    @if ($demand->exists)
        <a href="{{ route('demands.show', $demand) }}">Back to demand</a>
    @else
        <a href="{{ route('demands.index') }}">All demands</a>
    @endif
</p>
<div class="page-head"><h1>{{ $demand->exists ? 'Edit demand' : 'Add demand' }}</h1></div>
@if ($employers->isEmpty())
    <p class="empty">Add a Gulf employer before creating a demand. <a href="{{ route('employers.create') }}">Add employer</a></p>
@else
    <form method="post" action="{{ $demand->exists ? route('demands.update', $demand) : route('demands.store') }}" class="stack" autocomplete="off">
        @csrf
        @if ($demand->exists) @method('PUT') @endif
        <fieldset>
            <legend>Vacancy</legend>
            <div class="form-grid">
                <label>Employer
                    <select class="form-select" name="employer_id" id="employer_id" required>
                        <option value="">Select employer</option>
                        @foreach ($employers as $employer)
                            <option value="{{ $employer->id }}" data-country="{{ $employer->country }}" @selected((string) old('employer_id', $demand->employer_id) === (string) $employer->id)>{{ $employer->company_name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Trade
                    <select class="form-select" name="trade" required>
                        <option value="">Select trade</option>
                        @foreach (Office::trades() as $option)
                            <option value="{{ $option }}" @selected(old('trade', $demand->trade) === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Country
                    <select class="form-select" name="country" id="country" required>
                        <option value="">Select country</option>
                        @foreach (Office::countries() as $country)
                            <option value="{{ $country }}" @selected(old('country', $demand->country) === $country)>{{ $country }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Status
                    <select class="form-select" name="status">
                        @foreach (Office::demandStatuses() as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $demand->status ?: 'open') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Monthly salary <input class="form-control" name="salary_amount" inputmode="decimal" value="{{ old('salary_amount', $demand->salary_amount) }}" placeholder="1800"></label>
                <label>Currency
                    <select class="form-select" name="salary_currency">
                        @foreach (Office::currencies() as $currency)
                            <option value="{{ $currency }}" @selected(old('salary_currency', $demand->salary_currency ?: 'AED') === $currency)>{{ $currency }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Contract months <input class="form-control" name="contract_months" inputmode="numeric" required value="{{ old('contract_months', $demand->contract_months ?: 24) }}"></label>
                <label>Seats <input class="form-control" name="seats" inputmode="numeric" required value="{{ old('seats', $demand->seats ?: 1) }}"></label>
                <label>Minimum age <input class="form-control" name="age_min" inputmode="numeric" value="{{ old('age_min', $demand->age_min) }}"></label>
                <label>Maximum age <input class="form-control" name="age_max" inputmode="numeric" value="{{ old('age_max', $demand->age_max) }}"></label>
                <label>Minimum experience <input class="form-control" name="experience_min" inputmode="decimal" value="{{ old('experience_min', Office::yearsInput($demand->experience_min)) }}"></label>
                <label><input type="checkbox" name="food_provided" value="1" @checked(old('food_provided', $demand->food_provided))> Food provided</label>
                <label><input type="checkbox" name="accommodation_provided" value="1" @checked(old('accommodation_provided', $demand->accommodation_provided))> Accommodation provided</label>
                <label class="wide">Requirements <textarea class="form-control" name="requirements" rows="3" maxlength="4000">{{ old('requirements', $demand->requirements) }}</textarea></label>
            </div>
        </fieldset>
        <button class="btn btn-primary" type="submit">Save demand</button>
    </form>
    <script>
        (function () {
            var employer = document.getElementById('employer_id');
            var country = document.getElementById('country');
            if (!employer || !country) return;
            employer.addEventListener('change', function () {
                var option = employer.options[employer.selectedIndex];
                var next = option.getAttribute('data-country');
                if (next) country.value = next;
            });
        })();
    </script>
@endif
@endsection
