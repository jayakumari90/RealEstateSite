<div class="bg-white rounded-2xl overflow-hidden border border-gray-100 card-hover cursor-pointer group snap-start flex-shrink-0 w-[300px]">

    <!-- IMAGE -->
    <div class="relative overflow-hidden" style="height: 185px;">
        <img src="{{ $property->image }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

        <!-- GRADIENT -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>

        <!-- TOP BADGES -->
        <div class="absolute top-3 left-3 flex gap-1.5">
            <span class="text-[10px] font-black px-2 py-0.5 rounded-full uppercase tracking-wide
                @if($property->type === 'rwa') bg-yellow-400 text-gray-900
                @elseif($property->type === 'rent') bg-blue-500 text-white
                @else bg-purple-600 text-white @endif">
                {{ $property->type === 'rwa' ? '🪙 RWA' : strtoupper($property->type) }}
            </span>
            @if(isset($property->roi) && $property->roi > 0)
            <span class="text-[10px] font-black px-2 py-0.5 rounded-full bg-emerald-500 text-white">
                {{ $property->roi }}% ROI
            </span>
            @endif
        </div>

        <!-- HEART -->
        <button class="absolute top-3 right-3 w-7 h-7 bg-white/90 backdrop-blur rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-white transition shadow-sm">
            <i class="fa-regular fa-heart text-xs"></i>
        </button>

        <!-- BOTTOM PRICE -->
        <div class="absolute bottom-3 left-3">
            <p class="text-white font-black text-[18px] leading-none drop-shadow-lg">
                ${{ number_format($property->price) }}
                @if($property->type === 'rent')<span class="text-[12px] font-semibold opacity-80">/mo</span>@endif
            </p>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="p-4">

        <!-- TITLE -->
        <h3 class="font-bold text-[14px] text-gray-900 truncate leading-snug">{{ $property->title }}</h3>

        <!-- LOCATION -->
        <p class="text-[12px] text-gray-500 mt-0.5 truncate flex items-center gap-1">
            <i class="fa-solid fa-location-dot text-purple-400 text-[10px]"></i>
            {{ $property->location }}
        </p>

        <!-- SPECS -->
        <div class="flex items-center gap-3 mt-3 pt-3 border-t border-gray-50">
            <div class="flex items-center gap-1 text-[12px] text-gray-600">
                <i class="fa-solid fa-bed text-gray-400 text-[11px]"></i>
                <span class="font-semibold">{{ $property->beds ?? 3 }}</span> Beds
            </div>
            <div class="w-px h-3 bg-gray-200"></div>
            <div class="flex items-center gap-1 text-[12px] text-gray-600">
                <i class="fa-solid fa-bath text-gray-400 text-[11px]"></i>
                <span class="font-semibold">{{ $property->baths ?? 2 }}</span> Baths
            </div>
            <div class="w-px h-3 bg-gray-200"></div>
            <div class="flex items-center gap-1 text-[12px] text-gray-600">
                <i class="fa-solid fa-vector-square text-gray-400 text-[11px]"></i>
                <span class="font-semibold">{{ $property->sqft ?? '1,850' }}</span> sqft
            </div>
        </div>

        <!-- FOOTER -->
        <div class="flex items-center justify-between mt-3">
            <span class="text-[11px] text-gray-400 flex items-center gap-1">
                <i class="fa-regular fa-clock text-[10px]"></i> 2 days ago
            </span>
            <button class="text-[11px] font-bold px-3 py-1.5 rounded-lg transition" style="color: var(--primary); background: var(--primary-light);">
                View Details
            </button>
        </div>

    </div>
</div>
