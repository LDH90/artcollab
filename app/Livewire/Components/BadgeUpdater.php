<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class BadgeUpdater extends Component
{
    public $badges = [];

    public function mount(): void
    {
        $this->updateBadges();
    }

    /**
     * Fetch unverified counts from the API endpoint.
     * Runs on initial load and polls every 30 seconds.
     */
    public function updateBadges(): void
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . auth()->user()?->createToken('badge-update')->plainTextToken,
            ])->get(route('api.badges.unverified-counts'));

            if ($response->successful()) {
                $this->badges = $response->json();
                $this->dispatch('badges-updated', counts: $this->badges);
            }
        } catch (\Exception $e) {
            \Log::warning('Failed to fetch badge counts: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.components.badge-updater');
    }
}
