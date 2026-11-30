<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Demand;
use App\Models\Placement;
use App\Services\PlacementService;
use App\Support\Office;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlacementController extends Controller
{
    public function index(Request $request): View
    {
        $stage = (string) $request->query('stage', '');
        $query = Placement::query()->with(['candidate', 'demand.employer'])->latest('updated_at');
        if (isset(Office::stages()[$stage])) {
            $query->where('stage', $stage);
        } elseif ($stage !== 'all') {
            $query->where('active', 1);
            $stage = '';
        }

        $openDemands = Demand::query()->with('employer')->where('status', 'open')->orderBy('trade')->get()->filter(
            fn (Demand $demand) => $demand->seatsTaken() < (int) $demand->seats
        );

        return view('placements.index', [
            'placements' => $query->limit(200)->get(),
            'stage' => $stage,
            'openDemands' => $openDemands,
            'candidates' => Candidate::query()->whereDoesntHave('placements', fn ($q) => $q->where('active', 1))->orderBy('full_name')->get(['id', 'full_name', 'trade', 'phone']),
        ]);
    }

    public function store(Request $request, PlacementService $placements): RedirectResponse
    {
        $result = $placements->assign((int) $request->input('candidate_id'), (int) $request->input('demand_id'), (int) $request->user()->id, (string) $request->input('note', ''));
        if ($result['error']) {
            return back()->with('status', $result['error'])->with('status_type', 'danger');
        }
        $message = 'Placement started.'.($result['warnings'] === [] ? '' : ' '.implode(' ', $result['warnings']));

        return back()->with('status', $message)->with('status_type', $result['warnings'] === [] ? 'success' : 'warning');
    }

    public function move(Request $request, Placement $placement, PlacementService $placements): RedirectResponse
    {
        $result = $placements->move($placement->id, (string) $request->input('stage'), (string) $request->input('note', ''), (int) $request->user()->id);

        return back()->with('status', $result['error'] ?? 'Stage saved.')->with('status_type', $result['error'] ? 'danger' : 'success');
    }
}
