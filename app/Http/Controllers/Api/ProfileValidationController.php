<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProfileValidationRequest;
use Illuminate\Http\Request;

class ProfileValidationController extends Controller
{
    /**
     * Store a new profile validation request.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'entity_type' => 'required|in:artist,brand,partner,cultural_institution,event_organizer,service_provider',
            // entity_id may be omitted when creating new profiles from mobile; approval will create the record
            'entity_id' => 'nullable|integer',
            'requester_name' => 'required|string|max:255',
            'requester_email' => 'required|email',
            'requester_phone' => 'nullable|string|max:50',
            'submission_notes' => 'nullable|string',
            'profile_data' => 'required|array',
        ]);

        $requestModel = ProfileValidationRequest::create($data);

        return response()->json(['success' => true, 'request' => $requestModel], 201);
    }

    /**
     * List requests (for admin/testing).
     */
    public function index()
    {
        return ProfileValidationRequest::latest()->paginate(15);
    }
}
