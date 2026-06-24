<section class="w-[98%] mx-auto py-16 sm:py-20 lg:py-24  ">

    <div class="rounded-2xl p-6 sm:p-8 lg:p-10 w-full sm:px-6 md:px-10 lg:px-16 xl:px-[50px] px-4" style="background: var(--primary-gradient)">

        <div class="flex flex-col lg:flex-row lg:items-start w-full lg:justify-between gap-4 mb-12 lg:mb-16">
            <div class="flex items-center gap-2 flex-shrink-0">
                <span class="w-2 h-2 rounded-full bg-white inline-block"></span>
                <span class="text-white text-sm font-medium">Our Services</span>
            </div>
            <h2 data-reveal class="text-white text-[clamp(1.5rem,4vw,3rem)] max-w-full lg:max-w-[800px]">
                Engineering System Designed For Performance And Compliance.
            </h2>
        </div>

        <div class="flex flex-col">
            @php
                $services = [
                    ['number' => '001', 'image' => 'assets/images/service-1.png', 'title' => 'MEP Design & Commercial Tenant Build-Outs', 'tags' => ['Restaurants', 'Medical/Dental', 'Retail & Offices', 'Multi-Family', 'ADUs']],
                    ['number' => '002', 'image' => 'assets/images/service-2.png', 'title' => 'Code Compliance & PE Certifications', 'tags' => ['Permit Drawings', 'PE Seals', 'Energy Code', 'Change-Of-Use', 'Money Responses']],
                    ['number' => '003', 'image' => 'assets/images/service-3.png', 'title' => 'Building Assessments & Indoor Air Quality', 'tags' => ['Forensic Reports', 'IAQ Testing', 'Scan-To-BIM', 'Commissioning']],
                    ['number' => '004', 'image' => 'assets/images/service-4.png', 'title' => 'Building Diagnostics & Forensic Audits', 'tags' => ['Forensic Reports', 'IAQ Testing', 'System Commissioning', 'Deficiency Audits']],
                ];
            @endphp

            @foreach ($services as $service)
                <div data-reveal data-reveal-delay="{{ $loop->index * 100 }}" class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 md:gap-6 py-6 border-t border-white/20 last:border-b">
                    <span class="hidden md:block text-(--secondary-text) text-sm flex-shrink-0">({{ $service['number'] }})</span>
                    <div class="w-full h-[200px] md:w-[120px] md:h-[75px] rounded-xl overflow-hidden flex-shrink-0">
                        <img src="{{ asset($service['image']) }}" alt="{{ $service['title'] }}" class="w-full h-full object-cover">
                    </div>
                    <div class="flex items-start gap-3 md:w-[30%] lg:w-[35%]">
                        <h3 class="text-white text-[clamp(0.95rem,2vw,1.15rem)]">{{ $service['title'] }}</h3>
                    </div>
                    <div class="flex flex-wrap gap-2 md:max-w-[320px] lg:max-w-[360px]">
                        @foreach ($service['tags'] as $tag)
                            <span class="px-3 py-1 rounded-full text-xs text-white/80 border border-white/20" style="background: rgba(255,255,255,0.08);">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

    </div>

    <div class="flex justify-center mt-10 sm:mt-12">
        <x-button>Explore All Services</x-button>
    </div>

</section>