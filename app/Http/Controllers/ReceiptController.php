<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Demand;
use App\Models\Receipt;
use App\Services\OfficeRecords;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReceiptController extends Controller
{
    public function index(): View
    {
        return view('receipts.index', [
            'receipts' => Receipt::query()->with(['demand.employer', 'candidate', 'user'])->orderByDesc('received_on')->orderByDesc('id')->limit(200)->get(),
            'demands' => Demand::query()->with('employer')->orderByDesc('id')->limit(200)->get(),
            'candidates' => Candidate::query()->orderBy('full_name')->get(['id', 'full_name']),
        ]);
    }

    public function store(Request $request, OfficeRecords $records): RedirectResponse
    {
        $error = $records->addReceipt(
            (int) $request->input('demand_id'),
            (string) $request->input('party'),
            (int) $request->input('candidate_id'),
            trim((string) $request->input('amount')),
            (string) $request->input('currency'),
            trim((string) $request->input('received_on')),
            (string) $request->input('note', ''),
            (int) $request->user()->id
        );

        return back()->with('status', $error ?? 'Receipt recorded.')->with('status_type', $error ? 'danger' : 'success')->withInput($error ? $request->except('amount') : []);
    }
}
