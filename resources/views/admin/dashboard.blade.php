@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(!empty($isSuperAdmin))
            <div class="mb-4">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-[#E91E63] transition-colors">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back to all institutions
                </a>
            </div>
        @endif

        <form id="adminForm" method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @if(!empty($isSuperAdmin))
                <input type="hidden" name="institution_id" value="{{ $institution->id }}">
            @endif

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">
                <!-- Institution Header Section -->
                <div class="p-8 relative">
                    <!-- Background Image -->
                    <div class="absolute inset-0 bg-cover bg-center" 
                         style="background-image: url('{{ $institution->image ?? '/images/college-placeholder.jpg' }}')"></div>
                    <!-- Dim and Blur Overlay -->
                    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
                    
                    <div class="relative z-10 text-center">
                        <h1 class="text-4xl font-bold text-white mb-4">{{ $institution->name }}</h1>
                        <p class="text-white text-lg mb-6">{{ $institution->welcome_note ?? 'Where Creativity meets Craftsmanship, Shaping the future of fashion through innovative design education and industry excellence' }}</p>
                        
                        <!-- Change Background Button -->
                        <div class="text-center">
                            <label for="background_image" class="inline-block bg-white/20 backdrop-blur-sm text-white px-6 py-3 rounded-lg border border-white/30 hover:bg-white/30 transition-colors cursor-pointer mb-2">
                                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Change Background
                            </label>
                            <input type="file" id="background_image" name="image" accept="image/*" class="hidden" onchange="previewBackgroundImage(this)">
                            <p class="text-white/80 text-sm mt-3">Max size: 40MB | Formats: JPG, PNG, GIF, WebP</p>
                        </div>
                    </div>
                </div>

                <!-- College Logo Section -->
                <div class="p-8">
                    <h3 class="text-xl font-bold text-[#E91E63] mb-4">College Logo</h3>
                    <div class="flex items-center space-x-6">
                        <div class="w-32 h-32 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center bg-gray-50">
                            @if($institution->logo)
                                <img id="logoPreview" src="{{ $institution->logo }}" alt="Logo" class="w-full h-full object-contain rounded-lg">
                            @else
                                <svg id="logoPlaceholder" class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            @endif
                        </div>
                        <div>
                            <label for="logo" class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition-colors cursor-pointer mb-2 inline-block">
                                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                                Upload Logo
                            </label>
                            <input type="file" id="logo" name="logo" accept="image/*" class="hidden" onchange="previewLogo(this)">
                            <p class="text-sm text-gray-500 mt-3">Max size: 10MB | Formats: JPG, PNG, GIF, WebP | Recommended: 200x200px</p>
                        </div>
                        </div>
                    </div>
                </div>

            <!-- About Section Card -->
            <div class="bg-white rounded-2xl shadow-sm border mb-8">
                <div class="p-8">
                    <div class="mb-6">
                        <h3 class="text-xl font-bold text-[#E91E63]">About Section</h3>
                        <p class="text-gray-600">Edit your institution's story and mission</p>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Institution Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Institution Name</label>
                            <input type="text" name="name" value="{{ $institution->name }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                                   placeholder="Enter institution name" required>
                        </div>
                        
                        <!-- Welcome Note -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Welcome Note</label>
                            <textarea name="welcome_note" rows="4" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                                      placeholder="Enter welcome message">{{ $institution->welcome_note ?? 'Where Creativity meets Craftsmanship, Shaping the future of fashion through innovative design education and industry excellence' }}</textarea>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-6">
                        <!-- About Text -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">About Text</label>
                            <textarea name="about_text" rows="8" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                                      placeholder="Welcome to our prestigious Fashion College, where creativity meets excellence...">{{ $institution->about_text ?? 'Welcome to our prestigious Fashion College, where creativity meets excellence. For over two decades, we have been nurturing the next generation of fashion designers, stylists, and industry leaders. Our comprehensive programs combine traditional craftsmanship with cutting-edge technology, preparing students for successful careers in the dynamic world of fashion.' }}</textarea>
                            
                            <!-- Formatting Options -->
                            <div class="flex space-x-2 mt-2">
                                <button type="button" class="px-3 py-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300" onclick="formatText('bold')">B</button>
                                <button type="button" class="px-3 py-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300" onclick="formatText('italic')">I</button>
                                <button type="button" class="px-3 py-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300" onclick="formatText('underline')">U</button>
                            </div>
                        </div>
                        
                        <!-- About Image -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">About Image</label>
                            <div class="w-full h-48 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center bg-gray-50">
                                @if($institution->about_image)
                                    <img id="aboutImagePreview" src="{{ $institution->about_image }}" alt="About Image" class="w-full h-full object-cover rounded-lg">
                                @else
                                    <div id="aboutImagePlaceholder" class="text-center">
                                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <p class="text-gray-500">Upload About Image</p>
                                    </div>
                                @endif
                            </div>
                            <label for="about_image" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors cursor-pointer mb-2 inline-block">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                                Upload New Image
                            </label>
                            <input type="file" id="about_image" name="about_image" accept="image/*" class="hidden" onchange="previewAboutImage(this)">
                            <p class="text-sm text-gray-500 mt-3">Max size: 40MB | Formats: JPG, PNG, GIF, WebP</p>
                        </div>
                        </div>
                    </div>
                </div>

            <!-- Leadership Message Section Card -->
            <div class="bg-white rounded-2xl shadow-sm border mb-8">
                <div class="p-8">
                    <div class="mb-6">
                        <h3 class="text-xl font-bold text-[#E91E63]">Leadership Message</h3>
                        <p class="text-gray-600">Add a message from your institution's leadership</p>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Message Type</label>
                            <select name="leadership_message_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="principal" {{ ($institution->leadership_message_type ?? 'principal') === 'principal' ? 'selected' : '' }}>Principal's Message</option>
                                <option value="director" {{ ($institution->leadership_message_type ?? '') === 'director' ? 'selected' : '' }}>Director's Message</option>
                                <option value="dean" {{ ($institution->leadership_message_type ?? '') === 'dean' ? 'selected' : '' }}>Dean's Message</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Message Content</label>
                            <textarea name="leadership_message" rows="6" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                                      placeholder="As the Principal of this esteemed institution...">{{ $institution->leadership_message ?? 'As the Principal of this esteemed institution, I am proud to welcome you to a place where fashion dreams become reality. Our commitment to excellence in education and industry partnerships ensures that every graduate leaves prepared to make their mark in the fashion world.' }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Principal Image Section Card -->
            <div class="bg-white rounded-2xl shadow-sm border mb-8">
                <div class="p-8">
                <div class="mb-6">
                    <h3 class="text-xl font-bold text-[#E91E63]">Principal's Image</h3>
                    <p class="text-gray-600">Upload a photo of your institution's principal</p>
                </div>
                
                <div class="flex items-center space-x-6">
                    <div class="w-48 h-48 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center bg-gray-50">
                        @if($institution->principal_image)
                            <img id="principalImagePreview" src="{{ $institution->principal_image }}" alt="Principal Image" class="w-full h-full object-cover rounded-lg">
                        @else
                            <div id="principalImagePlaceholder" class="text-center">
                                <svg class="w-16 h-16 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <p class="text-gray-500">Upload Principal's Photo</p>
                            </div>
                        @endif
                    </div>
                    <div>
                        <label for="principal_image" class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition-colors cursor-pointer mb-2 inline-block">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            Upload Principal's Image
                        </label>
                        <input type="file" id="principal_image" name="principal_image" accept="image/*" class="hidden" onchange="previewPrincipalImage(this)">
                        <p class="text-sm text-gray-500 mt-3">Max size: 40MB | Formats: JPG, PNG, GIF, WebP</p>
                    </div>
                        </div>
                    </div>
                </div>

            <!-- Programs Section Card -->
            <div class="bg-white rounded-2xl shadow-sm border mb-8">
                <div class="p-8">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-xl font-bold text-[#E91E63]">Programs</h3>
                            <p class="text-gray-600">Manage your educational programs</p>
                        </div>
                        <button type="button" onclick="addProgram()" class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition-colors">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            + Add Program
                        </button>
                    </div>

                    <!-- Programs Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" id="programsGrid">
                        @foreach($programs as $program)
                        <div class="bg-gray-50 rounded-lg p-6 relative program-card" data-program-id="{{ $program->id }}">
                            <button type="button" onclick="deleteProgram({{ $program->id }})" class="absolute top-4 right-4 text-red-500 hover:text-red-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                            
                            <h4 class="text-lg font-bold text-[#E91E63] mb-4">{{ $program->program_name }}</h4>
                            
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Duration</label>
                                    <input type="text" name="programs[{{ $program->id }}][duration]" value="{{ $program->duration ?? '2 Years' }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Annual Fee</label>
                                    <input type="text" name="programs[{{ $program->id }}][annual_fee]" value="{{ $program->annual_fee ?? '$7,500' }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Overview</label>
                                    <textarea name="programs[{{ $program->id }}][program_detail]" rows="3" 
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">{{ $program->program_detail ?? 'Comprehensive program covering design principles, pattern making, and garment construction.' }}</textarea>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    </div>
                </div>

            <!-- Student Testimonials Section -->
            <div class="bg-white rounded-2xl shadow-sm border mb-8">
                <div class="p-8">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-xl font-bold text-[#E91E63]">Student Testimonials</h3>
                            <p class="text-gray-600">Collect stories from your students and alumni.</p>
                        </div>
                        <button type="button" onclick="addTestimonialCard()" class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition-colors">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m6-6H6"></path>
                            </svg>
                            Add Testimonial
                        </button>
                    </div>

                    <div id="testimonialsGrid" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        @foreach($testimonials as $testimonial)
                        <div class="bg-gray-50 rounded-lg p-6 relative testimonial-card" data-testimonial-id="{{ $testimonial->id }}">
                            <button type="button" onclick="markTestimonialForDeletion({{ $testimonial->id }})" class="absolute top-4 right-4 text-red-500 hover:text-red-700" title="Remove testimonial">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Student Name</label>
                                    <input type="text" name="testimonials[{{ $testimonial->id }}][testimonial_by]" value="{{ old('testimonials.'.$testimonial->id.'.testimonial_by', $testimonial->testimonial_by) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="e.g., Priya Sharma">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Testimonial</label>
                                    <textarea name="testimonials[{{ $testimonial->id }}][testimonial]" rows=4 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="Share their experience...">{{ old('testimonials.'.$testimonial->id.'.testimonial', $testimonial->testimonial) }}</textarea>
                                </div>

                                <div class="flex items-center space-x-4">
                                    <div class="w-16 h-16 rounded-full overflow-hidden bg-white border border-dashed border-gray-300 flex items-center justify-center">
                                        @if($testimonial->image)
                                            <img src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->testimonial_by }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-gray-400 font-semibold">{{ strtoupper(substr($testimonial->testimonial_by, 0, 1)) }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        @php $fileId = 'testimonial_image_'.$testimonial->id; @endphp
                                        <label for="{{ $fileId }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors cursor-pointer inline-flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                            </svg>
                                            Replace Photo
                                        </label>
                                        <input type="file" id="{{ $fileId }}" name="testimonials[{{ $testimonial->id }}][image]" accept="image/*" class="hidden">
                                        <p class="text-xs text-gray-500 mt-1">Optional • JPG/PNG up to 2MB</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <p id="noTestimonialsMessage" class="text-gray-500 text-center py-6 {{ $testimonials->isEmpty() ? '' : 'hidden' }}">
                        No testimonials added yet. Click "Add Testimonial" to get started.
                    </p>
                </div>
            </div>

            <!-- Contact Details Section Card -->
            <div class="bg-white rounded-2xl shadow-sm border mb-8">
                <div class="p-8">
                    <div class="mb-6">
                        <h3 class="text-xl font-bold text-[#E91E63]">Contact Details</h3>
                        <p class="text-gray-600">Update your contact details and social media</p>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Contact Details -->
                        <div>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                                    <input type="text" name="address" value="{{ $institution->address ?? 'Bagmati, 644 Budhanilkantha Sadak, Bansbari' }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                                    <input type="text" name="phone" value="{{ $institution->phone ?? '4377201/4377897/4374738' }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <input type="email" name="email" value="{{ $institution->email ?? 'info@fashioncollege.edu' }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Social Media Links -->
                        <div>
                            <h4 class="text-lg font-bold text-[#E91E63] mb-4">Social Media Links</h4>
                            <p class="text-sm text-gray-600 mb-4">Select which social media links to display on your detail page</p>
                            <div class="space-y-3">
                                <!-- Facebook -->
                                <div class="border border-gray-200 rounded-lg p-3">
                                <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                        </svg>
                                    </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between mb-1">
                                                <label class="text-sm font-medium text-gray-700">Facebook</label>
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input type="checkbox" name="show_facebook" value="1" {{ ($institution->show_facebook ?? true) ? 'checked' : '' }} class="sr-only peer">
                                                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-purple-600"></div>
                                                </label>
                                            </div>
                                            <input type="text" name="facebook_url" value="{{ $institution->facebook_url ?? '' }}" 
                                                   placeholder="https://facebook.com/yourpage"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm">
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Instagram -->
                                <div class="border border-gray-200 rounded-lg p-3">
                                <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-gradient-to-br from-purple-600 via-pink-600 to-orange-500 rounded-full flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                        </svg>
                                    </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between mb-1">
                                                <label class="text-sm font-medium text-gray-700">Instagram</label>
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input type="checkbox" name="show_instagram" value="1" {{ ($institution->show_instagram ?? true) ? 'checked' : '' }} class="sr-only peer">
                                                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-purple-600"></div>
                                                </label>
                                            </div>
                                            <input type="text" name="instagram_url" value="{{ $institution->instagram_url ?? '' }}" 
                                                   placeholder="https://instagram.com/yourpage"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm">
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- LinkedIn -->
                                <div class="border border-gray-200 rounded-lg p-3">
                                <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-blue-800 rounded-full flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                        </svg>
                                    </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between mb-1">
                                                <label class="text-sm font-medium text-gray-700">LinkedIn</label>
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input type="checkbox" name="show_linkedin" value="1" {{ ($institution->show_linkedin ?? true) ? 'checked' : '' }} class="sr-only peer">
                                                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-purple-600"></div>
                                                </label>
                                            </div>
                                            <input type="text" name="linkedin_url" value="{{ $institution->linkedin_url ?? '' }}" 
                                                   placeholder="https://linkedin.com/company/yourpage"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm">
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- X (Twitter) -->
                                <div class="border border-gray-200 rounded-lg p-3">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-black rounded-full flex items-center justify-center flex-shrink-0">
                                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between mb-1">
                                                <label class="text-sm font-medium text-gray-700">X (Twitter)</label>
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input type="checkbox" name="show_x" value="1" {{ ($institution->show_x ?? true) ? 'checked' : '' }} class="sr-only peer">
                                                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-purple-600"></div>
                                                </label>
                                            </div>
                                            <input type="text" name="x_url" value="{{ $institution->x_url ?? '' }}" 
                                                   placeholder="https://x.com/yourpage"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm">
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Threads -->
                                <div class="border border-gray-200 rounded-lg p-3">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-black rounded-full flex items-center justify-center flex-shrink-0">
                                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12.186 8.672V18.78h2.454v-5.085h2.455V9.726h-2.455v-1.054c0-.516.412-.927.928-.927h1.527V4.5h-2.454c-1.59 0-2.909 1.319-2.909 2.909v1.263h-2.454v4.026h2.455z"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between mb-1">
                                                <label class="text-sm font-medium text-gray-700">Threads</label>
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input type="checkbox" name="show_threads" value="1" {{ ($institution->show_threads ?? true) ? 'checked' : '' }} class="sr-only peer">
                                                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-purple-600"></div>
                                                </label>
                                            </div>
                                            <input type="text" name="threads_url" value="{{ $institution->threads_url ?? '' }}" 
                                                   placeholder="https://threads.net/@yourpage"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm">
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- TikTok -->
                                <div class="border border-gray-200 rounded-lg p-3">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-black rounded-full flex items-center justify-center flex-shrink-0">
                                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between mb-1">
                                                <label class="text-sm font-medium text-gray-700">TikTok</label>
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input type="checkbox" name="show_tiktok" value="1" {{ ($institution->show_tiktok ?? true) ? 'checked' : '' }} class="sr-only peer">
                                                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-purple-600"></div>
                                                </label>
                                            </div>
                                            <input type="text" name="tiktok_url" value="{{ $institution->tiktok_url ?? '' }}" 
                                                   placeholder="https://tiktok.com/@yourpage"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm">
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Website -->
                                <div class="border border-gray-200 rounded-lg p-3">
                                <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-black rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="#ffffff" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9" stroke-width="2"></circle>
                                        <path d="M3 12h18" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M12 3v18" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M7 3c2 3 2 15 0 18" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M17 3c-2 3-2 15 0 18" stroke-width="2" stroke-linecap="round"></path>
                                        </svg>
                                    </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between mb-1">
                                                <label class="text-sm font-medium text-gray-700">Website</label>
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input type="checkbox" name="show_website" value="1" {{ ($institution->show_website ?? true) ? 'checked' : '' }} class="sr-only peer">
                                                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-purple-600"></div>
                                                </label>
                                            </div>
                                            <input type="text" name="website" value="{{ $institution->website ?? '' }}" 
                                                   placeholder="https://www.yourwebsite.com"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm">
                                        </div>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- Manage Map Location Section Card -->
            <div class="bg-white rounded-2xl shadow-sm border mb-8">
                <div class="p-8">
                    <div class="mb-6">
                        <h3 class="text-xl font-bold text-[#E91E63]">Manage Map Location</h3>
                        <p class="text-gray-600">Pinpoint your college on the map and ensure accurate directions for users.</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Map Link</label>
                        <input type="text" name="map" value="{{ $institution->map ?? '' }}" 
                               placeholder="Paste your link here"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>
                    </div>
                </div>

            <!-- Footer Actions Card -->
            <div class="bg-white rounded-2xl shadow-sm border">
                <div class="bg-gray-50 px-8 py-6 flex justify-between">
                    <button type="button" id="saveAdminChanges" onclick="handleSaveChanges(event)" class="bg-purple-600 text-white px-8 py-3 rounded-lg hover:bg-purple-700 transition-colors">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        Save All Changes
                    </button>
                    
                    <button type="button" onclick="window.location.reload()" class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600 transition-colors">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Cancel Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Image preview functions
function previewBackgroundImage(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const maxSize = 40 * 1024 * 1024; // 40MB in bytes
        
        if (file.size > maxSize) {
            showNotification('File size too large! Maximum size is 40MB.', 'error');
            input.value = ''; // Clear the input
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            document.querySelector('.bg-cover').style.backgroundImage = `url(${e.target.result})`;
            showNotification('Background image preview updated!', 'success');
        };
        reader.readAsDataURL(file);
    }
}

function previewLogo(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const maxSize = 10 * 1024 * 1024; // 10MB in bytes
        
        if (file.size > maxSize) {
            showNotification('File size too large! Maximum size is 10MB.', 'error');
            input.value = ''; // Clear the input
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            const logoPreview = document.getElementById('logoPreview');
            const logoPlaceholder = document.getElementById('logoPlaceholder');
            
            if (logoPreview) {
                logoPreview.src = e.target.result;
            } else {
                const img = document.createElement('img');
                img.id = 'logoPreview';
                img.src = e.target.result;
                img.className = 'w-full h-full object-contain rounded-lg';
                logoPlaceholder.parentNode.replaceChild(img, logoPlaceholder);
            }
            showNotification('Logo preview updated!', 'success');
        };
        reader.readAsDataURL(file);
    }
}

function previewAboutImage(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const maxSize = 40 * 1024 * 1024; // 40MB in bytes
        
        if (file.size > maxSize) {
            showNotification('File size too large! Maximum size is 40MB.', 'error');
            input.value = ''; // Clear the input
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            const aboutImagePreview = document.getElementById('aboutImagePreview');
            const aboutImagePlaceholder = document.getElementById('aboutImagePlaceholder');
            
            if (aboutImagePreview) {
                aboutImagePreview.src = e.target.result;
            } else {
                const img = document.createElement('img');
                img.id = 'aboutImagePreview';
                img.src = e.target.result;
                img.className = 'w-full h-full object-cover rounded-lg';
                aboutImagePlaceholder.parentNode.replaceChild(img, aboutImagePlaceholder);
            }
            showNotification('About image preview updated!', 'success');
        };
        reader.readAsDataURL(file);
    }
}

function previewPrincipalImage(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const maxSize = 40 * 1024 * 1024; // 40MB in bytes
        
        if (file.size > maxSize) {
            showNotification('File size too large! Maximum size is 40MB.', 'error');
            input.value = ''; // Clear the input
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            const principalImagePreview = document.getElementById('principalImagePreview');
            const principalImagePlaceholder = document.getElementById('principalImagePlaceholder');
            
            if (principalImagePreview) {
                principalImagePreview.src = e.target.result;
            } else {
                const img = document.createElement('img');
                img.id = 'principalImagePreview';
                img.src = e.target.result;
                img.className = 'w-full h-full object-cover rounded-lg';
                principalImagePlaceholder.parentNode.replaceChild(img, principalImagePlaceholder);
            }
            showNotification('Principal image preview updated!', 'success');
        };
        reader.readAsDataURL(file);
    }
}

