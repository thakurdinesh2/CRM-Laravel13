<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Demand;
use App\Models\Employer;
use App\Models\Placement;
use App\Models\Receipt;
use App\Services\OfficeRecords;
use App\Services\PlacementService;
use App\Support\Office;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemandController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $query = Demand::query()->with('employer')->withCount(['placements as taken' => fn ($q) => $q->where('active', 1)])->latest('id');
        if (isset(Office::demandStatuses()[$status])) {
            $query->where('status', $status);
        } else {
            $status = '';
        }

        return view('demands.index', ['demands' => $query->limit(200)->get(), 'status' => $status]);
    }

    public function create(): View
    {
        return view('demands.form', [
            'demand' => new Demand(['salary_currency' => 'AED', 'contract_months' => 24, 'seats' => 1, 'status' => 'open', 'experience_min' => 0]),
            'employers' => Employer::query()->orderBy('company_name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->save($request, new Demand);
    }

    public function show(Demand $demand): View
    {
        $demand->load('employer');
        $taken = $demand->seatsTaken();

        return view('demands.show', [
            'demand' => $demand,
            'taken' => $taken,
            'placements' => Placement::query()->with('candidate')->where('demand_id', $demand->id)->orderByDesc('active')->latest('updated_at')->get(),
            'freeCandidates' => Candidate::query()->whereDoesntHave('placements', fn ($q) => $q->where('active', 1))->orderBy('full_name')->get(['id', 'full_name', 'trade', 'phone']),
            'receipts' => Receipt::query()->with(['candidate', 'user'])->where('demand_id', $demand->id)->orderByDesc('received_on')->orderByDesc('id')->get(),
        ]);
    }

    public function edit(Demand $demand): View
    {
        return view('demands.form', [
            'demand' => $demand,
            'employers' => Employer::query()->orderBy('company_name')->get(),
        ]);
    }

    public function update(Request $request, Demand $demand): RedirectResponse
    {
        return $this->save($request, $demand);
    }

    public function assign(Request $request, Demand $demand, PlacementService $placements): RedirectResponse
    {
        $result = $placements->assign((int) $request->input('candidate_id'), $demand->id, (int) $request->user()->id, (string) $request->input('note', ''));
        if ($result['error']) {
            return back()->with('status', $result['error'])->with('status_type', 'danger');
        }
        $message = 'Placement started.';
        if ($result['warnings'] !== []) {
            $message .= ' '.implode(' ', $result['warnings']);

            return back()->with('status', $message)->with('status_type', 'warning');
        }

        return back()->with('status', $message)->with('status_type', 'success');
    }

    public function receipt(Request $request, Demand $demand, OfficeRecords $records): RedirectResponse
    {
        $error = $records->addReceipt(
            $demand->id,
            (string) $request->input('party'),
            (int) $request->input('candidate_id'),
            trim((string) $request->input('amount')),
            (string) $request->input('currency'),
            trim((string) $request->input('received_on')),
            (string) $request->input('note', ''),
            (int) $request->user()->id
        );

        return back()->with('status', $error ?? 'Receipt recorded.')->with('status_type', $error ? 'danger' : 'success');
    }

    private function save(Request $request, Demand $demand): RedirectResponse
    {
        $employerId = (int) $request->input('employer_id');
        $trade = (string) $request->input('trade');
        $country = (string) $request->input('country');
        $status = (string) $request->input('status', 'open');
        $currency = (string) $request->input('salary_currency');
        $salary = trim((string) $request->input('salary_amount', '0'));
        $months = (int) $request->input('contract_months');
        $seats = (int) $request->input('seats');
        $experience = trim((string) $request->input('experience_min', '0'));
        $ageMin = trim((string) $request->input('age_min'));
        $ageMax = trim((string) $request->input('age_max'));
        $errors = [];
        if (! Employer::query()->whereKey($employerId)->exists()) {
            $errors[] = 'Choose an employer.';
        }
        if (! in_array($trade, Office::trades(), true)) {
            $errors[] = 'Choose a trade.';
        }
        if (! in_array($country, Office::countries(), true)) {
            $errors[] = 'Choose a country.';
        }
        if (! isset(Office::demandStatuses()[$status])) {
            $errors[] = 'Choose a status.';
        }
        if (! in_array($currency, Office::currencies(), true)) {
            $errors[] = 'Choose a currency.';
        }
        if (preg_match('/^\d{1,8}(\.\d{1,2})?$/', $salary) !== 1) {
            $errors[] = 'Enter the monthly salary.';
        }
        if ($months < 1 || $months > 120) {
            $errors[] = 'Contract months must be between 1 and 120.';
        }
        if ($seats < 1 || $seats > 500) {
            $errors[] = 'Seats must be between 1 and 500.';
        }
        if (preg_match('/^\d{1,2}(\.\d)?$/', $experience) !== 1) {
            $errors[] = 'Minimum experience must be a number of years.';
        }
        $min = $ageMin === '' ? null : (int) $ageMin;
        $max = $ageMax === '' ? null : (int) $ageMax;
        if (($min !== null && ($min < 18 || $min > 70)) || ($max !== null && ($max < 18 || $max > 70))) {
            $errors[] = 'Age limits must be between 18 and 70, or blank.';
        }
        if ($min !== null && $max !== null && $min > $max) {
            $errors[] = 'Minimum age cannot be above maximum age.';
        }
        if ($errors !== []) {
            return back()->withInput()->with('form_errors', $errors);
        }

        $demand->fill([
            'employer_id' => $employerId,
            'trade' => $trade,
            'country' => $country,
            'salary_amount' => number_format((float) $salary, 2, '.', ''),
            'salary_currency' => $currency,
            'contract_months' => $months,
            'food_provided' => $request->boolean('food_provided'),
            'accommodation_provided' => $request->boolean('accommodation_provided'),
            'age_min' => $min,
            'age_max' => $max,
            'experience_min' => $experience,
            'seats' => $seats,
            'status' => $status,
            'requirements' => trim((string) $request->input('requirements')) ?: null,
        ])->save();

        $message = 'Demand saved.';
        $type = 'success';
        if ($seats < $demand->seatsTaken()) {
            $message .= ' Active placements are already above the new seat count.';
            $type = 'warning';
        }

        return redirect()->route('demands.show', $demand)->with('status', $message)->with('status_type', $type);
    }
}
