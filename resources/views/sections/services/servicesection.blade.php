<section class="w-full pt-24 sm:pt-30 lg:pt-34">
    <div class="px-4 sm:px-6 md:px-10 lg:px-16 xl:px-[50px]">

        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start gap-6 mb-16 lg:mb-20">
            <div class="flex items-center gap-2 flex-shrink-0">
                <span class="w-2 h-2 rounded-full bg-white inline-block"></span>
                <span class="text-white text-sm font-medium">Services</span>
            </div>
            <h2 data-reveal class="text-white text-[clamp(1.75rem,4vw,3rem)] max-w-full lg:max-w-[800px]">
                Comprehensive <br> Solutions, All In One Place
            </h2>
            <p data-reveal data-reveal-delay="150"
                class="text-(--secondary-text) text-[16px] lg:self-end max-w-full lg:max-w-[350px]">
                Showcasing A Legacy Of Prime Developments, From Operational Retail Hubs To Iconic Commercial Centers
            </p>
        </div>

        @php
            $services = [
                [
                    'image' => 'assets/images/service-1.png',
                    'title' => 'MEP Engineering Services',
                    'description' =>
                        'We deliver code-compliant mechanical, electrical, and plumbing designs tailored to your project scope, ensuring systems perform efficiently from concept through construction.',
                ],
                [
                    'image' => 'assets/images/service-2.png',
                    'title' => 'MEP Building Assessment & Evaluation',
                    'description' =>
                        'Our team conducts thorough on-site assessments to evaluate existing building systems against current safety standards, performance benchmarks, and regulatory requirements.',
                ],
                [
                    'image' => 'assets/images/service-3.png',
                    'title' => 'Engineering Field Inspection',
                    'description' =>
                        'We perform detailed on-site evaluations during construction to verify work aligns with approved drawings, building codes, and permit conditions.',
                ],
                [
                    'image' => 'assets/images/service-4.png',
                    'title' => 'Photometric Analysis',
                    'description' =>
                        'We optimize exterior and interior lighting layouts to meet code requirements while improving safety, energy efficiency, and visual comfort across your site.',
                ],
                [
                    'image' => 'assets/images/service-1.png',
                    'title' => 'Architectural & Structural Services',
                    'description' =>
                        'We support residential and light commercial projects with permit-ready architectural and structural documentation that streamlines municipal review and approval.',
                ],
                [
                    'image' => 'assets/images/service-2.png',
                    'title' => 'Building Information Modeling (BIM)',
                    'description' =>
                        'We use coordinated 3D models to align MEP systems with architectural and structural elements, reducing clashes and improving project coordination.',
                ],
                [
                    'image' => 'assets/images/service-3.png',
                    'title' => 'Existing Building Scanning / 3D Modeling',
                    'description' =>
                        'We capture precise as-built conditions using 3D laser scanning to create accurate digital models for renovation, retrofit, and documentation needs.',
                ],
                [
                    'image' => 'assets/images/service-4.png',
                    'title' => 'Indoor Air Quality Testing',
                    'description' =>
                        'We analyze indoor environments for VOCs, CO2 levels, and particulates to verify compliance with health standards and identify improvement opportunities.',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
            @foreach ($services as $service)
                <div data-reveal data-reveal-delay="{{ $loop->index * 100 }}"
                    class="bg-[#282828] rounded-[10px] p-6 sm:p-8 flex flex-col gap-5 min-h-[450px] justify-between">
                    <img src="{{ asset($service['image']) }}" alt="{{ $service['title'] }}"
                        class="w-12 h-12 rounded-full object-cover flex-shrink-0">
                    <div class="flex flex-col gap-5">
                        <h3 class="text-white font-normal text-[clamp(1rem,1.5vw,1.4rem)] leading-snug">
                            {{ $service['title'] }}
                        </h3>
                        <p class="text-(--secondary-text) text-[clamp(0.8rem,1.2vw,0.95rem)] leading-relaxed flex-1">
                            {{ $service['description'] }}
                        </p>
                        <x-button class="w-fit">Contact Us</x-button>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>