// Text formatting functions
function formatText(command) {
    const textarea = document.querySelector('textarea[name="about_text"]');
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const selectedText = textarea.value.substring(start, end);
    
    let formattedText = '';
    switch(command) {
        case 'bold':
            formattedText = `<strong>${selectedText}</strong>`;
            break;
        case 'italic':
            formattedText = `<em>${selectedText}</em>`;
            break;
        case 'underline':
            formattedText = `<u>${selectedText}</u>`;
            break;
    }
    
    textarea.value = textarea.value.substring(0, start) + formattedText + textarea.value.substring(end);
}

// Program management functions
let programCounter = 0;
let testimonialCounter = {{ $testimonials->count() }};

function addProgram() {
    const programsGrid = document.getElementById('programsGrid');
    programCounter++;
    
    const newProgram = document.createElement('div');
    newProgram.className = 'bg-gray-50 rounded-lg p-6 relative program-card';
    newProgram.innerHTML = `
        <button type="button" onclick="deleteNewProgram(this)" class="absolute top-4 right-4 text-red-500 hover:text-red-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
        </button>
        
        <h4 class="text-lg font-bold text-[#E91E63] mb-4">New Program</h4>
        
        <div class="space-y-3">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Program Name</label>
                <input type="text" name="new_programs[${programCounter}][program_name]" value="New Program" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Duration</label>
                <input type="text" name="new_programs[${programCounter}][duration]" value="2 Years" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Annual Fee</label>
                <input type="text" name="new_programs[${programCounter}][annual_fee]" value="$7,500" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Overview</label>
                <textarea name="new_programs[${programCounter}][program_detail]" rows="3" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">Comprehensive program covering design principles, pattern making, and garment construction.</textarea>
            </div>
        </div>
    `;
    
    programsGrid.appendChild(newProgram);
}

