@extends('layouts.app')

@section('content')
<div class="py-12 px-6 lg:px-16">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold" style="font-family: 'Playfair Display', serif;">Manage Testimonials</h1>
                <p class="text-gray-600 mt-2">Add, edit, or remove student testimonials for {{ $institution->name }}</p>
            </div>
            <a href="{{ route('testimonials.create') }}" class="bg-[#E91E63] text-white px-6 py-3 rounded-lg hover:bg-[#C2185B] transition-colors">
                Add New Testimonial
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        @if($testimonials->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($testimonials as $testimonial)
                    <div class="bg-white rounded-xl border shadow-sm p-6">
                        <!-- Profile Section -->
                        <div class="flex items-center mb-4">
                            @if($testimonial->image)
                                <img src="{{ asset('storage/' . $testimonial->image) }}" 
                                     alt="{{ $testimonial->testimonial_by }}" 
                                     class="w-12 h-12 rounded-full object-cover border-2 border-gray-200">
                            @else
                                <div class="w-12 h-12 bg-[#E91E63] rounded-full flex items-center justify-center text-white font-semibold">
                                    {{ substr($testimonial->testimonial_by, 0, 1) }}
                                </div>
                            @endif
                            <div class="ml-4 flex-1">
                                <h3 class="font-semibold text-lg text-gray-900">{{ $testimonial->testimonial_by }}</h3>
                                <p class="text-sm text-gray-500">Fashion Design Graduate • {{ $testimonial->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                        
                        <!-- Testimonial Content -->
                        <p class="text-gray-700 mb-4 line-clamp-3 leading-relaxed">"{{ $testimonial->testimonial }}"</p>
                        
                        <!-- Action Buttons -->
                        <div class="flex space-x-2">
                            <a href="{{ route('testimonials.edit', $testimonial) }}" class="text-[#E91E63] text-sm font-medium hover:underline">
                                Edit
                            </a>
                            <form action="{{ route('testimonials.destroy', $testimonial) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this testimonial?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 text-sm font-medium hover:underline">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">No testimonials yet</h3>
                <p class="text-gray-600 mb-6">Start building trust with potential students by adding testimonials.</p>
                <a href="{{ route('testimonials.create') }}" class="bg-[#E91E63] text-white px-6 py-3 rounded-lg hover:bg-[#C2185B] transition-colors">
                    Add Your First Testimonial
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
