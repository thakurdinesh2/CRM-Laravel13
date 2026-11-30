<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Demand;
use App\Models\Followup;
use App\Services\OfficeRecords;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FollowupController extends Controller
{
    public function index(Request $request): View
    {
        $filter = (string) $request->query('filter', 'open');
        if (! in_array($filter, ['open', 'done', 'all'], true)) {
            $filter = 'open';
        }
        $query = Followup::query()->with(['candidate', 'demand.employer'])->orderBy('due_at')->orderBy('id');
        if ($filter === 'open') {
            $query->whereNull('done_at');
        } elseif ($filter === 'done') {
            $query->whereNotNull('done_at');
        }

        return view('followups.index', [
            'followups' => $query->limit(200)->get(),
            'filter' => $filter,
            'candidates' => Candidate::query()->orderBy('full_name')->get(['id', 'full_name']),
            'demands' => Demand::query()->with('employer')->orderBy('id')->limit(200)->get(),
        ]);
    }

    public function store(Request $request, OfficeRecords $records): RedirectResponse
    {
        $due = trim((string) $request->input('due_at'));
        $error = $records->addFollowup((int) $request->input('candidate_id'), (int) $request->input('demand_id'), (string) $request->input('title'), $due === '' ? null : $due, (string) $request->input('notes', ''), (int) $request->user()->id);
        if ($error) {
            return back()->withInput()->with('form_errors', [$error]);
        }

        return back()->with('status', 'Follow-up added.')->with('status_type', 'success');
    }

    public function done(Followup $followup, OfficeRecords $records): RedirectResponse
    {
        $error = $records->completeFollowup($followup->id);

        return back()->with('status', $error ?? 'Follow-up marked done.')->with('status_type', $error ? 'danger' : 'success');
    }
}
