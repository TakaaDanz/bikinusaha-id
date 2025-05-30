<section class="banner" id="banner">
    <div class="relative lg:-mt-25">
        <img src="{{ isset($setting_content->image_page_index) ? $setting_content->image_page_index : asset('assets/website/img/banner-top.png') }}"
            class="h-[300px] sm:h-[500px] md:h-[700px] lg:h-[900px] w-full object-cover" alt="banner.png">
        <div
            class="absolute top-0 left-0 h-full flex flex-col justify-center bg-opacity-50 rounded-[20px] w-full px-5 sm:px-10 md:px-20 lg:w-[750px] lg:mx-[90px] space-y-4">
            <h1
                class="text-white text-[24px] sm:text-[40px] md:text-[60px] lg:text-[80px] font-bold w-full lg:w-[700px]">
                {{ isset($setting_content->title_page_index) ? $setting_content->title_page_index : '-' }}</h1>
            <p class="text-white text-[14px] sm:text-[18px] md:text-[20px] lg:mb-10"><span class="text-[#FFC24C]"></span>
                {{ isset($setting_content->description_page_index) ? $setting_content->description_page_index : '-' }}
            </p>
            <a href="{{ route('service.index') }}"
                class="btn flex items-center text-white bg-transparent border border-white px-4 py-3 rounded-[10px] w-full sm:w-auto lg:w-[240px] justify-center gap-3">
                <span class="font-semibold text-[14px]">Lihat Karya Tradisional</span>
                <svg width="24" height="25" viewBox="0 0 24 25" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M12.75 15.3837L15.75 12.3837M15.75 12.3837L12.75 9.38373M15.75 12.3837H8.25M21 12.3837C21 13.5656 20.7672 14.7359 20.3149 15.8279C19.8626 16.9198 19.1997 17.912 18.364 18.7477C17.5282 19.5834 16.5361 20.2464 15.4442 20.6986C14.3522 21.1509 13.1819 21.3837 12 21.3837C10.8181 21.3837 9.64778 21.1509 8.55585 20.6986C7.46392 20.2464 6.47177 19.5834 5.63604 18.7477C4.80031 17.912 4.13738 16.9198 3.68508 15.8279C3.23279 14.7359 3 13.5656 3 12.3837C3 9.99678 3.94821 7.70759 5.63604 6.01977C7.32387 4.33194 9.61305 3.38373 12 3.38373C14.3869 3.38373 16.6761 4.33194 18.364 6.01977C20.0518 7.70759 21 9.99678 21 12.3837Z"
                        stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </div>
        <div class="hidden lg:block">
            <a href="#quality"
                class="flex justify-between items-center absolute bottom-5 right-5 md:bottom-10 md:right-10 lg:bottom-20 lg:right-20 p-3 rounded-full border border-white bg-white/20">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M13.3813 15.4934C13.5454 15.6572 13.7678 15.7493 13.9997 15.7493C14.2315 15.7493 14.4539 15.6572 14.618 15.4934L23.368 6.74336C23.5226 6.57749 23.6067 6.3581 23.6027 6.13141C23.5987 5.90473 23.5069 5.68845 23.3466 5.52813C23.1862 5.36782 22.97 5.27599 22.7433 5.27199C22.5166 5.26799 22.2972 5.35213 22.1313 5.50669L13.9997 13.6384L5.86799 5.50669C5.70212 5.35213 5.48273 5.26799 5.25605 5.27199C5.02936 5.27599 4.81308 5.36782 4.65277 5.52813C4.49245 5.68845 4.40062 5.90473 4.39662 6.13141C4.39262 6.3581 4.47676 6.57749 4.63132 6.74336L13.3813 15.4934Z"
                        fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M13.3813 22.4933C13.5454 22.6572 13.7678 22.7492 13.9997 22.7492C14.2315 22.7492 14.4539 22.6572 14.618 22.4933L23.368 13.7433C23.454 13.6632 23.5229 13.5666 23.5707 13.4593C23.6186 13.3519 23.6443 13.2361 23.6463 13.1186C23.6484 13.0011 23.6268 12.8844 23.5828 12.7754C23.5388 12.6665 23.4733 12.5675 23.3902 12.4844C23.3071 12.4013 23.2081 12.3358 23.0992 12.2918C22.9902 12.2478 22.8735 12.2262 22.756 12.2283C22.6386 12.2304 22.5227 12.2561 22.4154 12.3039C22.308 12.3517 22.2114 12.4207 22.1313 12.5066L13.9997 20.6383L5.86799 12.5066C5.70212 12.3521 5.48273 12.2679 5.25605 12.2719C5.02936 12.2759 4.81308 12.3678 4.65277 12.5281C4.49245 12.6884 4.40062 12.9047 4.39662 13.1314C4.39262 13.3581 4.47676 13.5774 4.63132 13.7433L13.3813 22.4933Z"
                        fill="white" />
                </svg>
            </a>
        </div>
    </div>
</section>
