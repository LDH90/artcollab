<?php

namespace Database\Factories;

use App\Models\ProfileValidationRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileValidationRequestFactory extends Factory
{
    protected $model = ProfileValidationRequest::class;

    public function definition()
    {
        $entityTypes = ['artist', 'brand', 'partner', 'cultural_institution', 'event_organizer', 'service_provider'];
        $type = $this->faker->randomElement($entityTypes);

        // pick a random existing entity id for the selected type if available
        $entityId = null;
        switch ($type) {
            case 'artist':
                if (\App\Models\Artist::count()) {
                    $entityId = \App\Models\Artist::pluck('id')->random();
                }
                break;
            case 'brand':
                if (\App\Models\Brand::count()) {
                    $entityId = \App\Models\Brand::pluck('id')->random();
                }
                break;
            case 'partner':
                if (\App\Models\Partner::count()) {
                    $entityId = \App\Models\Partner::pluck('id')->random();
                }
                break;
            case 'cultural_institution':
                if (\App\Models\CulturalInstitution::count()) {
                    $entityId = \App\Models\CulturalInstitution::pluck('id')->random();
                }
                break;
            case 'event_organizer':
                if (\App\Models\EventOrganizer::count()) {
                    $entityId = \App\Models\EventOrganizer::pluck('id')->random();
                }
                break;
            case 'service_provider':
                if (\App\Models\ServiceProvider::count()) {
                    $entityId = \App\Models\ServiceProvider::pluck('id')->random();
                }
                break;
        }

        // build some representative profile data depending on type
        // start with name and contact info that are common to most entities
        $profileData = [
            'name' => $this->faker->company,
            'email' => $this->faker->companyEmail,
            'phone' => $this->faker->phoneNumber,
        ];

        switch ($type) {
            case 'artist':
                $profileData['bio'] = $this->faker->paragraph;
                $profileData['website'] = $this->faker->url;
                $profileData['genres'] = $this->faker->words(3);
                break;
            case 'brand':
                $profileData['website'] = $this->faker->url;
                $profileData['description'] = $this->faker->sentence;
                break;
            case 'partner':
                $profileData['website'] = $this->faker->url;
                $profileData['description'] = $this->faker->sentence;
                break;
            case 'service_provider':
                $profileData['website'] = $this->faker->url;
                $profileData['description'] = $this->faker->sentence;
                break;
            case 'cultural_institution':
                $profileData['description'] = $this->faker->sentence;
                break;
            case 'event_organizer':
                $profileData['description'] = $this->faker->sentence;
                break;
        }

        return [
            'entity_type' => $type,
            'entity_id' => $entityId,
            'requester_name' => $this->faker->name,
            'requester_email' => $this->faker->safeEmail,
            'requester_phone' => $this->faker->phoneNumber,
            'submission_notes' => $this->faker->paragraph,
            'profile_data' => $profileData,
            'status' => 'pending',
        ];
    }
}
