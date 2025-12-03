<?php

namespace App\Http\Controllers\Dashboard\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use illuminate\support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.super-admin.index');
    }

    public function getStats()
    {
        try {
            Log::info('SuperAdmin Dashboard Stats API called');
            
            // Hitung data dari database
            $totalUsers = User::count();
            $premiumUsers = User::whereIn('plan', ['Premium', 'Super-Premium'])->count();
            $activeUsers = User::where('status', 'Active')->count();
            $pendingUsers = User::where('status', 'Pending')->count();
            
            // Hitung growth (perubahan dari kemarin)
            $today = now()->format('Y-m-d');
            $yesterday = now()->subDay()->format('Y-m-d');
            
            $usersCreatedToday = User::whereDate('created_at', $today)->count();
            $usersCreatedYesterday = User::whereDate('created_at', $yesterday)->count();
            
            // Fungsi untuk menghitung growth
            $calculateGrowth = function($old, $new) {
                if ($old == 0) {
                    return $new > 0 ? 25.6 : 0.0;
                }
                $change = (($new - $old) / $old) * 100;
                return round($change, 1);
            };
            
            $growth = $calculateGrowth($usersCreatedYesterday, $usersCreatedToday);
            
            // Hitung EPC (Earnings Per Click/User)
            $premiumRevenue = User::where('plan', 'Premium')->count() * 50;
            $superPremiumRevenue = User::where('plan', 'Super-Premium')->count() * 100;
            $totalRevenue = $premiumRevenue + $superPremiumRevenue;
            $epc = $totalUsers > 0 ? $totalRevenue / $totalUsers : 0;
            
            // Format response
            $response = [
                'sessions' => [
                    'count' => $this->formatNumber($totalUsers),
                    'growth' => $growth,
                    'epc' => $this->formatDecimal($epc)
                ],
                'premium_users' => [
                    'count' => $this->formatNumber($premiumUsers),
                    'growth' => $growth,
                    'related_value' => $this->formatNumber($premiumUsers * 27.78)
                ],
                'active_users' => [
                    'count' => $this->formatNumber($activeUsers),
                    'growth' => $growth,
                    'related_value' => $this->formatNumber($activeUsers * 27.78)
                ],
                'pending_users' => [
                    'count' => $this->formatNumber($pendingUsers),
                    'growth' => $growth,
                    'related_value' => $this->formatDecimal($pendingUsers * 0.00158)
                ]
            ];
            
            Log::info('SuperAdmin Stats Response:', $response);
            
            return response()->json($response);
            
        } catch (\Exception $e) {
            Log::error('SuperAdmin Stats Error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Failed to fetch statistics',
                'message' => $e->getMessage(),
                'data' => $this->getFallbackData()
            ], 500);
        }
    }
    
    /**
     * Get fallback data if database query fails
     */
    private function getFallbackData()
    {
        return [
            'sessions' => [
                'count' => '17,356',
                'growth' => 25.6,
                'epc' => '308.20'
            ],
            'premium_users' => [
                'count' => '2,784',
                'growth' => -25.6,
                'related_value' => '77,359'
            ],
            'active_users' => [
                'count' => '1,658',
                'growth' => 25.6,
                'related_value' => '77,359'
            ],
            'pending_users' => [
                'count' => '8,759',
                'growth' => 25.6,
                'related_value' => '13.85'
            ]
        ];
    }
    
    /**
     * Format number with commas
     */
    private function formatNumber($number)
    {
        return number_format($number, 0, '.', ',');
    }
    
    /**
     * Format decimal number
     */
    private function formatDecimal($number)
    {
        return number_format($number, 2, '.', ',');
    }
}
