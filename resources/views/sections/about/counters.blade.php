<section class="w-full py-16 sm:py-20 lg:py-24">
    <div class="px-4 sm:px-6 md:px-10 lg:px-16 xl:px-[50px]">

        @php
            $counters = [
                ['value' => '3m+', 'label' => 'Add Impressions managed'],
                ['value' => '27+', 'label' => 'Successful projects launched'],
                ['value' => '98%', 'label' => 'Client Satisfaction rate'],
                ['value' => '50k+', 'label' => 'Add Impressions managed'],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-8">
            @foreach ($counters as $counter)
                <div data-reveal data-reveal-delay="{{ $loop->index * 100 }}" class="flex flex-col gap-3">
                    <span class="text-white text-[clamp(2.5rem,5vw,4rem)] font-bold leading-none">
                        {{ $counter['value'] }}
                    </span>
                    <span class="text-white text-[clamp(0.9rem,1.2vw,1rem)] font-normal">
                        {{ $counter['label'] }}
                    </span>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-[auto_1fr] gap-x-8 lg:gap-x-16 gap-y-6 mb-16 lg:pt-35">

            <div class="flex items-start gap-2 flex-shrink-0 lg:row-start-1">
                <span class="w-2 h-2 rounded-full bg-white inline-block mt-1.5"></span>
                <span class="text-white text-sm font-medium">Precedence</span>
            </div>

            <div class="lg:col-start-2 flex flex-col gap-8">
                <h2 data-reveal
                    class="text-white text-[clamp(1.75rem,4vw,3rem)] font-normal leading-none max-w-full lg:max-w-[900px]">
                    Expert Architectural & MEP Design Solutions Across VA, DC, And MD.
                </h2>

                <div class="flex flex-col gap-6">
                    <p data-reveal data-reveal-delay="150"
                        class="text-(--secondary-text) text-[clamp(0.70rem,1.5vw,1.05rem)] leading-relaxed max-w-full lg:max-w-[800px]">
                        Precedence Engineering Consulting Is A Renowned Provider Of Expert Architectural, Mechanical,
                        Electrical, And Plumbing (MEP) Design Services. With A Team Of 14 Experienced Professionals, We
                        Bring A Wealth Of Expertise And A Commitment To Excellence To Every Project. We Specialize In
                        Delivering Innovative And Code-Compliant Solutions For A Wide Range Of Commercial And
                        Residential Projects Across Virginia, Washington D.C., And Maryland.
                    </p>
                    <p data-reveal data-reveal-delay="250"
                        class="text-(--secondary-text) text-[clamp(0.70rem,1.5vw,1.05rem)] leading-relaxed max-w-full lg:max-w-[800px]">
                        Let's Discuss Your Next Project And Discover How Our Expertise Can Bring Your Vision To Life.
                    </p>
                    <div data-reveal data-reveal-delay="350">
                        <x-button>Contact Us</x-button>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>
