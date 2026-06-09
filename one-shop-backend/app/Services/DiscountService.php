<?php

namespace App\Services;

use App\Models\DemoUser;
use App\Models\DiscountFormula;
use App\Models\DiscountRule;
use App\Models\Offer;
use App\Models\Product;
use App\Models\UserSegment;

class DiscountService
{
    public function computePrice(Product $product, ?DemoUser $user = null): array
    {
        $basePrice = (float) $product->base_price;
        $planDiscount = 0;
        $loyaltyDiscount = 0;
        $offerDiscount = 0;
        $accountDiscount = 0;

        if ($user) {
            $segment = UserSegment::where('slug', $user->plan_type)->first();

            if ($segment) {
                // Plan + loyalty come from the formula bound to the plan segment.
                $formula = DiscountFormula::where('segment_id', $segment->id)
                    ->where('is_active', true)
                    ->first();

                if ($formula) {
                    $formulaTotal    = $formula->calculate($user->loyalty_months);
                    $planDiscount    = (float) $formula->base_percentage;
                    $loyaltyDiscount = max(0, $formulaTotal - $planDiscount);
                }

                $offerDiscount = $this->getOfferDiscount($product, $segment->id, $user);
            }

            // Account-type discount: matches the user's account_type ('personal'/'business')
            // against a UserSegment of the same slug. The percent is set in the admin
            // "Llogarite" section and replaces the old per-product 'zbritje manuale'.
            $accountType = $user->account_type ?? 'personal';
            $accountSegment = UserSegment::where('slug', $accountType)->first();
            if ($accountSegment) {
                $accountDiscount = (float) ($accountSegment->account_discount_percent ?? 0);
            }
        }

        $totalDiscountPercent = $planDiscount + $loyaltyDiscount + $offerDiscount + $accountDiscount;
        $totalDiscountPercent = min($totalDiscountPercent, 50);

        $finalPrice = $basePrice - ($basePrice * $totalDiscountPercent / 100);

        return [
            'base_price' => $basePrice,
            'final_price' => round($finalPrice, 2),
            'discount_percent' => round($totalDiscountPercent, 2),
            'plan_discount' => round($planDiscount, 2),
            'loyalty_discount' => round($loyaltyDiscount, 2),
            'offer_discount' => round($offerDiscount, 2),
            'account_discount' => round($accountDiscount, 2),
        ];
    }

    private function getPlanBaseDiscount(int $segmentId): float
    {
        $rule = DiscountRule::where('segment_id', $segmentId)
            ->where('is_active', true)
            ->where('min_loyalty_months', 0)
            ->orderBy('discount_percentage', 'desc')
            ->first();

        return $rule ? (float) $rule->discount_percentage : 0;
    }

    private function getLoyaltyBonus(int $segmentId, int $loyaltyMonths): float
    {
        $rule = DiscountRule::where('segment_id', $segmentId)
            ->where('is_active', true)
            ->where('min_loyalty_months', '>', 0)
            ->where('min_loyalty_months', '<=', $loyaltyMonths)
            ->orderBy('min_loyalty_months', 'desc')
            ->first();

        return $rule ? (float) $rule->loyalty_bonus_percentage : 0;
    }

    private function getOfferDiscount(Product $product, ?int $segmentId, ?DemoUser $user = null): float
    {
        $offers = Offer::where('product_id', $product->id)
            ->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->orderBy('custom_discount', 'desc')
            ->get();

        foreach ($offers as $offer) {
            if ($offer->appliesToUser($user)) {
                return (float) $offer->custom_discount;
            }
        }

        return 0;
    }
}
