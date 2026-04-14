<?php

namespace App\Services;

use App\Models\WalletTransaction;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

/**
 * Service xử lý thanh toán thống nhất cho tất cả payment gateways
 * 
 * Hỗ trợ:
 * - MoMo: Ví điện tử
 * - ZaloPay: Ví điện tử
 * - VNPay: Thẻ ATM/QR
 * - Bank Transfer: Chuyển khoản ngân hàng
 * 
 * @package App\Services
 */
class PaymentService
{
    /**
     * Tạo thanh toán cho wallet deposit
     * 
     * @param WalletTransaction $transaction
     * @param string $paymentMethod momo|zalopay|vnpay|bank
     * @return array ['success' => bool, 'payment_url' => string|null, 'qr_code' => string|null, 'message' => string]
     */
    public function createWalletDeposit(WalletTransaction $transaction, string $paymentMethod): array
    {
        // Tạo payment code dựa trên reference_type
        if ($transaction->reference_type === 'company_upgrade') {
            $paymentCode = 'UPGRADE_' . str_pad($transaction->id, 10, '0', STR_PAD_LEFT);
        } else {
            $paymentCode = 'WALLET_' . str_pad($transaction->id, 10, '0', STR_PAD_LEFT);
        }
        $transaction->update(['payment_code' => $paymentCode]);
        
        switch ($paymentMethod) {
            case 'momo':
                return $this->createMomoPayment($transaction, $paymentCode);
            case 'zalopay':
                return $this->createZaloPayPayment($transaction, $paymentCode);
            case 'vnpay':
                return $this->createVNPayPayment($transaction, $paymentCode);
            case 'bank':
                return $this->createBankTransfer($transaction, $paymentCode);
            default:
                return [
                    'success' => false,
                    'message' => 'Phương thức thanh toán không được hỗ trợ',
                ];
        }
    }
    
    /**
     * Tạo thanh toán MoMo
     */
    private function createMomoPayment(WalletTransaction $transaction, string $paymentCode): array
    {
        try {
            $endpoint = config('payment.momo.endpoint_create');
            $partnerCode = config('payment.momo.partner_code');
            $accessKey = config('payment.momo.access_key');
            $secretKey = config('payment.momo.secret_key');
            
            $amount = (int) $transaction->amount;
            
            // Xác định orderInfo và callback URL dựa trên reference_type
            if ($transaction->reference_type === 'company_upgrade') {
                $orderInfo = config('app.name') . ' - Nâng cấp DN Vàng #' . $paymentCode;
                $redirectUrl = route('user.wallet.payment.momo.callback');
            } else {
                $orderInfo = config('app.name') . ' - Nạp tiền vào ví #' . $paymentCode;
                $redirectUrl = route('user.wallet.payment.momo.callback');
            }
            
            $orderId = $paymentCode;
            $ipnUrl = route('api.payment.momo.ipn');
            $extraData = '';
            $requestId = time() . '_' . $transaction->id;
            $requestType = 'captureWallet';
            
            // Build signature
            $rawHash = "accessKey={$accessKey}&amount={$amount}&extraData={$extraData}&ipnUrl={$ipnUrl}&orderId={$orderId}&orderInfo={$orderInfo}&partnerCode={$partnerCode}&redirectUrl={$redirectUrl}&requestId={$requestId}&requestType={$requestType}";
            $signature = hash_hmac('sha256', $rawHash, $secretKey);
            
            $data = [
                'partnerCode' => $partnerCode,
                'partnerName' => config('payment.momo.partner_name', config('app.name')),
                'storeId' => config('payment.momo.store_id', config('app.name')),
                'requestId' => $requestId,
                'amount' => $amount,
                'orderId' => $orderId,
                'orderInfo' => $orderInfo,
                'redirectUrl' => $redirectUrl,
                'ipnUrl' => $ipnUrl,
                'lang' => 'vi',
                'extraData' => $extraData,
                'requestType' => $requestType,
                'signature' => $signature,
            ];
            
            Log::info('MoMo Payment Request', [
                'orderId' => $orderId,
                'amount' => $amount,
                'redirectUrl' => $redirectUrl,
                'ipnUrl' => $ipnUrl,
            ]);
            
            $response = Http::timeout(30)->post($endpoint, $data);
            $result = $response->json();
            
            Log::info('MoMo Payment Response', $result ?? []);
            
            if (isset($result['resultCode']) && $result['resultCode'] == 0 && !empty($result['payUrl'])) {
                return [
                    'success' => true,
                    'payment_url' => $result['payUrl'],
                    'qr_code' => $result['qrCodeUrl'] ?? null,
                    'deep_link' => $result['deeplink'] ?? null,
                    'message' => 'Tạo thanh toán MoMo thành công',
                ];
            }
            
            $errorMessage = $result['message'] ?? 'Không thể tạo thanh toán MoMo';
            Log::error('MoMo Payment Error', ['result' => $result]);
            
            return [
                'success' => false,
                'message' => $errorMessage,
            ];
            
        } catch (\Exception $e) {
            Log::error('MoMo Payment Exception', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => 'Lỗi kết nối đến MoMo: ' . $e->getMessage(),
            ];
        }
    }
    
