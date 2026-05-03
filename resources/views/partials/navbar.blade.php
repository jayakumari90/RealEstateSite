<!-- TOP UTILITY BAR -->
<div class="bg-[#1a1a2e] text-white text-[12px]">
    <div class="max-w-[1320px] mx-auto px-4 flex items-center justify-between h-8">
        <div class="flex items-center gap-4 text-white/60">
            <span><i class="fa-solid fa-phone mr-1 text-[10px]"></i>1800-NestVault</span>
            <span class="hidden md:inline"><i class="fa-solid fa-clock mr-1 text-[10px]"></i>Mon–Sat 9AM–7PM</span>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('builder.register') }}" class="text-white/70 hover:text-white transition flex items-center gap-1">
                <i class="fa-solid fa-building text-[10px]"></i> For Builders
            </a>
            <a href="{{ route('agent.register') }}" class="text-white/70 hover:text-white transition flex items-center gap-1">
                <i class="fa-solid fa-user-tie text-[10px]"></i> For Agents
            </a>
            <a href="{{ route('register') }}" class="bg-[var(--accent)] text-[#1a1a2e] font-bold px-3 py-0.5 rounded text-[11px] hover:bg-yellow-400 transition">
                + Post Property FREE
            </a>
        </div>
    </div>
</div>

