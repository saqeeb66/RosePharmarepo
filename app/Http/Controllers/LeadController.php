<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http; // for CRM API
use App\Models\Lead; // your local DB model

class LeadController extends Controller
{
    public function store(Request $request)
    {
        // ✅ Validate input
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'required|string|max:20',
            'message' => 'required|string',
            'printer' => 'nullable|string|max:255', // ✅ Capture printer brand/page
        ]);

        // ✅ Save to local database
        $lead = Lead::create($data);

        // ✅ Send to CRM (example API call)
        try {
            $response = Http::post('https://your-crm-domain.com/api/leads', [
                'name'    => $data['name'],
                'email'   => $data['email'],
                'phone'   => $data['phone'],
                'message' => $data['message'],
                'printer' => $data['printer'] ?? null, // ✅ Send printer to CRM
                'source'  => 'Website', // optional, helps track leads
            ]);

            if ($response->successful()) {
                return back()->with('success', 'Lead saved and sent to CRM successfully!');
            } else {
                return back()->with('warning', 'Lead saved locally but failed to send to CRM.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Lead saved locally, but CRM connection failed: ' . $e->getMessage());
        }
    }

    public function index()
    {
        $leads = Lead::all();
        return view('leads.index', compact('leads'));
    }
}
