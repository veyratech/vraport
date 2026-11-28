<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Rapor Veyra Educate</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Poppins"', '"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        themeGreen: '#2ec486',
                        themeGreenDark: '#25b377',
                        themeGreenLight: '#4de1a2',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #2ec486;
        }
    </style>
</head>
<body class="bg-[#2ec486] min-h-screen flex items-center justify-center p-4 sm:p-6 md:p-8 selection:bg-emerald-200 selection:text-emerald-900">

    {{-- Main Container Card --}}
    <div class="w-full max-w-4xl bg-white rounded-[32px] shadow-2xl shadow-emerald-950/20 overflow-hidden flex flex-col md:flex-row relative min-h-[530px]">
        
        {{-- LEFT PANEL: Organic Green Vector Illustration --}}
        <div class="relative w-full md:w-[48%] bg-white flex items-center justify-center p-6 sm:p-8 overflow-hidden select-none min-h-[260px] md:min-h-full">
            {{-- Curved Wave SVG Background inside the card --}}
            <svg class="absolute inset-0 w-full h-full object-cover" preserveAspectRatio="none" viewBox="0 0 400 530" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Organic flowing green shapes -->
                <path d="M0 0H250C300 80 230 160 305 270C365 360 280 440 335 530H0V0Z" fill="#2ec486"/>
                <path d="M0 0H200C250 90 170 190 245 300C305 390 220 460 275 530H0V0Z" fill="#38d492" opacity="0.45"/>
                <path d="M0 0H150C200 110 130 220 185 330C235 420 160 480 205 530H0V0Z" fill="#65e4ad" opacity="0.3"/>
            </svg>

            {{-- Illustration: Leaves, Phone, Character Sitting --}}
            <div class="relative z-10 w-full max-w-[270px] aspect-[4/5] flex items-center justify-center">
                <svg viewBox="0 0 320 400" class="w-full h-full drop-shadow-sm" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Botanical Branch & Leaves on the Left -->
                    <path d="M70 340C70 280 75 210 95 140" stroke="#1d664c" stroke-width="2.5" stroke-linecap="round"/>
                    <path d="M85 240C70 230 60 215 65 200C75 205 85 215 88 230" fill="#27976c"/>
                    <path d="M88 280C75 275 68 260 72 248C80 252 87 262 90 272" fill="#27976c"/>
                    <path d="M92 180C82 170 78 155 85 145C92 150 96 162 95 174" fill="#27976c"/>
                    <path d="M96 135C92 120 98 108 108 112C108 122 102 130 96 135" fill="#27976c"/>

                    <!-- Floating subtle foliage accents -->
                    <circle cx="115" cy="150" r="4" fill="#6ee7b7" opacity="0.8"/>
                    <ellipse cx="125" cy="160" rx="7" ry="4" transform="rotate(-30 125 160)" fill="#10b981" opacity="0.6"/>
                    <ellipse cx="65" cy="260" rx="6" ry="3" transform="rotate(20 65 260)" fill="#6ee7b7" opacity="0.8"/>
                    <circle cx="70" cy="330" r="3.5" fill="#a7f3d0"/>

                    <!-- Smartphone Device Frame -->
                    <rect x="95" y="85" width="130" height="230" rx="24" fill="#0d4031" stroke="#082b21" stroke-width="3"/>
                    <!-- Screen Area -->
                    <rect x="100" y="94" width="120" height="212" rx="18" fill="#e8f9f2"/>
                    <!-- Top Speaker & Camera -->
                    <rect x="140" y="89" width="40" height="3" rx="1.5" fill="#051f18"/>
                    <circle cx="132" cy="90.5" r="1.5" fill="#051f18"/>

                    <!-- Inside Screen Digital App UI -->
                    <rect x="110" y="112" width="100" height="12" rx="4" fill="#c6f1de"/>
                    <rect x="110" y="130" width="70" height="8" rx="3" fill="#a0e4c5"/>
                    <rect x="110" y="144" width="85" height="8" rx="3" fill="#d2f5e5"/>
                    <rect x="110" y="158" width="55" height="8" rx="3" fill="#d2f5e5"/>
                    <circle cx="195" cy="140" r="12" fill="#2ec486" opacity="0.25"/>

                    <!-- Character Sitting in the Phone Frame -->
                    <!-- Shadow below feet -->
                    <ellipse cx="160" cy="335" rx="35" ry="5" fill="#052e22" opacity="0.25"/>

                    <!-- Legs & Trousers -->
                    <rect x="145" y="270" width="30" height="15" rx="4" fill="#2c3444"/>
                    <!-- Left leg dangling -->
                    <path d="M147 280H157V320C157 322 155 324 153 324C150 324 147 322 147 320V280Z" fill="#374151"/>
                    <!-- Right leg dangling -->
                    <path d="M163 280H173V320C173 322 171 324 169 324C166 324 163 322 163 320V280Z" fill="#374151"/>
                    <!-- Shoes -->
                    <path d="M145 319C145 316 148 315 153 315H158C159 318 159 324 156 325H147C145 325 145 322 145 319Z" fill="#886851"/>
                    <path d="M161 319C161 316 164 315 169 315H174C175 318 175 324 172 325H163C161 325 161 322 161 319Z" fill="#886851"/>

                    <!-- Torso & Collared Shirt -->
                    <path d="M145 228C145 220 150 216 160 216C170 216 175 220 175 228V272H145V228Z" fill="#ffffff" stroke="#e2e8f0" stroke-width="1"/>
                    <!-- Maroon / Coral Tie -->
                    <polygon points="158,222 162,222 163.5,248 160,255 156.5,248" fill="#df4759"/>
                    <!-- Collar -->
                    <polygon points="154,217 160,224 157,227" fill="#f1f5f9"/>
                    <polygon points="166,217 160,224 163,227" fill="#f1f5f9"/>

                    <!-- Arms resting -->
                    <path d="M145 230L141 254C140 258 143 262 147 262H150" stroke="#ffffff" stroke-width="7" stroke-linecap="round"/>
                    <path d="M175 230L179 254C180 258 177 262 173 262H170" stroke="#ffffff" stroke-width="7" stroke-linecap="round"/>
                    <!-- Hands -->
                    <circle cx="149" cy="262" r="4" fill="#fcd34d"/>
                    <circle cx="171" cy="262" r="4" fill="#fcd34d"/>

                    <!-- Head & Neck -->
                    <rect x="157" y="212" width="6" height="7" fill="#fcd34d"/>
                    <!-- Face -->
                    <circle cx="160" cy="204" r="12" fill="#fcd34d"/>
                    <!-- Hair -->
                    <path d="M148 202C148 193 154 188 160 188C167 188 172 192 172 199C172 201 170 203 168 203C165 197 155 197 151 204C149 204 148 203 148 202Z" fill="#2d3748"/>
                    <!-- Eyes & Smile -->
                    <circle cx="156.5" cy="204" r="1.5" fill="#4b5563"/>
                    <circle cx="163.5" cy="204" r="1.5" fill="#4b5563"/>
                    <path d="M158 208C159 209.5 161 209.5 162 208" stroke="#4b5563" stroke-width="1" stroke-linecap="round"/>
                </svg>
            </div>
        </div>

        {{-- RIGHT PANEL: Clean Minimalist Login Form --}}
        <div class="w-full md:w-[52%] bg-white p-8 sm:p-12 md:p-14 flex flex-col justify-center relative">
            
            {{-- Avatar Icon at the top --}}
            <div class="text-center mb-6">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-slate-100 border-2 border-slate-50 flex items-center justify-center mx-auto mb-3 shadow-xs overflow-hidden p-1.5">
                    <svg viewBox="0 0 100 100" class="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="50" cy="50" r="48" fill="#f1f5f9"/>
                        <!-- Head / Face -->
                        <circle cx="50" cy="42" r="22" fill="#fcd34d"/>
                        <!-- Hair -->
                        <path d="M28 38C28 24 38 18 50 18C62 18 72 24 72 36C70 38 67 36 63 30C55 33 43 31 35 38C32 39 28 40 28 38Z" fill="#1f2937"/>
                        <!-- Eyes & Smile -->
                        <circle cx="43" cy="42" r="2.5" fill="#374151"/>
                        <circle cx="57" cy="42" r="2.5" fill="#374151"/>
                        <path d="M45 49C47 52 53 52 55 49" stroke="#374151" stroke-width="2" stroke-linecap="round"/>
                        <!-- Neck & Mint Collar -->
                        <rect x="44" y="60" width="12" height="10" fill="#fcd34d"/>
                        <path d="M22 92C22 75 34 68 50 68C66 68 78 75 78 92H22Z" fill="#2ec486"/>
                    </svg>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-[0.14em] text-slate-800 uppercase">
                    WELCOME
                </h1>
            </div>

            {{-- Error Alerts --}}
            @if ($errors->any())
                <div role="alert" class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-2.5 rounded-2xl text-xs flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-red-500 text-sm shrink-0" aria-hidden="true"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @if (session('status'))
                <div role="status" class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-2.5 rounded-2xl text-xs flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-sm shrink-0" aria-hidden="true"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            {{-- Login Form --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Username / Email Field --}}
                <div class="space-y-1">
                    <label for="email" class="block text-[11px] font-semibold text-slate-500 tracking-wide">
                        Email
                    </label>
                    <div class="flex items-center pb-2 border-b border-slate-300 focus-within:border-[#2ec486] focus-within:border-b-2 transition-colors">
                        <i class="fa-regular fa-user text-emerald-600 text-xs mr-3" aria-hidden="true"></i>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                            autocomplete="username" inputmode="email"
                            placeholder="nama@sekolah.id" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                            class="w-full bg-transparent text-sm text-slate-800 placeholder-slate-400 outline-none">
                    </div>
                </div>

                {{-- Password Field --}}
                <div class="space-y-1">
                    <label for="password" class="block text-[11px] font-semibold text-slate-500 tracking-wide">
                        Password
                    </label>
                    <div class="flex items-center pb-2 border-b border-slate-300 focus-within:border-[#2ec486] focus-within:border-b-2 transition-colors relative">
                        <i class="fa-solid fa-lock text-slate-400 text-xs mr-3" aria-hidden="true"></i>
                        <input type="password" name="password" id="password" required
                            autocomplete="current-password"
                            placeholder="••••••••" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                            class="w-full bg-transparent text-sm text-slate-800 placeholder-slate-400 outline-none pr-8">
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute right-0 text-slate-500 hover:text-slate-700 transition text-xs p-1" aria-label="Tampilkan atau sembunyikan sandi">
                            <i class="fa-solid fa-eye" id="togglePasswordIcon" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-1.5 cursor-pointer select-none">
                            <input type="checkbox" name="remember" id="remember" class="w-3.5 h-3.5 text-[#2ec486] rounded border-slate-300 focus:ring-0">
                            <span class="text-[11px] text-slate-500">Ingat Saya</span>
                        </label>
                        <button type="button" onclick="toggleForgotHelp()" aria-controls="forgotHelp" aria-expanded="false"
                            class="text-[11px] text-slate-500 hover:text-[#2ec486] transition font-normal">
                            Lupa Password?
                        </button>
                    </div>
                    <p id="forgotHelp" class="hidden text-[11px] leading-relaxed text-slate-500 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 mt-2">
                        Silakan hubungi administrator kurikulum sekolah untuk mengatur ulang password akun Anda.
                    </p>
                </div>

                {{-- Pill Login Button --}}
                <div class="pt-3">
                    <button type="submit"
                        class="w-full py-3.5 px-6 bg-[#2ec486] hover:bg-[#25b377] active:scale-[0.99] text-white font-bold rounded-full text-xs tracking-[0.2em] uppercase shadow-lg shadow-emerald-500/25 hover:shadow-emerald-500/35 transition-all duration-200 cursor-pointer">
                        LOGIN
                    </button>
                </div>

                {{-- Public Verify Link --}}
                <div class="text-center pt-2">
                    <a href="{{ route('report-cards.verify.index') }}" class="inline-flex items-center gap-1.5 text-xs text-slate-400 hover:text-[#2ec486] transition font-medium">
                        <i class="fa-solid fa-qrcode text-[11px]"></i>
                        <span>Verifikasi Rapor Digital Publik</span>
                    </a>
                </div>

            </form>

        </div>

    </div>

    {{-- Interactive Helpers JavaScript --}}
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const icon = document.getElementById('togglePasswordIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function toggleForgotHelp() {
            const help = document.getElementById('forgotHelp');
            const trigger = document.querySelector('[aria-controls="forgotHelp"]');
            if (!help) return;
            const isHidden = help.classList.contains('hidden');
            help.classList.toggle('hidden', !isHidden);
            trigger?.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
        }
    </script>

</body>
</html>
