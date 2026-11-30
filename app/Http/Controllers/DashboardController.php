<?php

namespace App\Http\Controllers;

use App\Models\Followup;
use App\Models\PlacementEvent;
use App\Services\OfficeRecords;
use App\Support\Office;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, OfficeRecords $records): View|RedirectResponse
    {
        if ($request->isMethod('post')) {
            $error = $records->completeFollowup((int) $request->input('id'));

            return back()->with('status', $error ?? 'Follow-up marked done.')->with('status_type', $error ? 'danger' : 'success');
        }

        $monthStart = now()->startOfMonth();
        $monthEnd = now()->startOfMonth()->addMonth();
        $stageCounts = array_fill_keys(array_keys(Office::stages()), 0);
        foreach (DB::table('placements')->selectRaw('stage, COUNT(*) as total')->groupBy('stage')->get() as $row) {
            $stageCounts[(string) $row->stage] = (int) $row->total;
        }

        $expiring = [];
        foreach (DB::table('candidates')->select('id', 'full_name', 'passport_expiry')->whereNotNull('passport_expiry')->where('passport_expiry', '<=', now()->addDays(90)->toDateString())->get() as $row) {
            $expiring[] = ['kind' => 'Passport', 'candidate_id' => (int) $row->id, 'full_name' => (string) $row->full_name, 'expiry' => substr((string) $row->passport_expiry, 0, 10)];
        }
        foreach (DB::table('documents as d')->join('candidates as c', 'c.id', '=', 'd.candidate_id')->select('d.doc_type', 'd.expiry_date', 'c.id as candidate_id', 'c.full_name')->whereIn('d.doc_type', ['medical', 'visa'])->whereNotNull('d.expiry_date')->where('d.expiry_date', '<=', now()->addDays(90)->toDateString())->get() as $row) {
            $expiring[] = ['kind' => $row->doc_type === 'medical' ? 'Medical' : 'Visa', 'candidate_id' => (int) $row->candidate_id, 'full_name' => (string) $row->full_name, 'expiry' => substr((string) $row->expiry_date, 0, 10)];
        }
        usort($expiring, fn (array $a, array $b) => $a['expiry'] <=> $b['expiry']);

        return view('dashboard', [
            'openDemands' => DB::table('demands')->where('status', 'open')->count(),
            'activePlacements' => DB::table('placements')->where('active', 1)->count(),
            'deployedMonth' => PlacementEvent::query()->where('stage', 'deployed')->where('created_at', '>=', $monthStart)->where('created_at', '<', $monthEnd)->distinct('placement_id')->count('placement_id'),
            'dueToday' => Followup::query()->whereNull('done_at')->whereDate('due_at', today())->count(),
            'stageCounts' => $stageCounts,
            'expiring' => array_slice($expiring, 0, 50),
            'followups' => Followup::query()->with(['candidate', 'demand.employer'])->whereNull('done_at')->whereDate('due_at', '<=', today())->orderBy('due_at')->orderBy('id')->limit(20)->get(),
            'recent' => PlacementEvent::query()->with(['user', 'placement.candidate', 'placement.demand'])->latest('id')->limit(8)->get(),
        ]);
    }
}
