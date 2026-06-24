<section class="w-full py-16 sm:py-20 lg:py-24">
    <div class="px-4 sm:px-6 md:px-10 lg:px-16 xl:px-[50px]">

        {{-- Header --}}
        <div
            class="flex flex-col lg:flex-row lg:items-start gap-6 lg:gap-12 xl:gap-16 mb-12 lg:mb-16">
            <div class="flex items-center gap-2 w-20 flex-shrink-0">
                <span class="w-2 h-2 rounded-full bg-white inline-block flex-shrink-0"></span>
                <span class="text-white text-sm font-medium">Process</span>
            </div>
            <div class="hidden lg:block w-[61px] flex-shrink-0" aria-hidden="true"></div>
            <h2 data-reveal
                class="text-white text-[clamp(1.75rem,4vw,3rem)] leading-tight lg:flex-1 lg:min-w-0">
                Our Process Of <br> Forming Spaces
            </h2>
            <p data-reveal data-reveal-delay="150"
                class="text-(--secondary-text) text-[15px] leading-relaxed lg:flex-1 lg:min-w-0">
                We Provide Comprehensive Support Throughout The Entire Process, From The Initial Consultation To The
                Final Design Delivery. Our Guidance At Each Stage Ensures A Seamless And Effective Journey, Empowering
                You To Confidently Realize Your Project Objectives.
            </p>
        </div>

        @php
            $steps = [
                [
                    'number' => '01',
                    'title' => 'Initial Meeting & Project Scoping',
                    'description' =>
                        'We Start By Discussing Your Project In Detail To Fully Grasp Your Needs And Objectives. Following This, We Analyze Relevant Plans And Deliver A Comprehensive Proposal Outlining Costs.',
                    'icon' => '<svg width="61" height="61" viewBox="0 0 61 61" fill="none" xmlns="http://www.w3.org/2000/svg">
<rect width="61" height="61" rx="30.5" fill="white"/>
<path d="M25.8333 33H32.5C32.9722 33 33.3681 32.8403 33.6875 32.5208C34.0069 32.2014 34.1667 31.8056 34.1667 31.3333V30.0833L37.5 32.1667V23.8333L34.1667 25.9167V24.6667C34.1667 24.1944 34.0069 23.7986 33.6875 23.4792C33.3681 23.1597 32.9722 23 32.5 23H25.8333C25.3611 23 24.9653 23.1597 24.6458 23.4792C24.3264 23.7986 24.1667 24.1944 24.1667 24.6667V31.3333C24.1667 31.8056 24.3264 32.2014 24.6458 32.5208C24.9653 32.8403 25.3611 33 25.8333 33ZM30 48V42.1667C27.9722 42.1667 26.0486 41.7847 24.2292 41.0208C22.4097 40.2569 20.8194 39.2292 19.4583 37.9375C18.0972 36.6458 17.0139 35.1458 16.2083 33.4375C15.4028 31.7292 15 29.9167 15 28C15 25.9167 15.3958 23.9653 16.1875 22.1458C16.9792 20.3264 18.0486 18.7361 19.3958 17.375C20.7431 16.0139 22.3264 14.9444 24.1458 14.1667C25.9653 13.3889 27.9167 13 30 13C32.0833 13 34.0347 13.3889 35.8542 14.1667C37.6736 14.9444 39.2639 16.0139 40.625 17.375C41.9861 18.7361 43.0556 20.3264 43.8333 22.1458C44.6111 23.9653 45 25.9167 45 28C45 31.8333 43.6667 35.5278 41 39.0833C38.3333 42.6389 34.6667 45.6111 30 48Z" fill="black"/>
</svg>',
                ],
                [
                    'number' => '02',
                    'title' => 'Creating Designs & Technical Documents',
                    'description' =>
                        'We Produce Customized Mechanical, Electrical, And Plumbing (MEP) Designs, Along With Energy Performance Reports, All Tailored To Your Project\'s Specific Requirements. These Designs Are Then Meticulously Refined And Finalized Incorporating Your Feedback.',
                    'icon' => '<svg width="61" height="61" viewBox="0 0 61 61" fill="none" xmlns="http://www.w3.org/2000/svg">
<rect width="61" height="61" rx="30.5" fill="white"/>
<path d="M19.1579 48C18.2895 48 17.5463 47.6576 16.9284 46.9728C16.3095 46.2868 16 45.4625 16 44.5V16.5C16 15.5375 16.3095 14.7132 16.9284 14.0272C17.5463 13.3424 18.2895 13 19.1579 13H30.4868C30.9079 13 31.3095 13.0875 31.6916 13.2625C32.0726 13.4375 32.4079 13.6854 32.6974 14.0063L40.3553 22.4938C40.6447 22.8146 40.8684 23.1862 41.0263 23.6085C41.1842 24.032 41.2632 24.4771 41.2632 24.9437V28.925L28.6316 42.8813V48H19.1579ZM32.5789 48C32.3684 48 32.1842 47.9125 32.0263 47.7375C31.8684 47.5625 31.7895 47.3583 31.7895 47.125V45.025C31.7895 44.7917 31.8358 44.5583 31.9284 44.325C32.02 44.0917 32.1316 43.9021 32.2632 43.7563L39.9211 35.225L43.3158 38.9L35.6184 47.475C35.4868 47.65 35.3158 47.7812 35.1053 47.8687C34.8947 47.9562 34.6842 48 34.4737 48H32.5789ZM44.4605 37.675L41.1053 33.9563L42.2105 32.7312C42.5263 32.3812 42.9079 32.2063 43.3553 32.2063C43.8026 32.2063 44.1711 32.3812 44.4605 32.7312L45.5658 34C45.8553 34.35 46 34.7653 46 35.246C46 35.7278 45.8553 36.1292 45.5658 36.45L44.4605 37.675ZM31.7895 25.25H38.1053L30.2105 16.5V23.5C30.2105 23.9958 30.3621 24.4112 30.6653 24.746C30.9674 25.082 31.3421 25.25 31.7895 25.25Z" fill="black"/>
</svg>',
                ],
                [
                    'number' => '03',
                    'title' => 'Review & Refinement Process',
                    'description' =>
                        'The Designs Are Shared With You For A Comprehensive Review, Where We Encourage Detailed Feedback. We Then Carefully Implement Any Necessary Adjustments Based On Your Input.',
                    'icon' => '<svg width="61" height="61" viewBox="0 0 61 61" fill="none" xmlns="http://www.w3.org/2000/svg">
<rect width="61" height="61" rx="30.5" fill="white"/>
<path d="M28.75 35.5737H38.5C38.925 35.5737 39.281 35.3931 39.568 35.0319C39.856 34.672 40 34.2255 40 33.6926C40 33.1596 39.856 32.7125 39.568 32.3513C39.281 31.9914 38.925 31.8114 38.5 31.8114H31.75L28.75 35.5737ZM22.75 35.5737H25.075C25.275 35.5737 25.4625 35.5267 25.6375 35.4326C25.8125 35.3386 25.975 35.1975 26.125 35.0094L34.525 24.569C34.675 24.3809 34.75 24.1458 34.75 23.8636C34.75 23.5814 34.675 23.3463 34.525 23.1582L31.9 19.8662C31.75 19.6781 31.5625 19.584 31.3375 19.584C31.1125 19.584 30.925 19.6781 30.775 19.8662L22.45 30.4006C22.3 30.5887 22.1875 30.7925 22.1125 31.0119C22.0375 31.2314 22 31.4665 22 31.7174V34.6331C22 34.8839 22.075 35.1034 22.225 35.2915C22.375 35.4796 22.55 35.5737 22.75 35.5737ZM16 46.0611V16.7623C16 15.7277 16.294 14.8416 16.882 14.1042C17.469 13.3681 18.175 13 19 13H43C43.825 13 44.5315 13.3681 45.1195 14.1042C45.7065 14.8416 46 15.7277 46 16.7623V39.336C46 40.3706 45.7065 41.2566 45.1195 41.994C44.5315 42.7302 43.825 43.0983 43 43.0983H22L18.55 47.4249C18.075 48.0206 17.531 48.1535 16.918 47.8237C16.306 47.4951 16 46.9076 16 46.0611Z" fill="black"/>
</svg>',
                ],
                [
                    'number' => '04',
                    'title' => 'Final Delivery & Documentation',
                    'description' =>
                        'Upon Approval, We Finalize And Hand Over The Complete Design Package And Documentation. These Are Ready For Permit Submission And Construction To Begin.',
                    'icon' => '<svg width="61" height="61" viewBox="0 0 61 61" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
<rect width="61" height="61" rx="30.5" fill="white"/>
<rect x="16" y="13" width="30" height="35" fill="url(#pattern0_133_740)"/>
<defs>
<pattern id="pattern0_133_740" patternContentUnits="objectBoundingBox" width="1" height="1">
<use xlink:href="#image0_133_740" transform="matrix(0.0104167 0 0 0.00892857 0 0.0714286)"/>
</pattern>
<image id="image0_133_740" width="96" height="96" preserveAspectRatio="none" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGAAAABgCAYAAADimHc4AAAACXBIWXMAAAsTAAALEwEAmpwYAAAD3ElEQVR4nO2cO2gVQRSG/2DiKw/FNtqIKKhBLC3EawTBxlqwiAZEbLRQEFREOws1sQh2aiVY+YiNBEkvKoIxIGLnowo+EvGRxCMDW1wk2ZmbnZ355/HDgRSZmXP+b2Zn7t7dC2RlZWVlZWVlZWVlZVXXdgDDACYAzAAQz3EJiWg5gBEA8wSmS2oQlPlPCYyWVCGMEBgsqUJQ1/w5AnMlVQg3CEyVFuMKItIbwhkuKa2EaQLTpSmUzqa0EoQQQFIQWAEkA4EZQBIQ2AFEDyEEAFFDCAVAtBBCAhAlhNAARAmhTGsA9AE47ehTs6mS+8SstKwA8ZMAQLIQlPYD+EUAILnLUbMGSQAkvRLukABIdiV01rAxV1GSELYB+EECIFkIR4kARAXhCIABx/sBHEOg1dbiwayZ4m+T/WCSCIDp6YhSqwC8akpSPSW32qDdTgC/iQCYrARK3V4g0VuGbS+SAdBBoNNASbIm+0E7gBeW9gMXQaXNAL6XJGu6H+wC8JfA3KAArCyu9bqEJ4r/1ekugblBARhqIenrBv1tqPmuaVQA9rb4WLr634ZBvzcJDKYH0G546fk/JgF0aPreCGCWwGRqAKcqJH8ygr3Aq3oATFVIfgpAt2aM3QQm0wIwvV9SFmc0Y7QBeEdgNB0AdZT8bKGAjwBWaMY6T2A0HYDDFos4pBlrE4HRdADGLBbxxGC8twRm0wBYb/l11HkAvZoxhwnMpgFwooZCjmvGPEBgNg2A0RoKeaAZcx3pDTovn3zr+AmC6aLvMr0nMNw7gB01FtOnGfsegeHeARyrsZhBzdiXCQz3DqDOF7OHPD3OGBSAh4Yb6p7iSYfO4tbzI4N29zVj7yMw3DuA5qcdFgp1f2gxndO0fakZewuB4d4BfNLM/CpH2A+atr0EhnsH8LUkGXXZMfn2bLH2XzRt1xIY7h1A2TdUXQbtu0va/9G07SAw3DsAqQigp2JBQhbOVZaMyRft/RlANZUlo46aOj3OAKpJl5A6ai6mCxYKErJwLpOkRovTTlcR/QYzXzIAM/kuSMjCuXwXJGThXL4LErJwLt8FCVk4l++ChCycy3dBzwlMTxrAwZQBNBwU1DDI41mqAMYdFDQe2CqIavZLgKsgqtkvAa6C6Ga/BLYKopv9EtgqiHL2i+EqaEsBgI/ZLy2sgugB2E7Id39iMb5Z8Nd6gez9icV4bcFf6wWy9ycW46oFf60XyN6fWIo5w19+qSzfhrECUO+sOZFvw3TyYf6Ywe9cWJNvw3RyafxsMfOdmb+UAtn7kyW8u6ZOO9dcXfOzsrKysrKysrKyshC1/gEiwYLcoqHQ6wAAAABJRU5ErkJggg=="/>
</defs>
</svg>',
                ],
            ];
        @endphp

        <div class="border-t border-white/10">
            @foreach ($steps as $step)
                <div data-reveal data-reveal-delay="{{ $loop->index * 100 }}"
                    class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 lg:gap-12 xl:gap-26 py-12 sm:py-14 lg:py-16 border-b border-white/10">
                    <span
                        class="text-(--secondary-text) text-[clamp(1.75rem,3vw,2.5rem)] font-normal leading-none w-20 flex-shrink-0">
                        {{ $step['number'] }}
                    </span>
                    <div class="w-[61px] flex-shrink-0">
                        {!! $step['icon'] !!}
                    </div>
                    <h3
                        class="text-white font-semibold text-[clamp(1rem,1.5vw,1.3rem)] leading-snug lg:flex-1 lg:min-w-0 lg:max-w-[20%]">
                        {{ $step['title'] }}
                    </h3>
                    <p
                        class="text-(--secondary-text) text-[clamp(0.85rem,1.2vw,0.95rem)] leading-relaxed lg:flex-1 lg:min-w-0 lg:max-w-[40%]">
                        {{ $step['description'] }}
                    </p>
                </div>
            @endforeach
        </div>

    </div>
</section>
