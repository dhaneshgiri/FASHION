@extends('layouts.app')

@section('content')
    <!-- Hero -->
    <section class="relative bg-black text-white">
        <div class="relative h-[60vh] min-h-[500px]">
            <img src="/images/insfas.jpg" alt="Institutions" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/50"></div>

            <div class="absolute inset-0 flex flex-col items-center justify-center px-6 text-center">
                <h1 class="text-3xl md:text-6xl font-bold" style="font-family: 'Playfair Display', serif;">
                    Shape Your <span class="text-[#E91E63]">Fashion Path</span>
                </h1>
                <div class="mt-4 text-center">
                    <div class="inline-block bg-black/40 backdrop-blur-sm border border-white/30 rounded-lg px-6 py-4 max-w-2xl">
                        <p class="text-lg text-white leading-relaxed">
                            Your gateway to global opportunities in fashion, design, and<br>
                            innovation
                        </p>
                    </div>
                </div>
                <div class="mt-6 w-full max-w-2xl">
                    <div class="relative">
                        <input id="heroSearchInstitutions" type="text" placeholder="Search colleges, programs, locations..." class="w-full rounded-full py-3 pl-5 pr-14 text-black focus:outline-none">
                        <button id="heroSearchInstitutionsBtn" class="absolute right-1 top-1/2 -translate-y-1/2 bg-[#E91E63] text-white rounded-full px-4 py-2" aria-label="Search">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10 18a8 8 0 110-16 8 8 0 010 16z" />
                            </svg>
                        </button>
                        <!-- Dropdown for search results -->
                        <div id="heroSearchInstitutionsDropdown" class="absolute top-full left-0 right-0 mt-2 bg-white rounded-lg shadow-lg border border-gray-200 max-h-80 overflow-y-auto z-50 hidden">
                            <div id="heroSearchInstitutionsResults" class="py-2">
                                <!-- Results will be inserted here -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- List -->
    <section class="py-12 px-6 lg:px-16">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl md:text-4xl font-bold" style="font-family: 'Playfair Display', serif;">Fashion Institutions</h2>
                <p class="text-lg text-gray-600 mt-2">Explore specialized fashion academies and institutes</p>
                <p class="text-sm text-black/60 mt-1">{{ count($institutions) }} institutions found</p>
            </div>
            <div>
                <select class="border rounded-md px-3 py-2 text-sm">
                    <option>Sort by Relevance</option>
                </select>
            </div>
        </div>

        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($institutions as $inst)
                <div class="bg-white rounded-xl shadow-sm border overflow-hidden hover:shadow-md transition-shadow">
                    <div class="relative h-48">
                        <img src="{{ $inst['image'] }}" alt="{{ $inst['name'] }}" class="w-full h-full object-cover">
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-lg leading-snug mb-2">
                            <a href="{{ url('/institution/'.$inst['slug']) }}" class="hover:text-[#E91E63] transition-colors">
                                {{ $inst['name'] }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-600 mb-3 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $inst['location'] }}
                        </p>
                        <p class="text-sm text-gray-700 line-clamp-3 mb-4">{{ $inst['excerpt'] }}</p>
                        <a href="{{ url('/institution/'.$inst['slug']) }}" class="inline-block bg-[#E91E63] text-white px-5 py-2 rounded-md hover:bg-[#d81b60] transition-colors font-medium">View Details</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    <script>
        (function(){
            const input = document.getElementById('heroSearchInstitutions');
            const button = document.getElementById('heroSearchInstitutionsBtn');
            const dropdown = document.getElementById('heroSearchInstitutionsDropdown');
            const resultsContainer = document.getElementById('heroSearchInstitutionsResults');
            if (!input || !button || !dropdown || !resultsContainer) return;

            let searchTimeout;
            let selectedIndex = -1;

            function hideDropdown() {
                dropdown.classList.add('hidden');
                selectedIndex = -1;
            }

            function showDropdown() {
                dropdown.classList.remove('hidden');
            }

            function displayResults(results) {
                if (!results || results.length === 0) {
                    resultsContainer.innerHTML = '<div class="px-4 py-3 text-gray-500 text-sm">No results found</div>';
                    showDropdown();
                    return;
                }

                resultsContainer.innerHTML = results.map((item, index) => {
                    const address = item.address ? `<div class="text-xs text-gray-500 mt-1">${item.address}</div>` : '';
                    const institutionName = item.institution_name ? `<div class="text-xs text-gray-500 mt-1">at ${item.institution_name}</div>` : '';
                    return `
                        <a href="${item.url}" class="block px-4 py-3 hover:bg-gray-50 transition-colors border-b border-gray-100 last:border-b-0" data-index="${index}">
                            <div class="font-medium text-gray-900">${item.name}</div>
                            <div class="text-xs text-[#E91E63] mt-1">${item.type}</div>
                            ${address}
                            ${institutionName}
                        </a>
                    `;
                }).join('');

                showDropdown();
            }

            function performSearch(query) {
                if (query.length < 2) {
                    hideDropdown();
                    return;
                }

                fetch(`/search?q=${encodeURIComponent(query)}`)
                    .then(r => r.json())
                    .then(results => {
                        displayResults(results);
                    })
                    .catch(() => {
                        hideDropdown();
                    });
            }

            // Real-time search as user types
            input.addEventListener('input', function() {
                const query = this.value.trim();
                clearTimeout(searchTimeout);
                
                if (query.length < 2) {
                    hideDropdown();
                    return;
                }

                searchTimeout = setTimeout(() => {
                    performSearch(query);
                }, 300);
            });

            // Handle button click - go to first result or perform search
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const query = input.value.trim();
                if (query.length < 2) {
                    alert('Please enter at least 2 characters');
                    return;
                }
                
                // If dropdown is visible and has results, go to first result
                if (!dropdown.classList.contains('hidden') && resultsContainer.children.length > 0) {
                    const firstLink = resultsContainer.querySelector('a');
                    if (firstLink) {
                        window.location.href = firstLink.href;
                        return;
                    }
                }
                
                // Otherwise perform search and go to first result
                fetch(`/search?q=${encodeURIComponent(query)}`)
                    .then(r => r.json())
                    .then(list => {
                        if (list && list.length > 0) {
                            window.location.href = list[0].url;
                        } else {
                            alert('No results found');
                        }
                    })
                    .catch(() => alert('Search failed'));
            });

            // Handle Enter key
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    button.click();
                } else if (e.key === 'Escape') {
                    hideDropdown();
                    input.blur();
                }
            });

            // Hide dropdown when clicking outside
            document.addEventListener('click', (e) => {
                if (!input.contains(e.target) && !dropdown.contains(e.target) && !button.contains(e.target)) {
                    hideDropdown();
                }
            });

            // Focus on input when clicking on it
            input.addEventListener('focus', function() {
                if (this.value.trim().length >= 2 && resultsContainer.children.length > 0) {
                    showDropdown();
                }
            });
        })();
    </script>
@endsection


