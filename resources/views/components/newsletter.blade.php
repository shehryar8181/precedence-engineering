<section class="w-full py-16 sm:py-20 lg:py-24">
    <div class="px-4 sm:px-6 md:px-10 lg:px-16 xl:px-[50px]">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 xl:gap-30 items-start">

            <h2 data-reveal
                class="text-white text-[clamp(1.75rem,3vw,2.5rem)] font-normal leading-tight max-w-full lg:ml-auto text-left lg:text-right">
                Whether You're Looking To Craft A Skyline Icon, Elevate Your Legacy, Or Secure
                High-Performance Assets, We're Here To Lead.
            </h2>

            <div data-reveal data-reveal-delay="150" class="flex flex-col gap-8 w-full max-w-full">
                <h2 class="text-white text-[clamp(1.75rem,3vw,2.5rem)] font-normal leading-tight">
                    Newsletter
                </h2>

                <form class="flex flex-col gap-6" action="#" method="POST">
                    @csrf
                    <div class="flex flex-col gap-2">
                        <label for="newsletter-name" class="text-(--secondary-text) text-sm">Your Name *</label>
                        <input type="text" id="newsletter-name" name="name" required
                            class="w-full bg-transparent border-0 border-b border-white/30 text-white placeholder:text-(--secondary-text) focus:outline-none focus:border-white py-2 transition-colors duration-200">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="newsletter-email" class="text-(--secondary-text) text-sm">Your Email *</label>
                        <input type="email" id="newsletter-email" name="email" required
                            class="w-full bg-transparent border-0 border-b border-white/30 text-white placeholder:text-(--secondary-text) focus:outline-none focus:border-white py-2 transition-colors duration-200">
                    </div>
                    <x-button type="submit" class="w-fit">Subscribe</x-button>
                </form>
            </div>

        </div>

    </div>
</section>
