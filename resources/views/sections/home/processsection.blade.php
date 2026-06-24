<section class="w-full py-16 sm:py-20 lg:py-24">
    <div class="px-4 sm:px-6 md:px-10 lg:px-16 xl:px-[50px]">

        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start gap-6 mb-12 sm:mb-16">
            <div class="flex items-center gap-2 flex-shrink-0">
                <span class="w-2 h-2 rounded-full bg-white inline-block"></span>
                <span class="text-white text-sm font-medium">Our Process</span>
            </div>
            <div>
                <h2 data-reveal class="text-white text-[clamp(1.75rem,4vw,3rem)] capitalize max-w-full lg:max-w-[800px]">
                    A streamlined path From drawing board to approved permit.
                </h2>
                <p data-reveal data-reveal-delay="150" class="text-(--secondary-text) text-[16px] max-w-full lg:max-w-[520px]">
                    A Predictable Four-Stage Framework Designed To Eliminate Engineering Errors, Satisfy Code Regulations, And Accelerate Project Delivery Timelines.
                </p>
            </div>
        </div>

        @php
            $steps = [
                ['number' => '01', 'image' => 'assets/images/process-1.png', 'title' => 'Intake & Assessment', 'desc' => 'We Audit Existing Documentation And Municipal Zoning Codes To Eliminate Regulatory Roadblocks Before Engineering Begins.'],
                ['number' => '02', 'image' => 'assets/images/process-2.png', 'title' => 'Design & BIM', 'desc' => 'Our Licensed PE Engineers Develop Coordinated, High-Performance 3D MEP Blueprints Utilizing Advanced Revit Software.'],
                ['number' => '03', 'image' => 'assets/images/process-3.png', 'title' => 'Code Compliance', 'desc' => 'We Perform Rigorous Safety Reviews, Energy Calculations, And Ventilation Verifications To Satisfy Local Building Mandates.'],
                ['number' => '04', 'image' => 'assets/images/process-4.png', 'title' => 'Permit Support', 'desc' => 'We Back Our Drawings With Official PE Stamps And Coordinate Directly With Local Reviewers To Fast-Track Approvals.'],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($steps as $index => $step)
                <div data-reveal data-reveal-delay="{{ $index * 100 }}" class="rounded-2xl p-5 flex flex-col gap-5 hidden-mobile-offset"
                    style="background-color: #1e1e1e; margin-top: {{ $index * 24 }}px;">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-1">
                            @for ($d = 0; $d < 4; $d++)
                                <span class="w-2 h-2 rounded-full {{ $d === 0 ? 'bg-white/80' : 'bg-white/30' }}"></span>
                            @endfor
                        </div>
                        <span class="text-(--secondary-text) text-sm font-medium">{{ $step['number'] }}</span>
                    </div>
                    <div class="w-full overflow-hidden">
                        <img src="{{ asset($step['image']) }}" alt="{{ $step['title'] }}" class="w-full h-full object-cover">
                    </div>
                    <div class="flex flex-col gap-2">
                        <h3 class="text-white text-[clamp(1rem,1.5vw,1.2rem)]">{{ $step['title'] }}</h3>
                        <p class="text-(--secondary-text) text-[15px]">{{ $step['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>

<style>
    @media (max-width: 1023px) { .grid > div { margin-top: 0 !important; } }
</style>