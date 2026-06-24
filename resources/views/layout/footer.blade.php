<footer class="w-full rounded-2xl overflow-hidden" style="background: linear-gradient(180deg, #0d3d4d 0%, #061e2e 50%, #020d14 100%);">

    {{-- Top Section --}}
    <div class=" mx-auto px-6 lg:px-16 py-16">

        {{-- Mobile: email on top, then nav + social in a row --}}
        {{-- Desktop: original 3-column grid --}}

        {{-- Email/Contact — full width on mobile, col-span on desktop --}}
        <div class="flex flex-col gap-2 mb-10 lg:hidden">
            <p class="text-white/60 text-sm">(123) 444-5555</p>
            <p class="text-white text-lg font-medium">info@PEC.com</p>
        </div>

        {{-- Mobile: nav + social side by side --}}
        <div class="flex flex-row gap-8 sm:gap-12 lg:hidden">

            {{-- Navigation --}}
            <div class="flex flex-col gap-3 flex-1">
                <p class="text-white/50 text-sm mb-1">Navigation</p>
                @foreach (['Home', 'About', 'Projects', 'Services', 'Process'] as $link)
                    <a href="#" class="text-white font-semibold text-base hover:text-white/70 transition-colors duration-200 w-fit">
                        {{ $link }}
                    </a>
                @endforeach
            </div>

            {{-- Social --}}
            <div class="flex flex-col gap-3 flex-1">
                <p class="text-white/50 text-sm mb-1">Social</p>
                @foreach (['Twitter', 'Instagram', 'Linkedin', 'YouTube', 'Tik Tok'] as $social)
                    <a href="#" class="text-white font-semibold text-base hover:text-white/70 transition-colors duration-200 w-fit">
                        {{ $social }}
                    </a>
                @endforeach
            </div>

        </div>

        {{-- Desktop: original 3-column grid (hidden on mobile) --}}
        <div class="hidden lg:grid lg:grid-cols-3 gap-12">

            {{-- Contact --}}
            <div class="flex flex-col gap-2">
                <p class="text-white/60 text-sm">(123) 444-5555</p>
                <p class="text-white text-lg font-medium">info@PEC.com</p>
            </div>

            {{-- Navigation --}}
            <div class="flex flex-col gap-3">
                <p class="text-white/50 text-sm mb-1">Navigation</p>
                @foreach (['Home', 'About', 'Projects', 'Services', 'Process'] as $link)
                    <a href="#" class="text-white font-semibold text-base hover:text-white/70 transition-colors duration-200 w-fit">
                        {{ $link }}
                    </a>
                @endforeach
            </div>

            {{-- Social --}}
            <div class="flex flex-col gap-3">
                <p class="text-white/50 text-sm mb-1">Social</p>
                @foreach (['Twitter', 'Instagram', 'Linkedin', 'YouTube', 'Tik Tok'] as $social)
                    <a href="#" class="text-white font-semibold text-base hover:text-white/70 transition-colors duration-200 w-fit">
                        {{ $social }}
                    </a>
                @endforeach
            </div>

        </div>
    </div>

    {{-- Big Brand Image --}}
    <div class="w-full overflow-hidden px-4 lg:px-8 -mb-4">
        <img src="{{ asset('assets/images/vector.png') }}"
             alt="Precedence Engineering Consulting"
             class="w-full object-contain object-left select-none pointer-events-none">
    </div>

    {{-- Bottom Bar --}}
    <div class="border-t border-white/10 mt-6">
        <div class="container mx-auto px-6 lg:px-16 py-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-white/40 text-sm">© 2025 PEC. All rights reserved.</p>
            <div class="flex items-center gap-6">
                <a href="#" class="text-white/60 text-sm font-medium hover:text-white transition-colors duration-200">Terms & Conditions</a>
                <a href="#" class="text-white/60 text-sm font-medium hover:text-white transition-colors duration-200">Privacy Policy</a>
            </div>
        </div>
    </div>

</footer>