<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Institution's Diary</title>

    @vite('resources/css/app.css') <!-- Tailwind CSS -->

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

</head>
<body class="bg-white text-gray-900 font-sans">

    <!-- Navbar: absolute on home, fixed solid on inner pages -->
    <header class="@if(request()->is('/')) absolute bg-transparent text-white @else sticky bg-white text-black shadow @endif inset-x-0 top-0 z-20">
        <div class="container mx-auto flex items-center justify-between @if(request()->is('/')) py-4 @else py-0 @endif px-4">

            <!-- Logo Left -->
            <div class="flex items-center">
                <a href="{{ url('/') }}" class="flex items-center gap-2">
                    @if(request()->is('/'))
                        <!-- Logo for home page (transparent navbar) -->
                        <img src="/images/NF.png" alt="brand" class="h-12">
                    @else
                        <!-- Logo for inner pages (white navbar) -->
                        <img src="/images/cap.png" alt="brand" class="h-20">
                    @endif
                </a>
            </div>

            <!-- Nav + Search + Profile -->
            <div class="flex items-center @if(request()->is('/')) space-x-8 @else space-x-4 @endif"> 

                <!-- Nav Links -->
                <nav class="hidden md:flex items-center space-x-6">
                    <a href="{{ url('/') }}" class="text-lg @if(request()->is('/')) font-semibold @endif @if(!request()->is('/')) text-black hover:text-gray-700 @else hover:text-white @endif">Home</a>
                    <a href="{{ url('/colleges') }}" class="text-lg @if(request()->is('colleges') || request()->is('colleges/*')) font-semibold @endif @if(!request()->is('/')) text-black hover:text-gray-700 @else hover:text-white @endif">Colleges</a>
                    <a href="{{ url('/institution') }}" class="text-lg @if(request()->is('institution') || request()->is('institution/*')) font-semibold @endif @if(!request()->is('/')) text-black hover:text-gray-700 @else hover:text-white @endif">Institution</a>
                </nav>

                <!-- Search -->
                <div class="hidden lg:flex items-center @if(request()->is('/')) bg-white/90 backdrop-blur @else bg-gray-100 @endif rounded-full px-2 py-1 border border-gray-300 relative">
                    <input type="text" 
                           id="searchInput"
                           placeholder="Search for Colleges/Institutes"
                           class="px-3 py-1 w-56 text-black text-sm rounded-l-full focus:outline-none focus:ring-0 bg-transparent border-0"
                           autocomplete="off">
                    <button onclick="performSearch()" class="bg-[#E91E63] text-white hover:bg-[#d81b60] px-4 py-1 rounded-full font-semibold text-sm transition">Search</button>
                    
                    <!-- Search Results Dropdown -->
                    <div id="searchResults" class="absolute top-full left-0 right-0 mt-2 bg-white rounded-lg shadow-lg border border-gray-200 z-50 hidden max-h-80 overflow-y-auto">
                        <!-- Results will be populated here -->
                    </div>
                </div>

                <!-- Profile Icon -->
                @auth
                    <div class="relative" id="profileMenu">
                        <button type="button" id="profileMenuButton" class="flex items-center space-x-2 @if(request()->is('/')) text-white @else text-black @endif hover:opacity-80 transition">
                            <span class="text-sm">{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        
                        <!-- Profile Popup Menu -->
                        <div id="profileMenuDropdown" class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl py-4 z-50 hidden">
                            @if(Auth::user()->role === 'institution_admin')
                                @php
                                    $user = Auth::user();
                                    $institution = $user->institution;
                                @endphp
                                
                                <!-- Profile Info Section -->
                                <div class="flex items-center px-4 pb-3 border-b border-gray-200">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 rounded-full overflow-hidden bg-gray-100 flex items-center justify-center">
                                            @if($institution && $institution->image)
                                                <img src="{{ $institution->image }}" alt="Institution Image" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                </svg>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="ml-3 flex-1 min-w-0">
                                        <p class="text-sm text-gray-900 leading-snug">
                                            {{ $institution ? $institution->name : 'Institution' }}
                                        </p>
                                    </div>
                                </div>
                                
                                <!-- Actions Section -->
                                <div class="pt-3">
                                    <a href="{{ route('admin.dashboard') }}" class="block mx-3 mb-3">
                                        <button type="button" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2.5 px-4 rounded-lg transition-colors text-center">
                                            Edit Profile
                                        </button>
                                    </a>
                                </div>
                            @elseif(Auth::user()->role === 'super_admin')
                                <div class="flex items-center px-4 pb-3 border-b border-gray-200">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 rounded-full overflow-hidden bg-gray-100 flex items-center justify-center">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-3 flex-1 min-w-0">
                                        <p class="text-sm text-gray-900 leading-snug">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-gray-500">Super Admin</p>
                                    </div>
                                </div>

                                <div class="pt-3">
                                    <a href="{{ route('admin.dashboard') }}" class="block mx-3 mb-3">
                                        <button type="button" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2.5 px-4 rounded-lg transition-colors text-center">
                                            Edit Profile
                                        </button>
                                    </a>
                                </div>
                            @endif

                            <!-- Log out for all authenticated users -->
                            <div class="@if(Auth::user()->role === 'institution_admin' || Auth::user()->role === 'super_admin') pt-1 @endif">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                        Log out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" aria-label="Sign in" class="w-9 h-9 rounded-full bg-white/90 text-black flex items-center justify-center cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"/>
                    </svg>
                </a>
                @endauth

            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Removed inline modal; profile icon links to login page -->

    <!-- Footer -->
    <footer class="bg-gray-100 text-black py-3 mt-8">
        <div class="container mx-auto grid grid-cols-4 md:grid-cols-4 gap-8 px-4">

            <!-- Company Info -->
            <div>
                <img src="/images/logo.png" alt="Logo" class="h-8 mb-3">
                <p class="text-left text-sm leading-5">
                    PhyeGan Pvt. Ltd.–A Nepal-based company delivering cost-effective, 
                    value-added IT solutions focused on quality, effectiveness, and reliable 
                    software products.
                </p>
                <div class="flex space-x-3 mt-4">
                    <a href="#"><i class="fab fa-facebook text-xl hover:text-blue-600"></i></a>
                    <a href="#"><i class="fab fa-instagram text-xl hover:text-pink-500"></i></a>
                    <a href="#"><i class="fab fa-twitter text-xl hover:text-sky-500"></i></a>
                    <a href="#"><i class="fab fa-whatsapp text-xl hover:text-green-500"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="font-bold mb-4">Quick Links</h3>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-center space-x-">
                        <i class="fas fa-home w-5"></i>
                        <a href="{{ url('/') }}" class="hover:text-gray-600">Home</a>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-university w-5"></i>
                        <a href="{{ url('/colleges') }}" class="hover:text-gray-600">Colleges</a>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-building w-5"></i>
                        <a href="{{ url('/institution') }}" class="hover:text-gray-600">Institution</a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="font-bold mb-4">Contact Info</h3>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-map-marker-alt w-5"></i>
                        <span>Dhumakhel – Dallu</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-phone w-5"></i>
                        <span>+977 9841324261</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-envelope w-5"></i>
                        <span>info@phyegan.com</span>
                    </li>
                </ul>
            </div>

            <!-- Institution Info -->
            <div>
                <h3 class="font-bold mb-4">Institution’s Diary</h3>
                <p class="text- text-sm leading-5">
                    A platform for fashion institutions worldwide to present their programs, 
                    culture, and achievements, helping students and professionals easily 
                    discover and connect with the right colleges.
                </p>
            </div>
        </div>        

       <!-- Bottom Bar -->
<hr class="border-t border-gray-300 mt-6">
<div class="pt-2">
    <div class="container mx-auto flex flex-col md:flex-row items-center justify-between px-4 text-sm">
        <p>&copy; {{ date('Y') }} PhyeGan. All rights reserved.</p>
        <div class="flex items-center space-x-4 mt-2 md:mt-0">
            <a href="#" class="hover:text-black-600">Privacy Policy</a>
            <span class="text-black-400">|</span>
            <a href="#" class="hover:text-black-600">Terms of Usage</a>
        </div>
    </div>
</div>
</div>

            </div>
        </div>
    </footer>

    <script>
        let searchTimeout;
        const searchInput = document.getElementById('searchInput');
        const searchResults = document.getElementById('searchResults');

        // Real-time search as user types
        searchInput.addEventListener('input', function() {
            const query = this.value.trim();
            
            // Clear previous timeout
            clearTimeout(searchTimeout);
            
            if (query.length < 2) {
                hideSearchResults();
                return;
            }

            // Debounce search requests
            searchTimeout = setTimeout(() => {
                searchInstitutions(query);
            }, 300);
        });

        // Hide results when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('#searchInput') && !event.target.closest('#searchResults')) {
                hideSearchResults();
            }
        });

        // Internal search function
        function searchInstitutions(query) {
            if (query.length < 2) {
                hideSearchResults();
                return;
            }

            fetch(`/search?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    displaySearchResults(data);
                })
                .catch(error => {
                    console.error('Search error:', error);
                    hideSearchResults();
                });
        }

        // Search button click handler
        function performSearch() {
            const query = searchInput.value.trim();
            
            if (query.length < 2) {
                alert('Please enter at least 2 characters to search');
                return;
            }

            // If there are results showing, go to the first one
            const firstResult = searchResults.querySelector('a');
            if (firstResult && !searchResults.classList.contains('hidden')) {
                window.location.href = firstResult.href;
                return;
            }

            // Otherwise, perform search to show results
            searchInstitutions(query);
        }

        // Display search results
        function displaySearchResults(results) {
            if (results.length === 0) {
                searchResults.innerHTML = '<div class="p-4 text-gray-500 text-center">No results found</div>';
            } else {
                searchResults.innerHTML = results.map(result => `
                    <a href="${result.url}" class="block p-3 hover:bg-gray-50 border-b border-gray-100 last:border-b-0">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="font-semibold text-gray-900">${result.name}</h3>
                                <p class="text-sm text-gray-600">${result.address || 'Nepal'}</p>
                                <span class="inline-block px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full mt-1">
                                    ${result.type}
                                </span>
                            </div>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </a>
                `).join('');
            }
            searchResults.classList.remove('hidden');
        }

        // Hide search results
        function hideSearchResults() {
            searchResults.classList.add('hidden');
        }

        // Smooth scroll animation for anchor links
        document.addEventListener('DOMContentLoaded', function() {
            // Profile menu toggle (click)
            const profileMenuButton = document.getElementById('profileMenuButton');
            const profileMenuDropdown = document.getElementById('profileMenuDropdown');
            const profileMenu = document.getElementById('profileMenu');

            if (profileMenuButton && profileMenuDropdown && profileMenu) {
                profileMenuButton.addEventListener('click', function(e) {
                    e.stopPropagation();
                    profileMenuDropdown.classList.toggle('hidden');
                });

                document.addEventListener('click', function(e) {
                    if (!profileMenu.contains(e.target)) {
                        profileMenuDropdown.classList.add('hidden');
                    }
                });
            }

            // Add smooth scrolling to all anchor links
            const anchorLinks = document.querySelectorAll('a[href^="#"]');
            
            anchorLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href').substring(1);
                    const targetElement = document.getElementById(targetId);
                    
                    if (targetElement) {
                        // Calculate the offset to account for fixed navbar
                        const navbarHeight = 80; // Adjust this value based on your navbar height
                        const targetPosition = targetElement.offsetTop - navbarHeight;
                        
                        // Smooth scroll to target
                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        });
    </script>

</body>
</html>
