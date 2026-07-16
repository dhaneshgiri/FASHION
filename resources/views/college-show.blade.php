@extends('layouts.app')

@section('content')
    <!-- Hero -->
    <section class="relative bg-black text-white">
        <div class="relative h-[70vh] min-h-[500px]">
            <img src="{{ $college['image'] }}" alt="{{ $college['name'] }}" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/50"></div>

            <div class="absolute inset-0 flex flex-col items-center justify-center px-6 text-center">
                <h1 class="text-3xl md:text-5xl font-bold" style="font-family: 'Playfair Display', serif;">
                    {{ $college['name'] }}
                </h1>
                <div class="mt-4 text-center">
                    <div class="inline-block bg-black/40 backdrop-blur-sm border border-white/40 rounded-lg px-6 py-4 max-w-2xl">
                        <p class="text-lg text-white leading-relaxed">
                        Where creativity meets craftsmanship. Shaping the future of fashion,<br>
                        <span class="text-base">through innovative design education and industry excellence.</span>
                    </p>
                    </div>
                </div>
                <div class="mt-10 flex flex-col sm:flex-row gap-4">
                    <a href="#programs" class="bg-[#E91E63] text-white px-6 py-3 rounded-full font-semibold hover:bg-[#d81b60] transition-colors">
                        Explore Programs
                    </a>
                    <a href="#contact" class="bg-white/20 backdrop-blur-sm text-white px-6 py-3 rounded-full font-semibold hover:bg-white/30 transition-colors border border-white/30">
                        Get In Touch
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    

    <!-- About Section -->
    <section class="py-16 px-6 lg:px-16 bg-gray-50">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Column - Logo and Text -->
                <div class="space-y-8">
                    <!-- Logo -->
                    <div class="flex justify-center">
                        @if($college['logo'])
                            <img src="{{ $college['logo'] }}" alt="{{ $college['name'] }} Logo" class="h-20 w-auto object-contain">
                        @else
                            <img src="/images/namuna-logo.png" alt="{{ $college['name'] }} Logo" class="h-20 w-auto object-contain">
                        @endif
                    </div>
                    
                    <!-- About Text -->
                    <div class="space-y-4">
                        @if($college['about_text'])
                            <div class="text-gray-700 leading-relaxed">
                                {!! $college['about_text'] !!}
                            </div>
                        @else
                            <p class="text-gray-700 leading-relaxed">
                                Founded in 1985, {{ $college['name'] }} has been at the forefront of fashion education, nurturing creative minds and shaping industry leaders. Our comprehensive programs combine traditional craftsmanship with cutting-edge technology.
                            </p>
                            <p class="text-gray-700 leading-relaxed">
                                With state-of-the-art facilities, renowned faculty, and strong industry partnerships, we provide students with the skills and connections needed to excel in the dynamic world of fashion.
                            </p>
                        @endif
                    </div>
                    
                    <!-- Statistics -->
                    <div class="grid grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-[#E91E63]">2,500+</div>
                            <div class="text-sm text-gray-600">Graduates</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-[#E91E63]">95%</div>
                            <div class="text-sm text-gray-600">Job Placement</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-[#E91E63]">{{ $college['programs']->count() }}</div>
                            <div class="text-sm text-gray-600">Programs</div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column - Image -->
                <div class="relative">
                    @if($college['about_image'])
                        <img src="{{ $college['about_image'] }}" alt="{{ $college['name'] }} About" class="w-full h-96 object-cover rounded-xl shadow-lg">
                    @else
                    <img src="/images/fashion-workshop.jpg" alt="Fashion Workshop" class="w-full h-96 object-cover rounded-xl shadow-lg">
                    @endif
                </div>
            </div>
        </div>
    </section>

                <!-- Leadership Message -->
                @if($college['leadership_message'])
                <div class="mt-10 max-w-4xl mx-auto">
                    <div class="flex flex-col md:flex-row gap-6 items-start">
                        <!-- Principal Image - Box Format -->
                        <div class="md:w-80 flex-shrink-0">
                            @if($college['principal_image'])
                                <img src="{{ $college['principal_image'] }}" alt="Principal" class="w-full h-80 object-cover rounded-xl shadow-lg">
                    @else
                                <img src="/images/principal.jpg" alt="Principal" class="w-full h-80 object-cover rounded-xl shadow-lg">
                    @endif
                        </div>
                        
                        <!-- Message Content -->
                        <div class="flex-1 bg-white rounded-xl border shadow-sm p-6">
                            <h3 class="text-xl font-semibold mb-4">
                            @if($college['leadership_message_type'] === 'principal')
                                Principal's Message
                            @elseif($college['leadership_message_type'] === 'director')
                                Director's Message
                            @elseif($college['leadership_message_type'] === 'dean')
                                Dean's Message
                            @else
                                Leadership Message
                            @endif
                        </h3>
                            <div class="text-black/80 leading-relaxed">
                            {!! $college['leadership_message'] !!}
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <!-- Default Principal Message -->
                <div class="mt-10 max-w-4xl mx-auto">
                    <div class="flex flex-col md:flex-row gap-6 items-start">
                        <!-- Principal Image - Box Format -->
                        <div class="md:w-80 flex-shrink-0">
                            <img src="/images/principal.jpg" alt="Principal" class="w-full h-80 object-cover rounded-xl shadow-lg">
                        </div>
                        
                        <!-- Message Content -->
                        <div class="flex-1 bg-white rounded-xl border shadow-sm p-6">
                            <h3 class="text-xl font-semibold mb-4">Principal's Message</h3>
                            <p class="text-black/80 leading-relaxed mb-4">We believe in blending industry-led curriculum with creativity and practical exposure. Our commitment is to nurture designers who lead with empathy, innovation, and craftsmanship.</p>
                            <div class="text-sm text-gray-600">Geetanjali Thapa<br>Principal, {{ $college['name'] }}</div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Programs Section -->
                <div id="programs" class="mt-12">
                    <h3 class="text-2xl font-bold text-center mb-3" style="font-family: 'Playfair Display', serif;">Our Programs</h3>
                    <p class="text-center text-gray-600 mb-6 text-sm max-w-2xl mx-auto">Comprehensive fashion education programs designed to prepare you for a successful career in the fashion industry</p>
                    
                    <!-- Program Cards with Navigation -->
                    <div class="max-w-4xl mx-auto relative">
                        <!-- Left Arrow -->
                        <button onclick="previousPrograms()" class="absolute left-0 top-1/2 -translate-y-1/2 -ml-4 w-8 h-8 rounded-full bg-gray-200 hover:bg-gray-300 flex items-center justify-center transition-colors z-10">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        
                        <!-- Right Arrow -->
                        <button onclick="nextPrograms()" class="absolute right-0 top-1/2 -translate-y-1/2 -mr-4 w-8 h-8 rounded-full bg-gray-200 hover:bg-gray-300 flex items-center justify-center transition-colors z-10">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                        
                        <!-- Program Cards Container -->
                        <div id="programsContainer" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 overflow-hidden">
                        @forelse($college['programs']->take(3) as $index => $program)
                        <div class="bg-white rounded-lg shadow-sm border p-4 hover:shadow-md transition-shadow cursor-pointer" onclick="showProgramDetail({{ $index }})">
                            <div class="w-10 h-10 rounded-lg bg-[#E91E63] flex items-center justify-center mb-3">
                                @if($index == 0)
                                    <!-- Fashion Design Icon -->
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                    </svg>
                                @elseif($index == 1)
                                    <!-- Fashion Marketing Icon -->
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6z"/>
                                    </svg>
                                @else
                                    <!-- Fashion Styling Icon -->
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                @endif
                            </div>
                            <h4 class="text-base font-bold text-gray-900 mb-2">{{ $program->program_name }}</h4>
                            <p class="text-xs text-gray-600 mb-2">{{ Str::limit($program->program_detail, 80) }}</p>
                            <div class="text-xs text-gray-500 mb-2">Duration: {{ $program->duration ?? '3 Years' }}</div>
                            <span class="text-[#E91E63] text-xs font-medium">Learn More →</span>
                        </div>
                        @empty
                        <div class="col-span-full text-center text-gray-500 py-8">
                            <p>No programs available at the moment.</p>
                        </div>
                        @endforelse
                        </div>
                    </div>
                    
                    <!-- Program Detail Section (Initially Hidden) -->
                    <div id="programDetailSection" class="hidden max-w-4xl mx-auto">
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                            <!-- Pink Header -->
                            <div class="bg-[#E91E63] p-6 relative">
                                <button onclick="hideProgramDetail()" class="absolute top-4 right-4 text-white hover:text-gray-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                                <div>
                                    <h2 id="programTitle" class="text-3xl font-bold text-white mb-3 flex items-center">
                                        <span class="text-white mr-2">*</span>
                                        Fashion Marketing
                                    </h2>
                                    <div class="space-y-2">
                                        <p id="programDuration" class="text-white flex items-center">
                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                            </svg>
                                            Duration: 4 Years
                                        </p>
                                        <p id="programInvestment" class="text-white flex items-center">
                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                                            </svg>
                                            Investment: Rs. 8,50,000 (total)
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- White Body -->
                            <div class="p-6">
                                <div class="mb-8">
                                    <h3 class="text-xl font-bold text-gray-900 mb-4">Program Overview</h3>
                                    <p id="programOverview" class="text-gray-600 leading-relaxed">
                                        Where creativity meets commerce. The Fashion Marketing program explores brand identity, consumer psychology, global trends, and digital storytelling. Designed for those who aspire to shape the future of fashion communication, this course blends strategic insight with editorial flair. Blending creativity with business strategy, this program prepares students for global fashion careers. Learn brand development, consumer behavior, digital marketing, retail management, and fashion trend analysis. Graduates are equipped for roles in fashion branding, merchandising, and marketing management.
                                    </p>
                                </div>
                                
                                <div class="mb-8">
                                    <h3 class="text-xl font-bold text-gray-900 mb-4">Annual Fee</h3>
                                    <div class="space-y-2">
                                        <div class="flex items-center">
                                            <span class="text-gray-600 mr-2">•</span>
                                            <span class="text-gray-600">Year 1- Rs. 3,000</span>
                                        </div>
                                        <div class="flex items-center">
                                            <span class="text-gray-600 mr-2">•</span>
                                            <span class="text-gray-600">Year 2- Rs. 3,200</span>
                                        </div>
                                        <div class="flex items-center">
                                            <span class="text-gray-600 mr-2">•</span>
                                            <span class="text-gray-600">Year 3- Rs. 3,500</span>
                                        </div>
                                        <div class="flex items-center">
                                            <span class="text-gray-600 mr-2">•</span>
                                            <span class="text-gray-600">Year 4- Rs. 3,800</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="text-center">
                                    <button class="bg-teal-500 hover:bg-teal-600 text-white px-8 py-3 rounded-lg font-bold transition-colors">
                                        Apply Now
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonials (full width, equal card sizes) -->
                <div class="mt-12 bg-gray-50 rounded-2xl p-6">
                    <h3 class="text-xl font-semibold text-center">Student Testimonials</h3>
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                        @forelse($college['testimonials'] as $testimonial)
                        <div class="rounded-xl bg-white border p-5 h-full">
                            <!-- Profile Section -->
                            <div class="flex items-center mb-4">
                                @if($testimonial->image)
                                    <img src="{{ asset('storage/' . $testimonial->image) }}" 
                                         alt="{{ $testimonial->testimonial_by }}" 
                                         class="w-10 h-10 rounded-full object-cover border-2 border-gray-200">
                                @else
                                    <div class="w-10 h-10 bg-[#E91E63] rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                        {{ substr($testimonial->testimonial_by, 0, 1) }}
                                    </div>
                                @endif
                                <div class="ml-3">
                                    <div class="font-semibold text-sm text-gray-900">{{ $testimonial->testimonial_by }}</div>
                                    <div class="text-xs text-gray-500">Fashion Design Graduate</div>
                                </div>
                            </div>
                            
                            <!-- Testimonial Content -->
                            <div class="text-sm text-gray-700 leading-relaxed">"{{ $testimonial->testimonial }}"</div>
                            
                            <!-- Date -->
                            <div class="mt-3 text-xs text-gray-400">{{ $testimonial->created_at->format('M Y') }}</div>
                        </div>
                        @empty
                        <div class="col-span-full text-center text-gray-500 py-8">
                            <p>No testimonials available at the moment.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Get in Touch (last section above footer) -->
    <section id="contact" class="py-12 px-6 lg:px-16">
        <div class="max-w-6xl mx-auto">
            <h3 class="text-2xl font-semibold text-center" style="font-family: 'Playfair Display', serif;">Get in Touch</h3>
            <p class="text-center text-sm text-gray-600 mt-2 max-w-3xl mx-auto">Ready to start your fashion journey? Contact us to learn more about our programs and admissions process.</p>

            <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                <!-- Map -->
                <div class="lg:col-span-2">
                    <div class="rounded-2xl overflow-hidden shadow-sm border">
                        @if(isset($college['map']) && $college['map'])
                            <iframe src="{{ $college['map'] }}" width="100%" height="420" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        @else
                            <iframe src="https://www.google.com/maps?q={{ urlencode($college['location'] ?? 'Kathmandu, Nepal') }}&output=embed" width="100%" height="420" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        @endif
                    </div>
                </div>

                <!-- Contact + Social Cards -->
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border p-6">
                        <h4 class="text-lg font-semibold" style="font-family: 'Playfair Display', serif;">Contact Information</h4>
                        <div class="mt-4 space-y-4 text-sm text-gray-700">
                            <div class="flex items-start space-x-3">
                                <span class="w-7 h-7 rounded-full bg-[#E91E63]/10 text-[#E91E63] flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </span>
                                <div>
                                    <div class="text-xs uppercase tracking-wide text-gray-500">Email</div>
                                    <div>
                                        {{ $college['email'] ?? (isset($college['website']) ? 'info@'.$college['website'] : 'info@example.com') }}
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <span class="w-7 h-7 rounded-full bg-[#E91E63]/10 text-[#E91E63] flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </span>
                                <div>
                                    <div class="text-xs uppercase tracking-wide text-gray-500">Phone</div>
                                    <div>{{ $college['phone'] ?? '+977-01-5550000' }}</div>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <span class="w-7 h-7 rounded-full bg-[#E91E63]/10 text-[#E91E63] flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </span>
                                <div>
                                    <div class="text-xs uppercase tracking-wide text-gray-500">Location</div>
                                    <div>{{ $college['location'] }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border p-6">
                        <h4 class="text-lg font-semibold" style="font-family: 'Playfair Display', serif;">Follow Us</h4>
                        <div class="mt-4 flex items-center space-x-4">
                            @if($college['show_facebook'] ?? false)
                                <a href="{{ $college['facebook_url'] ?: '#' }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-[#1877F2]/10 text-[#1877F2] flex items-center justify-center hover:bg-[#1877F2]/20 transition-colors" title="Facebook">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                    </svg>
                                </a>
                            @endif

                            @if($college['show_instagram'] ?? false)
                                <a href="{{ $college['instagram_url'] ?: '#' }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-gradient-to-br from-purple-600 via-pink-600 to-orange-500 flex items-center justify-center hover:opacity-90 transition-opacity" title="Instagram">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24" style="max-width: 20px; max-height: 20px;">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                    </svg>
                                </a>
                            @endif

                            @if($college['show_x'] ?? false)
                                <a href="{{ $college['x_url'] ?: '#' }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-black/10 text-black flex items-center justify-center hover:bg-black/20 transition-colors" title="X (Twitter)">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                    </svg>
                                </a>
                            @endif

                            @if($college['show_threads'] ?? false)
                                <a href="{{ $college['threads_url'] ?: '#' }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-black/10 text-black flex items-center justify-center hover:bg-black/20 transition-colors" title="Threads">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12.186 8.672V18.78h2.454v-5.085h2.455V9.726h-2.455v-1.054c0-.516.412-.927.928-.927h1.527V4.5h-2.454c-1.59 0-2.909 1.319-2.909 2.909v1.263h-2.454v4.026h2.455z"/>
                                    </svg>
                                </a>
                            @endif

                            @if($college['show_tiktok'] ?? false)
                                <a href="{{ $college['tiktok_url'] ?: '#' }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-black/10 text-black flex items-center justify-center hover:bg-black/20 transition-colors" title="TikTok">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" style="max-width: 20px; max-height: 20px;">
                                        <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                                    </svg>
                                </a>
                            @endif

                            @if($college['show_linkedin'] ?? false)
                                <a href="{{ $college['linkedin_url'] ?: '#' }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-[#0077B5]/10 text-[#0077B5] flex items-center justify-center hover:bg-[#0077B5]/20 transition-colors" title="LinkedIn">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                    </svg>
                                </a>
                            @endif

                            @if($college['show_website'] ?? false)
                                <a href="{{ $college['website'] ?: '#' }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-black text-white flex items-center justify-center hover:bg-black/80 transition-colors" title="Website">
                                    <svg class="w-5 h-5" fill="none" stroke="#ffffff" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9" stroke-width="2"></circle>
                                        <path d="M3 12h18" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M12 3v18" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M7 3c2 3 2 15 0 18" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M17 3c-2 3-2 15 0 18" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        const allPrograms = @json($college['programs']);
        let currentProgramIndex = 0;
        const programsPerPage = 3;
        
        function updateProgramsDisplay() {
            const container = document.getElementById('programsContainer');
            const startIndex = currentProgramIndex;
            const endIndex = Math.min(startIndex + programsPerPage, allPrograms.length);
            const programsToShow = allPrograms.slice(startIndex, endIndex);
            
            container.innerHTML = programsToShow.map((program, index) => {
                const actualIndex = startIndex + index;
                const iconSvg = getIconSvg(index);
                return `
                    <div class="bg-white rounded-lg shadow-sm border p-4 hover:shadow-md transition-shadow cursor-pointer" onclick="showProgramDetail(${actualIndex})">
                        <div class="w-10 h-10 rounded-lg bg-[#E91E63] flex items-center justify-center mb-3">
                            ${iconSvg}
                        </div>
                        <h4 class="text-base font-bold text-gray-900 mb-2">${program.program_name}</h4>
                        <p class="text-xs text-gray-600 mb-2">${program.program_detail ? program.program_detail.substring(0, 80) + '...' : 'Program details coming soon.'}</p>
                        <div class="text-xs text-gray-500 mb-2">Duration: ${program.duration || '3 Years'}</div>
                        <span class="text-[#E91E63] text-xs font-medium">Learn More →</span>
                    </div>
                `;
            }).join('');
        }
        
        function getIconSvg(index) {
            const icons = [
                '<svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>',
                '<svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6z"/></svg>',
                '<svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>'
            ];
            return icons[index % icons.length];
        }
        
        function previousPrograms() {
            if (currentProgramIndex > 0) {
                currentProgramIndex -= programsPerPage;
                updateProgramsDisplay();
            }
        }
        
        function nextPrograms() {
            if (currentProgramIndex + programsPerPage < allPrograms.length) {
                currentProgramIndex += programsPerPage;
                updateProgramsDisplay();
            }
        }
        
        function showProgramDetail(index) {
            const program = allPrograms[index];
            if (!program) return;
            
            document.getElementById('programTitle').textContent = `* ${program.program_name}`;
            document.getElementById('programDuration').textContent = `Duration: ${program.duration || '4 Years'}`;
            document.getElementById('programInvestment').textContent = `Investment: Rs. ${program.investment || '8,50,000'} (total)`;
            document.getElementById('programOverview').textContent = program.program_detail || 'Program details coming soon.';
            
            document.getElementById('programDetailSection').classList.remove('hidden');
            
            // Scroll to the detail section
            document.getElementById('programDetailSection').scrollIntoView({ 
                behavior: 'smooth',
                block: 'start'
            });
        }
        
        function hideProgramDetail() {
            document.getElementById('programDetailSection').classList.add('hidden');
        }
        
        // Initialize programs display
        updateProgramsDisplay();
    </script>
@endsection


