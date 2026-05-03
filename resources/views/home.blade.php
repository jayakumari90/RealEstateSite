@extends('layouts.master')
@section('title', 'RWA Estate - Find It. Tour It. Own It.')
@section('content')

@include('components.herosection')

<!-- ===================== FEATURED LISTINGS ===================== -->
<section class="max-w-[1400px] mx-auto px-6 py-10">

    <div class="flex items-center justify-between mb-5">
        <h2 class="text-[22px] font-bold text-gray-900">Homes for you</h2>
        <a href="#" class="text-[#1277E1] text-sm font-semibold hover:underline">See all homes</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($properties as $property)
            @include('components.propertycards', ['property' => $property])
        @endforeach
    </div>

</section>

<!-- ===================== ZILLOW-STYLE EXPLORE CARDS ===================== -->
<section class="bg-[#F8F8F8] py-12">
    <div class="max-w-[1400px] mx-auto px-6">

        <h2 class="text-[22px] font-bold text-gray-900 mb-6">Explore RWA Estate</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <!-- BUY CARD -->
            <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition group cursor-pointer border border-gray-100">
                <div class="relative h-44 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1570129477492-45c003edd2be?w=600&q=80"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <p class="text-xl font-bold">Buy a home</p>
                        <p class="text-sm text-white/80">Find your place with an immersive photo experience</p>
                    </div>
                </div>
                <div class="p-4 flex items-center justify-between">
                    <span class="text-[13px] text-gray-600">1,200+ homes for sale</span>
                    <a href="#" class="text-[#1277E1] text-sm font-semibold hover:underline">Browse homes →</a>
                </div>
            </div>

            <!-- RENT CARD -->
            <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition group cursor-pointer border border-gray-100">
                <div class="relative h-44 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&q=80"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <p class="text-xl font-bold">Rent a home</p>
                        <p class="text-sm text-white/80">We're creating a seamless online rental experience</p>
                    </div>
                </div>
                <div class="p-4 flex items-center justify-between">
                    <span class="text-[13px] text-gray-600">850+ rentals available</span>
                    <a href="#" class="text-[#1277E1] text-sm font-semibold hover:underline">Find rentals →</a>
                </div>
            </div>

            <!-- RWA INVEST CARD -->
            <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition group cursor-pointer border border-gray-100">
                <div class="relative h-44 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?w=600&q=80"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <p class="text-xl font-bold">🪙 RWA Invest</p>
                        <p class="text-sm text-white/80">Own fractions of real estate via blockchain tokens</p>
                    </div>
                </div>
                <div class="p-4 flex items-center justify-between">
                    <span class="text-[13px] text-gray-600">From $500 · Up to 18% ROI</span>
                    <a href="#" class="text-[#1277E1] text-sm font-semibold hover:underline">Start investing →</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ===================== MAP SEARCH PROMO (Zillow style) ===================== -->
 <?php /*
<section class="max-w-[1400px] mx-auto px-6 py-12">
    <div class="flex flex-col md:flex-row items-center gap-8 bg-[#EBF4FF] rounded-2xl overflow-hidden">

        <!-- TEXT -->
        <div class="flex-1 p-8 md:p-12">
            <p class="text-[#1277E1] text-sm font-bold uppercase tracking-wider mb-2">New Feature</p>
            <h2 class="text-[26px] font-extrabold text-gray-900 mb-3 leading-tight">
                Search homes on an interactive map
            </h2>
            <p class="text-gray-600 text-[15px] mb-6 leading-relaxed">
                Draw your own search area, filter by price, beds, and property type. See real-time listings update as you move the map.
            </p>
            <a href="#" class="inline-block bg-[#1277E1] text-white px-6 py-3 rounded font-bold text-sm hover:bg-[#0f65c0] transition">
                Try Map Search
            </a>
        </div>

        <!-- MAP MOCKUP -->
        <div class="flex-1 relative h-64 md:h-80 w-full overflow-hidden">
            <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?w=800&q=80"
                 class="w-full h-full object-cover">
            <!-- Map pin overlay -->
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="bg-white rounded-lg shadow-xl px-4 py-2 text-sm font-bold text-gray-800 border border-gray-200">
                    <i class="fa-solid fa-location-dot text-[#1277E1] mr-1"></i> $485,000
                </div>
            </div>
        </div>

    </div>
</section>
*/ ?>
<!-- ===================== RWA PLATFORM SECTION ===================== -->
<section class="bg-[#0A1628] py-16">
    <div class="max-w-[1400px] mx-auto px-6">

        <div class="text-center mb-10">
            <span class="inline-block bg-[#1277E1]/20 text-[#60A5FA] text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-3">
                Blockchain Real Estate
            </span>
            <h2 class="text-[28px] font-extrabold text-white mb-2">Invest in Real World Assets (RWA)</h2>
            <p class="text-gray-400 text-[15px] max-w-xl mx-auto">
                Own tokenized fractions of premium properties worldwide. Start with as little as $500.
            </p>
        </div>

        <!-- STATS ROW -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
            <div class="bg-white/5 border border-white/10 rounded-xl p-5 text-center">
                <p class="text-3xl font-black text-white">$2.4B</p>
                <p class="text-gray-400 text-sm mt-1">Total Assets Tokenized</p>
            </div>
            <div class="bg-white/5 border border-white/10 rounded-xl p-5 text-center">
                <p class="text-3xl font-black text-[#34D399]">14.8%</p>
                <p class="text-gray-400 text-sm mt-1">Avg Annual ROI</p>
            </div>
            <div class="bg-white/5 border border-white/10 rounded-xl p-5 text-center">
                <p class="text-3xl font-black text-white">48K+</p>
                <p class="text-gray-400 text-sm mt-1">Active Investors</p>
            </div>
            <div class="bg-white/5 border border-white/10 rounded-xl p-5 text-center">
                <p class="text-3xl font-black text-white">32</p>
                <p class="text-gray-400 text-sm mt-1">Countries Available</p>
            </div>
        </div>

        <!-- RWA FEATURE CARDS -->
        <div class="grid md:grid-cols-3 gap-5">

            <div class="bg-white/5 border border-white/10 rounded-xl p-6 hover:bg-white/10 transition">
                <div class="w-11 h-11 bg-[#1277E1]/20 rounded-lg flex items-center justify-center mb-4">
                    <i class="fa-solid fa-coins text-[#60A5FA] text-lg"></i>
                </div>
                <h3 class="text-white font-bold text-[16px] mb-2">Fractional Ownership</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Buy tokens representing real property shares. Earn rental income proportional to your stake.
                </p>
                <a href="#" class="inline-block mt-4 text-[#60A5FA] text-sm font-semibold hover:underline">Learn more →</a>
            </div>

            <div class="bg-white/5 border border-white/10 rounded-xl p-6 hover:bg-white/10 transition">
                <div class="w-11 h-11 bg-[#1277E1]/20 rounded-lg flex items-center justify-center mb-4">
                    <i class="fa-solid fa-chart-line text-[#60A5FA] text-lg"></i>
                </div>
                <h3 class="text-white font-bold text-[16px] mb-2">Live ROI Dashboard</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Track your portfolio performance in real-time. Automated monthly payouts directly to your wallet.
                </p>
                <a href="#" class="inline-block mt-4 text-[#60A5FA] text-sm font-semibold hover:underline">View dashboard →</a>
            </div>

            <div class="bg-white/5 border border-white/10 rounded-xl p-6 hover:bg-white/10 transition">
                <div class="w-11 h-11 bg-[#1277E1]/20 rounded-lg flex items-center justify-center mb-4">
                    <i class="fa-solid fa-shield-halved text-[#60A5FA] text-lg"></i>
                </div>
                <h3 class="text-white font-bold text-[16px] mb-2">On-Chain Verification</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Every property is legally verified and tokenized on-chain. Full transparency, zero fraud.
                </p>
                <a href="#" class="inline-block mt-4 text-[#60A5FA] text-sm font-semibold hover:underline">How it works →</a>
            </div>

        </div>

        <div class="text-center mt-8">
            <a href="#" class="inline-block bg-[#1277E1] text-white px-8 py-3 rounded font-bold hover:bg-[#0f65c0] transition mr-3">
                Start Investing
            </a>
            <a href="#" class="inline-block border border-white/20 text-white px-8 py-3 rounded font-bold hover:bg-white/10 transition">
                View All RWA Properties
            </a>
        </div>

    </div>