    /**
     * Tạo thanh toán ZaloPay
     */
    private function createZaloPayPayment(WalletTransaction $transaction, string $paymentCode): array
    {
        try {
            $endpoint = config('payment.zalopay.endpoint');
            $appId = config('payment.zalopay.app_id');
            $key1 = config('payment.zalopay.key_1');
            $appUser = config('payment.zalopay.app_user');
            
            $amount = (int) $transaction->amount;
            $appTime = round(microtime(true) * 1000);
            $appTransId = date('ymd') . '_' . $paymentCode;
            $embedData = json_encode(['redirecturl' => route('user.wallet.payment.zalopay.callback', ['code' => $paymentCode])]);
            $item = json_encode([]);
            
            // Xác định description dựa trên reference_type
            if ($transaction->reference_type === 'company_upgrade') {
                $description = config('app.name') . ' - Nâng cấp DN Vàng #' . $paymentCode;
            } else {
                $description = config('app.name') . ' - Nạp tiền vào ví #' . $paymentCode;
            }
            
            $callbackUrl = route('api.payment.zalopay.callback');
            
            // Build MAC
            $data = "{$appId}|{$appTransId}|{$appUser}|{$amount}|{$appTime}|{$embedData}|{$item}";
            $mac = hash_hmac('sha256', $data, $key1);
            
            $postData = [
                'app_id' => $appId,
                'app_user' => $appUser,
                'app_time' => $appTime,
                'amount' => $amount,
                'app_trans_id' => $appTransId,
                'embed_data' => $embedData,
                'item' => $item,
                'description' => $description,
                'callback_url' => $callbackUrl,
                'mac' => $mac,
            ];
            
            // Store app_trans_id for later verification
            $transaction->update(['transaction_id' => $appTransId]);
            
            Log::info('ZaloPay Payment Request', [
                'app_trans_id' => $appTransId,
                'amount' => $amount,
            ]);
            
            $response = Http::asForm()->timeout(30)->post($endpoint, $postData);
            $result = $response->json();
            
            Log::info('ZaloPay Payment Response', $result ?? []);
            
            if (isset($result['return_code']) && $result['return_code'] == 1) {
                return [
                    'success' => true,
                    'payment_url' => $result['order_url'],
                    'qr_code' => $result['qr_code'] ?? null,
                    'message' => 'Tạo thanh toán ZaloPay thành công',
                ];
            }
            
            return [
                'success' => false,
                'message' => $result['return_message'] ?? 'Không thể tạo thanh toán ZaloPay',
            ];
            
        } catch (\Exception $e) {
            Log::error('ZaloPay Payment Exception', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => 'Lỗi kết nối đến ZaloPay: ' . $e->getMessage(),
            ];
        }
    }
    
    /**
     * Tạo thanh toán VNPay
     */
    private function createVNPayPayment(WalletTransaction $transaction, string $paymentCode): array
    {
        try {
            $vnpUrl = config('payment.vnpay.url', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html');
            $vnpTmnCode = config('payment.vnpay.tmn_code');
            $vnpHashSecret = config('payment.vnpay.hash_secret');
            
            $amount = (int) $transaction->amount * 100; // VNPay amount in VND * 100
            $txnRef = $paymentCode;
            
            // Xác định orderInfo dựa trên reference_type
            if ($transaction->reference_type === 'company_upgrade') {
                $orderInfo = 'Nang cap DN Vang ' . $paymentCode;
            } else {
                $orderInfo = 'Nap tien vi ' . $paymentCode;
            }
            
            $returnUrl = route('user.wallet.payment.vnpay.callback');
            $ipnUrl = route('api.payment.vnpay.ipn');
            
            $inputData = [
                'vnp_Version' => '2.1.0',
                'vnp_TmnCode' => $vnpTmnCode,
                'vnp_Amount' => $amount,
                'vnp_Command' => 'pay',
                'vnp_CreateDate' => date('YmdHis'),
                'vnp_CurrCode' => 'VND',
                'vnp_IpAddr' => request()->ip(),
                'vnp_Locale' => 'vn',
                'vnp_OrderInfo' => $orderInfo,
                'vnp_OrderType' => 'other',
                'vnp_ReturnUrl' => $returnUrl,
                'vnp_TxnRef' => $txnRef,
                'vnp_ExpireDate' => date('YmdHis', strtotime('+15 minutes')),
            ];
            
            ksort($inputData);
            $query = '';
            $i = 0;
            $hashdata = '';
            foreach ($inputData as $key => $value) {
                if ($i == 1) {
                    $hashdata .= '&' . urlencode($key) . '=' . urlencode($value);
                } else {
                    $hashdata .= urlencode($key) . '=' . urlencode($value);
                    $i = 1;
                }
                $query .= urlencode($key) . '=' . urlencode($value) . '&';
            }
            
            $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnpHashSecret);
            $paymentUrl = $vnpUrl . '?' . $query . 'vnp_SecureHash=' . $vnpSecureHash;
            
            return [
                'success' => true,
                'payment_url' => $paymentUrl,
                'message' => 'Tạo thanh toán VNPay thành công',
            ];
            
        } catch (\Exception $e) {
            Log::error('VNPay Payment Exception', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => 'Lỗi tạo thanh toán VNPay: ' . $e->getMessage(),
            ];
        }
    }
    
