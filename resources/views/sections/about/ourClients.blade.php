<section class="w-full pb-16 sm:pb-20 lg:pb-24">
    <div class="px-4 sm:px-6 md:px-10 lg:px-16 xl:px-[50px]">

        <div class="grid grid-cols-1 lg:grid-cols-[auto_1fr] gap-x-8 lg:gap-x-16 gap-y-8 lg:gap-y-10">

            <div class="flex items-start gap-2 flex-shrink-0 lg:row-start-1">
                <span class="w-2 h-2 rounded-full bg-white inline-block mt-1.5"></span>
                <span class="text-white text-sm font-medium">Our Clients</span>
            </div>

            @php
                $clients = [
                    ['logo' => 'assets/svg/client-logo.svg', 'name' => 'Client 1'],
                    ['logo' => 'assets/svg/client-logo.svg', 'name' => 'Client 2'],
                    ['logo' => 'assets/svg/client-logo.svg', 'name' => 'Client 3'],
                    ['logo' => 'assets/svg/client-logo.svg', 'name' => 'Client 4'],
                    ['logo' => 'assets/svg/client-logo.svg', 'name' => 'Client 5'],
                    ['logo' => 'assets/svg/client-logo.svg', 'name' => 'Client 6'],
                ];
            @endphp

            <div class="lg:col-start-2 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($clients as $client)
                    <div data-reveal data-reveal-delay="{{ $loop->index * 100 }}"
                        class="bg-[#282828] rounded-[10px] flex items-center justify-center min-h-[120px] sm:min-h-[250px] px-6 py-8">
                        <img src="{{ asset($client['logo']) }}" alt="{{ $client['name'] }}"
                            class="max-w-[180px] w-full h-auto object-contain">
                    </div>
                @endforeach
            </div>

        </div>

    </div>
</section>
