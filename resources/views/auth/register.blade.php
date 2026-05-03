@extends('layouts.auth')
@section('title', 'Create Account — NestVault')
@section('content')

<div class="min-h-screen flex">

    <!-- ===== LEFT PANEL ===== -->
    <div class="hidden lg:flex lg:w-[45%] relative overflow-hidden flex-col justify-between p-12"
         style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 45%, #533483 100%);">

        <div class="absolute inset-0 opacity-[0.04]"
             style="background-image:linear-gradient(#fff 1px,transparent 1px),linear-gradient(90deg,#fff 1px,transparent 1px);background-size:50px 50px;"></div>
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
            <h2 class="text-white font-black leading-tight mb-4" style="font-size:clamp(1.8rem,3vw,2.4rem);">
                Join the Future<br>of
                <span style="background:linear-gradient(135deg,#A78BFA,#F472B6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">
                    Real Estate
                </span>
            </h2>
            <p class="text-white/60 text-[14px] leading-relaxed mb-8">
                Get access to 2.4 lakh+ properties, RWA tokenized investments, and AI-powered recommendations.
            </p>

            <!-- Benefits list -->
            <div class="space-y-4">
                @php
                $benefits = [
                    ['icon' => 'fa-magnifying-glass', 'color' => '#A78BFA', 'title' => 'Unlimited Property Search', 'sub' => 'Access all listings with advanced filters'],
                    ['icon' => 'fa-coins',             'color' => '#F59E0B', 'title' => 'RWA Token Investments',    'sub' => 'Invest from $500 in global properties'],
                    ['icon' => 'fa-robot',             'color' => '#34D399', 'title' => 'AI Property Advisor',      'sub' => 'Personalized recommendations 24/7'],
                    ['icon' => 'fa-bell',              'color' => '#F472B6', 'title' => 'Instant Price Alerts',     'sub' => 'Never miss a deal in your budget'],
                ];
                @endphp
                @foreach($benefits as $b)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 bg-white/10">
                        <i class="fa-solid {{ $b['icon'] }} text-sm" style="color:{{ $b['color'] }};"></i>
                    </div>
                    <div>
                        <p class="text-white font-semibold text-[13px]">{{ $b['title'] }}</p>
                        <p class="text-white/50 text-[12px]">{{ $b['sub'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Bottom badge -->
        <div class="relative z-10 flex items-center gap-3 bg-white/[0.07] border border-white/10 rounded-xl p-4">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-yellow-400 to-orange-400 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-award text-white text-sm"></i>
            </div>
            <div>
                <p class="text-white font-bold text-[13px]">100% Free to Join</p>
                <p class="text-white/50 text-[12px]">No credit card required · Cancel anytime</p>
            </div>
        </div>

    </div>

    <!-- ===== RIGHT PANEL ===== -->
    <div class="flex-1 flex items-center justify-center p-6 lg:p-10 bg-white overflow-y-auto">
        <div class="w-full max-w-[460px] py-6">

            <!-- Mobile Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 mb-6 lg:hidden">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center"
                     style="background:linear-gradient(135deg,#7C3AED,#EC4899);">
                    <i class="fa-solid fa-house text-white text-xs"></i>
                </div>
                <span class="font-black text-[20px] text-gray-900">Nest<span style="color:#7C3AED;">Vault</span></span>
            </a>

            <h1 class="font-black text-gray-900 mb-1" style="font-size:26px;">Create your account</h1>
            <p class="text-gray-500 text-[14px] mb-6">Join 2M+ users on NestVault — it's free forever</p>

            <!-- ALERTS -->
            @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl px-4 py-3 text-[13px] font-semibold mb-5 flex items-start gap-2">
                <i class="fa-solid fa-circle-exclamation mt-0.5 flex-shrink-0"></i>
                <div>
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- SOCIAL -->
            <div class="grid grid-cols-2 gap-3 mb-5">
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
            <div class="flex items-center gap-3 mb-5">
                <div class="flex-1 h-px bg-gray-100"></div>
                <span class="text-[12px] text-gray-400 font-medium whitespace-nowrap">or register with email</span>
                <div class="flex-1 h-px bg-gray-100"></div>
            </div>

            <!-- FORM -->
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- NAME + PHONE -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Full Name</label>
                        <div class="relative">
                            <i class="fa-solid fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   placeholder="John Smith" class="input-field">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Phone <span class="text-gray-400 normal-case font-normal">(optional)</span></label>
                        <div class="relative">
                            <i class="fa-solid fa-phone absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                            <input type="tel" name="phone" value="{{ old('phone') }}"
                                   placeholder="+1 234 567 890" class="input-field">
                        </div>
                    </div>
                </div>

                <!-- EMAIL -->
                <div>
                    <label class="block text-[11px] font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Email Address</label>
                    <div class="relative">
                        <i class="fa-regular fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               placeholder="you@example.com" class="input-field">
                    </div>
                </div>

                <!-- COUNTRY -->
                <div>
                    <label class="block text-[11px] font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Country</label>
                    <div class="relative">
                        <i class="fa-solid fa-globe absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                        <select name="country" class="input-field appearance-none cursor-pointer" style="padding-left:42px;">
                            <option value="">Select your country</option>
                            <option>United States</option>
                            <option>United Kingdom</option>
                            <option>United Arab Emirates</option>
                            <option>India</option>
                            <option>Singapore</option>
                            <option>Australia</option>
                            <option>Canada</option>
                            <option>Germany</option>
                            <option>France</option>
                            <option>Japan</option>
                            <option>Other</option>
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                    </div>
                </div>

                <!-- I AM A -->
                <div>
                    <label class="block text-[11px] font-bold text-gray-600 mb-2 uppercase tracking-wider">I am a</label>
                    <div class="grid grid-cols-3 gap-2">
                        @php
                        $roles = [
                            ['val' => '2',   'icon' => 'fa-house',    'label' => 'Buyer'],
                            ['val' => '3', 'icon' => 'fa-coins',    'label' => 'Investor'],
                            ['val' => '4',   'icon' => 'fa-user-tie', 'label' => 'Agent'],
                            ['val' => '5',   'icon' => 'fa-user-tie', 'label' => 'Seller'],
                        ];
                        @endphp
                        @foreach($roles as $i => $role)
                        <label class="role-card flex flex-col items-center gap-1.5 p-3 border-2 rounded-xl cursor-pointer transition {{ $i === 0 ? 'border-purple-500 bg-purple-50' : 'border-gray-200 bg-white hover:border-purple-300' }}">
                            <input type="radio" name="role" value="{{ $role['val'] }}" class="hidden" {{ $i === 0 ? 'checked' : '' }}>
                            <i class="fa-solid {{ $role['icon'] }} text-[16px] {{ $i === 0 ? 'text-purple-600' : 'text-gray-400' }}"></i>
                            <span class="text-[12px] font-bold {{ $i === 0 ? 'text-purple-700' : 'text-gray-600' }}">{{ $role['label'] }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- PASSWORD -->
                <div>
                    <label class="block text-[11px] font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Password</label>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                        <input type="password" name="password" id="regPass" required
                               placeholder="Min. 6 characters" class="input-field" style="padding-right:44px;"
                               oninput="checkStrength(this.value)">
                        <button type="button" onclick="togglePass('regPass','eyeReg')"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                            <i id="eyeReg" class="fa-regular fa-eye text-sm"></i>
                        </button>
                    </div>
                    <!-- Strength meter -->
                    <div class="flex gap-1 mt-2">
                        <div class="flex-1 h-1 rounded-full bg-gray-100 overflow-hidden">
                            <div id="s1" class="strength-bar w-0 h-full bg-red-400"></div>
                        </div>
                        <div class="flex-1 h-1 rounded-full bg-gray-100 overflow-hidden">
                            <div id="s2" class="strength-bar w-0 h-full bg-yellow-400"></div>
                        </div>
                        <div class="flex-1 h-1 rounded-full bg-gray-100 overflow-hidden">
                            <div id="s3" class="strength-bar w-0 h-full bg-blue-400"></div>
                        </div>
                        <div class="flex-1 h-1 rounded-full bg-gray-100 overflow-hidden">
                            <div id="s4" class="strength-bar w-0 h-full bg-green-500"></div>
                        </div>
                    </div>
                    <p id="strengthLabel" class="text-[11px] text-gray-400 mt-1"></p>
                </div>

                <!-- CONFIRM PASSWORD -->
                <div>
                    <label class="block text-[11px] font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Confirm Password</label>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                        <input type="password" name="password_confirmation" id="regPassConf" required
                               placeholder="Re-enter password" class="input-field" style="padding-right:44px;">
                        <button type="button" onclick="togglePass('regPassConf','eyeConf')"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                            <i id="eyeConf" class="fa-regular fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                <!-- TERMS -->
                <label class="flex items-start gap-2.5 cursor-pointer">
                    <input type="checkbox" required class="w-4 h-4 rounded border-gray-300 accent-purple-600 mt-0.5 flex-shrink-0">
                    <span class="text-[12px] text-gray-500 leading-relaxed">
                        I agree to NestVault's
                        <a href="#" class="font-semibold hover:underline" style="color:#7C3AED;">Terms of Service</a>
                        and
                        <a href="#" class="font-semibold hover:underline" style="color:#7C3AED;">Privacy Policy</a>.
                        I consent to receiving property alerts and investment updates.
                    </span>
                </label>

                <button type="submit" class="btn-primary">
                    Create My Free Account
                </button>

            </form>

            <!-- LOGIN LINK -->
            <p class="text-center text-[13px] text-gray-500 mt-5">
                Already have an account?
                <a href="/login" class="font-bold hover:underline" style="color:#7C3AED;">Sign in →</a>
            </p>

            <!-- TRUST -->
            <div class="flex items-center justify-center gap-4 mt-6 pt-5 border-t border-gray-100 flex-wrap">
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

function checkStrength(val) {
    let score = 0;
    if (val.length >= 6)  score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val) && /[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const bars   = ['s1','s2','s3','s4'];
    const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
    const colors = ['', 'bg-red-400', 'bg-yellow-400', 'bg-blue-400', 'bg-green-500'];

    bars.forEach((id, i) => {
        const el = document.getElementById(id);
        el.style.width = i < score ? '100%' : '0%';
        el.className = 'strength-bar h-full ' + (i < score ? colors[score] : '');
    });
    document.getElementById('strengthLabel').textContent = score > 0 ? labels[score] + ' password' : '';
}

// Role card selection
document.querySelectorAll('.role-card').forEach(card => {
    card.addEventListener('click', () => {
        document.querySelectorAll('.role-card').forEach(c => {
            c.classList.remove('border-purple-500','bg-purple-50');
            c.classList.add('border-gray-200','bg-white');
            c.querySelector('i').className = c.querySelector('i').className.replace('text-purple-600','text-gray-400');
            c.querySelector('span').className = c.querySelector('span').className.replace('text-purple-700','text-gray-600');
        });
        card.classList.add('border-purple-500','bg-purple-50');
        card.classList.remove('border-gray-200','bg-white');
        card.querySelector('i').className = card.querySelector('i').className.replace('text-gray-400','text-purple-600');
        card.querySelector('span').className = card.querySelector('span').className.replace('text-gray-600','text-purple-700');
    });
});
</script>

@endsection
