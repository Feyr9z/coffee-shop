<?php

namespace App\Services;

use App\Models\User;
use App\Models\Table;
use Carbon\Carbon;

class ReservationDepositService
{
    // Base deposit amount for regular tables
    private const BASE_DEPOSIT = 50000; // IDR 50,000

    // Additional deposit for peak times (weekends and holidays)
    private const PEAK_ADDITIONAL = 25000; // IDR 25,000

    // Additional deposit per person for large groups (6+ people)
    private const PER_PERSON_LARGE_GROUP = 10000; // IDR 10,000

    public function calculateDeposit(Table $table, User $user, Carbon $reservationDateTime, int $guests): array
    {
        $baseAmount = self::BASE_DEPOSIT;
        $adjustments = [];
        $finalAmount = $baseAmount;

        // Check for peak time (weekends)
        if ($reservationDateTime->isWeekend()) {
            $finalAmount += self::PEAK_ADDITIONAL;
            $adjustments[] = [
                'reason' => 'Weekend reservation',
                'amount' => self::PEAK_ADDITIONAL
            ];
        }

        // Large group adjustment (6 or more guests)
        if ($guests >= 6) {
            $largeGroupFee = ($guests - 5) * self::PER_PERSON_LARGE_GROUP;
            $finalAmount += $largeGroupFee;
            $adjustments[] = [
                'reason' => 'Large group ('. $guests .' guests)',
                'amount' => $largeGroupFee
            ];
        }

        // Apply membership discounts
        $discountPercentage = $this->getMembershipDiscountPercentage($user);
        if ($discountPercentage > 0) {
            $discountAmount = ($finalAmount * $discountPercentage) / 100;
            $finalAmount -= $discountAmount;
            $adjustments[] = [
                'reason' => ucfirst($user->membership_level) . ' member discount (' . $discountPercentage . '%)',
                'amount' => -$discountAmount
            ];
        }

        return [
            'base_amount' => $baseAmount,
            'final_amount' => round($finalAmount), // Round to whole number
            'adjustments' => $adjustments,
            'refundable_until' => $reservationDateTime->copy()->subHours(24),
            'membership_level' => ucfirst($user->membership_level)
        ];
    }

    private function getMembershipDiscountPercentage(User $user): int
    {
        return match($user->membership_level) {
            'bronze' => 5,
            'silver' => 10,
            'gold' => 15,
            'platinum' => 20,
            default => 0
        };
    }
}
