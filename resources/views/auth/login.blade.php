<!DOCTYPE html>
<html lang="id" class="h-full overflow-hidden bg-[#E4ECF7]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Staf IJCS — Indra Jaya Computer Service</title>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Assets bundling dari Laravel Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="h-dvh w-full overflow-hidden bg-[#E4ECF7] text-[#102033] font-sans antialiased flex flex-col justify-center items-center px-4 py-3 sm:p-6">

    <!-- WRAPPER UTAMA CENTERED (1 LAYAR PENUH) -->
    <main class="w-full max-w-md mx-auto flex flex-col justify-center">

        <!-- BARIS NAVIGASI ATAS -->
        <div class="mb-2.5 sm:mb-3 flex items-center justify-between">
            <a href="{{ route('public.home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#33465C] hover:text-[#1B4FBF] transition-colors">
                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                <span>Kembali ke Beranda</span>
            </a>

            <span class="inline-flex items-center gap-1.5 text-[10px] sm:text-[11px] font-semibold text-[#1B4FBF] bg-white/80 border border-[#C6D4E6] px-2.5 py-0.5 rounded-full">
                <i class="fa-solid fa-shield-halved text-[10px]"></i>
                <span>Area Internal</span>
            </span>
        </div>

        <!-- CARD LOGIN POLOS & COMPACT -->
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-[#C6D4E6] shadow-[0_18px_40px_-24px_rgba(27,79,191,0.35)] p-5 sm:p-7">

            <!-- HEADER LOGO & JUDUL -->
            <div class="flex items-center gap-3.5 pb-4 mb-4 border-b border-slate-100">
                <div class="w-10 h-10 sm:w-11 sm:h-11 shrink-0 rounded-xl sm:rounded-2xl bg-[#1B4FBF] p-2 flex items-center justify-center shadow-md shadow-[#1B4FBF]/20">
                    <img
                        src="{{ asset('assets/img/logo.png') }}"
                        alt="Logo IJCS"
                        class="w-full h-full object-contain brightness-0 invert"
                        onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                    >
                    <i class="hidden fa-solid fa-laptop-code text-white text-base sm:text-lg"></i>
                </div>

                <div>
                    <h1 class="text-lg sm:text-xl font-bold text-[#102033] tracking-tight leading-tight">
                        Login Staf IJCS
                    </h1>
                    <p class="text-[11px] sm:text-xs text-[#4B6078] mt-0.5">
                        Indra Jaya Computer Service &bull; Portal Operasional
                    </p>
                </div>
            </div>

            <!-- ALERT STATUS / ERROR VALIDASI (COMPACT) -->
            @if (session('status'))
                <div class="mb-3 px-3 py-2 bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] sm:text-xs rounded-xl font-medium">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-3 px-3 py-2 bg-rose-50 border border-rose-200 text-rose-700 text-[11px] sm:text-xs rounded-xl font-medium">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM LOGIN + CAPTCHA -->
            <form
                method="POST"
                action="{{ route('login') }}"
                class="space-y-3 sm:space-y-3.5"
                x-data="{
                    showPassword: false,
                    loading: false,
                    captchaCode: '{{ $captchaCode }}',
                    userCaptcha: '',
                    generateCaptcha() {
                        window.location.reload();
                    }
                }"
                @submit="loading = true"
            >
                @csrf

                <!-- EMAIL / USERNAME -->
                <div>
                    <label for="email" class="block text-[11px] sm:text-xs font-semibold text-[#102033] mb-1">
                        Email Staf
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#8A9CB0]">
                            <i class="fa-regular fa-envelope text-xs"></i>
                        </div>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="nama@ijcs.com"
                            class="w-full pl-9 pr-3.5 py-2 sm:py-2.5 bg-[#F4F7FC] border border-[#C6D4E6] rounded-xl text-xs sm:text-sm text-[#102033] placeholder:text-[#8A9CB0] focus:outline-none focus:bg-white focus:border-[#1B4FBF] transition-colors"
                        >
                    </div>
                </div>

                <!-- KATA SANDI -->
                <div>
                    <label for="password" class="block text-[11px] sm:text-xs font-semibold text-[#102033] mb-1">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#8A9CB0]">
                            <i class="fa-solid fa-lock text-xs"></i>
                        </div>
                        <input
                            :type="showPassword ? 'text' : 'password'"
                            name="password"
                            id="password"
                            required
                            placeholder="••••••••"
                            class="w-full pl-9 pr-10 py-2 sm:py-2.5 bg-[#F4F7FC] border border-[#C6D4E6] rounded-xl text-xs sm:text-sm text-[#102033] placeholder:text-[#8A9CB0] focus:outline-none focus:bg-white focus:border-[#1B4FBF] transition-colors"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#8A9CB0] hover:text-[#1B4FBF] focus:outline-none cursor-pointer transition-colors"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                        >
                            <i class="fa-regular text-xs" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <!-- VERIFIKASI CAPTCHA -->
                <div>
                    <label for="captcha" class="block text-[11px] sm:text-xs font-semibold text-[#102033] mb-1">
                        Verifikasi Keamanan
                    </label>

                    <div class="flex items-center gap-2">
                        <!-- BOX KODE CAPTCHA -->
                        <div class="bg-[#F4F7FC] text-[#102033] px-3 py-2 rounded-xl text-xs sm:text-sm font-mono font-bold tracking-[0.2em] select-none flex items-center justify-center border border-[#C6D4E6] shrink-0">
                            <span x-text="captchaCode"></span>
                        </div>

                        <!-- REFRESH CAPTCHA -->
                        <button
                            type="button"
                            @click="generateCaptcha()"
                            class="w-9 h-9 sm:w-10 sm:h-10 text-[#4B6078] hover:text-[#1B4FBF] bg-[#F4F7FC] hover:bg-blue-50 border border-[#C6D4E6] rounded-xl transition-colors flex items-center justify-center shrink-0 cursor-pointer"
                            title="Acak Ulang Kode"
                            aria-label="Acak Ulang Kode"
                        >
                            <i class="fa-solid fa-arrows-rotate text-xs"></i>
                        </button>

                        <!-- INPUT CAPTCHA -->
                        <input
                            type="text"
                            name="captcha"
                            id="captcha"
                            x-model="userCaptcha"
                            required
                            maxlength="4"
                            placeholder="4 karakter"
                            class="w-full px-3 py-2 sm:py-2.5 bg-[#F4F7FC] border border-[#C6D4E6] rounded-xl text-xs sm:text-sm text-[#102033] uppercase font-mono tracking-wider placeholder:font-sans placeholder:normal-case placeholder:tracking-normal placeholder:text-[#8A9CB0] focus:outline-none focus:bg-white focus:border-[#1B4FBF] transition-colors"
                        >
                    </div>
                </div>

                <!-- INGAT SESI SAYA -->
                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-[11px] sm:text-xs text-[#4B6078] cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="rounded border-[#C6D4E6] text-[#1B4FBF] focus:ring-[#1B4FBF]">
                        <span>Ingat sesi login</span>
                    </label>
                </div>

                <!-- TOMBOL SUBMIT -->
                <div class="pt-0.5">
                    <button
                        type="submit"
                        :disabled="loading"
                        class="w-full bg-[#1B4FBF] hover:bg-[#143D99] text-white font-semibold py-2.5 sm:py-3 px-4 rounded-xl text-xs sm:text-sm transition-colors flex items-center justify-center gap-2 shadow-md shadow-[#1B4FBF]/20 cursor-pointer disabled:opacity-75"
                    >
                        <template x-if="!loading">
                            <span class="inline-flex items-center gap-2">
                                <i class="fa-solid fa-right-to-bracket text-xs"></i>
                                <span>Masuk ke Sistem</span>
                            </span>
                        </template>
                        <template x-if="loading">
                            <span class="inline-flex items-center gap-2">
                                <i class="fa-solid fa-circle-notch fa-spin text-xs"></i>
                                <span>Memproses...</span>
                            </span>
                        </template>
                    </button>
                </div>
            </form>

            <!-- CATATAN KONTROL SANDI INTERNAL -->
            <div class="mt-4 pt-3 border-t border-slate-100 text-center">
                <p class="text-[10px] sm:text-[11px] text-[#4B6078] leading-snug">
                    Ganti atau reset kata sandi hanya dilakukan oleh pemilik akun di pengaturan profil atau melalui <strong class="font-semibold text-[#102033]">Owner IJCS</strong>.
                </p>
            </div>

        </div>

    </main>

</body>
</html>