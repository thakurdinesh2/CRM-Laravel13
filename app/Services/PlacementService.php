<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\Demand;
use App\Models\Placement;
use App\Models\PlacementEvent;
use App\Support\Office;
use Illuminate\Support\Facades\DB;
use Throwable;

class PlacementService
{
    /**
     * @return array{error: ?string, warnings: list<string>}
     */
    public function assign(int $candidateId, int $demandId, int $userId, string $note): array
    {
        if ($candidateId < 1 || $demandId < 1) {
            return ['error' => 'Choose a candidate and an open demand.', 'warnings' => []];
        }

        try {
            return DB::transaction(function () use ($candidateId, $demandId, $userId, $note) {
                $candidate = Candidate::query()->whereKey($candidateId)->lockForUpdate()->first();
                if ($candidate === null) {
                    return ['error' => 'Candidate not found.', 'warnings' => []];
                }

                $demand = Demand::query()->with('employer')->whereKey($demandId)->lockForUpdate()->first();
                if ($demand === null) {
                    return ['error' => 'Demand not found.', 'warnings' => []];
                }
                if ($demand->status !== 'open') {
                    return ['error' => 'Only an open demand can take a new candidate.', 'warnings' => []];
                }
                if (Placement::query()->where('candidate_id', $candidateId)->where('active', 1)->lockForUpdate()->exists()) {
                    return ['error' => 'This candidate already has an active placement. Return, reject, or cancel it first.', 'warnings' => []];
                }
                $taken = Placement::query()->where('demand_id', $demandId)->where('active', 1)->count();
                if ($taken >= (int) $demand->seats) {
                    return ['error' => 'All seats on this demand are taken. Raise the seat count or cancel a placement first.', 'warnings' => []];
                }

                $note = mb_substr(trim($note), 0, 500);
                if ($note === '') {
                    $note = 'Placement opened.';
                }

                $placement = Placement::query()
                    ->where('candidate_id', $candidateId)
                    ->where('demand_id', $demandId)
                    ->lockForUpdate()
                    ->first();
                if ($placement === null) {
                    $placement = Placement::query()->create([
                        'candidate_id' => $candidateId,
                        'demand_id' => $demandId,
                        'stage' => 'registered',
                        'active' => true,
                        'created_by' => $userId,
                    ]);
                } else {
                    $placement->update(['stage' => 'registered', 'active' => true]);
                }

                PlacementEvent::query()->create([
                    'placement_id' => $placement->id,
                    'stage' => 'registered',
                    'note' => $note,
                    'user_id' => $userId,
                ]);
                $candidate->touch();

                return [
                    'error' => null,
                    'warnings' => Office::checks($candidate, null, $demand, []),
                ];
            });
        } catch (Throwable) {
            return ['error' => 'Could not start the placement.', 'warnings' => []];
        }
    }

    /**
     * @return array{error: ?string}
     */
    public function move(int $placementId, string $stage, string $note, int $userId): array
    {
        if ($placementId < 1 || ! isset(Office::stages()[$stage])) {
            return ['error' => 'Choose a valid stage.'];
        }
        $note = mb_substr(trim($note), 0, 500);

        try {
            return DB::transaction(function () use ($placementId, $stage, $note, $userId) {
                $preview = Placement::query()->find($placementId);
                if ($preview === null) {
                    return ['error' => 'Placement not found.'];
                }
                Candidate::query()->whereKey($preview->candidate_id)->lockForUpdate()->first();
                $placement = Placement::query()->whereKey($placementId)->lockForUpdate()->first();
                if ($placement === null) {
                    return ['error' => 'Placement not found.'];
                }
                if ($placement->stage === $stage && $note === '') {
                    return ['error' => 'Choose a new stage or write a note.'];
                }

                $willBeActive = ! Office::isTerminal($stage);
                if ($willBeActive && Placement::query()
                    ->where('candidate_id', $placement->candidate_id)
                    ->where('active', 1)
                    ->where('id', '<>', $placementId)
                    ->lockForUpdate()
                    ->exists()) {
                    return ['error' => 'This candidate already has another active placement.'];
                }
                if ($willBeActive && ! $placement->active) {
                    $demand = Demand::query()->whereKey($placement->demand_id)->lockForUpdate()->first();
                    $taken = Placement::query()
                        ->where('demand_id', $placement->demand_id)
                        ->where('active', 1)
                        ->where('id', '<>', $placementId)
                        ->count();
                    if ($demand === null || $taken >= (int) $demand->seats) {
                        return ['error' => 'All seats on this demand are taken.'];
                    }
                }

                $placement->update(['stage' => $stage, 'active' => $willBeActive]);
                PlacementEvent::query()->create([
                    'placement_id' => $placement->id,
                    'stage' => $stage,
                    'note' => $note !== '' ? $note : 'Stage set to '.Office::stageLabel($stage).'.',
                    'user_id' => $userId,
                ]);
                Candidate::query()->whereKey($placement->candidate_id)->first()?->touch();

                return ['error' => null];
            });
        } catch (Throwable) {
            return ['error' => 'Could not update the stage.'];
        }
    }
}
