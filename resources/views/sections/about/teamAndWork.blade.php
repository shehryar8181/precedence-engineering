<section class="w-full py-16 sm:py-20 lg:py-24">
    <div class="px-4 sm:px-6 md:px-10 lg:px-16 xl:px-[50px]">

        @php
            $cards = [
                [
                    'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=1200&auto=format&fit=crop&q=80',
                    'title' => 'Meet The Team',
                    'alt' => 'Precedence Engineering team group photo',
                ],
                [
                    'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1200&auto=format&fit=crop&q=80',
                    'title' => 'How Work Gets Done',
                    'alt' => 'Team collaborating around a laptop',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
            @foreach ($cards as $card)
                <div data-reveal data-reveal-delay="{{ $loop->index * 150 }}" class="flex flex-col gap-4">
                    <img src="{{ $card['image'] }}" alt="{{ $card['alt'] }}"
                        class="w-full h-[300px] sm:h-[360px] lg:h-[500px] rounded-2xl object-cover">
                    <h3 class="text-white font-semibold text-[clamp(1.1rem,2vw,1.5rem)]">
                        {{ $card['title'] }}
                    </h3>
                </div>
            @endforeach
        </div>

    </div>
</section>
