<section class="choicesection pt-16 sm:pt-20 lg:pt-24 pb-16 sm:pb-20 lg:pb-24">
    <div data-reveal class="px-4 sm:px-6 md:px-10 lg:px-16 xl:px-[50px] flex flex-col gap-16 lg:gap-24">

        <div data-reveal class="w-full flex flex-col lg:flex-row lg:gap-70 gap-4 lg:gap-6">
            <div class="flex items-start gap-2 flex-shrink-0">
                <span class="w-2 h-2 rounded-full bg-white inline-block mt-1.5"></span>
                <span class="text-white text-sm">What We do</span>
            </div>
            <h1 class="text-(--primary-text) text-[clamp(1.5rem,4vw,40px)] max-w-full lg:max-w-[800px]">
                Precedence Mission <br> and Vision
            </h1>
        </div>

        <div class="flex flex-col xl:flex-row xl:items-end xl:justify-between gap-6 xl:gap-10">

            <div data-reveal data-reveal-delay="0.75s" class="w-full xl:w-[40%]">
                <img src="{{ asset('assets/images/worker.png') }}" alt="man standing in working vest"
                    class="w-full h-[300px] sm:h-[400px] xl:h-full object-cover object-top rounded-xl">
            </div>

            <div class="flex flex-col gap-5 w-full xl:w-auto xl:flex-1 xl:max-w-[600px]">
                <p data-reveal data-reveal-delay="1.5s" class="text-(--secondary-text)">
                    Our Licensed PE Engineers provide state-of-the-art MEP design and comprehensive validation to
                    accelerate your commercial project permit approvals.
                </p>
                <div class="grid grid-cols-2 gap-3">
                    <div data-reveal data-reveal-delay="2.25s" class="box space-y-[3px]">
                        <div
                            class="box-header bg-[#282828] p-3 md:p-4 rounded-[8px] flex justify-between items-center gap-2">
                            <h6 class="text-(--primary-text) text-[14px] md:text-[16px] xl:text-[20px] font-bold">Our
                                Mission</h6>
                            <span class="text-(--secondary-text) flex-shrink-0 text-sm">01</span>
                        </div>
                        <div
                            class="box-body bg-[#282828] rounded-[8px] px-3 md:px-4 py-3 md:py-4 flex flex-col justify-end gap-4 min-h-[220px] md:min-h-[260px] xl:min-h-[280px]">
                            <p class="text-(--secondary-text) text-[12px] md:text-[13px] xl:text-[15px]">
                                To provide exceptional Arch & MEP Design services that exceed client expectations by
                                combining technical expertise with a commitment to innovation, sustainability, and
                                client satisfaction.
                            </p>
                        </div>
                    </div>
                    <div data-reveal data-reveal-delay="2.25s" class="box space-y-[3px]">
                        <div
                            class="box-header bg-[#282828] p-3 md:p-4 rounded-[8px] flex justify-between items-center gap-2">
                            <h6 class="text-(--primary-text) text-[14px] md:text-[16px] xl:text-[20px] font-bold">Our
                                Vision</h6>
                            <span class="text-(--secondary-text) flex-shrink-0 text-sm">02</span>
                        </div>
                        <div
                            class="box-body bg-[#282828] rounded-[8px] px-3 md:px-4 py-3 md:py-4 flex flex-col justify-end gap-4 min-h-[220px] md:min-h-[260px] xl:min-h-[280px]">
                            <p class="text-(--secondary-text) text-[12px] md:text-[13px] xl:text-[15px]">
                                To be the preferred partner for clients seeking high-quality, efficient, and reliable Arch & MEP solutions that enhance the built environment and contribute to a sustainable future.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</section>

<style>
    .ticker-track {
        display: flex;
        width: max-content;
        animation: ticker 20s linear infinite;
    }

    @keyframes ticker {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(-33.333%);
        }
    }
</style>
