@extends('layouts.auth')
@section('title', 'Sign In — NestVault')
@section('content')

<div class="min-h-screen flex">

    <!-- ===== LEFT PANEL ===== -->
    <div class="hidden lg:flex lg:w-[55%] relative overflow-hidden flex-col justify-between p-12"
         style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 45%, #533483 100%);">

        <!-- Grid pattern -->
        <div class="absolute inset-0 opacity-[0.04]"
             style="background-image:linear-gradient(#fff 1px,transparent 1px),linear-gradient(90deg,#fff 1px,transparent 1px);background-size:50px 50px;"></div>

        <!-- Blobs -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] rounded-full opacity-20"
             style="background:radial-gradient(circle,#7C3AED,transparent);transform:translate(30%,-30%);"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] rounded-full opacity-15"
             style="background:radial-gradient(circle,#EC4899,transparent);transform:translate(-30%,30%);"></div>

        <!-- Logo -->
        <a href="{{ route('home') }}" class="relative z-10 flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                 style="background:linear-gradient(135deg,#7C3AED,#EC4899);">
                <i class="fa-solid fa-house text-white text-sm"></i>
            </div>
            <span class="font-black text-[22px] text-white">Nest<span style="color:#A78BFA;">Vault</span></span>
        </a>

        <!-- Center -->
        <div class="relative z-10">
            <div class="inline-flex items-center gap-2 bg-white/10 border border-white/20 rounded-full px-4 py-1.5 text-white/70 text-[12px] font-semibold mb-6">
                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                Trusted by 2M+ investors worldwide
            </div>
            <h2 class="text-white font-black leading-tight mb-4" style="font-size:clamp(2rem,3.5vw,2.6rem);">
                Your Global<br>
                <span style="background:linear-gradient(135deg,#A78BFA,#F472B6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">
                    Property Hub
                </span>
            </h2>
            <p class="text-white/60 text-[15px] leading-relaxed max-w-sm">
                Buy, rent, sell and invest in tokenized real estate across 32 countries — all from one platform.
            </p>

            <!-- Stats -->
            <div class="flex gap-8 mt-10">
                <div>
                    <p class="text-white font-black text-[26px] leading-none">2.4L+</p>
                    <p class="text-white/50 text-[12px] mt-1">Active Listings</p>
                </div>
                <div class="w-px bg-white/10"></div>
                <div>
                    <p class="text-white font-black text-[26px] leading-none">$2.4B</p>
                    <p class="text-white/50 text-[12px] mt-1">RWA Assets</p>
                </div>
                <div class="w-px bg-white/10"></div>
                <div>
                    <p class="font-black text-[26px] leading-none" style="color:#34D399;">14.8%</p>
                    <p class="text-white/50 text-[12px] mt-1">Avg ROI</p>
                </div>
            </div>
        </div>

        <!-- Testimonial -->
        <div class="relative z-10 bg-white/[0.07] backdrop-blur border border-white/10 rounded-2xl p-5">
            <div class="flex text-yellow-400 text-sm mb-3">★★★★★</div>
            <p class="text-white/80 text-[14px] leading-relaxed italic">
                "NestVault helped me invest in Dubai real estate from New York with just $1,000. The RWA tokens are a game changer."
            </p>
            <div class="flex items-center gap-3 mt-4">
                <div class="w-9 h-9 rounded-full flex items-center justify-center text-white font-black text-sm flex-shrink-0"
                     style="background:linear-gradient(135deg,#7C3AED,#EC4899);">S</div>
                <div>
                    <p class="text-white font-semibold text-[13px]">Sarah Mitchell</p>
                    <p class="text-white/40 text-[11px]">Investor · New York, USA</p>
                </div>
            </div>
        </div>

    </div>

    <!-- ===== RIGHT PANEL ===== -->
    <div class="flex-1 flex items-center justify-center p-6 lg:p-10 bg-white overflow-y-auto">
        <div class="w-full max-w-[420px]">

            <!-- Mobile Logo -->
            <a href="/" class="flex items-center gap-2 mb-8 lg:hidden">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center"
                     style="background:linear-gradient(135deg,#7C3AED,#EC4899);">
                    <i class="fa-solid fa-house text-white text-xs"></i>
                </div>
                <span class="font-black text-[20px] text-gray-900">Nest<span style="color:#7C3AED;">Vault</span></span>
            </a>

            <h1 class="font-black text-gray-900 mb-1" style="font-size:28px;">Welcome back</h1>
            <p class="text-gray-500 text-[14px] mb-7">Sign in to your NestVault account</p>

            <!-- ALERTS -->
            @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl px-4 py-3 text-[13px] font-semibold mb-5 flex items-center gap-2">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
            @endif
            @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl px-4 py-3 text-[13px] font-semibold mb-5 flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}
            </div>
            @endif

            <!-- SOCIAL -->
            <div class="grid grid-cols-2 gap-3 mb-6">
                <button type="button" class="flex items-center justify-center gap-2 border border-gray-200 rounded-xl py-2.5 text-[13px] font-semibold text-gray-700 hover:bg-gray-50 hover:border-gray-300 transition">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-4 h-4" alt="Google">
                    Google
                </button>
                <button type="button" class="flex items-center justify-center gap-2 border border-gray-200 rounded-xl py-2.5 text-[13px] font-semibold text-gray-700 hover:bg-gray-50 hover:border-gray-300 transition">
                    <img src="https://www.svgrepo.com/show/448234/linkedin.svg" class="w-4 h-4" alt="LinkedIn">
                    LinkedIn
                </button>
            </div>

            <!-- DIVIDER -->
            <div class="flex items-center gap-3 mb-6">
                <div class="flex-1 h-px bg-gray-100"></div>
                <span class="text-[12px] text-gray-400 font-medium whitespace-nowrap">or continue with email</span>
                <div class="flex-1 h-px bg-gray-100"></div>
            </div>

            <!-- FORM -->
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- EMAIL -->
                <div>
                    <label class="block text-[11px] font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Email Address</label>
                    <div class="relative">
                        <i class="fa-regular fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               placeholder="you@example.com" class="input-field">
                    </div>
                </div>

                <!-- PASSWORD -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-[11px] font-bold text-gray-600 uppercase tracking-wider">Password</label>
                        <a href="#" class="text-[12px] font-semibold hover:underline" style="color:#7C3AED;">Forgot password?</a>
                    </div>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                        <input type="password" name="password" id="loginPass" required
                               placeholder="Enter your password" class="input-field" style="padding-right:44px;">
                        <button type="button" onclick="togglePass('loginPass','eyeLogin')"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                            <i id="eyeLogin" class="fa-regular fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                <!-- REMEMBER -->
                <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 accent-purple-600">
                    <span class="text-[13px] text-gray-600">Keep me signed in for 30 days</span>
                </label>

                <button type="submit" class="btn-primary mt-2">
                    Sign In to NestVault
                </button>

            </form>

            <!-- REGISTER LINK -->
            <p class="text-center text-[13px] text-gray-500 mt-6">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-bold hover:underline" style="color:#7C3AED;">Create one free →</a>
            </p>

            <!-- TRUST BADGES -->
            <div class="flex items-center justify-center gap-4 mt-8 pt-6 border-t border-gray-100 flex-wrap">
                <span class="flex items-center gap-1.5 text-[11px] text-gray-400">
                    <i class="fa-solid fa-shield-halved text-green-500"></i> SSL Secured
                </span>
                <span class="w-px h-3 bg-gray-200"></span>
                <span class="flex items-center gap-1.5 text-[11px] text-gray-400">
                    <i class="fa-solid fa-lock text-blue-500"></i> 256-bit Encrypted
                </span>
                <span class="w-px h-3 bg-gray-200"></span>
                <span class="flex items-center gap-1.5 text-[11px] text-gray-400">
                    <i class="fa-solid fa-globe text-purple-500"></i> GDPR Compliant
                </span>
            </div>

        </div>
    </div>

</div>

<script>
function togglePass(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>

@endsection
