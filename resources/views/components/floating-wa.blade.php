<!-- TOMBOL FLOATING SCROLL TO TOP -->
<button 
    id="btn-scroll-top" 
    type="button"
    aria-label="Kembali ke atas"
    class="fixed bottom-5 right-5 z-40 w-11 h-11 rounded-full bg-slate-900/90 hover:bg-sky-600 text-white shadow-lg shadow-slate-900/20 border border-slate-700/60 backdrop-blur-xs flex items-center justify-center opacity-0 translate-y-4 pointer-events-none transition-all duration-300 active:scale-90 cursor-pointer"
>
    <i class="fa-solid fa-arrow-up text-sm"></i>
</button>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btnScrollTop = document.getElementById('btn-scroll-top');
        if (!btnScrollTop) return;

        const toggleScrollBtn = () => {
            if (window.scrollY > 350) {
                btnScrollTop.classList.remove('opacity-0', 'translate-y-4', 'pointer-events-none');
                btnScrollTop.classList.add('opacity-100', 'translate-y-0');
            } else {
                btnScrollTop.classList.add('opacity-0', 'translate-y-4', 'pointer-events-none');
                btnScrollTop.classList.remove('opacity-100', 'translate-y-0');
            }
        };

        btnScrollTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        window.addEventListener('scroll', toggleScrollBtn, { passive: true });
        toggleScrollBtn();
    });
</script>