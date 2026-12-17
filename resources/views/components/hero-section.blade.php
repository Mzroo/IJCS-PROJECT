<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Familjen+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    body, #tracking, #produk {
        font-family: 'Familjen Grotesk', ui-sans-serif, system-ui, sans-serif;
        -webkit-font-smoothing: antialiased;
        text-rendering: optimizeLegibility;
    }
    .font-mono, .trk-mono {
        font-family: 'DM Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
        font-variant-numeric: tabular-nums;
    }
    #tracking input:focus-visible,
    #tracking button:focus-visible,
    #tracking a:focus-visible { outline: 3px solid #1B4FBF; outline-offset: 2px; }
    @media (prefers-reduced-motion: reduce) {
        #tracking * { transition: none !important; animation: none !important; }
    }
</style>

<section
    id="tracking"
    x-data="{
        ticket: '{{ e(old('ticket_number')) }}',
        showScanner: false,
        showResultModal: false,
        isLoading: false,
        errorMessage: '',
        modalHtml: '',
        html5QrCode: null,
        scannerError: '',

        // CARI NOTA VIA AJAX
        async submitTracking() {
            const ticket = this.ticket.trim();
            if (!ticket) {
                this.errorMessage = 'Isi nomor nota dulu, ya. Contoh: TK-TL7MIKIGN';
                return;
            }

            this.isLoading = true;
            this.errorMessage = '';

            try {
                const response = await fetch('{{ route('public.track.search') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ ticket_number: ticket })
                });

                const data = await response.json();

                if (response.ok && data.status === 'success') {
                    this.modalHtml = data.html;
                    this.showResultModal = true;
                } else {
                    this.errorMessage = data.message || 'Nomor nota tidak ditemukan. Cek lagi penulisannya, atau hubungi admin.';
                }
            } catch (err) {
                this.errorMessage = 'Koneksi bermasalah, nota belum bisa dicari. Coba lagi sebentar lagi.';
            } finally {
                this.isLoading = false;
            }
        },

        startScanner() {
            this.showScanner = true;
            this.scannerError = '';

            this.$nextTick(() => {
                if (!this.html5QrCode) {
                    this.html5QrCode = new Html5Qrcode('reader');
                }

                const config = { fps: 10, qrbox: { width: 200, height: 200 } };

                this.html5QrCode.start(
                    { facingMode: 'environment' },
                    config,
                    (decodedText) => {
                        let ticket = decodedText;
                        if (ticket.includes('/track/')) {
                            ticket = ticket.split('/track/').pop();
                        }
                        ticket = ticket.split(/[?#]/)[0];

                        this.ticket = ticket.trim().toUpperCase();
                        this.stopScanner();
                        this.submitTracking();
                    },
                    () => {}
                ).catch(() => {
                    this.scannerError = 'Kamera tidak bisa dibuka. Izinkan akses kamera di browser, lalu coba lagi.';
                });
            });
        },

        stopScanner() {
            if (this.html5QrCode && this.html5QrCode.isScanning) {
                this.html5QrCode.stop()
                    .then(() => { this.showScanner = false; })
                    .catch(() => { this.showScanner = false; });
            } else {
                this.showScanner = false;
            }
        }
    }"
    @keydown.escape.window="showResultModal = false; if (showScanner) stopScanner()"
    class="scroll-mt-16 md:scroll-mt-24 relative overflow-hidden bg-[#E4ECF7] text-[#102033] w-full min-h-[calc(100dvh-4rem)] md:min-h-[calc(100vh-6rem)] py-10 md:py-10 flex flex-col justify-center border-b border-[#C6D4E6]"
>
    <!-- LAYER 1: GAMBAR PERANGKAT KERAS TRANSPARAN DI BELAKANG -->
    <div
        aria-hidden="true"
        class="pointer-events-none absolute inset-0 bg-cover bg-center bg-no-repeat opacity-[0.14] mix-blend-multiply"
        style="background-image: url('{{ asset('assets/img/hero-hardware.jpeg') }}');"
    ></div>

    <!-- LAYER 2: GRADASI SPOTLIGHT TENGAH AGAR JUDUL & CARD TETAP FOKUS -->
    <!-- LAYER 1: GAMBAR PERANGKAT KERAS (LEVEL SETENGAH) -->
    <div
        aria-hidden="true"
        class="pointer-events-none absolute inset-0 bg-cover bg-center bg-no-repeat opacity-[0.22] mix-blend-multiply"
        style="background-image: url('{{ asset('assets/img/hero-hardware.jpeg') }}');"
    ></div>

    <!-- LAYER 2: GRADASI SPOTLIGHT TENGAH (SEIMBANG) -->
    <div
        aria-hidden="true"
        class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_75%_65%_at_50%_50%,rgba(228,236,247,0.82)_0%,rgba(228,236,247,0.52)_55%,rgba(228,236,247,0.28)_100%)]"
    ></div>

    <!-- KONTEN UTAMA HERO (Z-10) -->
    <div class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-3xl mx-auto text-center">

            <!-- JUDUL UTAMA 2 BARIS DENGAN TRACKING KETAT -->
            <h1 class="text-[1.85rem] sm:text-5xl lg:text-[3.35rem] font-bold tracking-[-0.025em] leading-[1.12] text-[#102033]">
                Mau Cek Laptop &amp; Printer?
                <span class="block text-[#1B4FBF] mt-1">Pantau Progresnya Langsung!</span>
            </h1>

            <!-- SUBJUDUL YANG TENANG & MUDAH DIBACA -->
            <p class="mt-3.5 sm:mt-4 text-[15px] sm:text-[17px] text-[#33465C] max-w-xl mx-auto leading-[1.6] font-normal">
                Masukkan nomor nota atau scan QR Code pada nota perbaikan untuk melihat hasil diagnosa teknisi dan kesiapan pengambilan unit.
            </p>

            <!-- CARD KHUSUS AREA INPUT & AKSI PELACAKAN -->
            <div class="mt-6 sm:mt-8 max-w-2xl mx-auto bg-white/95 backdrop-blur-xs rounded-2xl sm:rounded-3xl border border-[#C6D4E6] p-3.5 sm:p-6 shadow-[0_16px_36px_-20px_rgba(27,79,191,0.32)]">
                
                <form @submit.prevent="submitTracking()" id="tracking-form" novalidate>
                    @csrf

                    <div class="flex flex-col sm:flex-row items-stretch gap-2.5 sm:gap-3">
                        <!-- KOTAK INPUT + TOMBOL QR DI DALAM -->
                        <div class="relative flex-1 flex items-center">
                            <input
                                id="ticket_number"
                                type="text"
                                name="ticket_number"
                                x-model="ticket"
                                @input="ticket = ticket.toUpperCase(); errorMessage = ''"
                                placeholder="Contoh: TK-TL7MIKIGN"
                                autocomplete="off"
                                autocapitalize="characters"
                                spellcheck="false"
                                aria-label="Nomor nota servis"
                                aria-describedby="ticket-error"
                                class="trk-mono w-full rounded-xl sm:rounded-2xl border-2 border-[#C6D4E6] bg-[#F4F7FC] pl-3.5 sm:pl-5 pr-24 sm:pr-14 py-3.5 sm:py-4 text-sm sm:text-base font-medium tracking-[0.04em] text-[#102033] placeholder:font-sans placeholder:font-normal placeholder:tracking-normal placeholder:text-[#8A9CB0] focus:border-[#1B4FBF] focus:bg-white transition-colors"
                            >

                            <!-- TOMBOL SCAN QR DI DALAM INPUT -->
                            <button
                                type="button"
                                @click="startScanner()"
                                title="Scan QR Code di Nota"
                                aria-label="Scan QR Code di Nota"
                                class="absolute right-1.5 sm:right-2 h-9 sm:h-11 px-2.5 sm:px-0 sm:w-11 rounded-lg sm:rounded-xl bg-[#F7C948] hover:bg-[#EDBB2F] border border-[#E0B12B] text-[#14212C] flex items-center justify-center gap-1.5 transition-colors cursor-pointer active:scale-95"
                            >
                                <i class="fa-solid fa-qrcode text-sm sm:text-lg" aria-hidden="true"></i>
                                <span class="sm:hidden text-xs font-bold tracking-tight">Scan</span>
                            </button>
                        </div>

                        <!-- TOMBOL SUBMIT DI SEBELAH KANAN -->
                        <button
                            type="submit"
                            :disabled="isLoading"
                            class="shrink-0 inline-flex items-center justify-center gap-2 rounded-xl sm:rounded-2xl bg-[#1B4FBF] hover:bg-[#143D99] px-7 py-3.5 sm:py-4 font-semibold tracking-[-0.01em] text-[15px] sm:text-base text-white transition-colors cursor-pointer disabled:opacity-70 disabled:cursor-wait active:scale-95"
                        >
                            <i class="fa-solid text-xs sm:text-sm" :class="isLoading ? 'fa-spinner animate-spin' : 'fa-magnifying-glass'" aria-hidden="true"></i>
                            <span x-text="isLoading ? 'Mencari…' : 'Cek Status'"></span>
                        </button>
                    </div>

                    <!-- PESAN ERROR JIKA TIKET TIDAK DITEMUKAN -->
                    <p
                        id="ticket-error"
                        x-show="errorMessage"
                        x-text="errorMessage"
                        role="alert"
                        class="mt-3 rounded-xl bg-[#FBE9E7] border border-[#E7B3AC] px-3.5 py-2 text-xs sm:text-sm font-medium text-[#8A2A1E] text-left"
                        style="display: none;"
                    ></p>
                </form>

                <!-- TEKS BANTUAN LUPA NOTA DI DALAM CARD -->
                <p class="mt-3.5 sm:mt-4 pt-3 sm:pt-3.5 border-t border-[#E6EEF8] text-xs sm:text-sm text-[#4B6078]">
                    Lupa nomor nota?
                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#1B4FBF] underline underline-offset-2 hover:text-[#12379A]">
                        Hubungi WhatsApp Admin IJCS.
                    </a>
                </p>

            </div>

        </div>
    </div>

    <!-- MODAL KAMERA SCANNER QR -->
    <div
        x-show="showScanner"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click.self="stopScanner()"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#102033]/75"
        role="dialog"
        aria-modal="true"
        aria-label="Scan QR code nota"
        style="display: none;"
    >
        <div class="bg-white text-[#102033] rounded-2xl max-w-xs w-full p-4 shadow-2xl">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold tracking-tight">Scan QR di nota</h3>
                <button
                    type="button"
                    @click="stopScanner()"
                    class="h-8 w-8 rounded-full bg-[#EEF3FA] hover:bg-[#DCE5F2] text-[#4B6078] flex items-center justify-center transition-colors cursor-pointer"
                    aria-label="Tutup scanner"
                >
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>

            <div class="overflow-hidden rounded-xl bg-[#102033] aspect-square">
                <div id="reader" class="w-full h-full"></div>
            </div>

            <p x-show="scannerError" x-text="scannerError" role="alert"
               class="mt-3 rounded-lg bg-[#FBE9E7] border border-[#E7B3AC] px-3 py-2 text-sm font-medium text-[#8A2A1E]"
               style="display: none;"></p>

            <p class="mt-3 text-sm text-[#4B6078] text-center leading-relaxed">
                Arahkan kamera ke QR code di nota. Hasil akan muncul otomatis.
            </p>
        </div>
    </div>

    <!-- MODAL HASIL TRACKING -->
    <div
        x-show="showResultModal"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click.self="showResultModal = false"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#102033]/75"
        role="dialog"
        aria-modal="true"
        aria-label="Hasil pengecekan nota"
        style="display: none;"
    >
        <div class="relative bg-white rounded-2xl max-w-lg w-full p-5 sm:p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
            <button
                type="button"
                @click="showResultModal = false"
                class="absolute top-4 right-4 h-8 w-8 rounded-full bg-[#EEF3FA] hover:bg-[#DCE5F2] text-[#4B6078] flex items-center justify-center transition-colors cursor-pointer z-10"
                aria-label="Tutup hasil"
            >
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>

            <div x-html="modalHtml"></div>
        </div>
    </div>
</section>

<!-- LIBRARY HTML5-QRCODE -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>