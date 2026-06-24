<section class="w-full py-16 sm:py-20 lg:py-24">
    <div class="px-4 sm:px-6 md:px-10 lg:px-16 xl:px-[50px]">

        <div class="flex flex-col sm:flex-row items-start justify-between w-full mb-16 sm:mb-20">
            <div class="flex items-center gap-2 flex-shrink-0">
                <span class="w-2 h-2 rounded-full bg-white inline-block"></span>
                <span class="text-white text-sm">About Precedence</span>
            </div>
            <h2 data-reveal class="text-white text-[clamp(1.5rem,4vw,3rem)] max-w-full lg:max-w-[800px]">
                Rooted in engineering precision,
                driven by "regularity compliance".
            </h2>
        </div>

        <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">

            <div class="w-full lg:w-1/2 flex-shrink-0">
                <img src="{{ asset('assets/images/about.png') }}" alt="Engineering Compliance"
                    class="w-full h-auto rounded-2xl object-cover">
            </div>

            <div class="w-full lg:w-1/2 flex flex-col gap-8">
                <h4 data-reveal class="text-white text-[30px]">Our Mandate</h4>
                <p data-reveal data-reveal-delay="150" class="text-(--secondary-text) text-[clamp(0.95rem,1.5vw,1.05rem)]">
                    Precedence Engineering Consulting (PEC) is a full-service infrastructure engineering
                    firm delivering specialized MEP design, rigorous code compliance, and building
                    diagnostics. We partner directly with property developers, architects, and general
                    contractors to translate complex architectural visions into high-performance, fully
                    permitted built environments.
                </p>
                @php
                    $features = [
                        'Licensed Professional Engineer (PE) Certifications',
                        'Advanced 3D BIM Coordination & Revit Modeling',
                        'Specialized Municipal Permit Support & Fast-Tracking',
                    ];
                @endphp
                <div class="flex flex-col gap-4">
                    @foreach ($features as $feature)
                        <div data-reveal data-reveal-delay="{{ $loop->index * 100 }}" class="flex items-center gap-4 px-6 py-4 rounded-[10px] w-full md:w-fit" style="background-color: #282828;">
                            <span class="w-2 h-2 rounded-full bg-white flex-shrink-0"></span>
                            <span class="text-white text-[clamp(0.85rem,1.3vw,1rem)]">{{ $feature }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>