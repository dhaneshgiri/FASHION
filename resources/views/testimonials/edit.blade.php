@extends('layouts.app')

@section('content')
<div class="py-12 px-6 lg:px-16">
    <div class="max-w-2xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold" style="font-family: 'Playfair Display', serif;">Edit Testimonial</h1>
            <p class="text-gray-600 mt-2">Update testimonial for {{ $institution->name }}</p>
        </div>

        <div class="bg-white rounded-xl border shadow-sm p-8">
            <form action="{{ route('testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="mb-6">
                    <label for="testimonial_by" class="block text-sm font-medium text-gray-700 mb-2">
                        Student Name *
                    </label>
                    <input type="text" 
                           id="testimonial_by" 
                           name="testimonial_by" 
                           value="{{ old('testimonial_by', $testimonial->testimonial_by) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#E91E63] focus:border-transparent @error('testimonial_by') border-red-500 @enderror"
                           placeholder="Enter student's full name"
                           required>
                    @error('testimonial_by')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="testimonial" class="block text-sm font-medium text-gray-700 mb-2">
                        Testimonial *
                    </label>
                    <textarea id="testimonial" 
                              name="testimonial" 
                              rows="6"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#E91E63] focus:border-transparent @error('testimonial') border-red-500 @enderror"
                              placeholder="Enter the student's testimonial about their experience at your institution"
                              required>{{ old('testimonial', $testimonial->testimonial) }}</textarea>
                    @error('testimonial')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-sm text-gray-500 mt-2">Maximum 1000 characters</p>
                </div>

                <div class="mb-6">
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                        Student Photo (Optional)
                    </label>
                    
                    @if($testimonial->image)
                        <div class="mb-3">
                            <p class="text-sm text-gray-600 mb-2">Current photo:</p>
                            <img src="{{ asset('storage/' . $testimonial->image) }}" 
                                 alt="Current photo" 
                                 class="w-16 h-16 rounded-full object-cover border-2 border-gray-200">
                        </div>
                    @endif
                    
                    <input type="file" 
                           id="image" 
                           name="image" 
                           accept="image/*"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#E91E63] focus:border-transparent @error('image') border-red-500 @enderror">
                    @error('image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-sm text-gray-500 mt-2">Upload a new photo to replace the current one (JPEG, PNG, JPG, GIF - Max 2MB)</p>
                </div>

                <div class="flex space-x-4">
                    <button type="submit" 
                            class="bg-[#E91E63] text-white px-8 py-3 rounded-lg hover:bg-[#C2185B] transition-colors font-medium">
                        Update Testimonial
                    </button>
                    <a href="{{ route('testimonials.index') }}" 
                       class="bg-gray-100 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
