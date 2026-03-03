<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artist;
use App\Models\Brand;
use App\Models\Partner;
use App\Models\CulturalInstitution;
use App\Models\EventOrganizer;
use App\Models\ServiceProvider;
use App\Models\ProfileValidationRequest;

class ProfileValidationSeeder extends Seeder
{
    public function run()
    {
        // create one of each entity type if none exist
        $artist = Artist::first();
        if (! $artist) {
            $artist = Artist::create([ 'name' => 'Sample Artist', 'slug' => 'sample-artist' ]);
        }
        $brand = Brand::first();
        if (! $brand) {
            $brand = Brand::create([ 'name' => 'Sample Brand', 'slug' => 'sample-brand' ]);
        }
        $partner = Partner::first();
        if (! $partner) {
            $partner = Partner::create([ 'name' => 'Sample Partner', 'slug' => 'sample-partner' ]);
        }
        $ci = CulturalInstitution::first();
        if (! $ci) {
            $ci = CulturalInstitution::create([ 'name' => 'Sample Institution', 'slug' => 'sample-institution' ]);
        }
        $organizer = EventOrganizer::first();
        if (! $organizer) {
            $organizer = EventOrganizer::create([ 'name' => 'Sample Organizer', 'slug' => 'sample-organizer' ]);
        }
        $provider = ServiceProvider::first();
        if (! $provider) {
            $provider = ServiceProvider::create([ 'name' => 'Sample Provider', 'slug' => 'sample-provider' ]);
        }

        // create validation requests with random types
        ProfileValidationRequest::factory()->count(5)->create();
    }
}
