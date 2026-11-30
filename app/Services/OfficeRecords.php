<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\Demand;
use App\Models\Followup;
use App\Models\Receipt;
use App\Support\Office;
use DateTime;

class OfficeRecords
{
    public function addFollowup(?int $candidateId, ?int $demandId, string $title, ?string $due, string $notes, int $userId): ?string
    {
        $title = trim($title);
        if (mb_strlen($title) < 3 || mb_strlen($title) > 180) {
            return 'Write a follow-up title of at least 3 characters.';
        }
        if ($due === null || $due < '2000-01-01' || $due > '2040-12-31') {
            return 'Choose a valid due date.';
        }
        if ($candidateId !== null && $candidateId > 0 && ! Candidate::query()->whereKey($candidateId)->exists()) {
            return 'That candidate was not found.';
        }
        if ($demandId !== null && $demandId > 0 && ! Demand::query()->whereKey($demandId)->exists()) {
            return 'That demand was not found.';
        }

        Followup::query()->create([
            'candidate_id' => ($candidateId !== null && $candidateId > 0) ? $candidateId : null,
            'demand_id' => ($demandId !== null && $demandId > 0) ? $demandId : null,
            'title' => $title,
            'due_at' => $due,
            'user_id' => $userId,
            'notes' => mb_substr(trim($notes), 0, 500),
        ]);

        return null;
    }

    public function completeFollowup(int $id): ?string
    {
        $row = Followup::query()->find($id);
        if ($row === null) {
            return 'That follow-up was not found.';
        }
        if ($row->done_at !== null) {
            return 'That follow-up is already done.';
        }
        $row->update(['done_at' => now()]);

        return null;
    }

    public function addReceipt(int $demandId, string $party, ?int $candidateId, string $amount, string $currency, string $date, string $note, int $userId): ?string
    {
        if (! Demand::query()->whereKey($demandId)->exists()) {
            return 'Choose a demand.';
        }
        if (! in_array($party, ['employer', 'candidate'], true)) {
            return 'Choose who paid.';
        }
        if (! in_array($currency, Office::currencies(), true)) {
            return 'Choose a currency.';
        }
        if (preg_match('/^\d{1,8}(\.\d{1,2})?$/', $amount) !== 1 || (float) $amount <= 0) {
            return 'Enter an amount more than zero.';
        }
        $amount = number_format((float) $amount, 2, '.', '');
        $today = (new DateTime('today'))->format('Y-m-d');
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) !== 1 || $date > $today || $date < '2000-01-01') {
            return 'Received date cannot be in the future.';
        }
        if ($party === 'employer') {
            $candidateId = null;
        } elseif ($candidateId !== null && $candidateId > 0 && ! Candidate::query()->whereKey($candidateId)->exists()) {
            return 'That candidate was not found.';
        } else {
            $candidateId = ($candidateId !== null && $candidateId > 0) ? $candidateId : null;
        }

        Receipt::query()->create([
            'demand_id' => $demandId,
            'candidate_id' => $candidateId,
            'party' => $party,
            'amount' => $amount,
            'currency' => $currency,
            'received_on' => $date,
            'note' => mb_substr(trim($note), 0, 255),
            'user_id' => $userId,
        ]);

        return null;
    }
}
