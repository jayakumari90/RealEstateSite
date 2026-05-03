<!-- HERO SECTION -->
<section class="relative overflow-hidden" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 40%, #0f3460 70%, #533483 100%); min-height: 520px;">

    <!-- DECORATIVE BLOBS -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] rounded-full opacity-10" style="background: radial-gradient(circle, #7C3AED, transparent); transform: translate(30%, -30%);"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] rounded-full opacity-10" style="background: radial-gradient(circle, #EC4899, transparent); transform: translate(-30%, 30%);"></div>

    <!-- GRID PATTERN -->
    <div class="absolute inset-0 opacity-[0.03]" style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(90deg, #fff 1px, transparent 1px); background-size: 40px 40px;"></div>

    <div class="relative z-10 max-w-[1320px] mx-auto px-4 pt-14 pb-0">

        <!-- HEADLINE -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur border border-white/20 rounded-full px-4 py-1.5 text-white/80 text-[12px] font-semibold mb-5">
                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                2,40,000+ verified properties across 32 countries
            </div>
            <h1 class="text-white font-black leading-tight mb-3" style="font-size: clamp(2rem, 4.5vw, 3.2rem);">
                Discover Your Perfect<br>
                <span style="background: linear-gradient(135deg, #A78BFA, #F472B6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Property & Investment</span>
            </h1>
            <p class="text-white/60 text-[15px] font-medium">Buy · Rent · Sell · Invest in Tokenized Real Estate</p>
        </div>

        <!-- SEARCH BOX -->
        <div class="max-w-[860px] mx-auto">

            <!-- PROPERTY TYPE TABS -->
            <div class="flex gap-1 mb-0">
                <button onclick="setHeroTab('buy', this)"
                    class="htab active-htab px-5 py-2.5 rounded-t-xl text-[13px] font-bold transition bg-white text-purple-700">
                    Buy
                </button>
                <button onclick="setHeroTab('rent', this)"
                    class="htab px-5 py-2.5 rounded-t-xl text-[13px] font-semibold transition bg-white/20 text-white/80 hover:bg-white/30">
                    Rent
                </button>
                <button onclick="setHeroTab('sell', this)"
                    class="htab px-5 py-2.5 rounded-t-xl text-[13px] font-semibold transition bg-white/20 text-white/80 hover:bg-white/30">
                    Sell
                </button>
                <button onclick="setHeroTab('pg', this)"
                    class="htab px-5 py-2.5 rounded-t-xl text-[13px] font-semibold transition bg-white/20 text-white/80 hover:bg-white/30">
                    PG / Co-living
                </button>
                <button onclick="setHeroTab('rwa', this)"
                    class="htab px-5 py-2.5 rounded-t-xl text-[13px] font-bold transition bg-white/20 text-white/80 hover:bg-white/30 flex items-center gap-1.5">
                    <i class="fa-solid fa-coins text-yellow-400 text-xs"></i> RWA Invest
                </button>
            </div>

            <!-- SEARCH PANEL -->
            <div class="bg-white rounded-b-2xl rounded-tr-2xl shadow-2xl p-4">
                <div class="flex gap-3 items-stretch">

                    <!-- LOCATION -->
                    <div class="flex items-center gap-2 border border-gray-200 rounded-xl px-3 py-2.5 flex-shrink-0 w-52 focus-within:border-purple-400 focus-within:ring-2 focus-within:ring-purple-100 transition cursor-pointer">
                        <i class="fa-solid fa-location-dot text-purple-500 text-sm flex-shrink-0"></i>
                        <div class="flex-1 min-w-0">
                            <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wide leading-none mb-0.5">Location</p>
                            <input type="text" placeholder="City, Area, Locality" id="locationInput"
                                class="w-full text-[13px] font-semibold text-gray-800 placeholder-gray-400 bg-transparent">
                        </div>
                    </div>

                    <!-- DIVIDER -->
                    <div class="w-px bg-gray-200 self-stretch"></div>

                    <!-- KEYWORD SEARCH -->
                    <div class="flex items-center gap-2 flex-1 px-3 py-2.5 focus-within:ring-0">
                        <i class="fa-solid fa-magnifying-glass text-gray-400 text-sm flex-shrink-0"></i>
                        <input type="text" id="keywordInput"
                            placeholder="Search by project, builder, locality or keyword..."
                            class="flex-1 text-[13px] text-gray-700 placeholder-gray-400 bg-transparent">
                    </div>

                    <!-- BUDGET FILTER -->
                    <div class="flex items-center gap-2 border border-gray-200 rounded-xl px-3 py-2.5 flex-shrink-0 w-40 focus-within:border-purple-400 focus-within:ring-2 focus-within:ring-purple-100 transition">
                        <i class="fa-solid fa-indian-rupee-sign text-gray-400 text-sm flex-shrink-0"></i>
                        <div class="flex-1">
                            <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wide leading-none mb-0.5">Budget</p>
                            <select class="w-full text-[13px] font-semibold text-gray-700 bg-transparent appearance-none cursor-pointer">
                                <option>Any Budget</option>
                                <option>Under $100K</option>
                                <option>$100K – $300K</option>
                                <option>$300K – $1M</option>
                                <option>$1M+</option>
                            </select>
                        </div>
                    </div>

                    <!-- SEARCH BUTTON -->
                    <button class="flex-shrink-0 text-white font-bold px-7 py-2.5 rounded-xl text-[14px] transition hover:opacity-90 flex items-center gap-2"
                        style="background: linear-gradient(135deg, #7C3AED, #EC4899);">
                        <i class="fa-solid fa-magnifying-glass"></i> Search
                    </button>

                </div>

                <!-- QUICK FILTERS ROW -->
                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-100 flex-wrap">
                    <span class="text-[11px] text-gray-400 font-semibold">Popular:</span>
                    <a href="#" class="text-[11px] text-purple-600 bg-purple-50 hover:bg-purple-100 px-2.5 py-1 rounded-full font-semibold transition">2 BHK in Dubai</a>
                    <a href="#" class="text-[11px] text-purple-600 bg-purple-50 hover:bg-purple-100 px-2.5 py-1 rounded-full font-semibold transition">Villas in Miami</a>
                    <a href="#" class="text-[11px] text-purple-600 bg-purple-50 hover:bg-purple-100 px-2.5 py-1 rounded-full font-semibold transition">Apartments NYC</a>
                    <a href="#" class="text-[11px] text-purple-600 bg-purple-50 hover:bg-purple-100 px-2.5 py-1 rounded-full font-semibold transition">RWA Tokens</a>
                    <a href="#" class="text-[11px] text-purple-600 bg-purple-50 hover:bg-purple-100 px-2.5 py-1 rounded-full font-semibold transition">Penthouse London</a>
                </div>
            </div>

        </div>

        <!-- STATS BAR -->
        <div class="flex justify-center gap-8 mt-8 pb-8 flex-wrap">
            <div class="text-center">
                <p class="text-white font-black text-[22px] leading-none">2.4L+</p>
                <p class="text-white/50 text-[11px] mt-1 font-medium">Active Listings</p>
            </div>
            <div class="w-px bg-white/10 self-stretch"></div>
            <div class="text-center">
                <p class="text-white font-black text-[22px] leading-none">48K+</p>
                <p class="text-white/50 text-[11px] mt-1 font-medium">Verified Agents</p>
            </div>
            <div class="w-px bg-white/10 self-stretch"></div>
            <div class="text-center">
                <p class="text-white font-black text-[22px] leading-none">$2.4B</p>
                <p class="text-white/50 text-[11px] mt-1 font-medium">RWA Assets</p>
            </div>
            <div class="w-px bg-white/10 self-stretch"></div>
            <div class="text-center">
                <p class="text-white font-black text-[22px] leading-none">32</p>
                <p class="text-white/50 text-[11px] mt-1 font-medium">Countries</p>
            </div>
            <div class="w-px bg-white/10 self-stretch"></div>
            <div class="text-center">
                <p class="text-white font-black text-[22px] leading-none">14.8%</p>
                <p class="text-white/50 text-[11px] mt-1 font-medium">Avg RWA ROI</p>
            </div>
        </div>

    </div>
</section>

<script>
function setHeroTab(type, el) {
    document.querySelectorAll('.htab').forEach(b => {
        b.classList.remove('active-htab', 'bg-white', 'text-purple-700');
        b.classList.add('bg-white/20', 'text-white/80');
    });
    el.classList.add('active-htab', 'bg-white', 'text-purple-700');
    el.classList.remove('bg-white/20', 'text-white/80');
    const ph = {
        buy: 'Search by project, builder, locality or keyword...',
        rent: 'Search apartments, houses, offices for rent...',
        sell: 'Enter your property address to get valuation...',
        pg: 'Search PG, hostels, co-living spaces...',
        rwa: 'Search tokenized properties by city or country...'
    };
    document.getElementById('keywordInput').placeholder = ph[type];
}
</script>