</section>

<!-- ===================== POPULAR LOCATIONS ===================== -->
<section class="max-w-[1400px] mx-auto px-6 py-12">

    <h2 class="text-[22px] font-bold text-gray-900 mb-6">Popular markets</h2>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
        @php
        $markets = [
            ['name' => 'Dubai', 'count' => '320+', 'img' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=400&q=80'],
            ['name' => 'New York', 'count' => '540+', 'img' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=400&q=80'],
            ['name' => 'London', 'count' => '410+', 'img' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=400&q=80'],
            ['name' => 'Singapore', 'count' => '180+', 'img' => 'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=400&q=80'],
            ['name' => 'Miami', 'count' => '290+', 'img' => 'https://images.unsplash.com/photo-1533106497176-45ae19e68ba2?w=400&q=80'],
            ['name' => 'Tokyo', 'count' => '150+', 'img' => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=400&q=80'],
        ];
        @endphp

        @foreach($markets as $market)
        <a href="#" class="relative rounded-xl overflow-hidden group block" style="height: 140px;">
            <img src="{{ $market['img'] }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>
            <div class="absolute bottom-3 left-3">
                <p class="text-white font-bold text-[14px]">{{ $market['name'] }}</p>
                <p class="text-white/70 text-[11px]">{{ $market['count'] }} homes</p>
            </div>
        </a>
        @endforeach

    </div>
</section>

<!-- ===================== SELL YOUR HOME (Zillow Offers style) ===================== -->
<section class="bg-[#F8F8F8] py-12">
    <div class="max-w-[1400px] mx-auto px-6">
        <div class="flex flex-col md:flex-row items-center gap-10">

            <div class="flex-1">
                <p class="text-[#1277E1] text-sm font-bold uppercase tracking-wider mb-2">Sell smarter</p>
                <h2 class="text-[26px] font-extrabold text-gray-900 mb-3 leading-tight">
                    Sell your home faster with AI pricing
                </h2>
                <p class="text-gray-600 text-[15px] mb-6 leading-relaxed">
                    Our AI analyzes 50+ market signals to give you the most accurate home valuation. List in minutes, sell in days.
                </p>
                <div class="flex gap-3">
                    <a href="#" class="bg-[#1277E1] text-white px-6 py-3 rounded font-bold text-sm hover:bg-[#0f65c0] transition">
                        Get My Home Value
                    </a>
                    <a href="#" class="border border-gray-300 text-gray-700 px-6 py-3 rounded font-bold text-sm hover:border-[#1277E1] hover:text-[#1277E1] transition">
                        Find an Agent
                    </a>
                </div>
            </div>

            <div class="flex-1 grid grid-cols-2 gap-4">
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 text-center">
                    <i class="fa-solid fa-robot text-[#1277E1] text-2xl mb-3"></i>
                    <p class="font-bold text-gray-800 text-sm">AI Valuation</p>
                    <p class="text-gray-500 text-xs mt-1">Instant estimate in seconds</p>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 text-center">
                    <i class="fa-solid fa-bolt text-[#1277E1] text-2xl mb-3"></i>
                    <p class="font-bold text-gray-800 text-sm">Fast Listing</p>
                    <p class="text-gray-500 text-xs mt-1">Live in under 10 minutes</p>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 text-center">
                    <i class="fa-solid fa-handshake text-[#1277E1] text-2xl mb-3"></i>
                    <p class="font-bold text-gray-800 text-sm">Top Agents</p>
                    <p class="text-gray-500 text-xs mt-1">Verified local experts</p>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 text-center">
                    <i class="fa-solid fa-percent text-[#1277E1] text-2xl mb-3"></i>
                    <p class="font-bold text-gray-800 text-sm">Low Commission</p>
                    <p class="text-gray-500 text-xs mt-1">Save thousands on fees</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ===================== RENT A HOME (99acres style) ===================== -->
<section class="py-12 bg-white">
    <div class="max-w-[1320px] mx-auto px-4">

        <!-- HEADER -->
        <div class="flex items-end justify-between mb-6">
            <div>
                <p class="text-[12px] font-bold uppercase tracking-widest mb-1" style="color: var(--primary);">Rentals</p>
                <h2 class="text-[24px] font-black text-gray-900 leading-tight">Rent a Home</h2>
                <p class="text-gray-500 text-[13px] mt-1">Explore verified rental properties across top cities</p>
            </div>
            <a href="#" class="text-[13px] font-bold flex items-center gap-1 hover:gap-2 transition-all" style="color: var(--primary);">View all rentals <i class="fa-solid fa-arrow-right text-xs"></i></a>
        </div>

        <!-- FILTER CHIPS - 99acres style -->
        <div class="flex gap-2 mb-6 flex-wrap" id="rentChips">
            @php
            $rentTypes = ['All', '1 BHK', '2 BHK', '3 BHK', '4+ BHK', 'Villa', 'Studio', 'PG / Co-living'];
            @endphp
            @foreach($rentTypes as $i => $chip)
            <button onclick="setRentChip(this)"
                class="rent-chip px-4 py-1.5 rounded-full text-[12px] font-semibold border transition {{ $i === 0 ? 'border-purple-600 text-purple-700 bg-purple-50' : 'border-gray-200 text-gray-600 bg-white hover:border-purple-300 hover:text-purple-600' }}">
                {{ $chip }}
            </button>
            @endforeach
        </div>

        <!-- PROPERTY CARDS GRID -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            @php
            $rentals = [
                ['img' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&q=80', 'title' => 'Modern 2 BHK Apartment', 'loc' => 'Downtown Dubai, UAE', 'price' => '3,200', 'beds' => 2, 'baths' => 2, 'sqft' => '1,100', 'tag' => 'Furnished'],
                ['img' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=600&q=80', 'title' => 'Luxury Studio Flat', 'loc' => 'Manhattan, New York', 'price' => '4,500', 'beds' => 1, 'baths' => 1, 'sqft' => '650', 'tag' => 'Semi-Furnished'],
                ['img' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=600&q=80', 'title' => 'Spacious 3 BHK Villa', 'loc' => 'Kensington, London', 'price' => '6,800', 'beds' => 3, 'baths' => 3, 'sqft' => '2,200', 'tag' => 'Unfurnished'],
                ['img' => 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=600&q=80', 'title' => 'Premium 1 BHK Flat', 'loc' => 'Marina Bay, Singapore', 'price' => '2,900', 'beds' => 1, 'baths' => 1, 'sqft' => '720', 'tag' => 'Furnished'],
            ];
            @endphp

            @foreach($rentals as $r)
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden card-hover cursor-pointer group">
                <div class="relative overflow-hidden" style="height:175px">
                    <img src="{{ $r['img'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                    <span class="absolute top-3 left-3 text-[10px] font-black px-2.5 py-1 rounded-full bg-blue-500 text-white uppercase tracking-wide">Rent</span>
                    <span class="absolute top-3 right-3 text-[10px] font-bold px-2.5 py-1 rounded-full bg-white/90 text-gray-700">{{ $r['tag'] }}</span>
                    <button class="absolute bottom-3 right-3 w-7 h-7 bg-white/90 rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 transition shadow-sm">
                        <i class="fa-regular fa-heart text-xs"></i>
                    </button>
                </div>
                <div class="p-4">
                    <p class="font-black text-[17px] text-gray-900">${{ $r['price'] }}<span class="text-[12px] font-semibold text-gray-400">/mo</span></p>
                    <p class="font-semibold text-[13px] text-gray-800 mt-0.5 truncate">{{ $r['title'] }}</p>
                    <p class="text-[12px] text-gray-400 flex items-center gap-1 mt-0.5 truncate">
                        <i class="fa-solid fa-location-dot text-purple-400 text-[10px]"></i> {{ $r['loc'] }}
                    </p>
                    <div class="flex items-center gap-3 mt-3 pt-3 border-t border-gray-50 text-[12px] text-gray-500">
                        <span><i class="fa-solid fa-bed text-gray-300 mr-1"></i><strong class="text-gray-700">{{ $r['beds'] }}</strong> Beds</span>
                        <span class="text-gray-200">|</span>
                        <span><i class="fa-solid fa-bath text-gray-300 mr-1"></i><strong class="text-gray-700">{{ $r['baths'] }}</strong> Baths</span>
                        <span class="text-gray-200">|</span>
                        <span><strong class="text-gray-700">{{ $r['sqft'] }}</strong> sqft</span>
                    </div>
                </div>
            </div>
            @endforeach

        </div>

        <!-- BOTTOM BANNER - 99acres style -->
        <div class="mt-6 rounded-2xl overflow-hidden relative" style="background: linear-gradient(135deg, #1a1a2e, #533483); height: 90px;">
            <div class="absolute inset-0 flex items-center justify-between px-8">
                <div>
                    <p class="text-white font-black text-[16px]">Looking for a rental? Post your requirement FREE</p>
                    <p class="text-white/60 text-[12px] mt-0.5">Get responses from verified landlords within 24 hours</p>
                </div>
                <a href="#" class="flex-shrink-0 bg-white font-black text-[13px] px-5 py-2.5 rounded-xl hover:bg-purple-50 transition" style="color: var(--primary);">Post Requirement</a>
            </div>
        </div>

    </div>
</section>

<!-- ===================== PLOTS & LAND (99acres style) ===================== -->
<section class="py-12" style="background: #F7F6FF;">
    <div class="max-w-[1320px] mx-auto px-4">

        <!-- HEADER -->
        <div class="flex items-end justify-between mb-6">
            <div>
                <p class="text-[12px] font-bold uppercase tracking-widest mb-1" style="color: var(--primary);">Land & Plots</p>
                <h2 class="text-[24px] font-black text-gray-900 leading-tight">Plots & Land for Sale</h2>
                <p class="text-gray-500 text-[13px] mt-1">Residential, commercial & agricultural plots in prime locations</p>
            </div>
            <a href="#" class="text-[13px] font-bold flex items-center gap-1 hover:gap-2 transition-all" style="color: var(--primary);">View all plots <i class="fa-solid fa-arrow-right text-xs"></i></a>
        </div>

        <!-- PLOT TYPE TABS -->
        <div class="flex gap-2 mb-6 flex-wrap">
            @php
            $plotTypes = [
                ['label' => 'Residential Plots', 'icon' => 'fa-house', 'count' => '4,200+'],
                ['label' => 'Commercial Plots', 'icon' => 'fa-building', 'count' => '1,800+'],
                ['label' => 'Agricultural Land', 'icon' => 'fa-seedling', 'count' => '920+'],
                ['label' => 'Industrial Land', 'icon' => 'fa-industry', 'count' => '340+'],
                ['label' => 'Farm House', 'icon' => 'fa-tractor', 'count' => '560+'],
            ];
            @endphp
            @foreach($plotTypes as $i => $pt)
            <button onclick="setPlotTab(this)"
                class="plot-tab flex items-center gap-2 px-4 py-2 rounded-xl text-[12px] font-bold border transition {{ $i === 0 ? 'border-purple-600 bg-purple-600 text-white shadow-md shadow-purple-200' : 'border-gray-200 bg-white text-gray-600 hover:border-purple-300 hover:text-purple-600' }}">
                <i class="fa-solid {{ $pt['icon'] }} text-[11px]"></i>
                {{ $pt['label'] }}
                <span class="{{ $i === 0 ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-500' }} text-[10px] px-1.5 py-0.5 rounded-full font-semibold">{{ $pt['count'] }}</span>
            </button>
            @endforeach
        </div>

        <!-- PLOTS GRID -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

            @php
            $plots = [
                ['img' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=600&q=80', 'title' => 'Prime Residential Plot', 'loc' => 'Palm Jumeirah, Dubai', 'price' => '850,000', 'area' => '4,500', 'unit' => 'sq.ft', 'facing' => 'East', 'type' => 'Residential'],
                ['img' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=600&q=80', 'title' => 'Corner Commercial Plot', 'loc' => 'Business Bay, Dubai', 'price' => '1,200,000', 'area' => '6,200', 'unit' => 'sq.ft', 'facing' => 'North', 'type' => 'Commercial'],
                ['img' => 'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?w=600&q=80', 'title' => 'Gated Community Plot', 'loc' => 'The Hamptons, NY', 'price' => '2,400,000', 'area' => '12,000', 'unit' => 'sq.ft', 'facing' => 'West', 'type' => 'Residential'],
                ['img' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=600&q=80', 'title' => 'Agricultural Farmland', 'loc' => 'Tuscany, Italy', 'price' => '680,000', 'area' => '2.4', 'unit' => 'acres', 'facing' => 'South', 'type' => 'Agricultural'],
            ];
            @endphp

            @foreach($plots as $p)
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden card-hover cursor-pointer group">
                <div class="relative overflow-hidden" style="height:165px">
                    <img src="{{ $p['img'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    <span class="absolute top-3 left-3 text-[10px] font-black px-2.5 py-1 rounded-full uppercase tracking-wide
                        {{ $p['type'] === 'Residential' ? 'bg-purple-600 text-white' : ($p['type'] === 'Commercial' ? 'bg-orange-500 text-white' : 'bg-green-600 text-white') }}">
                        {{ $p['type'] }}
                    </span>
                    <button class="absolute top-3 right-3 w-7 h-7 bg-white/90 rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 transition shadow-sm">
                        <i class="fa-regular fa-heart text-xs"></i>
                    </button>
                    <!-- AREA BADGE -->
                    <div class="absolute bottom-3 left-3 bg-black/60 backdrop-blur-sm rounded-lg px-2.5 py-1">
                        <p class="text-white font-black text-[13px]">{{ $p['area'] }} {{ $p['unit'] }}</p>
                    </div>
                </div>
                <div class="p-4">
                    <p class="font-black text-[17px] text-gray-900">${{ $p['price'] }}</p>
                    <p class="font-semibold text-[13px] text-gray-800 mt-0.5 truncate">{{ $p['title'] }}</p>
                    <p class="text-[12px] text-gray-400 flex items-center gap-1 mt-0.5 truncate">
                        <i class="fa-solid fa-location-dot text-purple-400 text-[10px]"></i> {{ $p['loc'] }}
                    </p>
                    <div class="flex items-center gap-3 mt-3 pt-3 border-t border-gray-50 text-[12px]">
                        <span class="flex items-center gap-1 text-gray-500">
                            <i class="fa-solid fa-vector-square text-gray-300 text-[10px]"></i>
                            <strong class="text-gray-700">{{ $p['area'] }} {{ $p['unit'] }}</strong>
                        </span>
                        <span class="text-gray-200">|</span>
                        <span class="flex items-center gap-1 text-gray-500">
                            <i class="fa-solid fa-compass text-gray-300 text-[10px]"></i>
                            {{ $p['facing'] }} Facing
                        </span>
                        <span class="text-gray-200">|</span>
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded-full
                            {{ $p['type'] === 'Residential' ? 'bg-purple-50 text-purple-600' : ($p['type'] === 'Commercial' ? 'bg-orange-50 text-orange-600' : 'bg-green-50 text-green-600') }}">
                            {{ $p['type'] }}
                        </span>
                    </div>
                </div>
            </div>
            @endforeach

        </div>

        <!-- PLOT INFO BANNER -->
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl p-5 border border-gray-100 flex items-center gap-4 card-hover">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0" style="background: var(--primary-light);">
                    <i class="fa-solid fa-file-contract text-lg" style="color: var(--primary);"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-[14px]">Legal Verification</p>
                    <p class="text-gray-500 text-[12px] mt-0.5">All plots are title-deed verified & encumbrance-free</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-gray-100 flex items-center gap-4 card-hover">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0" style="background: var(--primary-light);">
                    <i class="fa-solid fa-map-location-dot text-lg" style="color: var(--primary);"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-[14px]">GPS Mapped Boundaries</p>
                    <p class="text-gray-500 text-[12px] mt-0.5">Exact plot boundaries on satellite map</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-gray-100 flex items-center gap-4 card-hover">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0" style="background: #FEF3C7;">
                    <i class="fa-solid fa-coins text-lg text-yellow-600"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-[14px]">Tokenize Your Plot</p>
                    <p class="text-gray-500 text-[12px] mt-0.5">Convert land to RWA tokens & raise capital</p>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ===================== TESTIMONIALS ===================== -->
<section class="bg-[#F8F8F8] py-12">
    <div class="max-w-[1400px] mx-auto px-6">

        <h2 class="text-[22px] font-bold text-gray-900 mb-6">What our customers say</h2>

        <div class="grid md:grid-cols-3 gap-5">
            @php
            $reviews = [
                ['name' => 'Ahmed K.', 'loc' => 'Dubai Buyer', 'text' => 'Found my dream villa in Dubai within a week. The RWA token investment feature is incredible — I now earn passive rental income monthly.', 'init' => 'A', 'rating' => 5],
                ['name' => 'Sarah M.', 'loc' => 'New York Investor', 'text' => 'The fractional ownership model changed how I invest. I own shares in 4 properties across 3 countries with just $5,000 total.', 'init' => 'S', 'rating' => 5],
                ['name' => 'James T.', 'loc' => 'London Seller', 'text' => 'AI pricing tool was spot on. Listed my property, got 3 offers in 48 hours, sold 12% above asking price.', 'init' => 'J', 'rating' => 5],
            ];
            @endphp

            @foreach($reviews as $r)
            <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                <div class="flex text-yellow-400 text-sm mb-3">
                    @for($i=0;$i<$r['rating'];$i++) ★ @endfor
                </div>
                <p class="text-gray-600 text-[14px] leading-relaxed mb-5">"{{ $r['text'] }}"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-[#EBF4FF] rounded-full flex items-center justify-center text-[#1277E1] font-black text-sm flex-shrink-0">
                        {{ $r['init'] }}
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800">{{ $r['name'] }}</p>
                        <p class="text-xs text-gray-400">{{ $r['loc'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</section>

<!-- ===================== BOTTOM CTA ===================== -->
<section class="py-14 text-center bg-white border-t border-gray-100">
    <h2 class="text-[28px] font-extrabold text-gray-900 mb-2">Ready to make your move?</h2>
    <p class="text-gray-500 text-[15px] mb-7">Join 2M+ users who buy, rent, sell, and invest on RWA Estate</p>
    <div class="flex justify-center gap-3 flex-wrap">
        <a href="#" class="bg-[#1277E1] text-white px-8 py-3 rounded font-bold hover:bg-[#0f65c0] transition">
            Get Started — It's Free
        </a>
        <a href="#" class="border border-gray-300 text-gray-700 px-8 py-3 rounded font-bold hover:border-[#1277E1] hover:text-[#1277E1] transition">
            Browse Properties
        </a>
    </div>
</section>

<script>
function setRentChip(el) {
    document.querySelectorAll('.rent-chip').forEach(b => {
        b.classList.remove('border-purple-600','text-purple-700','bg-purple-50');
        b.classList.add('border-gray-200','text-gray-600','bg-white');
    });
    el.classList.add('border-purple-600','text-purple-700','bg-purple-50');
    el.classList.remove('border-gray-200','text-gray-600','bg-white');
}
function setPlotTab(el) {
    document.querySelectorAll('.plot-tab').forEach(b => {
        b.classList.remove('border-purple-600','bg-purple-600','text-white','shadow-md','shadow-purple-200');
        b.classList.add('border-gray-200','bg-white','text-gray-600');
        b.querySelector('span').classList.remove('bg-white/20','text-white');
        b.querySelector('span').classList.add('bg-gray-100','text-gray-500');
    });
    el.classList.add('border-purple-600','bg-purple-600','text-white','shadow-md','shadow-purple-200');
    el.classList.remove('border-gray-200','bg-white','text-gray-600');
    el.querySelector('span').classList.add('bg-white/20','text-white');
    el.querySelector('span').classList.remove('bg-gray-100','text-gray-500');
}
</script>

@endsection