function addTestimonialCard() {
    const testimonialsGrid = document.getElementById('testimonialsGrid');
    testimonialCounter++;

    const card = document.createElement('div');
    card.className = 'bg-gray-50 rounded-lg p-6 relative testimonial-card';
    const imageInputId = `new_testimonial_image_${testimonialCounter}`;

    card.innerHTML = `
        <button type="button" onclick="removeNewTestimonial(this)" class="absolute top-4 right-4 text-red-500 hover:text-red-700" title="Remove testimonial">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Student Name</label>
                <input type="text" name="new_testimonials[${testimonialCounter}][testimonial_by]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="e.g., Priya Sharma">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Testimonial</label>
                <textarea name="new_testimonials[${testimonialCounter}][testimonial]" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="Share their experience..."></textarea>
            </div>
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 rounded-full bg-white border border-dashed border-gray-300 flex items-center justify-center text-gray-400 font-semibold">
                    ?
                </div>
                <div>
                    <label for="${imageInputId}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors cursor-pointer inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        Upload Photo
                    </label>
                    <input type="file" id="${imageInputId}" name="new_testimonials[${testimonialCounter}][image]" accept="image/*" class="hidden">
                    <p class="text-xs text-gray-500 mt-1">Optional • JPG/PNG up to 2MB</p>
                </div>
            </div>
        </div>
    `;

    testimonialsGrid.appendChild(card);
    toggleNoTestimonialMessage();
}

