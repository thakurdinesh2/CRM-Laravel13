<?php

namespace App\Support;

use App\Models\Candidate;
use App\Models\Demand;
use DateTime;

class Office
{
    public static function trades(): array
    {
        return ['Security Guard', 'Light Vehicle Driver', 'Heavy Vehicle Driver', 'Helper', 'Mason', 'Electrician', 'Plumber', 'Cook', 'Cleaner', 'Other'];
    }

    public static function countries(): array
    {
        return ['UAE', 'Saudi Arabia', 'Qatar', 'Kuwait', 'Oman', 'Bahrain'];
    }

    public static function currencies(): array
    {
        return ['AED', 'SAR', 'QAR', 'KWD', 'OMR', 'BHD', 'INR'];
    }

    public static function genders(): array
    {
        return ['male' => 'Male', 'female' => 'Female', 'other' => 'Other'];
    }

    public static function stages(): array
    {
        return [
            'registered' => 'Registered',
            'screening' => 'Screening',
            'shortlisted' => 'Shortlisted',
            'interview' => 'Interview',
            'selected' => 'Selected',
            'medical' => 'Medical',
            'contract' => 'Contract',
            'visa' => 'Visa',
            'emigration' => 'Emigration',
            'travel' => 'Travel',
            'deployed' => 'Deployed',
            'returned' => 'Returned',
            'rejected' => 'Rejected',
            'cancelled' => 'Cancelled',
        ];
    }

    public static function pipeline(): array
    {
        return ['registered', 'screening', 'shortlisted', 'interview', 'selected', 'medical', 'contract', 'visa', 'emigration', 'travel', 'deployed'];
    }

    public static function demandStatuses(): array
    {
        return ['open' => 'Open', 'on_hold' => 'On hold', 'filled' => 'Filled', 'closed' => 'Closed'];
    }

    public static function documentTypes(): array
    {
        return [
            'passport' => 'Passport',
            'photo' => 'Photo',
            'medical' => 'Medical (GAMCA)',
            'pcc' => 'Police clearance',
            'offer' => 'Offer letter',
            'contract' => 'Contract',
            'visa' => 'Visa',
            'insurance' => 'Insurance',
        ];
    }

    public static function documentStatuses(): array
    {
        return ['missing' => 'Missing', 'received' => 'Received', 'verified' => 'Verified'];
    }

    public static function stageLabel(string $stage): string
    {
        return self::stages()[$stage] ?? $stage;
    }

    public static function isTerminal(string $stage): bool
    {
        return in_array($stage, ['rejected', 'cancelled', 'returned'], true);
    }

    public static function stageRank(string $stage): int
    {
        $index = array_search($stage, self::pipeline(), true);
        if ($index === false) {
            return $stage === 'returned' ? count(self::pipeline()) : -1;
        }

        return (int) $index;
    }

    public static function date(?string $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }
        $dt = DateTime::createFromFormat('!Y-m-d', substr($value, 0, 10));

