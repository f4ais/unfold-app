<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campaign;

class CampaignController extends Controller
{
    // READ (all data)
    public function index()
    {
        return Campaign::all();
    }

    // CREATE
    public function store(Request $request)
    {
        $campaign = Campaign::create([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return response()->json($campaign);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $campaign->update([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return response()->json($campaign);
    }

    // DELETE
    public function destroy($id)
    {
        Campaign::destroy($id);

        return response()->json([
            'message' => 'Campaign deleted'
        ]);
    }
}