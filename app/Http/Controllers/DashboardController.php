<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Partner;
use App\Models\ServiceProvider;
use App\Models\EventOrganizer;
use App\Models\Brand;
use App\Models\CulturalInstitution;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Return verified / pending counts per resource and aggregated metrics.
     */
    public function getPerResourceVerificationCounts(): JsonResponse
    {
        $resources = [
            'artists' => Artist::class,
            'partners' => Partner::class,
            'serviceProviders' => ServiceProvider::class,
            'eventOrganizers' => EventOrganizer::class,
            'brands' => Brand::class,
            'culturalInstitutions' => CulturalInstitution::class,
        ];

        $data = [];
        $total = 0;
        $totalVerified = 0;

        foreach ($resources as $key => $model) {
            $verified = $model::where('is_verified', true)->count();
            $pending = $model::where('is_verified', false)->count();
            $count = $verified + $pending;

            $data[$key] = [
                'verified' => $verified,
                'pending' => $pending,
                'total' => $count,
            ];

            $total += $count;
            $totalVerified += $verified;
        }

        $verificationRate = $total > 0 ? round(($totalVerified / $total) * 100, 1) : 0;

        return response()->json([
            'perResource' => $data,
            'summary' => [
                'total' => $total,
                'verified' => $totalVerified,
                'pending' => $total - $totalVerified,
                'verification_rate' => $verificationRate,
                'this_month_registered' => array_sum(array_map(function ($model) {
                    $start = Carbon::now()->startOfMonth();
                    return $model::where('created_at', '>=', $start)->count();
                }, [Artist::class, Partner::class, ServiceProvider::class, EventOrganizer::class, Brand::class, CulturalInstitution::class])),
            ],
        ]);
    }

    /**
     * Monthly growth for each resource (last N months)
     */
    public function getMonthlyGrowth(int $months = 12): JsonResponse
    {
        $months = max(1, min(24, $months));
        $labels = [];
        $period = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i)->startOfMonth();
            $labels[] = $m->format('Y-m');
            $period[] = $m;
        }

        $resources = [
            'artists' => Artist::class,
            'partners' => Partner::class,
            'serviceProviders' => ServiceProvider::class,
            'eventOrganizers' => EventOrganizer::class,
            'brands' => Brand::class,
            'culturalInstitutions' => CulturalInstitution::class,
        ];

        $series = [];

        foreach ($resources as $key => $model) {
            $counts = [];
            foreach ($period as $m) {
                $start = $m->copy()->startOfMonth();
                $end = $m->copy()->endOfMonth();
                $counts[] = $model::whereBetween('created_at', [$start, $end])->count();
            }
            $series[$key] = $counts;
        }

        return response()->json([
            'labels' => $labels,
            'series' => $series,
        ]);
    }
}
