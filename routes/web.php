<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Institution;

Route::get('/', function () {
    return view('home');
});

// Search API route
Route::get('/search', [App\Http\Controllers\SearchController::class, 'search'])->name('search');

Route::get('/colleges', function () {
    $institutions = Institution::query()
        ->where(function ($q) {
            $q->where('institution_type', 'college')
              ->orWhere('college', 1);
        })
        ->orderBy('name')
        ->get();

    // Map to view-friendly structure with slugs
    $colleges = $institutions->map(function ($inst) {
        $slug = str($inst->name)->slug();
        return [
            'id' => $inst->id,
            'name' => $inst->name,
            'slug' => (string) $slug,
            'location' => $inst->address ?? 'Kathmandu, Nepal',
            'rating' => 4.5,
            'image' => $inst->image ?? '/images/college-placeholder.jpg',
            'excerpt' => $inst->welcome_note ? str($inst->welcome_note)->limit(150) : 'Explore programs, labs, faculty and admissions information.'
        ];
    });

    return view('colleges', ['colleges' => $colleges]);
});

// College details
Route::get('/colleges/{slug}', function (string $slug) {
    $inst = Institution::query()
        ->where(function ($q) {
            $q->where('institution_type', 'college')
              ->orWhere('college', 1);
        })->get()
        ->first(function ($i) use ($slug) {
            return str($i->name)->slug() == $slug;
        });

    abort_if(!$inst, 404);

    // Load programs and testimonials from database
    $programs = $inst->programs;
    $testimonials = $inst->testimonials;

    $college = [
        'id' => $inst->id,
        'name' => $inst->name,
        'slug' => (string) str($inst->name)->slug(),
        'location' => $inst->address ?? 'Kathmandu, Nepal',
        'rating' => 4.5,
        'image' => $inst->image ?? '/images/college-placeholder.jpg',
        'logo' => $inst->logo,
        'about_text' => $inst->about_text,
        'about_image' => $inst->about_image,
        'principal_image' => $inst->principal_image,
        'leadership_message_type' => $inst->leadership_message_type,
        'leadership_message' => $inst->leadership_message,
        'welcome_note' => $inst->welcome_note ?? 'Details coming soon.',
        'phone' => $inst->phone,
        'email' => $inst->email,
        'website' => $inst->website,
        'facebook_url' => $inst->facebook_url,
        'instagram_url' => $inst->instagram_url,
        'linkedin_url' => $inst->linkedin_url,
        'x_url' => $inst->x_url,
        'threads_url' => $inst->threads_url,
        'tiktok_url' => $inst->tiktok_url,
        'show_facebook' => $inst->show_facebook ?? true,
        'show_instagram' => $inst->show_instagram ?? true,
        'show_linkedin' => $inst->show_linkedin ?? true,
        'show_website' => $inst->show_website ?? true,
        'show_x' => $inst->show_x ?? true,
        'show_threads' => $inst->show_threads ?? true,
        'show_tiktok' => $inst->show_tiktok ?? true,
        'map' => $inst->map,
        'programs' => $programs,
        'testimonials' => $testimonials
    ];

    return view('college-show', compact('college'));
});

Route::get('/institution', function () {
    $institutions = Institution::query()
        ->where(function ($q) {
            $q->whereNull('institution_type')->orWhere('institution_type', '!=', 'college');
        })
        ->orderBy('name')
        ->get();

    $list = $institutions->map(function ($inst) {
        return [
            'id' => $inst->id,
            'name' => $inst->name,
            'slug' => (string) str($inst->name)->slug(),
            'location' => $inst->address ?? 'Kathmandu, Nepal',
            'image' => $inst->image ?? '/images/college-placeholder.jpg',
            'excerpt' => $inst->welcome_note ? str($inst->welcome_note)->limit(150) : 'Explore programs, labs, faculty and admissions information.',
        ];
    });

    return view('institution', ['institutions' => $list]);
});

