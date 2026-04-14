<?php

namespace App\Services;

use App\Models\PostPackage;
use App\Models\DiscountProgram;
use App\Models\DiscountTier;

class PostPricingService
{
    /**
     * Tính giá sau khi áp dụng discount
     * 
     * @param PostPackage $package
     * @param int $days Số ngày đăng
     * @param DiscountProgram|null $discountProgram
     * @return array ['base_price', 'discount_percent', 'discount_amount', 'final_price', 'tier']
     */
    public function calculatePrice(PostPackage $package, int $days, ?DiscountProgram $discountProgram = null): array
    {
        $basePrice = (float) $package->price * $days; // Giá gốc = giá/ngày * số ngày
        
        // Nếu không có discount program, trả về giá gốc
        if (!$discountProgram || !$discountProgram->is_active) {
            return [
                'base_price' => $basePrice,
                'discount_percent' => 0,
                'discount_amount' => 0,
                'final_price' => $basePrice,
                'tier' => null,
            ];
        }

        // Lấy tier phù hợp
        $tier = $discountProgram->getTierForDays($days);
        
        if (!$tier) {
            return [
                'base_price' => $basePrice,
                'discount_percent' => 0,
                'discount_amount' => 0,
                'final_price' => $basePrice,
                'tier' => null,
            ];
        }

        $discountPercent = (float) $tier->discount_percent;
        $discountAmount = $basePrice * ($discountPercent / 100);
        $finalPrice = $basePrice - $discountAmount;

        return [
            'base_price' => $basePrice,
            'discount_percent' => $discountPercent,
            'discount_amount' => $discountAmount,
            'final_price' => $finalPrice,
            'tier' => $tier,
        ];
    }

    /**
     * Lấy danh sách các tier options để hiển thị
     */
    public function getTierOptions(?DiscountProgram $discountProgram = null): array
    {
        if (!$discountProgram || !$discountProgram->is_active) {
            return [];
        }

        return $discountProgram->tiers->map(function ($tier) {
            return [
                'days' => $tier->days,
                'label' => $tier->getDisplayLabel(),
                'discount_percent' => $tier->discount_percent,
            ];
        })->toArray();
    }

    /**
     * Format giá để hiển thị
     */
    public function formatPrice(float $price): string
    {
        return \App\Helpers\Number::formatCurrency($price);
    }
}

