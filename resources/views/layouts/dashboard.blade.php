<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — NestVault</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; background: #F4F5F7; }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-thumb { background: #D1D5DB; border-radius: 4px; }
        .sidebar-link { display: flex; align-items: center; gap: 10px; padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; color: #6B7280; transition: all 0.15s; cursor: pointer; }
        .sidebar-link:hover { background: rgba(124,58,237,0.08); color: #7C3AED; }
        .sidebar-link.active { background: rgba(124,58,237,0.12); color: #7C3AED; }
        .sidebar-link.active i { color: #7C3AED; }
        .sidebar-link i { width: 16px; text-align: center; font-size: 14px; color: #9CA3AF; transition: color 0.15s; }
        .sidebar-link:hover i { color: #7C3AED; }
        .stat-card { background: white; border-radius: 16px; padding: 20px 24px; border: 1px solid #F3F4F6; }
        .card-hover { transition: transform 0.2s, box-shadow 0.2s; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(124,58,237,0.10); }
    </style>
</head>
<body>

<div class="flex h-screen overflow-hidden">

    <!-- ===== SIDEBAR ===== -->
    <aside id="sidebar" class="w-[240px] flex-shrink-0 flex flex-col bg-white border-r border-gray-100 h-full overflow-y-auto z-30">

        <!-- Logo -->
        <div class="px-5 py-5 border-b border-gray-100">
            <a href="/" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0"
                     style="background:linear-gradient(135deg,#7C3AED,#EC4899);">
                    <i class="fa-solid fa-house text-white text-sm"></i>
                </div>
                <span class="font-black text-[18px] text-gray-900">Nest<span style="color:#7C3AED;">Vault</span></span>
            </a>
        </div>

        <!-- User Card -->
        <div class="px-4 py-4 border-b border-gray-100">
            <div class="flex items-center gap-3 bg-purple-50 rounded-xl p-3">
                <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-black text-[15px] flex-shrink-0"
                     style="background:linear-gradient(135deg,#7C3AED,#EC4899);">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-[13px] font-bold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[11px] text-gray-400 truncate">{{ Auth::user()->email }}</p>
                </div>
            </div>
        </div>

        <!-- Nav -->
        <nav class="flex-1 px-3 py-4 space-y-0.5">

            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest px-3 mb-2">Main</p>

            <a href="/dashboard" class="sidebar-link {{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge"></i> Overview
            </a>
            <a href="#" class="sidebar-link">
                <i class="fa-solid fa-magnifying-glass"></i> Property Search
            </a>
            <a href="#" class="sidebar-link">
                <i class="fa-regular fa-heart"></i> Saved Properties
                <span class="ml-auto bg-purple-100 text-purple-700 text-[10px] font-black px-1.5 py-0.5 rounded-full">4</span>
            </a>
            <a href="#" class="sidebar-link">
                <i class="fa-solid fa-bell"></i> Alerts
                <span class="ml-auto bg-red-100 text-red-600 text-[10px] font-black px-1.5 py-0.5 rounded-full">2</span>
            </a>

            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest px-3 mb-2 mt-5">RWA Invest</p>

            <a href="#" class="sidebar-link">
                <i class="fa-solid fa-coins" style="color:#F59E0B;"></i> My Portfolio
            </a>
            <a href="#" class="sidebar-link">
                <i class="fa-solid fa-chart-line"></i> ROI Analytics
            </a>
            <a href="#" class="sidebar-link">
                <i class="fa-solid fa-wallet"></i> Transactions
            </a>
            <a href="#" class="sidebar-link">
                <i class="fa-solid fa-building-columns"></i> Tokenized Assets
            </a>

            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest px-3 mb-2 mt-5">Account</p>

            <a href="#" class="sidebar-link">
                <i class="fa-solid fa-user"></i> My Profile
            </a>
            <a href="#" class="sidebar-link">
                <i class="fa-solid fa-gear"></i> Settings
            </a>
            <a href="#" class="sidebar-link">
                <i class="fa-solid fa-headset"></i> Support
            </a>

        </nav>

        <!-- Logout -->
        <div class="px-3 py-4 border-t border-gray-100">
            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="sidebar-link w-full text-red-400 hover:text-red-600 hover:bg-red-50">
                    <i class="fa-solid fa-right-from-bracket" style="color:inherit;"></i> Sign Out
                </button>
            </form>
        </div>

    </aside>

    <!-- ===== MAIN AREA ===== -->
    <div class="flex-1 flex flex-col overflow-hidden">

        <!-- TOPBAR -->
        <header class="bg-white border-b border-gray-100 h-[60px] flex items-center justify-between px-6 flex-shrink-0">

            <div class="flex items-center gap-3">
                <!-- Mobile menu toggle -->
                <button onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')"
                        class="lg:hidden text-gray-500 hover:text-gray-700">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
                <div>
                    <h1 class="text-[16px] font-black text-gray-900">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-[11px] text-gray-400">@yield('page-sub', 'Welcome back, ' . Auth::user()->name . '!')</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <!-- Search -->
                <div class="hidden md:flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 w-52 focus-within:border-purple-400 transition">
                    <i class="fa-solid fa-magnifying-glass text-gray-400 text-xs"></i>
                    <input type="text" placeholder="Search properties..." class="bg-transparent text-[13px] text-gray-700 placeholder-gray-400 outline-none flex-1">
                </div>

                <!-- Notifications -->
                <div class="relative">
                    <button class="w-9 h-9 bg-gray-50 border border-gray-200 rounded-lg flex items-center justify-center text-gray-500 hover:bg-purple-50 hover:border-purple-200 hover:text-purple-600 transition relative">
                        <i class="fa-regular fa-bell text-sm"></i>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full text-white text-[9px] font-black flex items-center justify-center">2</span>
                    </button>
                </div>

                <!-- Post Property -->
                <a href="#" class="hidden md:flex items-center gap-1.5 text-[12px] font-bold text-white px-4 py-2 rounded-lg transition"
                   style="background:linear-gradient(135deg,#7C3AED,#EC4899);">
                    <i class="fa-solid fa-plus text-xs"></i> Post Property
                </a>
            </div>

        </header>

        <!-- PAGE CONTENT -->
        <main class="flex-1 overflow-y-auto p-6">
            @yield('dashboard-content')
        </main>

    </div>
</div>

</body>
</html>
