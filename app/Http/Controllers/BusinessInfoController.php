<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Content as BusinessInfo;

class BusinessInfoController extends Controller
{
    // GET /api/business-info
    public function show()
    {
        $info = BusinessInfo::first();
        return response()->json($info ?? new BusinessInfo());
    }

    // POST /api/business-info
    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'hero_image' => 'nullable|string',
            'about_image' => 'nullable|string',
            'theme' => 'nullable|array',
            'services' => 'nullable|array',
        ]);

        $info = BusinessInfo::firstOrCreate([]);
        $info->update($validated);

        return response()->json([
            'message' => '✅ Business information updated successfully!',
            'data' => $info
        ]);
    }
}
