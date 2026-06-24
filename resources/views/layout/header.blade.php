<header class="w-full py-5 px-4 sm:px-6 md:px-10 lg:px-16 xl:px-[50px] flex items-center justify-between relative z-50">

    <div class="logo w-[40px] sm:w-[60px] lg:w-[5vw]">
        <a href="{{ url('/') }}">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo">
        </a>
    </div>

    <nav class="hidden lg:block">
        <ul class="nav-menu flex items-center gap-8 xl:gap-[120px] w-full">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/about') }}">About</a></li>
            <li><a href="{{ url('/projects') }}">Projects</a></li>
            <li><a href="{{ url('/services') }}">Services</a></li>
            <li><a href="{{ url('/process') }}">Process</a></li>
        </ul>
    </nav>

    <div class="flex items-center gap-4">
        <div class="header-btn hidden lg:block">
            <a href="{{ url('/contact') }}">
                <x-button>Contact Us</x-button>
            </a>
        </div>
        <button id="menu-toggle" class="lg:hidden relative w-8 h-8 flex flex-col justify-center items-center gap-[6px]" aria-label="Toggle Menu">
            <span id="bar1" class="block w-6 h-[2px] bg-white rounded transition-all duration-300 origin-center"></span>
            <span id="bar2" class="block w-6 h-[2px] bg-white rounded transition-all duration-300"></span>
            <span id="bar3" class="block w-4 h-[2px] bg-white rounded transition-all duration-300 origin-center self-start"></span>
        </button>
    </div>

    <div id="mobile-menu"
        class="lg:hidden absolute top-full left-0 w-full px-4 sm:px-6 md:px-10 pt-4 pb-6 flex flex-col gap-5
               opacity-0 -translate-y-3 pointer-events-none transition-all duration-300 ease-out"
        style="background-color: #141414; border-top: 1px solid rgba(255,255,255,0.08);">
        <nav>
            <ul class="flex flex-col">
                <li><a href="{{ url('/') }}" class="flex items-center justify-between py-4 text-(--primary-text) text-[15px] border-b border-white/10">Home <span class="text-white/30 text-xs">→</span></a></li>
                <li><a href="{{ url('/about') }}" class="flex items-center justify-between py-4 text-(--primary-text) text-[15px] border-b border-white/10">About <span class="text-white/30 text-xs">→</span></a></li>
                <li><a href="{{ url('/projects') }}" class="flex items-center justify-between py-4 text-(--primary-text) text-[15px] border-b border-white/10">Projects <span class="text-white/30 text-xs">→</span></a></li>
                <li><a href="{{ url('/services') }}" class="flex items-center justify-between py-4 text-(--primary-text) text-[15px] border-b border-white/10">Services <span class="text-white/30 text-xs">→</span></a></li>
                <li><a href="{{ url('/process') }}" class="flex items-center justify-between py-4 text-(--primary-text) text-[15px]">Process <span class="text-white/30 text-xs">→</span></a></li>
            </ul>
        </nav>
        <a href="{{ url('/contact') }}">
            <x-button>Contact Us</x-button>
        </a>
    </div>

</header>

<script>
    const toggle = document.getElementById('menu-toggle');
    const menu   = document.getElementById('mobile-menu');
    const bar1   = document.getElementById('bar1');
    const bar2   = document.getElementById('bar2');
    const bar3   = document.getElementById('bar3');
    let open = false;
    toggle.addEventListener('click', () => {
        open = !open;
        if (open) {
            menu.classList.remove('opacity-0', '-translate-y-3', 'pointer-events-none');
            menu.classList.add('opacity-100', 'translate-y-0');
            bar1.style.transform = 'translateY(8px) rotate(45deg)';
            bar2.style.opacity   = '0';
            bar3.style.transform = 'translateY(-8px) rotate(-45deg)';
            bar3.style.width     = '24px';
            bar3.style.alignSelf = 'unset';
        } else {
            menu.classList.add('opacity-0', '-translate-y-3', 'pointer-events-none');
            menu.classList.remove('opacity-100', 'translate-y-0');
            bar1.style.transform = '';
            bar2.style.opacity   = '';
            bar3.style.transform = '';
            bar3.style.width     = '';
            bar3.style.alignSelf = '';
        }
    });
    document.addEventListener('click', (e) => {
        if (!toggle.contains(e.target) && !menu.contains(e.target) && open) toggle.click();
    });
</script>