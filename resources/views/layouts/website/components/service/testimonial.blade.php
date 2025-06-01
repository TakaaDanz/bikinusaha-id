<section class="testimonial" id="testimonial">
    <div class="flex justify-between items-center mt-30 mx-[90px]">
        <div class="">
            <p class="text-[#858585] text-[20px]">Testimonial Kami</p>
            <h2 class="text-[56px] font-bold text-[#FFFFFF]">Dari Customer Kami</h2>
        </div>
        <div class="flex justify-center gap-3 items-center">
            <button type="button" class="bg-[#FFFFFF] text-white font-bold px-4 py-4 rounded-[10px] w-full flex gap-3">

                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M13 14H11V11H8V9H11V6H13V9H16V11H13V14ZM22 22V4C22 3.45 21.804 2.97933 21.412 2.588C21.02 2.19667 20.5493 2.00067 20 2H4C3.45 2 2.979 2.196 2.587 2.588C2.195 2.98 1.99933 3.45067 2 4V16C2 16.55 2.19567 17.021 2.587 17.413C2.97833 17.805 3.44933 18.0007 4 18H18L22 22Z"
                        fill="white" />
                </svg>

                Tambah Testimonial
            </button>
        </div>
    </div>

    <div class="flex flex-col items-center justify-center py-12">
        <h2 class="text-2xl font-semibold text-gray-800 mb-6">Partnership Kami</h2>
        <div class="relative w-full h-[475px] overflow-hidden">
            <div id="carousel" class="flex transition-transform duration-500 ease-in-out">
                @foreach (range(1, 10) as $item)
                    <div class="h-[426px] mx-[20px]">
                        <div
                            class="bg-white shadow-[2px_12px_26px_0px_rgba(0,0,0,0.16)] rounded-[10px] flex flex-col justify-center p-5 h-full w-[372px] gap-10">
                            <div class="bg-black/50 shadow-lg flex justify-center items-center p-10 w-[144px] h-[92px] rounded">

                                <svg width="110" height="97" viewBox="0 0 110 97" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M30.5556 6.0625C23.8142 6.0625 18.3333 11.4998 18.3333 18.1875V60.625C18.3333 67.3127 23.8142 72.75 30.5556 72.75H97.7778C104.519 72.75 110 67.3127 110 60.625V18.1875C110 11.4998 104.519 6.0625 97.7778 6.0625H30.5556ZM75.625 26.2771L93.9583 53.5584C94.8941 54.9604 94.9896 56.7412 94.1875 58.2189C93.3854 59.6967 91.8385 60.625 90.1389 60.625H62.6389H53.4722H38.1944C36.4375 60.625 34.8333 59.6209 34.0694 58.0484C33.3056 56.476 33.5156 54.6004 34.6233 53.2363L46.8455 38.0801C47.724 37.0002 49.0226 36.375 50.4167 36.375C51.8108 36.375 53.1285 37.0002 53.9879 38.0801L57.2917 42.1723L67.9861 26.2582C68.8455 25.0078 70.2778 24.25 71.8056 24.25C73.3333 24.25 74.7656 25.0078 75.625 26.2771ZM36.6667 24.25C36.6667 22.6421 37.3105 21.1001 38.4566 19.9632C39.6026 18.8262 41.157 18.1875 42.7778 18.1875C44.3985 18.1875 45.9529 18.8262 47.099 19.9632C48.245 21.1001 48.8889 22.6421 48.8889 24.25C48.8889 25.8579 48.245 27.3999 47.099 28.5368C45.9529 29.6738 44.3985 30.3125 42.7778 30.3125C41.157 30.3125 39.6026 29.6738 38.4566 28.5368C37.3105 27.3999 36.6667 25.8579 36.6667 24.25ZM9.16667 22.7344C9.16667 20.2146 7.12326 18.1875 4.58333 18.1875C2.0434 18.1875 0 20.2146 0 22.7344V65.1719C0 79.3998 11.6302 90.9375 25.9722 90.9375H87.0833C89.6233 90.9375 91.6667 88.9104 91.6667 86.3906C91.6667 83.8709 89.6233 81.8438 87.0833 81.8438H25.9722C16.691 81.8438 9.16667 74.3793 9.16667 65.1719V22.7344Z"
                                        fill="white" />
                                </svg>

                            </div>
                            <div>
                                <p class="text-[14px] text-[#585858]">
                                    It is a long established fact that a reader will be distracted by the readable
                                    content
                                    of a page when looking at its layout. The point of using Lorem Ipsum is that it has
                                    a
                                    more-or-less normal distribution of letters, as opposed to using 'Content here,
                                    content
                                    here', making it look like readable English. Many desktop publishing packages and
                                    web
                                    page editors now use Lorem Ipsum as their default model text
                                </p>
                            </div>
                            <div>
                                <h6 class="text-[18px] font-bold mb-1">Audrey Aulia Amanda</h6>
                                <div class="flex items-center gap-2">
                                    <svg width="14" height="13" viewBox="0 0 14 13" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M6.32031 0.921875C6.60156 0.359375 7.39844 0.382812 7.65625 0.921875L9.20312 4.03906L12.625 4.53125C13.2344 4.625 13.4688 5.375 13.0234 5.82031L10.5625 8.23438L11.1484 11.6328C11.2422 12.2422 10.5859 12.7109 10.0469 12.4297L7 10.8125L3.92969 12.4297C3.39062 12.7109 2.73438 12.2422 2.82812 11.6328L3.41406 8.23438L0.953125 5.82031C0.507812 5.375 0.742188 4.625 1.35156 4.53125L4.79688 4.03906L6.32031 0.921875Z"
                                            fill="#FFC72C" />
                                    </svg>
                                    <svg width="14" height="13" viewBox="0 0 14 13" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M6.32031 0.921875C6.60156 0.359375 7.39844 0.382812 7.65625 0.921875L9.20312 4.03906L12.625 4.53125C13.2344 4.625 13.4688 5.375 13.0234 5.82031L10.5625 8.23438L11.1484 11.6328C11.2422 12.2422 10.5859 12.7109 10.0469 12.4297L7 10.8125L3.92969 12.4297C3.39062 12.7109 2.73438 12.2422 2.82812 11.6328L3.41406 8.23438L0.953125 5.82031C0.507812 5.375 0.742188 4.625 1.35156 4.53125L4.79688 4.03906L6.32031 0.921875Z"
                                            fill="#FFC72C" />
                                    </svg>
                                    <svg width="14" height="13" viewBox="0 0 14 13" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M6.32031 0.921875C6.60156 0.359375 7.39844 0.382812 7.65625 0.921875L9.20312 4.03906L12.625 4.53125C13.2344 4.625 13.4688 5.375 13.0234 5.82031L10.5625 8.23438L11.1484 11.6328C11.2422 12.2422 10.5859 12.7109 10.0469 12.4297L7 10.8125L3.92969 12.4297C3.39062 12.7109 2.73438 12.2422 2.82812 11.6328L3.41406 8.23438L0.953125 5.82031C0.507812 5.375 0.742188 4.625 1.35156 4.53125L4.79688 4.03906L6.32031 0.921875Z"
                                            fill="#FFC72C" />
                                    </svg>
                                    <svg width="14" height="13" viewBox="0 0 14 13" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M6.32031 0.921875C6.60156 0.359375 7.39844 0.382812 7.65625 0.921875L9.20312 4.03906L12.625 4.53125C13.2344 4.625 13.4688 5.375 13.0234 5.82031L10.5625 8.23438L11.1484 11.6328C11.2422 12.2422 10.5859 12.7109 10.0469 12.4297L7 10.8125L3.92969 12.4297C3.39062 12.7109 2.73438 12.2422 2.82812 11.6328L3.41406 8.23438L0.953125 5.82031C0.507812 5.375 0.742188 4.625 1.35156 4.53125L4.79688 4.03906L6.32031 0.921875Z"
                                            fill="#FFC72C" />
                                    </svg>
                                    <svg width="14" height="13" viewBox="0 0 14 13" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M6.32031 0.921875C6.60156 0.359375 7.39844 0.382812 7.65625 0.921875L9.20312 4.03906L12.625 4.53125C13.2344 4.625 13.4688 5.375 13.0234 5.82031L10.5625 8.23438L11.1484 11.6328C11.2422 12.2422 10.5859 12.7109 10.0469 12.4297L7 10.8125L3.92969 12.4297C3.39062 12.7109 2.73438 12.2422 2.82812 11.6328L3.41406 8.23438L0.953125 5.82031C0.507812 5.375 0.742188 4.625 1.35156 4.53125L4.79688 4.03906L6.32031 0.921875Z"
                                            fill="#FFC72C" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="flex mt-4 gap-10">
            <button id="prev"
                class="h-[56px] w-[56px] border-[1px] border-[#002469] text-center rounded-[50px] flex justify-center items-center">

                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M6.75 8.25L3 12M3 12L6.75 15.75M3 12H21" stroke="#002469" stroke-width="1.5"
                        stroke-linecap="round" stroke-linejoin="round" />
                </svg>

            </button>
            <button id="next"
                class="h-[56px] w-[56px] border-[1px] border-[#002469] text-center rounded-[50px] flex justify-center items-center">

                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.25 8.25L21 12M21 12L17.25 15.75M21 12H3" stroke="#002469" stroke-width="1.5"
                        stroke-linecap="round" stroke-linejoin="round" />
                </svg>

            </button>
        </div>
    </div>
</section>
