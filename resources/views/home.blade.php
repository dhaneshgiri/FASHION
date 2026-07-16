@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-black text-white">
        <!-- Background image filling, with top padding so it overlaps navbar underneath -->
        <div class="relative h-[100vh] min-h-[600px]">
            <img src="/images/fashion-building.png" alt="Fashion Building" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/50"></div>
        </div>
        
 <div class="absolute inset-0 flex flex-col justify-start px-8 lg:px-16 pt-36 lg:pt-40 max-w-4xl">
    <h2 class="text-2xl md:text-6xl font-bold text-left"
        style="font-family: 'Playfair Display', serif; text-align: center;">
        Discover the Best <br>
        <span style="color:#e91e63;">Fashion Institutions</span><br>
        in Nepal
    </h2>

   <p class="mt-6 text-left text-white text-xl md:text-xl leading-relaxed"
   style="font-family: 'Playfair Display', serif; text-align: center;">
    Explore colleges, universities, and  academies shaping the next<br>
    era of designers, stylists and models.
</p>
    </p>

    <div class="mt-8 flex items-center justify-center gap-4">
        <a href="{{ url('/colleges') }}" class="inline-block bg-[#E91E63] text-white px-6 py-3 rounded-full font-semibold shadow hover:opacity-90 transition">
            Explore Colleges
        </a>
        <a href="{{ url('/institution') }}" class="inline-block bg-[#E91E63] text-white px-6 py-3 rounded-full font-semibold shadow hover:opacity-90 transition">
            Explore Institutions
        </a>
    </div>
</div>

    </section>
@endsection
