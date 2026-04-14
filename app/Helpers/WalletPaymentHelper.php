<?php

namespace App\Helpers;

use App\Models\WalletTransaction;

class WalletPaymentHelper
{
    /**
     * Tạo object giống Order để tương thích với Payment Controllers
     */
    public static function createOrderLikeObject(WalletTransaction $transaction)
    {
        // Tạo code từ transaction ID
        $code = 'WALLET_' . str_pad($transaction->id, 10, '0', STR_PAD_LEFT);
        
        // Update transaction code nếu chưa có
        if (empty($transaction->payment_code)) {
            $transaction->update(['payment_code' => $code]);
        }
        
        // Tạo object giống Order
        $orderLike = (object) [
            'code' => $code,
            'total' => $transaction->amount,
            'note' => $transaction->description ?? 'Nạp tiền vào ví',
            'id' => $transaction->id,
            'payment_status' => $transaction->status === 'completed' ? 1 : 0,
        ];
        
        return $orderLike;
    }
}

