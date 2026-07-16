<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimonial;
use App\Models\Institution;
use Illuminate\Support\Facades\Auth;

class TestimonialController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $institution = $user->institution;
        
        if (!$institution) {
            return redirect()->route('profile.edit')->with('error', 'Please complete your profile first.');
        }
        
        $testimonials = $institution->testimonials()->orderBy('created_at', 'desc')->get();
        
        return view('testimonials.index', compact('testimonials', 'institution'));
    }
    
    public function create()
    {
        $user = Auth::user();
        $institution = $user->institution;
        
        if (!$institution) {
            return redirect()->route('profile.edit')->with('error', 'Please complete your profile first.');
        }
        
        return view('testimonials.create', compact('institution'));
    }
    
    public function store(Request $request)
    {
        $user = Auth::user();
        $institution = $user->institution;
        
        if (!$institution) {
            return redirect()->route('profile.edit')->with('error', 'Please complete your profile first.');
        }
        
        $request->validate([
            'testimonial_by' => 'required|string|max:255',
            'testimonial' => 'required|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('testimonials', 'public');
        }
        
        Testimonial::create([
            'institution_id' => $institution->id,
            'testimonial_by' => $request->testimonial_by,
            'testimonial' => $request->testimonial,
            'image' => $imagePath,
        ]);
        
        return redirect()->route('testimonials.index')->with('success', 'Testimonial added successfully!');
    }
    
    public function edit(Testimonial $testimonial)
    {
        $user = Auth::user();
        $institution = $user->institution;
        
        if (!$institution || $testimonial->institution_id !== $institution->id) {
            return redirect()->route('testimonials.index')->with('error', 'Testimonial not found.');
        }
        
        return view('testimonials.edit', compact('testimonial', 'institution'));
    }
    
    public function update(Request $request, Testimonial $testimonial)
    {
        $user = Auth::user();
        $institution = $user->institution;
        
        if (!$institution || $testimonial->institution_id !== $institution->id) {
            return redirect()->route('testimonials.index')->with('error', 'Testimonial not found.');
        }
        
        $request->validate([
            'testimonial_by' => 'required|string|max:255',
            'testimonial' => 'required|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        $imagePath = $testimonial->image;
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($testimonial->image) {
                \Storage::disk('public')->delete($testimonial->image);
            }
            $imagePath = $request->file('image')->store('testimonials', 'public');
        }
        
        $testimonial->update([
            'testimonial_by' => $request->testimonial_by,
            'testimonial' => $request->testimonial,
            'image' => $imagePath,
        ]);
        
        return redirect()->route('testimonials.index')->with('success', 'Testimonial updated successfully!');
    }
    
    public function destroy(Testimonial $testimonial)
    {
        $user = Auth::user();
        $institution = $user->institution;
        
        if (!$institution || $testimonial->institution_id !== $institution->id) {
            return redirect()->route('testimonials.index')->with('error', 'Testimonial not found.');
        }
        
        $testimonial->delete();
        
        return redirect()->route('testimonials.index')->with('success', 'Testimonial deleted successfully!');
    }
}
