<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ContactController;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'service' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'source' => ['nullable', 'string', 'max:255'],
        ]);

        $lead = Lead::create($data);

        ContactController::notifyLeadByEmail($lead);

        return response()->json([
            'ok' => true,
            'id' => $lead->id,
        ], 201);
    }
}
