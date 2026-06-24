<section
    class="herosection rounded-2xl w-[98%] mx-auto min-h-[70vh] sm:min-h-[75vh] lg:min-h-[90vh] flex flex-col justify-end">
    <div class="w-full px-4 sm:px-6 md:px-10 lg:px-16 xl:px-[50px] flex flex-col gap-10 sm:gap-12 lg:gap-16">

        <h1 data-reveal
            class="text-[var(--primary-text)] text-[clamp(3rem,10vw,140px)] uppercase font-bold leading-[0.95] tracking-tight">
            Our Services.
        </h1>

        <div class="grid grid-cols-1 lg:grid-cols-[1fr_auto_1fr] gap-4 lg:gap-6 items-stretch">
            <div data-reveal data-reveal-delay="150" class="min-h-[220px] sm:min-h-[280px] lg:min-h-0">
                <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=1200&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTV8fHNlcnZpY2VzfGVufDB8fDB8fHww"
                    alt="Engineering team collaborating over project plans"
                    class="w-full h-full min-h-[220px] sm:min-h-[280px] rounded-2xl object-cover">
            </div>

            <div data-reveal data-reveal-delay="250"
                class="bg-[#282828] rounded-2xl p-6 sm:p-8 flex flex-col justify-between gap-8 lg:min-w-[220px] lg:max-w-[260px] min-h-[220px]">
                <span class="text-white/70 text-lg lg:text-xl">Satisfied <br> Clients</span>
                <span class="text-white text-[clamp(2.5rem,5vw,4rem)] font-bold leading-none">500+</span>
                <div class="flex items-center -space-x-3">
                    @foreach (range(1, 3) as $i)
                        <img src="{{ asset('assets/images/person.png') }}" alt="Team member {{ $i }}"
                            class="w-10 h-10 rounded-full object-cover border-2 border-[#282828] flex-shrink-0">
                    @endforeach
                </div>
            </div>

            <div data-reveal data-reveal-delay="350" class="min-h-[220px] sm:min-h-[280px] lg:min-h-0">
                <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?w=1200&auto=format&fit=crop&q=80"
                    alt="Engineering professionals at work"
                    class="w-full h-full min-h-[220px] sm:min-h-[280px] rounded-2xl object-cover">
            </div>
        </div>

    </div>
</section>
