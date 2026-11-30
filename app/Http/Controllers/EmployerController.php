<?php

namespace App\Http\Controllers;

use App\Models\Employer;
use App\Support\Office;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployerController extends Controller
{
    public function index(): View
    {
        return view('employers.index', [
            'employers' => Employer::query()->withCount('demands')->orderBy('company_name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('employers.form', ['employer' => new Employer]);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->save($request, new Employer);
    }

    public function edit(Employer $employer): View
    {
        return view('employers.form', ['employer' => $employer]);
    }

    public function update(Request $request, Employer $employer): RedirectResponse
    {
        return $this->save($request, $employer);
    }

    private function save(Request $request, Employer $employer): RedirectResponse
    {
        $name = trim((string) $request->input('company_name'));
        $country = (string) $request->input('country');
        $phone = trim((string) $request->input('phone'));
        $email = trim((string) $request->input('email'));
        $digits = Office::digits($phone);
        $errors = [];
        if (mb_strlen($name) < 2) {
            $errors[] = 'Enter the company name.';
        }
        if (! in_array($country, Office::countries(), true)) {
            $errors[] = 'Choose a Gulf country.';
        }
        if ($phone !== '' && strlen($digits) < 6) {
            $errors[] = 'Employer phone should include at least 6 digits, or stay blank.';
        }
        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Email is not valid.';
        }
        if ($errors !== []) {
            return back()->withInput()->with('form_errors', $errors);
        }

        $employer->fill([
            'company_name' => $name,
            'country' => $country,
            'city' => trim((string) $request->input('city')),
            'contact_name' => trim((string) $request->input('contact_name')),
            'phone' => $phone,
            'email' => $email,
            'sponsor_ref' => trim((string) $request->input('sponsor_ref')),
            'notes' => trim((string) $request->input('notes')) ?: null,
        ])->save();

        return redirect()->route('employers.index')->with('status', 'Employer saved.')->with('status_type', 'success');
    }
}
