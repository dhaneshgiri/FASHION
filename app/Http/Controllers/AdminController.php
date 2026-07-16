<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Institution;
use App\Models\Program;
use App\Models\Testimonial;

class AdminController extends Controller
{
    protected function resolveInstitution(?Request $request = null): ?Institution
    {
        $user = Auth::user();

        if ($user->role === 'super_admin') {
            $institutionId = $request?->input('institution_id');

            return $institutionId ? Institution::find($institutionId) : null;
        }

        return Institution::find($user->institution_id);
    }

    public function dashboard(Request $request)
    {
        $user = Auth::user();

        // Super admin without a selected institution sees the full list
        if ($user->role === 'super_admin' && !$request->filled('institution_id')) {
            $institutions = Institution::query()->orderBy('name')->get();

            return view('admin.institutions', compact('institutions'));
        }

        $institution = $this->resolveInstitution($request);
        
        if (!$institution) {
            abort(404, 'Institution not found');
        }

        $programs = $institution->programs;
        $testimonials = $institution->testimonials;
        $isSuperAdmin = $user->role === 'super_admin';
        
        return view('admin.dashboard', compact('institution', 'programs', 'testimonials', 'isSuperAdmin'));
    }

    public function updateProfile(Request $request)
    {
        $institution = $this->resolveInstitution($request);
        
        if (!$institution) {
            return response()->json(['success' => false, 'message' => 'Institution not found'], 404);
        }

        // Validate the request
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'welcome_note' => 'nullable|string',
                'about_text' => 'nullable|string',
                'leadership_message_type' => 'nullable|string',
                'leadership_message' => 'nullable|string',
                'address' => 'nullable|string',
                'phone' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'website' => 'nullable|string|max:255',
                'facebook_url' => 'nullable|string|max:255',
                'instagram_url' => 'nullable|string|max:255',
                'linkedin_url' => 'nullable|string|max:255',
                'x_url' => 'nullable|string|max:255',
                'threads_url' => 'nullable|string|max:255',
                'tiktok_url' => 'nullable|string|max:255',
                'show_facebook' => 'nullable|boolean',
                'show_instagram' => 'nullable|boolean',
                'show_linkedin' => 'nullable|boolean',
                'show_website' => 'nullable|boolean',
                'show_x' => 'nullable|boolean',
                'show_threads' => 'nullable|boolean',
                'show_tiktok' => 'nullable|boolean',
                'map' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:40960',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
                'about_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:40960',
                'principal_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:40960',
                'programs' => 'nullable|array',
                'programs.*.duration' => 'nullable|string|max:100',
                'programs.*.annual_fee' => 'nullable|string|max:100',
                'programs.*.program_detail' => 'nullable|string',
                'new_programs' => 'nullable|array',
                'new_programs.*.program_name' => 'nullable|string|max:255',
                'new_programs.*.duration' => 'nullable|string|max:100',
                'new_programs.*.annual_fee' => 'nullable|string|max:100',
                'new_programs.*.program_detail' => 'nullable|string',
                'testimonials' => 'nullable|array',
                'testimonials.*.testimonial_by' => 'nullable|string|max:255',
                'testimonials.*.testimonial' => 'nullable|string|max:1000',
                'testimonials.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'new_testimonials' => 'nullable|array',
                'new_testimonials.*.testimonial_by' => 'nullable|string|max:255',
                'new_testimonials.*.testimonial' => 'nullable|string|max:1000',
                'new_testimonials.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'delete_testimonials' => 'nullable|array',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Validation failed: ' . implode(', ', $e->validator->errors()->all())
            ], 422);
        }

        try {
            // Handle image uploads
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('institutions', 'public');
                $institution->image = '/storage/' . $imagePath;
            }

            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('logos', 'public');
                $institution->logo = '/storage/' . $logoPath;
            }

            if ($request->hasFile('about_image')) {
                $aboutImagePath = $request->file('about_image')->store('about-images', 'public');
                $institution->about_image = '/storage/' . $aboutImagePath;
            }

            if ($request->hasFile('principal_image')) {
                $principalImagePath = $request->file('principal_image')->store('principal-images', 'public');
                $institution->principal_image = '/storage/' . $principalImagePath;
            }

            // Update institution data
            $institution->update([
                'name' => $request->name,
                'welcome_note' => $request->welcome_note,
                'about_text' => $request->about_text,
                'leadership_message_type' => $request->leadership_message_type,
                'leadership_message' => $request->leadership_message,
                'address' => $request->address,
                'phone' => $request->phone,
                'email' => $request->email,
                'website' => $request->website,
                'facebook_url' => $request->facebook_url,
                'instagram_url' => $request->instagram_url,
                'linkedin_url' => $request->linkedin_url,
                'x_url' => $request->x_url,
                'threads_url' => $request->threads_url,
                'tiktok_url' => $request->tiktok_url,
                'show_facebook' => $request->has('show_facebook') ? 1 : 0,
                'show_instagram' => $request->has('show_instagram') ? 1 : 0,
                'show_linkedin' => $request->has('show_linkedin') ? 1 : 0,
                'show_website' => $request->has('show_website') ? 1 : 0,
                'show_x' => $request->has('show_x') ? 1 : 0,
                'show_threads' => $request->has('show_threads') ? 1 : 0,
                'show_tiktok' => $request->has('show_tiktok') ? 1 : 0,
                'map' => $request->map,
            ]);

            // Update existing programs
            if ($request->has('programs')) {
                foreach ($request->programs as $programId => $programData) {
                    $program = Program::find($programId);
                    if ($program && $program->institution_id === $institution->id) {
                        $program->update([
                            'duration' => $programData['duration'] ?? null,
                            'annual_fee' => $programData['annual_fee'] ?? null,
                            'program_detail' => $programData['program_detail'] ?? null,
                        ]);
                    }
                }
            }

            // Add new programs
            if ($request->has('new_programs')) {
                foreach ($request->new_programs as $newProgramData) {
                    if (!empty($newProgramData['program_name'])) {
                        $institution->programs()->create([
                            'program_name' => $newProgramData['program_name'],
                            'duration' => $newProgramData['duration'] ?? null,
                            'annual_fee' => $newProgramData['annual_fee'] ?? null,
                            'program_detail' => $newProgramData['program_detail'] ?? null,
                        ]);
                    }
                }
            }

            // Delete selected testimonials
            if ($request->filled('delete_testimonials')) {
                foreach ($request->delete_testimonials as $testimonialId) {
                    $testimonial = Testimonial::where('institution_id', $institution->id)
                        ->where('id', $testimonialId)
                        ->first();

                    if ($testimonial) {
                        if ($testimonial->image) {
                            Storage::disk('public')->delete($testimonial->image);
                        }
                        $testimonial->delete();
                    }
                }
            }

            // Update existing testimonials
            if ($request->has('testimonials')) {
                foreach ($request->testimonials as $testimonialId => $testimonialData) {
                    $testimonial = Testimonial::where('institution_id', $institution->id)
                        ->where('id', $testimonialId)
                        ->first();

                    if ($testimonial) {
                        $testimonial->testimonial_by = $testimonialData['testimonial_by'] ?? $testimonial->testimonial_by;
                        $testimonial->testimonial = $testimonialData['testimonial'] ?? $testimonial->testimonial;

                        $imageKey = "testimonials.$testimonialId.image";
                        if ($request->hasFile($imageKey)) {
                            if ($testimonial->image) {
                                Storage::disk('public')->delete($testimonial->image);
                            }
                            $path = $request->file($imageKey)->store('testimonials', 'public');
                            $testimonial->image = $path;
                        }

                        $testimonial->save();
                    }
                }
            }

            // Add new testimonials
            if ($request->has('new_testimonials')) {
                foreach ($request->new_testimonials as $index => $testimonialData) {
                    if (empty($testimonialData['testimonial_by']) && empty($testimonialData['testimonial'])) {
                        continue;
                    }

                    $path = null;
                    $imageKey = "new_testimonials.$index.image";
                    if ($request->hasFile($imageKey)) {
                        $path = $request->file($imageKey)->store('testimonials', 'public');
                    }

                    $institution->testimonials()->create([
                        'testimonial_by' => $testimonialData['testimonial_by'] ?? 'Student',
                        'testimonial' => $testimonialData['testimonial'] ?? null,
                        'image' => $path,
                    ]);
                }
            }

            return response()->json(['success' => true, 'message' => 'Profile updated successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error updating profile: ' . $e->getMessage()], 500);
        }
    }

    public function storeProgram(Request $request)
    {
        $institution = $this->resolveInstitution($request);
        
        if (!$institution) {
            abort(404, 'Institution not found');
        }

        $request->validate([
            'program_name' => 'required|string|max:255',
            'program_detail' => 'nullable|string',
            'duration' => 'nullable|string|max:100',
            'annual_fee' => 'nullable|string|max:100',
        ]);

        $institution->programs()->create([
            'program_name' => $request->program_name,
            'program_detail' => $request->program_detail,
            'duration' => $request->duration,
            'annual_fee' => $request->annual_fee,
        ]);

        return redirect()->route('admin.dashboard', array_filter([
            'institution_id' => Auth::user()->role === 'super_admin' ? $institution->id : null,
        ]))->with('success', 'Program added successfully!');
    }

    public function updateProgram(Request $request, Program $program)
    {
        $institution = $this->resolveInstitution($request);
        
        if (!$institution || $program->institution_id !== $institution->id) {
            abort(404, 'Program not found');
        }

        $request->validate([
            'program_name' => 'required|string|max:255',
            'program_detail' => 'nullable|string',
            'duration' => 'nullable|string|max:100',
            'annual_fee' => 'nullable|string|max:100',
        ]);

        $program->update([
            'program_name' => $request->program_name,
            'program_detail' => $request->program_detail,
            'duration' => $request->duration,
            'annual_fee' => $request->annual_fee,
        ]);

        return redirect()->route('admin.dashboard', array_filter([
            'institution_id' => Auth::user()->role === 'super_admin' ? $institution->id : null,
        ]))->with('success', 'Program updated successfully!');
    }

    public function deleteProgram(Request $request, Program $program)
    {
        $institution = $this->resolveInstitution($request);
        
        if (!$institution || $program->institution_id !== $institution->id) {
            return response()->json(['success' => false, 'message' => 'Program not found'], 404);
        }

        try {
            $program->delete();
            return response()->json(['success' => true, 'message' => 'Program deleted successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error deleting program: ' . $e->getMessage()], 500);
        }
    }
}