<!-- MAIN NAVBAR -->
<nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
    <div class="max-w-[1320px] mx-auto px-4 flex items-center h-[58px] gap-6">

        <!-- LOGO -->
        <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background: linear-gradient(135deg, #7C3AED, #EC4899);">
                <i class="fa-solid fa-house text-white text-sm"></i>
            </div>
            <span class="font-black text-[20px] text-[#1a1a2e]">Nest<span style="color: var(--primary);">Vault</span></span>
        </a>

        <!-- NAV LINKS -->
        <div class="hidden md:flex items-center flex-1 text-[13px] font-semibold text-gray-600 gap-0.5">

            <!-- BUY -->
            <div class="relative group">
                <button class="flex items-center gap-1 px-3 py-2 rounded-md hover:bg-purple-50 hover:text-purple-700 transition">
                    Buy <i class="fa-solid fa-chevron-down text-[9px] mt-0.5 opacity-60"></i>
                </button>
                <div class="absolute top-full left-0 mt-1 bg-white rounded-xl shadow-2xl border border-gray-100 w-64 py-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                    <div class="px-4 pb-2 mb-2 border-b border-gray-50">
                        <p class="text-[11px] text-gray-400 font-semibold uppercase tracking-wider">Buy Property</p>
                    </div>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 hover:bg-purple-50 text-gray-700 hover:text-purple-700 transition">
                        <i class="fa-solid fa-house w-4 text-purple-400 text-sm"></i> Residential Homes
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 hover:bg-purple-50 text-gray-700 hover:text-purple-700 transition">
                        <i class="fa-solid fa-building w-4 text-purple-400 text-sm"></i> Apartments & Flats
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 hover:bg-purple-50 text-gray-700 hover:text-purple-700 transition">
                        <i class="fa-solid fa-warehouse w-4 text-purple-400 text-sm"></i> Commercial Spaces
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 hover:bg-purple-50 text-gray-700 hover:text-purple-700 transition">
                        <i class="fa-solid fa-map w-4 text-purple-400 text-sm"></i> Plots & Land
                    </a>
                </div>
            </div>

            <!-- RENT -->
            <div class="relative group">
                <button class="flex items-center gap-1 px-3 py-2 rounded-md hover:bg-purple-50 hover:text-purple-700 transition">
                    Rent <i class="fa-solid fa-chevron-down text-[9px] mt-0.5 opacity-60"></i>
                </button>
                <div class="absolute top-full left-0 mt-1 bg-white rounded-xl shadow-2xl border border-gray-100 w-56 py-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                    <a href="#" class="flex items-center gap-3 px-4 py-2 hover:bg-purple-50 text-gray-700 hover:text-purple-700 transition">
                        <i class="fa-solid fa-house w-4 text-purple-400 text-sm"></i> Houses for Rent
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 hover:bg-purple-50 text-gray-700 hover:text-purple-700 transition">
                        <i class="fa-solid fa-building w-4 text-purple-400 text-sm"></i> Apartments for Rent
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 hover:bg-purple-50 text-gray-700 hover:text-purple-700 transition">
                        <i class="fa-solid fa-briefcase w-4 text-purple-400 text-sm"></i> Office Space
                    </a>
                </div>
            </div>

            <!-- SELL -->
            <a href="#" class="px-3 py-2 rounded-md hover:bg-purple-50 hover:text-purple-700 transition">Sell</a>

            <!-- NEW PROJECTS -->
            <div class="relative group">
                <button class="flex items-center gap-1 px-3 py-2 rounded-md hover:bg-purple-50 hover:text-purple-700 transition">
                    New Projects <i class="fa-solid fa-chevron-down text-[9px] mt-0.5 opacity-60"></i>
                </button>
            </div>

            <!-- RWA INVEST - HIGHLIGHTED -->
            <div class="relative group">
                <button class="flex items-center gap-1.5 px-3 py-1.5 rounded-md transition font-bold" style="background: var(--primary-light); color: var(--primary);">
                    <i class="fa-solid fa-coins text-sm"></i> RWA Invest
                    <span class="bg-[var(--accent)] text-[#1a1a2e] text-[9px] font-black px-1.5 py-0.5 rounded-full ml-0.5">NEW</span>
                    <i class="fa-solid fa-chevron-down text-[9px] mt-0.5 opacity-60"></i>
                </button>
                <div class="absolute top-full left-0 mt-1 bg-white rounded-xl shadow-2xl border border-gray-100 w-72 py-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                    <div class="px-4 pb-2 mb-2 border-b border-gray-50">
                        <p class="text-[11px] font-black uppercase tracking-wider" style="color: var(--primary);">Blockchain Real Estate</p>
                    </div>
                    <a href="#" class="flex items-center gap-3 px-4 py-2.5 hover:bg-purple-50 text-gray-700 hover:text-purple-700 transition">
                        <div class="w-7 h-7 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-coins text-purple-600 text-xs"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold">Tokenized Properties</p>
                            <p class="text-[11px] text-gray-400">Own fractions from $500</p>
                        </div>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2.5 hover:bg-purple-50 text-gray-700 hover:text-purple-700 transition">
                        <div class="w-7 h-7 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-chart-line text-purple-600 text-xs"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold">ROI Dashboard</p>
                            <p class="text-[11px] text-gray-400">Track live returns</p>
                        </div>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2.5 hover:bg-purple-50 text-gray-700 hover:text-purple-700 transition">
                        <div class="w-7 h-7 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-wallet text-purple-600 text-xs"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold">My Portfolio</p>
                            <p class="text-[11px] text-gray-400">Manage your assets</p>
                        </div>
                    </a>
                </div>
            </div>

            <a href="#" class="px-3 py-2 rounded-md hover:bg-purple-50 hover:text-purple-700 transition">Agents</a>
        </div>

        <!-- RIGHT -->
        <div class="flex items-center gap-2 flex-shrink-0">

            @auth
            <!-- LOGGED IN STATE -->
            <a href="#" class="hidden md:flex items-center gap-1.5 text-[13px] font-semibold text-gray-600 hover:text-purple-700 px-3 py-2 rounded-md hover:bg-purple-50 transition">
                <i class="fa-regular fa-heart text-sm"></i> Saved
            </a>
            <div class="relative group">
                <button class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-xl border border-gray-200 hover:border-purple-300 hover:bg-purple-50 transition">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center text-white text-[12px] font-black flex-shrink-0"
                         style="background:linear-gradient(135deg,#7C3AED,#EC4899);">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <span class="text-[13px] font-semibold text-gray-700 max-w-[100px] truncate">{{ Auth::user()->name }}</span>
                    <i class="fa-solid fa-chevron-down text-[9px] text-gray-400"></i>
                </button>
                <div class="absolute top-full right-0 mt-1.5 bg-white rounded-xl shadow-2xl border border-gray-100 w-52 py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                    <div class="px-4 py-2.5 border-b border-gray-50">
                        <p class="text-[13px] font-bold text-gray-800 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[11px] text-gray-400 truncate">{{ Auth::user()->email }}</p>
                    </div>
                    <a href="{{ route('dashboard.index') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-purple-50 text-[13px] text-gray-700 hover:text-purple-700 transition">
                        <i class="fa-solid fa-gauge w-4 text-purple-400 text-sm"></i> Dashboard
                    </a>
                    <a href="#" class="flex items-center gap-2.5 px-4 py-2 hover:bg-purple-50 text-[13px] text-gray-700 hover:text-purple-700 transition">
                        <i class="fa-solid fa-coins w-4 text-yellow-500 text-sm"></i> My RWA Portfolio
                    </a>
                    <a href="#" class="flex items-center gap-2.5 px-4 py-2 hover:bg-purple-50 text-[13px] text-gray-700 hover:text-purple-700 transition">
                        <i class="fa-regular fa-heart w-4 text-red-400 text-sm"></i> Saved Properties
                    </a>
                    <a href="#" class="flex items-center gap-2.5 px-4 py-2 hover:bg-purple-50 text-[13px] text-gray-700 hover:text-purple-700 transition">
                        <i class="fa-solid fa-gear w-4 text-gray-400 text-sm"></i> Settings
                    </a>
                    <div class="border-t border-gray-50 mt-1 pt-1">
                        <form method="POST" action="{{ route('logout') }}" class="flex items-center gap-2.5 px-4 py-2">
                            @csrf
                            <button type="submit" class="flex items-center gap-2.5 px-4 py-2 hover:bg-red-50 text-[13px] text-red-500 hover:text-red-600 transition w-full text-left">
                                <i class="fa-solid fa-right-from-bracket w-4 text-sm"></i> Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @else
            <!-- GUEST STATE -->
            <a href="#" class="hidden md:flex items-center gap-1.5 text-[13px] font-semibold text-gray-600 hover:text-purple-700 px-3 py-2 rounded-md hover:bg-purple-50 transition">
                <i class="fa-regular fa-heart text-sm"></i> Saved
            </a>
            <a href="{{ route('login') }}" class="text-[13px] font-semibold text-gray-600 hover:text-purple-700 px-3 py-2 rounded-md hover:bg-purple-50 transition">Sign In</a>
            <a href="{{ route('register') }}" class="text-[13px] font-bold text-white px-4 py-2 rounded-lg transition" style="background: var(--primary);">Register Free</a>
            @endauth

        </div>

    </div>
</nav>
