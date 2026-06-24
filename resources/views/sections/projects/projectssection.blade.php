<section class="w-full pb-16 sm:pb-20 lg:pb-24 pt-24 sm:pt-30 lg:pt-40">
    <div class="px-4 sm:px-6 md:px-10 lg:px-16 xl:px-[50px]">

        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start gap-6 mb-16 lg:mb-20">
            <div class="flex items-center gap-2 flex-shrink-0">
                <span class="w-2 h-2 rounded-full bg-white inline-block"></span>
                <span class="text-white text-sm font-medium">All Projects</span>
            </div>
            <h2 data-reveal class="text-white text-[clamp(1.75rem,4vw,3rem)] max-w-full lg:max-w-[800px]">
                Engineering Excellence transformed into built environments.
            </h2>
            <p data-reveal data-reveal-delay="150"
                class="text-(--secondary-text) text-[16px] lg:self-end max-w-full lg:max-w-[350px]">
                Showcasing A Legacy Of Prime Developments, From Operational Retail Hubs To Iconic Commercial Centers
            </p>
        </div>

        @php
            $projects = [
                ['title' => 'Multi-Tenant Culinary Hub & Commercial Kitchen', 'image' => 'assets/images/work1.png', 'badge' => 'Downtown Business District'],
                ['title' => 'Healthcare / Institutional Segment', 'image' => 'assets/images/work2.png', 'badge' => 'Downtown Business District'],
                ['title' => 'Metropolitan Medical Center & Outpatient Clinic', 'image' => 'assets/images/work3.png', 'badge' => 'Residential Urban Densification'],
                ['title' => 'Industrial Warehouse Structural & HVAC Forensic Audit', 'image' => 'assets/images/work4.png', 'badge' => 'Downtown Business District'],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach ($projects as $project)
                <div data-reveal data-reveal-delay="{{ $loop->index * 100 }}"
                    class="flex flex-col bg-[#282828] rounded-[10px]">
                    <div class="flex items-center justify-between px-5 py-4">
                        <h3 class="text-white font-semibold text-[clamp(0.85rem,1.5vw,1.05rem)] leading-tight max-w-[80%]">
                            {{ $project['title'] }}
                        </h3>
                        <span class="text-white text-xl flex-shrink-0 ml-2">→</span>
                    </div>
                    <div class="group relative rounded-2xl overflow-hidden cursor-pointer p-3">
                        <div class="overflow-hidden rounded-[10px]">
                            <img src="{{ asset($project['image']) }}" alt="{{ $project['title'] }}"
                                class="w-full object-cover transition-transform duration-500 group-hover:scale-110">
                        </div>
                        <div class="absolute top-[5%] right-[5%]">
                            <span class="bg-white/90 text-gray-800 text-xs font-medium px-3 py-1 rounded-full">
                                {{ $project['badge'] }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>
