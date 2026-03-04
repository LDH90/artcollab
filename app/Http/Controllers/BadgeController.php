<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Partner;
use App\Models\ServiceProvider;
use App\Models\EventOrganizer;
use App\Models\Brand;
use App\Models\CulturalInstitution;
use Illuminate\Http\JsonResponse;

class BadgeController extends Controller
{
    /**
     * Get unverified counts for all community resources.
     * Used for live badge updates in the Filament navigation.
     */
    public function getUnverifiedCounts(): JsonResponse
    {
        return response()->json([
            'artists' => Artist::where('is_verified', false)->count(),
            'partners' => Partner::where('is_verified', false)->count(),
            'serviceProviders' => ServiceProvider::where('is_verified', false)->count(),
            'eventOrganizers' => EventOrganizer::where('is_verified', false)->count(),
            'brands' => Brand::where('is_verified', false)->count(),
            'culturalInstitutions' => CulturalInstitution::where('is_verified', false)->count(),
        ]);
    }
}
