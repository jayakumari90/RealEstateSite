@extends('layouts.dashboard')
@section('title', 'Dashboard')
@section('page-title', 'Overview')
@section('page-sub', 'Welcome back, ' . Auth::user()->name . '! Here\'s your summary.')

@section('dashboard-content')

@php
$stats = [
    ['label' => 'Saved Properties', 'value' => '12',     'change' => '+3 this week',  'up' => true,  'icon' => 'fa-heart',      'color' => '#EC4899', 'bg' => '#FDF2F8'],
    ['label' => 'Active Alerts',    'value' => '5',      'change' => '2 new matches', 'up' => true,  'icon' => 'fa-bell',       'color' => '#F59E0B', 'bg' => '#FFFBEB'],
    ['label' => 'RWA Portfolio',    'value' => '$8,400', 'change' => '+14.8% ROI',    'up' => true,  'icon' => 'fa-coins',      'color' => '#7C3AED', 'bg' => '#F5F3FF'],
    ['label' => 'Monthly Earnings', 'value' => '$312',   'change' => '+$28 vs last',  'up' => true,  'icon' => 'fa-chart-line', 'color' => '#10B981', 'bg' => '#ECFDF5'],
];

$rwaAssets = [
    ['name' => 'Palm Jumeirah Villa',  'loc' => 'Dubai, UAE',    'invested' => '$2,000', 'roi' => '16.2', 'monthly' => '$27', 'img' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=200&q=80',  'status' => 'Active'],
    ['name' => 'Manhattan Studio',     'loc' => 'New York, USA', 'invested' => '$3,500', 'roi' => '12.8', 'monthly' => '$37', 'img' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=200&q=80',  'status' => 'Active'],
    ['name' => 'Kensington Apartment', 'loc' => 'London, UK',    'invested' => '$1,500', 'roi' => '14.5', 'monthly' => '$18', 'img' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=200&q=80',  'status' => 'Active'],
    ['name' => 'Marina Bay Condo',     'loc' => 'Singapore',     'invested' => '$1,400', 'roi' => '18.1', 'monthly' => '$21', 'img' => 'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=200&q=80',  'status' => 'Pending'],
];

$savedProps = [
    ['title' => 'Modern 3 BHK Apartment', 'loc' => 'Downtown Dubai',    'price' => '$485,000',  'beds' => 3, 'baths' => 2, 'sqft' => '1,850', 'img' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=300&q=80',  'type' => 'Buy'],
    ['title' => 'Luxury Penthouse',        'loc' => 'Manhattan, NY',     'price' => '$1,200,000','beds' => 4, 'baths' => 3, 'sqft' => '3,200', 'img' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=300&q=80', 'type' => 'Buy'],
    ['title' => 'Cozy Studio Flat',        'loc' => 'Kensington, London','price' => '$3,200/mo', 'beds' => 1, 'baths' => 1, 'sqft' => '620',   'img' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=300&q=80', 'type' => 'Rent'],
];

$activities = [
    ['icon' => 'fa-heart',       'color' => '#EC4899', 'bg' => '#FDF2F8', 'text' => 'You saved <strong>Palm Jumeirah Villa</strong>',                    'time' => '2 hours ago'],
    ['icon' => 'fa-coins',       'color' => '#7C3AED', 'bg' => '#F5F3FF', 'text' => 'RWA payout received: <strong>$37.50</strong> from Manhattan Studio', 'time' => '1 day ago'],
    ['icon' => 'fa-bell',        'color' => '#F59E0B', 'bg' => '#FFFBEB', 'text' => 'Price drop alert: <strong>Kensington Apt</strong> dropped 5%',       'time' => '2 days ago'],
    ['icon' => 'fa-chart-line',  'color' => '#10B981', 'bg' => '#ECFDF5', 'text' => 'Portfolio ROI increased to <strong>14.8%</strong>',                  'time' => '3 days ago'],
    ['icon' => 'fa-user',        'color' => '#6B7280', 'bg' => '#F9FAFB', 'text' => 'Profile verified successfully',                                       'time' => '5 days ago'],
];

$checks = [
    ['done' => true,  'label' => 'Email verified'],
    ['done' => true,  'label' => 'Profile created'],
    ['done' => false, 'label' => 'Add phone number'],
    ['done' => false, 'label' => 'Upload ID document'],
    ['done' => false, 'label' => 'Connect wallet for RWA'],
];

$actions = [
    ['icon' => 'fa-plus',            'label' => 'Post a Property',     'color' => '#7C3AED', 'bg' => '#F5F3FF'],
    ['icon' => 'fa-coins',           'label' => 'Invest in RWA Token', 'color' => '#F59E0B', 'bg' => '#FFFBEB'],
    ['icon' => 'fa-magnifying-glass','label' => 'Search Properties',   'color' => '#10B981', 'bg' => '#ECFDF5'],
    ['icon' => 'fa-robot',           'label' => 'Ask AI Advisor',      'color' => '#EC4899', 'bg' => '#FDF2F8'],
];

$markets = [
    ['city' => 'Dubai',     'trend' => '+8.2%', 'up' => true],
    ['city' => 'New York',  'trend' => '+3.1%', 'up' => true],
    ['city' => 'London',    'trend' => '-1.4%', 'up' => false],
    ['city' => 'Singapore', 'trend' => '+6.7%', 'up' => true],
];
@endphp

<!-- ===== STATS ROW ===== -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach($stats as $s)
    <div class="stat-card card-hover">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                 style="background:{{ $s['bg'] }};">
                <i class="fa-solid {{ $s['icon'] }} text-sm" style="color:{{ $s['color'] }};"></i>
            </div>
            <span class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ $s['up'] ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-500' }}">
                <i class="fa-solid {{ $s['up'] ? 'fa-arrow-up' : 'fa-arrow-down' }} text-[9px]"></i>
                {{ $s['change'] }}
            </span>
        </div>
        <p class="text-[26px] font-black text-gray-900 leading-none">{{ $s['value'] }}</p>
        <p class="text-[12px] text-gray-500 mt-1 font-medium">{{ $s['label'] }}</p>
    </div>
    @endforeach
</div>

<!-- ===== RWA PORTFOLIO + ACTIVITY ===== -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">

    <!-- RWA PORTFOLIO -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-50">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-coins text-yellow-500"></i>
                <h2 class="text-[15px] font-black text-gray-900">RWA Portfolio</h2>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-[10px] text-gray-400 uppercase tracking-wide">Total Invested</p>
                    <p class="text-[14px] font-black text-gray-900">$8,400</p>
                </div>
                <div class="w-px h-8 bg-gray-100 hidden sm:block"></div>
                <div class="text-right hidden sm:block">
                    <p class="text-[10px] text-gray-400 uppercase tracking-wide">Monthly Income</p>
                    <p class="text-[14px] font-black text-green-600">+$103</p>
                </div>
                <a href="#" class="text-[12px] font-bold px-3 py-1.5 rounded-lg transition"
                   style="background:#F5F3FF; color:#7C3AED;">View All</a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50/80">
                        <th class="text-left text-[10px] font-black text-gray-400 uppercase tracking-wider px-6 py-3">Property</th>
                        <th class="text-right text-[10px] font-black text-gray-400 uppercase tracking-wider px-4 py-3">Invested</th>
                        <th class="text-right text-[10px] font-black text-gray-400 uppercase tracking-wider px-4 py-3">ROI</th>
                        <th class="text-right text-[10px] font-black text-gray-400 uppercase tracking-wider px-4 py-3">Monthly</th>
                        <th class="text-center text-[10px] font-black text-gray-400 uppercase tracking-wider px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($rwaAssets as $asset)
                    <tr class="hover:bg-gray-50/50 transition cursor-pointer">
                        <td class="px-6 py-3.5">
                            <div class="flex items-center gap-3">
                                <img src="{{ $asset['img'] }}" class="w-10 h-10 rounded-xl object-cover flex-shrink-0">
                                <div>
                                    <p class="text-[13px] font-bold text-gray-800">{{ $asset['name'] }}</p>
                                    <p class="text-[11px] text-gray-400 flex items-center gap-1">
                                        <i class="fa-solid fa-location-dot text-purple-400 text-[9px]"></i>
                                        {{ $asset['loc'] }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <p class="text-[13px] font-bold text-gray-800">{{ $asset['invested'] }}</p>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <span class="text-[13px] font-black text-green-600">{{ $asset['roi'] }}%</span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <span class="text-[13px] font-bold text-gray-700">{{ $asset['monthly'] }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="text-[11px] font-bold px-2.5 py-1 rounded-full
                                {{ $asset['status'] === 'Active' ? 'bg-green-50 text-green-600' : 'bg-yellow-50 text-yellow-600' }}">
                                {{ $asset['status'] }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Invest More Banner -->
        <div class="mx-5 mb-5 mt-4 rounded-xl p-4 flex items-center justify-between"
             style="background:linear-gradient(135deg,#1a1a2e,#533483);">
            <div>
                <p class="text-white font-bold text-[13px]">🪙 Discover new RWA opportunities</p>
                <p class="text-white/60 text-[11px] mt-0.5">14 new tokenized properties added this week</p>
            </div>
            <a href="#" class="flex-shrink-0 bg-white text-[12px] font-black px-4 py-2 rounded-lg hover:bg-purple-50 transition"
               style="color:#7C3AED;">Invest Now</a>
        </div>
    </div>

    <!-- ACTIVITY FEED -->
    <div class="bg-white rounded-2xl border border-gray-100">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50">
            <h2 class="text-[15px] font-black text-gray-900">Recent Activity</h2>
            <a href="#" class="text-[12px] font-bold" style="color:#7C3AED;">See all</a>
        </div>
        <div class="px-5 py-4 space-y-4">
            @foreach($activities as $act)
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5"
                     style="background:{{ $act['bg'] }};">
                    <i class="fa-solid {{ $act['icon'] }} text-xs" style="color:{{ $act['color'] }};"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[12px] text-gray-700 leading-snug">{!! $act['text'] !!}</p>
                    <p class="text-[11px] text-gray-400 mt-0.5">{{ $act['time'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>

<!-- ===== SAVED PROPERTIES + QUICK ACTIONS ===== -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    <!-- SAVED PROPERTIES -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-50">
            <h2 class="text-[15px] font-black text-gray-900">Saved Properties</h2>
            <a href="#" class="text-[12px] font-bold" style="color:#7C3AED;">View all 12 →</a>
        </div>
        <div class="p-5 space-y-3">
            @foreach($savedProps as $sp)
            <div class="flex items-center gap-4 p-3 rounded-xl border border-gray-100 hover:border-purple-200 hover:bg-purple-50/30 transition cursor-pointer group">
                <img src="{{ $sp['img'] }}" class="w-16 h-16 rounded-xl object-cover flex-shrink-0">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="text-[10px] font-black px-2 py-0.5 rounded-full
                            {{ $sp['type'] === 'Buy' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ $sp['type'] }}
                        </span>
                    </div>
                    <p class="text-[13px] font-bold text-gray-800 truncate">{{ $sp['title'] }}</p>
                    <p class="text-[11px] text-gray-400 flex items-center gap-1 mt-0.5">
                        <i class="fa-solid fa-location-dot text-purple-400 text-[9px]"></i> {{ $sp['loc'] }}
                    </p>
                    <div class="flex items-center gap-3 mt-1 text-[11px] text-gray-500">
                        <span><strong class="text-gray-700">{{ $sp['beds'] }}</strong> Beds</span>
                        <span class="text-gray-200">|</span>
                        <span><strong class="text-gray-700">{{ $sp['baths'] }}</strong> Baths</span>
                        <span class="text-gray-200">|</span>
                        <span><strong class="text-gray-700">{{ $sp['sqft'] }}</strong> sqft</span>
                    </div>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="text-[15px] font-black text-gray-900">{{ $sp['price'] }}</p>
                    <button class="mt-2 text-[11px] font-bold px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 transition"
                            style="background:#F5F3FF; color:#7C3AED;">View</button>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- RIGHT COLUMN -->
    <div class="space-y-4">

        <!-- Profile Completion -->
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-[14px] font-black text-gray-900">Profile Strength</h3>
                <span class="text-[13px] font-black" style="color:#7C3AED;">65%</span>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-2 mb-4">
                <div class="h-2 rounded-full" style="width:65%; background:linear-gradient(90deg,#7C3AED,#EC4899);"></div>
            </div>
            <div class="space-y-2.5">
                @foreach($checks as $c)
                <div class="flex items-center gap-2 text-[12px]">
                    <i class="fa-solid {{ $c['done'] ? 'fa-circle-check text-green-500' : 'fa-circle text-gray-200' }} text-sm flex-shrink-0"></i>
                    <span class="{{ $c['done'] ? 'text-gray-400 line-through' : 'text-gray-700 font-medium' }}">{{ $c['label'] }}</span>
                </div>
                @endforeach
            </div>
            <a href="#" class="mt-4 block text-center text-[12px] font-bold py-2 rounded-lg border border-purple-200 hover:bg-purple-50 transition" style="color:#7C3AED;">
                Complete Profile
            </a>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <h3 class="text-[14px] font-black text-gray-900 mb-3">Quick Actions</h3>
            <div class="space-y-1.5">
                @foreach($actions as $a)
                <a href="#" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-gray-50 transition group">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0"
                         style="background:{{ $a['bg'] }};">
                        <i class="fa-solid {{ $a['icon'] }} text-xs" style="color:{{ $a['color'] }};"></i>
                    </div>
                    <span class="text-[13px] font-semibold text-gray-700 group-hover:text-gray-900 flex-1">{{ $a['label'] }}</span>
                    <i class="fa-solid fa-chevron-right text-[10px] text-gray-300 group-hover:text-gray-500 transition"></i>
                </a>
                @endforeach
            </div>
        </div>

        <!-- Market Snapshot -->
        <div class="rounded-2xl p-5 text-white" style="background:linear-gradient(135deg,#1a1a2e,#533483);">
            <div class="flex items-center gap-2 mb-4">
                <i class="fa-solid fa-chart-bar text-yellow-400 text-sm"></i>
                <h3 class="text-[14px] font-black">Market Snapshot</h3>
            </div>
            <div class="space-y-3">
                @foreach($markets as $m)
                <div class="flex items-center justify-between">
                    <span class="text-white/70 text-[12px] font-medium">{{ $m['city'] }}</span>
                    <span class="text-[12px] font-black {{ $m['up'] ? 'text-green-400' : 'text-red-400' }}">
                        <i class="fa-solid {{ $m['up'] ? 'fa-arrow-up' : 'fa-arrow-down' }} text-[9px] mr-0.5"></i>
                        {{ $m['trend'] }}
                    </span>
                </div>
                @endforeach
            </div>
            <a href="#" class="mt-4 block text-center text-[12px] font-bold py-2 rounded-lg bg-white/10 hover:bg-white/20 transition text-white/90">
                Full Market Report →
            </a>
        </div>

    </div>

</div>

@endsection
