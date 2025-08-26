<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incident;
use Illuminate\Support\Facades\Auth;
use Validator;
class IncidentController extends Controller
{
        // List all incidents of logged-in user + optional search
    public function index(Request $request)
    {
        $query = Incident::where('user_id', Auth::id());

        if ($request->has('incident_id')) {
            $query->where('incident_id', $request->incident_id);
        }

        return response()->json($query->get());
    }

    // View single incident (only if belongs to user)
    public function show($id)
    {
        $incident = Incident::where('id', $id)->where('user_id', Auth::id())->first();

        if (!$incident) {
            return response()->json(['message' => 'Incident not found or unauthorized'], 404);
        }

        return response()->json($incident);
    }

    // Generate unique incident ID
    private function generateIncidentId()
    {
        do {
            $random = mt_rand(10000, 99999);
            $year = now()->year;
            $id = "RMG{$random}{$year}";
        } while (Incident::where('incident_id', $id)->exists());

        return $id;
    }

    public function store(Request $request){

        $validated = $request->validate([
            'type'=>'required|in:Enterprise,Government',
            'reporter_name'=>'required|string|max:255',
            'details'=>'required|string',
            'priority'=>'required|in:High,Medium,Low',
            'status' => 'sometimes|in:Open,In progress,Closed',
        ]);

        $incident = Incident::create([
            'incident_id' => $this->generateIncidentId(),
            'user_id' => Auth::id(),
            'type' => $validated['type'],
            'reporter_name' => $validated['reporter_name'],
            'details' => $validated['details'],
            'priority' => $validated['priority'],
             'status' => $validated['status'] ?? 'Open',
            'reported_at' => now(),
        ]);
         return response()->json([
            'message' => 'Incident created successfully',
            'data' => $incident
        ], 201);

    }


  // Update incident (only if owned and not closed)
public function update(Request $request, $id)
{
    $incident = Incident::where('id', $id)->where('user_id', Auth::id())->first();

    if (!$incident) {
        return response()->json(['message' => 'Incident not found or unauthorized'], 404);
    }

    if ($incident->status === 'Closed') {
        return response()->json(['message' => 'Closed incidents cannot be edited'], 403);
    }

    $validated = $request->validate([
        'type' => 'sometimes|in:Enterprise,Government',
        'reporter_name' => 'sometimes|string|max:255',
        'details' => 'sometimes|string',
        'priority' => 'sometimes|in:High,Medium,Low',
        'status' => 'sometimes|in:Open,In progress,Closed',
    ]);

    $incident->update($validated);

    return response()->json([
        'message' => 'Incident updated successfully',
        'data' => $incident
    ]);
}


    // Delete incident (only if owned)
    public function destroy($id)
    {
        $incident = Incident::where('id', $id)->where('user_id', Auth::id())->first();

        if (!$incident) {
            return response()->json(['message' => 'Incident not found or unauthorized'], 404);
        }

        $incident->delete();

        return response()->json(['message' => 'Incident deleted']);
    }
}