    /**
     * Tạo thông tin chuyển khoản ngân hàng
     */
    private function createBankTransfer(WalletTransaction $transaction, string $paymentCode): array
    {
        $bankInfo = config('payment.bank', [
            'bank_name' => 'Vietcombank',
            'account_number' => '1234567890',
            'account_name' => config('app.name'),
            'branch' => 'Chi nhánh Hà Nội',
        ]);
        
        // Xác định nội dung chuyển khoản dựa trên reference_type
        if ($transaction->reference_type === 'company_upgrade') {
            $transferContent = "NANG CAP DN VANG {$paymentCode}";
        } else {
            $transferContent = "NAPTIEN {$paymentCode}";
        }
        $amount = number_format($transaction->amount, 0, '', '');
        
        // Generate VietQR URL
        $vietqrUrl = "https://img.vietqr.io/image/{$bankInfo['bank_code']}-{$bankInfo['account_number']}-compact2.jpg?amount={$amount}&addInfo=" . urlencode($transferContent) . "&accountName=" . urlencode($bankInfo['account_name']);
        
        return [
            'success' => true,
            'payment_type' => 'bank_transfer',
            'bank_info' => [
                'bank_name' => $bankInfo['bank_name'],
                'account_number' => $bankInfo['account_number'],
                'account_name' => $bankInfo['account_name'],
                'branch' => $bankInfo['branch'],
                'amount' => $transaction->amount,
                'transfer_content' => $transferContent,
            ],
            'qr_code' => $vietqrUrl,
            'message' => 'Vui lòng chuyển khoản theo thông tin bên dưới',
        ];
    }
    
    /**
     * Xác thực callback từ MoMo
     */
    public function verifyMomoCallback(array $data): bool
    {
        $secretKey = config('payment.momo.secret_key');
        $accessKey = config('payment.momo.access_key');
        
        $rawHash = "accessKey={$accessKey}&amount={$data['amount']}&extraData={$data['extraData']}&message={$data['message']}&orderId={$data['orderId']}&orderInfo={$data['orderInfo']}&orderType={$data['orderType']}&partnerCode={$data['partnerCode']}&payType={$data['payType']}&requestId={$data['requestId']}&responseTime={$data['responseTime']}&resultCode={$data['resultCode']}&transId={$data['transId']}";
        
        $signature = hash_hmac('sha256', $rawHash, $secretKey);
        
        return hash_equals($signature, $data['signature'] ?? '');
    }
    
    /**
     * Xác thực callback từ ZaloPay
     */
    public function verifyZaloPayCallback(array $data): bool
    {
        $key2 = config('payment.zalopay.key_2');
        
        $dataStr = $data['data'] ?? '';
        $reqMac = $data['mac'] ?? '';
        
        $mac = hash_hmac('sha256', $dataStr, $key2);
        
        return hash_equals($mac, $reqMac);
    }
    
    /**
     * Xác thực callback từ VNPay
     */
    public function verifyVNPayCallback(array $data): bool
    {
        $vnpHashSecret = config('payment.vnpay.hash_secret');
        $vnpSecureHash = $data['vnp_SecureHash'] ?? '';
        
        unset($data['vnp_SecureHash'], $data['vnp_SecureHashType']);
        ksort($data);
        
        $hashData = '';
        $i = 0;
        foreach ($data as $key => $value) {
            if ($i == 1) {
                $hashData .= '&' . urlencode($key) . '=' . urlencode($value);
            } else {
                $hashData .= urlencode($key) . '=' . urlencode($value);
                $i = 1;
            }
        }
        
        $secureHash = hash_hmac('sha512', $hashData, $vnpHashSecret);
        
        return hash_equals($secureHash, $vnpSecureHash);
    }
}

