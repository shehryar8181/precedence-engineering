<section class="herosection rounded-2xl w-[98%] mx-auto min-h-[80vh] sm:min-h-[75vh] lg:min-h-[85vh] bg-cover bg-center bg-no-repeat flex justify-center"
  style="background-image: url('{{ asset('assets/images/hero-banner.png') }}');">

    <div class="w-full flex flex-col justify-around px-4 sm:px-6 md:px-10 lg:px-16 xl:px-[50px] py-16 sm:py-20 lg:py-24">

        <div class="max-w-[550px] w-full">
            <h1 data-reveal class="text-[var(--primary-text)] text-[clamp(1.5rem,3vw,60px)] uppercase font-bold leading-tight">
                Licensed MEP Engineering & Code Compliance
            </h1>
            <p data-reveal data-reveal-delay="150" class="text-[var(--primary-text)] text-[clamp(15px,1.5vw,24px)] mt-4">
                We engineer high-performance systems for commercial, residential, & retail spaces.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-4 sm:gap-8">
            <x-button variant="outline">Request a Quote</x-button>
            <x-button>Explore Services</x-button>
        </div>

    </div>

</section>