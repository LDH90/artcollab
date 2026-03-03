<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProfileApproved;
use App\Mail\ProfileRejected;

class ProfileValidationRequest extends Model
{
    use HasFactory;
    protected $fillable = [
        'entity_type',
        'entity_id',
        'requester_name',
        'requester_email',
        'requester_phone',
        'submission_notes',
        'profile_data',
        'status',
        'admin_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'profile_data' => 'array',
    ];

    // Get the entity being validated (morphic-like behavior)
    public function getEntity()
    {
        $entityTypes = [
            'artist' => Artist::class,
            'brand' => Brand::class,
            'partner' => Partner::class,
            'cultural_institution' => CulturalInstitution::class,
            'event_organizer' => EventOrganizer::class,
            'service_provider' => ServiceProvider::class,
        ];

        if (!isset($entityTypes[$this->entity_type])) {
            return null;
        }

        $modelClass = $entityTypes[$this->entity_type];
        return $modelClass::find($this->entity_id);
    }

    // Map type to model class
    public function entityClass(): ?string
    {
        return match ($this->entity_type) {
            'artist' => Artist::class,
            'brand' => Brand::class,
            'partner' => Partner::class,
            'cultural_institution' => CulturalInstitution::class,
            'event_organizer' => EventOrganizer::class,
            'service_provider' => ServiceProvider::class,
            default => null,
        };
    }

    // Mark as approved, save incoming profile data, and verify the entity
    public function approve($adminId)
    {
        $this->status = 'approved';
        $this->reviewed_by = $adminId;
        $this->reviewed_at = now();
        $this->save();

        $class = $this->entityClass();
        if ($class) {
            $data = $this->profile_data ?? [];

            // filter out anything not fillable on the model
            $entity = null;
            if ($this->entity_id) {
                $entity = $class::find($this->entity_id);
            }

            // determine fillable attributes from an instance
            $allowed = (new $class)->getFillable();
            $payload = array_filter(
                $data,
                fn($key) => in_array($key, $allowed),
                ARRAY_FILTER_USE_KEY
            );

            if ($entity) {
                $entity->update($payload);
            } else {
                $entity = $class::create(array_merge($payload, [
                    'slug' => isset($payload['name']) ? \Illuminate\Support\Str::slug($payload['name']) : null,
                ]));
                $this->entity_id = $entity->id;
                $this->save();
            }

            if (method_exists($entity, 'markVerified')) {
                $entity->markVerified();
            } else {
                // If the model doesn't have markVerified method, set is_verified directly
                $entity->update(['is_verified' => true]);
            }

            // Send approval email
            Mail::to($this->requester_email)->send(
                new ProfileApproved(
                    $this->requester_name,
                    $this->entity_type,
                    $this->requester_email
                )
            );
        }
    }

    // Mark as rejected
    public function reject($adminId, $reason = null)
    {
        $this->status = 'rejected';
        $this->reviewed_by = $adminId;
        $this->reviewed_at = now();
        if ($reason) {
            $this->admin_notes = $reason;
        }
        $this->save();

        // Send rejection email
        Mail::to($this->requester_email)->send(
            new ProfileRejected(
                $this->requester_name,
                $this->entity_type,
                $this->requester_email,
                $reason
            )
        );
    }
}