Route::get('/institution/{slug}', function (string $slug) {
    $inst = Institution::query()->get()->first(function ($i) use ($slug) {
        return str($i->name)->slug() == $slug;
    });

    abort_if(!$inst, 404);

    // Load programs and testimonials from database
    $programs = $inst->programs;
    $testimonials = $inst->testimonials;

    $mapped = [
        'id' => $inst->id,
        'name' => $inst->name,
        'slug' => (string) str($inst->name)->slug(),
        'location' => $inst->address ?? 'Kathmandu, Nepal',
        'image' => $inst->image ?? '/images/college-placeholder.jpg',
        'logo' => $inst->logo,
        'about_text' => $inst->about_text,
        'about_image' => $inst->about_image,
        'leadership_message_type' => $inst->leadership_message_type,
        'leadership_message' => $inst->leadership_message,
        'welcome_note' => $inst->welcome_note ?? 'Details coming soon.',
        'phone' => $inst->phone,
        'email' => $inst->email,
        'website' => $inst->website,
        'facebook_url' => $inst->facebook_url,
        'instagram_url' => $inst->instagram_url,
        'linkedin_url' => $inst->linkedin_url,
        'x_url' => $inst->x_url,
        'threads_url' => $inst->threads_url,
        'tiktok_url' => $inst->tiktok_url,
        'show_facebook' => $inst->show_facebook ?? true,
        'show_instagram' => $inst->show_instagram ?? true,
        'show_linkedin' => $inst->show_linkedin ?? true,
        'show_website' => $inst->show_website ?? true,
        'show_x' => $inst->show_x ?? true,
        'show_threads' => $inst->show_threads ?? true,
        'show_tiktok' => $inst->show_tiktok ?? true,
        'map' => $inst->map,
        'programs' => $programs,
        'testimonials' => $testimonials
    ];

    return view('institution-show', ['inst' => $mapped]);
});

// Enable Laravel Breeze auth routes (login, register, password, etc.)
require __DIR__.'/auth.php';

// Role-based dashboard routes (for future use)
Route::middleware('auth')->group(function () {
    Route::get('/super/dashboard', function () { return view('dashboard'); })->name('super.dashboard');
    Route::get('/institution/dashboard', function () { return view('dashboard'); })->name('institution.dashboard');
    
    // New comprehensive admin dashboard
    Route::get('/admin/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::put('/admin/profile/update', [App\Http\Controllers\AdminController::class, 'updateProfile'])->name('admin.profile.update');
    Route::post('/admin/programs', [App\Http\Controllers\AdminController::class, 'storeProgram'])->name('admin.programs.store');
    Route::put('/admin/programs/{program}', [App\Http\Controllers\AdminController::class, 'updateProgram'])->name('admin.programs.update');
    Route::delete('/admin/programs/{program}', [App\Http\Controllers\AdminController::class, 'deleteProgram'])->name('admin.programs.delete');
    
    // Legacy profile management routes (keeping for backward compatibility)
    Route::get('/profile/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    
    // Testimonial management routes for institution admins
    Route::get('/testimonials', [App\Http\Controllers\TestimonialController::class, 'index'])->name('testimonials.index');
    Route::get('/testimonials/create', [App\Http\Controllers\TestimonialController::class, 'create'])->name('testimonials.create');
    Route::post('/testimonials', [App\Http\Controllers\TestimonialController::class, 'store'])->name('testimonials.store');
    Route::get('/testimonials/{testimonial}/edit', [App\Http\Controllers\TestimonialController::class, 'edit'])->name('testimonials.edit');
    Route::put('/testimonials/{testimonial}', [App\Http\Controllers\TestimonialController::class, 'update'])->name('testimonials.update');
    Route::delete('/testimonials/{testimonial}', [App\Http\Controllers\TestimonialController::class, 'destroy'])->name('testimonials.destroy');
});