        return $dt instanceof DateTime ? $dt->format('d-m-Y') : '—';
    }

    public static function when(?string $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }
        $dt = DateTime::createFromFormat('Y-m-d H:i:s', substr($value, 0, 19));

        return $dt instanceof DateTime ? $dt->format('d-m-Y H:i') : '—';
    }

    public static function dateClass(?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }
        $day = substr($value, 0, 10);
        $today = (new DateTime('today'))->format('Y-m-d');
        $soon = (new DateTime('today +90 days'))->format('Y-m-d');
        if ($day < $today) {
            return 'date-overdue';
        }
        if ($day <= $soon) {
            return 'date-soon';
        }

        return '';
    }

    public static function money(mixed $amount, string $currency): string
    {
        $code = preg_match('/^[A-Z]{3}$/', $currency) === 1 ? $currency : '';

        return trim($code.' '.number_format((float) $amount, 2));
    }

    public static function years(mixed $value): string
    {
        $number = (float) $value;
        $text = abs($number - round($number)) < 0.001
            ? (string) (int) round($number)
            : number_format($number, 1, '.', '');

        return $text.((float) $text === 1.0 ? ' year' : ' years');
    }

    public static function yearsInput(mixed $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }
        $number = (float) $value;
        if (abs($number) < 0.001) {
            return '0';
        }
        if (abs($number - round($number)) < 0.001) {
            return (string) (int) round($number);
        }

        return number_format($number, 1, '.', '');
    }

    public static function age(?string $dob): ?int
    {
        if ($dob === null || $dob === '') {
            return null;
        }
        $born = DateTime::createFromFormat('!Y-m-d', substr($dob, 0, 10));
        if (! $born instanceof DateTime) {
            return null;
        }

        return (int) $born->diff(new DateTime('today'))->y;
    }

    public static function ageRange(mixed $min, mixed $max): string
    {
        $hasMin = $min !== null && $min !== '';
        $hasMax = $max !== null && $max !== '';
        if (! $hasMin && ! $hasMax) {
            return 'Any age';
        }
        if ($hasMin && $hasMax) {
            return (int) $min.'–'.(int) $max;
        }

        return $hasMin ? ((int) $min.'+') : ('Up to '.(int) $max);
    }

    public static function amenities(Demand $demand): string
    {
        $parts = [];
        if ($demand->food_provided) {
            $parts[] = 'Food';
        }
        if ($demand->accommodation_provided) {
            $parts[] = 'Stay';
        }

        return $parts === [] ? 'Not included' : implode(' and ', $parts);
    }

    public static function phone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            return '+91 '.substr($digits, 2, 5).' '.substr($digits, 7);
        }
        if (strlen($digits) === 10) {
            return substr($digits, 0, 5).' '.substr($digits, 5);
        }

        return $digits !== '' ? $digits : $phone;
    }

    public static function international(string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (strlen($digits) === 10) {
            $digits = '91'.$digits;
        }
        if (strlen($digits) < 11 || strlen($digits) > 15) {
            return null;
        }

        return $digits;
    }

    public static function digits(string $value): string
    {
        return preg_replace('/\D+/', '', $value) ?? '';
    }

    public static function like(string $value): string
    {
        $value = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);

        return '%'.$value.'%';
    }

    /**
     * @param  array<string, mixed>  $docs  keyed by doc type
     * @return list<string>
     */
    public static function checks(Candidate $candidate, ?object $placement, ?Demand $demand, array $docs): array
    {
        $checks = [];
        $passport = trim((string) $candidate->passport_no);
        if ($passport === '') {
            $checks[] = 'Passport number is not on file.';
        }
        $expiry = $candidate->passport_expiry?->format('Y-m-d');
        $today = (new DateTime('today'))->format('Y-m-d');
        $soon = (new DateTime('today +6 months'))->format('Y-m-d');
        if ($expiry) {
            if ($expiry < $today) {
                $checks[] = 'Passport is expired.';
            } elseif ($expiry < $soon) {
                $checks[] = 'Passport expires within 6 months.';
            }
        } elseif ($passport !== '') {
            $checks[] = 'Passport expiry is not on file.';
        }
        if ($candidate->passport_type === '' && $passport !== '') {
            $checks[] = 'Passport type, ECR or ECNR, is not set.';
        } elseif ($candidate->passport_type === 'ECR') {
            $checks[] = 'ECR passport. Mark Emigration only after eMigrate or PGE clearance is done.';
        }

        if ($demand !== null) {
            $age = self::age($candidate->dob?->format('Y-m-d'));
            if ($age !== null) {
                if ($demand->age_min !== null && $age < (int) $demand->age_min) {
                    $checks[] = 'Age is below this demand.';
                }
                if ($demand->age_max !== null && $age > (int) $demand->age_max) {
                    $checks[] = 'Age is above this demand.';
                }
            }
            if ((float) $candidate->experience_years < (float) $demand->experience_min) {
                $checks[] = 'Experience is below this demand.';
            }
        }

        foreach (['medical' => 'Medical', 'visa' => 'Visa', 'insurance' => 'Insurance'] as $type => $label) {
            $docExpiry = $docs[$type]->expiry_date ?? null;
            $docDay = $docExpiry ? substr((string) $docExpiry, 0, 10) : null;
            if ($docDay && $docDay < $today) {
                $checks[] = $label.' is expired.';
            }
        }

        if ($placement && (int) $placement->active === 1) {
            $rank = self::stageRank((string) $placement->stage);
            if ($rank >= self::stageRank('medical') && (($docs['medical']->status ?? 'missing') === 'missing')) {
                $checks[] = 'GAMCA medical is not on file.';
            }
            if ($rank >= self::stageRank('visa') && (($docs['visa']->status ?? 'missing') === 'missing')) {
                $checks[] = 'Visa is not on file.';
            }
        }

        return array_values(array_unique($checks));
    }
}
