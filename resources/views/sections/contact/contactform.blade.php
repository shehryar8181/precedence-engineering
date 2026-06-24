<section class="w-full py-16 sm:py-20 lg:py-24">
    <div class="px-4 sm:px-6 md:px-10 lg:px-16 xl:px-[50px]">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 xl:gap-24 items-start">

            <h2 data-reveal
                class="text-white text-[clamp(1.5rem,3vw,2.25rem)] font-normal leading-tight max-w-full lg:max-w-[520px]">
                Have A Project In Mind? Reach Out To Us, We'll Discuss The Best Way To Move Forward
            </h2>

            <div data-reveal data-reveal-delay="150" class="flex flex-col gap-8 w-full max-w-full lg:max-w-[520px]">
                <form class="flex flex-col gap-8" action="#" method="POST">
                    @csrf
                    <div class="flex flex-col gap-2">
                        <label for="contact-name" class="text-(--secondary-text) text-sm">Your Name *</label>
                        <input type="text" id="contact-name" name="name" required
                            class="w-full bg-transparent border-0 border-b border-white/30 text-white placeholder:text-(--secondary-text) focus:outline-none focus:border-white py-2 transition-colors duration-200">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="contact-email" class="text-(--secondary-text) text-sm">Your Email *</label>
                        <input type="email" id="contact-email" name="email" required
                            class="w-full bg-transparent border-0 border-b border-white/30 text-white placeholder:text-(--secondary-text) focus:outline-none focus:border-white py-2 transition-colors duration-200">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="contact-message" class="text-(--secondary-text) text-sm">Your Message *</label>
                        <textarea id="contact-message" name="message" rows="4" required
                            class="w-full bg-transparent border-0 border-b border-white/30 text-white placeholder:text-(--secondary-text) focus:outline-none focus:border-white py-2 resize-none transition-colors duration-200"></textarea>
                    </div>
                    <x-button type="submit" class="w-fit">Send Message</x-button>
                </form>
            </div>

        </div>

    </div>
</section>
