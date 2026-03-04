<?php

namespace Tests\Feature;

use App\Models\Artist;
use App\Models\Brand;
use App\Models\Partner;
use App\Models\CulturalInstitution;
use App\Models\EventOrganizer;
use App\Models\ServiceProvider;
use App\Models\ProfileValidationRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileValidationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function api_creates_request_with_profile_data()
    {
        $payload = [
            'entity_type' => 'artist',
            'entity_id' => null,
            'requester_name' => 'John Doe',
            'requester_email' => 'john@example.com',
            'profile_data' => [
                'name' => 'New Artist',
                'bio' => 'An awesome artist',
            ],
        ];

        $response = $this->postJson('/api/profile-validations', $payload);
        $response->assertStatus(201)
            ->assertJsonPath('request.entity_type', 'artist')
            ->assertJsonPath('request.profile_data.name', 'New Artist');

        $this->assertDatabaseHas('profile_validation_requests', [
            'requester_email' => 'john@example.com',
        ]);
    }

    /** @test */
    public function approving_request_creates_new_entity_and_marks_verified()
    {
        $admin = User::factory()->create();

        $request = ProfileValidationRequest::factory()->create([
            'entity_type' => 'brand',
            'entity_id' => null,
            'profile_data' => [
                'name' => 'Test Brand',
                'description' => 'TEST',
                'website' => 'https://example.com',
            ],
        ]);

        $request->approve($admin->id);

        $this->assertEquals('approved', $request->fresh()->status);
        $this->assertNotNull($request->entity_id);

        $brand = Brand::find($request->entity_id);
        $this->assertNotNull($brand);
        $this->assertEquals('Test Brand', $brand->name);
        $this->assertTrue($brand->is_verified);
    }

    /** @test */
    public function approving_request_updates_existing_entity()
    {
        $admin = User::factory()->create();

        $brand = Brand::create([
            'name' => 'Original',
            'slug' => 'original',
        ]);

        $request = ProfileValidationRequest::factory()->create([
            'entity_type' => 'brand',
            'entity_id' => $brand->id,
            'profile_data' => [
                'name' => 'Updated Name',
                'description' => 'updated desc',
            ],
        ]);

        $request->approve($admin->id);
        $brand->refresh();
        $this->assertEquals('Updated Name', $brand->name);
        $this->assertTrue($brand->is_verified);
    }

    /** @test */
    public function model_can_store_rejection_reason()
    {
        $brand = Brand::factory()->create(["is_verified" => false]);
        $brand->update(["rejection_reason" => "Data invalid"]);

        $this->assertDatabaseHas('brands', [
            'id' => $brand->id,
            'rejection_reason' => 'Data invalid',
        ]);
    }
}
