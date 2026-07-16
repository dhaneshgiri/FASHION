<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Institution;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        
        // Get the institution associated with this admin
        $institution = Institution::find($user->institution_id);
        
        if (!$institution) {
            abort(404, 'Institution not found');
        }

        return view('profile.edit', compact('institution'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $institution = Institution::find($user->institution_id);
        
        if (!$institution) {
            abort(404, 'Institution not found');
        }

        // Validate the request
        $request->validate([
            'name' => 'required|string|max:255',
            'institution_type' => 'required|string|in:college,university,academy,training_center',
            'welcome_note' => 'required|string',
            'founder' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'map' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        $imagePath = $institution->image; // Keep existing image by default
        
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($institution->image && file_exists(public_path($institution->image))) {
                unlink(public_path($institution->image));
            }
            
            // Store new image
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('images/institutions'), $imageName);
            $imagePath = '/images/institutions/' . $imageName;
        }

        // Update the institution
        $institution->update([
            'name' => $request->name,
            'institution_type' => $request->institution_type,
            'welcome_note' => $request->welcome_note,
            'founder' => $request->founder,
            'phone' => $request->phone,
            'address' => $request->address,
            'website' => $request->website,
            'map' => $request->map,
            'college' => $request->has('college') ? 1 : 0,
            'image' => $imagePath,
        ]);

        return redirect()->route('profile.edit')->with('success', 'Institution profile updated successfully!');
    }
}