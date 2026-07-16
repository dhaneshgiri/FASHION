@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900" style="font-family: 'Playfair Display', serif;">All Institutions</h1>
            <p class="text-gray-600 mt-2">Select an institution to edit its profile</p>
        </div>

        @if($institutions->isEmpty())
            <div class="bg-white rounded-2xl shadow-lg p-10 text-center text-gray-500">
                No institutions found.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($institutions as $institution)
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                        <div class="h-36 bg-cover bg-center relative"
                             style="background-image: url('{{ $institution->image ?? '/images/college-placeholder.jpg' }}')">
                            <div class="absolute inset-0 bg-black/40"></div>
                            <div class="absolute bottom-3 left-4 right-4">
                                <span class="inline-block px-2 py-0.5 text-xs rounded-full bg-white/90 text-gray-800 capitalize">
                                    {{ str_replace('_', ' ', $institution->institution_type ?? 'institution') }}
                                </span>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-start gap-3 mb-4">
                                <div class="w-12 h-12 rounded-lg bg-gray-100 flex-shrink-0 overflow-hidden flex items-center justify-center">
                                    @if($institution->logo)
                                        <img src="{{ $institution->logo }}" alt="{{ $institution->name }}" class="w-full h-full object-contain">
                                    @else
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <h2 class="font-semibold text-gray-900 leading-snug">{{ $institution->name }}</h2>
                                    <p class="text-sm text-gray-500 mt-0.5 truncate">{{ $institution->address ?: 'Nepal' }}</p>
                                </div>
                            </div>
                            <a href="{{ route('admin.dashboard', ['institution_id' => $institution->id]) }}"
                               class="block w-full text-center bg-[#E91E63] hover:bg-[#d81b60] text-white font-medium py-2.5 px-4 rounded-lg transition-colors">
                                Edit Profile
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