function removeNewTestimonial(button) {
    button.closest('.testimonial-card').remove();
    toggleNoTestimonialMessage();
}

function markTestimonialForDeletion(testimonialId) {
    if (!confirm('Delete this testimonial? This cannot be undone.')) {
        return;
    }

    const form = document.getElementById('adminForm');
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'delete_testimonials[]';
    input.value = testimonialId;
    form.appendChild(input);

    const card = document.querySelector(\`[data-testimonial-id="\${testimonialId}"]\`);
    if (card) {
        card.remove();
    }

    toggleNoTestimonialMessage();
}

function toggleNoTestimonialMessage() {
    const grid = document.getElementById('testimonialsGrid');
    const message = document.getElementById('noTestimonialsMessage');
    if (!grid || !message) {
        return;
    }
    const hasCards = grid.querySelectorAll('.testimonial-card').length > 0;
    message.classList.toggle('hidden', hasCards);
}

function deleteProgram(programId) {
    if (confirm('Are you sure you want to delete this program?')) {
        fetch(`/admin/programs/${programId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.querySelector(`[data-program-id="${programId}"]`).remove();
                showNotification('Program deleted successfully!', 'success');
            } else {
                showNotification('Error deleting program', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error deleting program', 'error');
        });
    }
}

function deleteNewProgram(element) {
    element.closest('.program-card').remove();
}

// Notification system
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg text-white z-50 ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    }`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

const adminForm = document.getElementById('adminForm');
const saveButton = document.getElementById('saveAdminChanges');

if (adminForm) {
    adminForm.addEventListener('submit', (event) => {
        event.preventDefault();
    });
}

async function handleSaveChanges(event) {
    if (event) {
        event.preventDefault();
    }

    if (!adminForm || !saveButton) {
        return;
    }

    saveButton.disabled = true;
    saveButton.classList.add('opacity-70', 'cursor-not-allowed');

    try {
        const response = await fetch(adminForm.action, {
            method: 'POST',
            body: new FormData(adminForm),
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        const data = await response.json().catch(() => ({}));

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Error updating profile');
        }

        showNotification('Profile updated successfully!', 'success');
    } catch (error) {
        console.error('Error:', error);
        showNotification(error.message || 'Network error occurred', 'error');
    } finally {
        saveButton.disabled = false;
        saveButton.classList.remove('opacity-70', 'cursor-not-allowed');
    }
}
</script>
@endsection
