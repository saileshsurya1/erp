<?php
/**
 * Shared EMI schedule calculation and date validation helpers for Rent module.
 */

if (!function_exists('rentAddMonthsClamped')) {
    /**
     * Add $months to a DateTimeImmutable while clamping the day to the target month's last day.
     */
    function rentAddMonthsClamped(DateTimeImmutable $date, int $months): DateTimeImmutable
    {
        $year = (int)$date->format('Y');
        $monthIndex = (int)$date->format('n') - 1 + $months;
        $day = (int)$date->format('j');

        $targetYear = $year + (int)floor($monthIndex / 12);
        $targetMonth = (($monthIndex % 12) + 12) % 12 + 1;
        $firstOfTarget = new DateTimeImmutable(sprintf('%04d-%02d-01', $targetYear, $targetMonth));
        $lastDay = (int)$firstOfTarget->format('t');

        return new DateTimeImmutable(sprintf('%04d-%02d-%02d', $targetYear, $targetMonth, min($day, $lastDay)));
    }
}

if (!function_exists('rentParseYmd')) {
    /**
     * Strictly parse a YYYY-MM-DD date string. Returns null if invalid.
     */
    function rentParseYmd(string $dateStr): ?DateTimeImmutable
    {
        $dateStr = trim($dateStr);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateStr)) {
            return null;
        }
        $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $dateStr);
        $errors = DateTimeImmutable::getLastErrors();
        if ($dt === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            return null;
        }
        return $dt;
    }
}

if (!function_exists('rentGetExpectedPaymentStartDate')) {
    /**
     * Compute the expected Payment Start From date (Y-m-d) based on Rent Start Date and Payment Mode.
     */
    function rentGetExpectedPaymentStartDate(string $rentStartDt, string $payMode): ?string
    {
        $start = rentParseYmd($rentStartDt);
        if ($start === null) {
            return null;
        }

        switch (trim($payMode)) {
            case 'Hour':
            case 'Day':
                return $start->modify('+1 day')->format('Y-m-d');
            case 'Week':
                return $start->modify('+7 days')->format('Y-m-d');
            case 'Month':
                return rentAddMonthsClamped($start, 1)->format('Y-m-d');
            case 'Quarterly':
                return rentAddMonthsClamped($start, 3)->format('Y-m-d');
            case 'Half Yearly':
                return rentAddMonthsClamped($start, 6)->format('Y-m-d');
            case 'Annually':
                return rentAddMonthsClamped($start, 12)->format('Y-m-d');
            default:
                return null;
        }
    }
}

if (!function_exists('rentValidateDates')) {
    /**
     * Validate Rent Start Date, Rent End Date, and Payment Start From date.
     * Returns null when valid, or an error message string when invalid.
     */
    function rentValidateDates(string $rentStartDt, string $rentEndDt, string $pymntDt, string $payMode = '', ?string $today = null): ?string
    {
        $start = rentParseYmd($rentStartDt);
        if ($start === null) {
            return 'Please select a valid Rent Start Date.';
        }

        $end = rentParseYmd($rentEndDt);
        if ($end === null) {
            return 'Please select a valid Rent End Date.';
        }

        $payment = rentParseYmd($pymntDt);
        if ($payment === null) {
            return 'Please select a valid Payment Start From Date.';
        }

        $todayDt = $today !== null ? rentParseYmd($today) : new DateTimeImmutable(date('Y-m-d'));
        if ($todayDt === null) {
            $todayDt = new DateTimeImmutable(date('Y-m-d'));
        }

        if ($end < $todayDt) {
            return 'Rent End Date cannot be in the past.';
        }

        if ($start >= $end) {
            return 'Rent Start Date must be before Rent End Date.';
        }

        if ($payment < $start) {
            return 'Payment Start From Date cannot be before Rent Start Date.';
        }

        if ($payment > $end) {
            return 'Payment Start From Date must be within Rent Start Date and Rent End Date.';
        }

        $payMode = trim($payMode);
        if ($payMode !== '') {
            $expected = rentGetExpectedPaymentStartDate($rentStartDt, $payMode);
            if ($expected !== null) {
                $expectedDt = rentParseYmd($expected);
                if ($expectedDt !== null && $expectedDt > $end) {
                    return "For $payMode payment mode, Payment Start From Date ($expected) exceeds Rent End Date. Please extend Rent End Date.";
                }
                if ($payment->format('Y-m-d') !== $expected) {
                    return "For $payMode payment mode, Payment Start From Date should be $expected.";
                }
            }
        }

        return null;
    }
}

if (!function_exists('rentGenerateEmiSchedule')) {
    /**
     * Calculate the number of EMIs from Rent Start Date to Rent End Date according to Payment Mode,
     * and build the EMI schedule starting from Payment Start From date.
     *
     * @return array{months: string[], emis: array<int, array{day: string, month: string, year: string, payment_date: string}>}
     */
    function rentGenerateEmiSchedule(string $rentStartDt, string $rentEndDt, string $pymntDt, string $payMode): array
    {
        $rentStart = rentParseYmd($rentStartDt);
        $rentEnd = rentParseYmd($rentEndDt);
        $payStart = rentParseYmd($pymntDt);

        if ($rentStart === null || $rentEnd === null || $payStart === null) {
            return ['months' => [], 'emis' => []];
        }

        $unit = 'months';
        $step = 1;
        switch (trim($payMode)) {
            case 'Hour':
            case 'Day':
                $unit = 'days';
                $step = 1;
                break;
            case 'Week':
                $unit = 'days';
                $step = 7;
                break;
            case 'Month':
                $unit = 'months';
                $step = 1;
                break;
            case 'Quarterly':
                $unit = 'months';
                $step = 3;
                break;
            case 'Half Yearly':
                $unit = 'months';
                $step = 6;
                break;
            case 'Annually':
                $unit = 'months';
                $step = 12;
                break;
        }

        $emiCount = 0;
        while (true) {
            $periodDate = ($unit === 'months')
                ? rentAddMonthsClamped($rentStart, $emiCount * $step)
                : $rentStart->modify('+' . ($emiCount * $step) . ' days');

            if ($periodDate >= $rentEnd) {
                break;
            }
            $emiCount++;
        }

        if ($emiCount < 1) {
            $emiCount = 1;
        }

        $months = [];
        $emis = [];
        for ($k = 0; $k < $emiCount; $k++) {
            $emiDate = ($unit === 'months')
                ? rentAddMonthsClamped($payStart, $k * $step)
                : $payStart->modify('+' . ($k * $step) . ' days');

            $months[] = $emiDate->format('m-Y');
            $emis[] = [
                'day'          => $emiDate->format('d'),
                'month'        => $emiDate->format('m'),
                'year'         => $emiDate->format('Y'),
                'payment_date' => $emiDate->format('Y-m-d'),
            ];
        }

        return [
            'months' => array_values(array_unique($months)),
            'emis'   => $emis,
        ];
    }
}
