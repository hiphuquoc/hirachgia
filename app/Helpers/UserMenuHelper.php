<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class UserMenuHelper
{
    /**
     * Lấy menu items từ config và xử lý dynamic data
     */
    public static function getMenuItems(string $section = 'management'): array
    {
        $config = config('main_hoptackinhdoanh.user_menu.' . $section, []);
        
        if (empty($config) || empty($config['items'])) {
            return [];
        }
        
        $user = Auth::user();
        $currentRoute = request()->route() ? request()->route()->getName() : '';
        $currentPath = request()->path();
        
        $items = [];
        foreach ($config['items'] as $item) {
            $menuItem = [
                'label' => $item['label'],
                'icon' => $item['icon'] ?? null,
                'svg' => $item['svg'] ?? null,
                'url' => null,
                'route' => null,
                'active' => false,
                'badge' => null,
                'show_balance' => $item['show_balance'] ?? false,
                'highlight' => $item['highlight'] ?? false,
                'tag' => $item['tag'] ?? null,
                'external' => $item['external'] ?? false,
                'show_in_dropdown' => $item['show_in_dropdown'] ?? true, // Mặc định hiển thị trong dropdown
                'is_logout' => $item['is_logout'] ?? false, // Đánh dấu nút đăng xuất
            ];
            
            // Xử lý URL/Route
            if (isset($item['route'])) {
                $menuItem['route'] = $item['route'];
                $menuItem['url'] = route($item['route']);
                
                // Check active state
                $menuItem['active'] = str_starts_with($currentRoute, str_replace('.index', '', $item['route']));
            } elseif (isset($item['url'])) {
                $menuItem['url'] = $item['url'];
                $menuItem['active'] = str_starts_with($currentPath, ltrim($item['url'], '/'));
            }
            
            // Xử lý badge
            if (isset($item['badge_callback'])) {
                $menuItem['badge'] = self::getBadgeCount($item['badge_callback'], $user);
            }
            
            // Xử lý balance
            if ($menuItem['show_balance'] && $user) {
                $menuItem['balance'] = \App\Helpers\Number::formatCurrency($user->wallet_balance);
            }
            
            $items[] = $menuItem;
        }
        
        return $items;
    }
    
    /**
     * Lấy badge count dựa trên callback
     */
    protected static function getBadgeCount(string $callback, $user): ?int
    {
        if (!$user) {
            return null;
        }
        
        switch ($callback) {
            case 'pending_posts_count':
                return $user->posts()->where('post_status', 'pending')->count();
                
            case 'pending_upgrade_count':
                return \App\Models\WalletTransaction::where('user_id', $user->id)
                    ->where('reference_type', 'company_upgrade')
                    ->whereIn('status', ['pending', 'failed'])
                    ->count();
            
            case 'pending_company_upgrade_count':
                // Đếm các giao dịch nâng cấp chưa hoàn thành cho các DN chưa được nâng cấp
                $pendingTransactions = \App\Models\WalletTransaction::where('user_id', $user->id)
                    ->where('reference_type', 'company_upgrade')
                    ->whereIn('status', ['pending', 'failed'])
                    ->get();
                
                $count = 0;
                foreach ($pendingTransactions as $transaction) {
                    $company = \App\Models\Company::find($transaction->reference_id);
                    // Chỉ đếm nếu company chưa được nâng cấp (type_vip rỗng hoặc null)
                    if ($company && (empty($company->type_vip) || is_null($company->type_vip))) {
                        $count++;
                    }
                }
                
                return $count > 0 ? $count : null;
                    
            default:
                return null;
        }
    }
    
    /**
     * Lấy menu sections
     */
    public static function getMenuSections(): array
    {
        return config('main_hoptackinhdoanh.user_menu', []);
    }
}

