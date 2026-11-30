<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Demand;
use App\Models\Document;
use App\Models\Followup;
use App\Models\Placement;
use App\Services\DocumentService;
use App\Services\OfficeRecords;
use App\Services\PlacementService;
use App\Support\Office;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CandidateController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $trade = (string) $request->query('trade', '');
        $passport = (string) $request->query('passport', '');
        if (! in_array($trade, Office::trades(), true)) {
            $trade = '';
        }
        if (! in_array($passport, ['ECR', 'ECNR', 'none'], true)) {
            $passport = '';
        }

        $query = Candidate::query()->orderBy('full_name');
        if ($q !== '') {
            $like = Office::like($q);
            $digits = Office::digits($q);
            $query->where(function ($builder) use ($like, $digits) {
                $builder->where('full_name', 'like', $like)
                    ->orWhere('father_name', 'like', $like)
                    ->orWhere('passport_no', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('whatsapp', 'like', $like);
                if (strlen($digits) >= 4) {
                    $digitLike = Office::like($digits);
                    $builder->orWhere('phone', 'like', $digitLike)->orWhere('whatsapp', 'like', $digitLike);
                }
            });
        }
        if ($trade !== '') {
            $query->where('trade', $trade);
        }
        if ($passport === 'none') {
            $query->where('passport_type', '');
        } elseif ($passport !== '') {
            $query->where('passport_type', $passport);
        }

        return view('candidates.index', [
            'candidates' => $query->limit(200)->get(),
            'q' => $q,
            'trade' => $trade,
            'passport' => $passport,
        ]);
    }

    public function create(): View
    {
        return view('candidates.form', ['candidate' => new Candidate(['state' => 'Punjab', 'experience_years' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->save($request, new Candidate);
    }

    public function show(Candidate $candidate): View
    {
        $candidate->load(['documents', 'followups.demand.employer']);
        $active = Placement::query()->with(['demand.employer', 'events.user'])->where('candidate_id', $candidate->id)->where('active', 1)->first();
        $history = Placement::query()->with('demand.employer')->where('candidate_id', $candidate->id)->orderByDesc('active')->latest('updated_at')->get();
        $docs = $candidate->documents->keyBy('doc_type');
        $openDemands = Demand::query()->with('employer')->where('status', 'open')->orderBy('trade')->get()->filter(
            fn (Demand $demand) => $demand->seatsTaken() < (int) $demand->seats
        );

        return view('candidates.show', [
            'candidate' => $candidate,
            'active' => $active,
            'history' => $history,
            'docs' => $docs,
            'checks' => Office::checks($candidate, $active, $active?->demand, $docs->all()),
            'openDemands' => $openDemands,
            'demands' => Demand::query()->with('employer')->orderBy('id')->limit(200)->get(),
            'followups' => $candidate->followups()->with('demand.employer')->orderByRaw('done_at is null desc')->orderBy('due_at')->limit(50)->get(),
        ]);
    }

    public function edit(Candidate $candidate): View
    {
        return view('candidates.form', ['candidate' => $candidate]);
    }

    public function update(Request $request, Candidate $candidate): RedirectResponse
    {
        return $this->save($request, $candidate);
    }

    public function assign(Request $request, Candidate $candidate, PlacementService $placements): RedirectResponse
    {
        $result = $placements->assign($candidate->id, (int) $request->input('demand_id'), (int) $request->user()->id, (string) $request->input('note', ''));

        return $this->assignmentRedirect($result, route('candidates.show', $candidate));
    }

    public function document(Request $request, Candidate $candidate, DocumentService $documents): RedirectResponse
    {
        $type = (string) $request->input('doc_type');
        $status = (string) $request->input('status');
        $expiry = trim((string) $request->input('expiry_date'));
        $errors = [];
        if (! isset(Office::documentTypes()[$type])) {
            $errors[] = 'Unknown document.';
        }
        if (! isset(Office::documentStatuses()[$status])) {
            $errors[] = 'Choose a document status.';
        }
        if ($expiry !== '' && ($expiry < '1990-01-01' || $expiry > '2050-12-31')) {
            $errors[] = 'Expiry date is not valid.';
        }
        if ($errors !== []) {
            return back()->with('form_errors', $errors);
        }
        $error = $documents->save($candidate->id, $type, $status, $expiry === '' ? null : $expiry, (string) $request->input('doc_notes', ''), $request->file('file'));
        if ($error) {
            return back()->with('status', $error)->with('status_type', 'danger');
        }
        $saved = Document::query()->where('candidate_id', $candidate->id)->where('doc_type', $type)->first();
        $name = trim((string) ($saved->original_name ?? ''));

        return back()->with('status', $name !== '' ? 'Saved. “'.$name.'” is shown on the '.Office::documentTypes()[$type].' card.' : 'Document saved.')->with('status_type', 'success');
    }

    public function followup(Request $request, Candidate $candidate, OfficeRecords $records): RedirectResponse
    {
        $due = trim((string) $request->input('due_at'));
        $error = $records->addFollowup($candidate->id, (int) $request->input('demand_id'), (string) $request->input('title'), $due === '' ? null : $due, (string) $request->input('followup_notes', ''), (int) $request->user()->id);
        if ($error) {
            return back()->with('form_errors', [$error])->withInput();
        }

        return back()->with('status', 'Follow-up added.')->with('status_type', 'success');
    }

    private function save(Request $request, Candidate $candidate): RedirectResponse
    {
        $phone = Office::digits((string) $request->input('phone'));
        $whatsappRaw = trim((string) $request->input('whatsapp'));
        $whatsapp = Office::digits($whatsappRaw);
        $passport = strtoupper((string) preg_replace('/\s+/', '', (string) $request->input('passport_no')));
        $yearsRaw = trim((string) $request->input('experience_years', '0'));
        $dob = trim((string) $request->input('dob'));
        $expiry = trim((string) $request->input('passport_expiry'));
        $errors = [];
        if (mb_strlen(trim((string) $request->input('full_name'))) < 2) {
            $errors[] = 'Enter the candidate’s full name.';
        }
        if (mb_strlen(trim((string) $request->input('father_name'))) < 2) {
            $errors[] = 'Enter the father’s name.';
        }
        if (! isset(Office::genders()[(string) $request->input('gender')])) {
            $errors[] = 'Choose a gender.';
        }
        if (strlen($phone) < 10 || strlen($phone) > 15) {
            $errors[] = 'Enter a phone number with 10 to 15 digits.';
        }
        if ($whatsappRaw !== '' && (strlen($whatsapp) < 10 || strlen($whatsapp) > 15)) {
            $errors[] = 'WhatsApp needs 10 to 15 digits, or leave it blank.';
        }
        if (! in_array((string) $request->input('trade'), Office::trades(), true)) {
            $errors[] = 'Choose a trade.';
        }
        if (preg_match('/^\d{1,2}(\.\d)?$/', $yearsRaw) !== 1 || (float) $yearsRaw > 60) {
            $errors[] = 'Experience must be a number of years, such as 2 or 2.5.';
        }
        if ($dob !== '' && ($dob > today()->toDateString() || $dob < '1940-01-01')) {
            $errors[] = 'Date of birth is not valid.';
        }
        if ($passport !== '' && preg_match('/^[A-Z0-9]{5,16}$/', $passport) !== 1) {
            $errors[] = 'Passport number should be 5 to 16 letters or digits.';
        }
        if ($expiry !== '' && ($expiry < '1990-01-01' || $expiry > '2050-12-31')) {
            $errors[] = 'Passport expiry is not valid.';
        }
        if (! in_array((string) $request->input('passport_type'), ['', 'ECR', 'ECNR'], true)) {
            $errors[] = 'Passport type is not valid.';
        }
        if ($errors !== []) {
            return back()->withInput()->with('form_errors', $errors);
        }

        $candidate->fill([
            'full_name' => trim((string) $request->input('full_name')),
            'father_name' => trim((string) $request->input('father_name')),
            'dob' => $dob === '' ? null : $dob,
            'gender' => (string) $request->input('gender'),
            'phone' => $phone,
            'whatsapp' => $whatsapp,
            'address' => trim((string) $request->input('address')),
            'district' => trim((string) $request->input('district')),
            'state' => trim((string) $request->input('state')) ?: 'Punjab',
            'trade' => (string) $request->input('trade'),
            'experience_years' => $yearsRaw,
            'licence_type' => trim((string) $request->input('licence_type')),
            'languages' => trim((string) $request->input('languages')),
            'passport_no' => $passport,
            'passport_expiry' => $expiry === '' ? null : $expiry,
            'passport_type' => (string) $request->input('passport_type'),
            'notes' => trim((string) $request->input('notes')) ?: null,
        ]);
        if (! $candidate->exists) {
            $candidate->created_by = $request->user()->id;
        }
        $candidate->save();

        $message = 'Candidate saved.';
        $type = 'success';
        if ($passport !== '') {
            $other = Candidate::query()->where('passport_no', $passport)->where('id', '<>', $candidate->id)->first();
            if ($other) {
                $message .= ' Another candidate, '.$other->full_name.', has this passport number.';
                $type = 'warning';
            }
        }

        return redirect()->route('candidates.show', $candidate)->with('status', $message)->with('status_type', $type);
    }

    private function assignmentRedirect(array $result, string $url): RedirectResponse
    {
        if ($result['error']) {
            return redirect($url)->with('status', $result['error'])->with('status_type', 'danger');
        }
        $message = 'Placement started.';
        if ($result['warnings'] !== []) {
            return redirect($url)->with('status', $message.' '.implode(' ', $result['warnings']))->with('status_type', 'warning');
        }

        return redirect($url)->with('status', $message)->with('status_type', 'success');
    }
}
