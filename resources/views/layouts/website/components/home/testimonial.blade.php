<section class="testimonial" id="testimonial">
    <div class="flex flex-col md:flex-row justify-between items-center mt-10 md:mt-30 mx-4 md:mx-[90px]">
        <div class="text-center md:text-left mb-6 md:mb-0">
            <p class="text-[#858585] text-[16px] md:text-[20px]">Testimonial Kami</p>
            <h2 class="text-[32px] md:text-[56px] font-bold text-[#FFFFFF]">Dari Customer Kami</h2>
        </div>

        <div class="flex justify-center gap-3 items-center">
            <button type="button"
                class="bg-[#FFFFFF] text-white font-bold px-4 py-2 md:px-4 md:py-4 rounded-[10px] w-full md:w-auto flex gap-3 items-center cursor-pointer"
                id="modalOpen">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M13 14H11V11H8V9H11V6H13V9H16V11H13V14ZM22 22V4C22 3.45 21.804 2.97933 21.412 2.588C21.02 2.19667 20.5493 2.00067 20 2H4C3.45 2 2.979 2.196 2.587 2.588C2.195 2.98 1.99933 3.45067 2 4V16C2 16.55 2.19567 17.021 2.587 17.413C2.97833 17.805 3.44933 18.0007 4 18H18L22 22Z"
                        fill="white" />
                </svg>
                <span class="text-[14px] md:text-[16px]">Tambah Testimonial</span>
            </button>
        </div>
    </div>

    <div class="flex flex-col items-center justify-center py-8 md:py-12">
        <div class="relative w-full h-[300px] md:h-[475px] overflow-hidden">
            <div id="carousel" class="flex transition-transform duration-500 ease-in-out">
                @if ($testimonials && $testimonials->count() > 0)
                    @foreach ($testimonials as $testimonial_item)
                        <div class="h-[250px] md:h-[426px] mx-2 md:mx-[20px]">
                            <div
                                class="bg-white shadow-[2px_12px_26px_0px_rgba(0,0,0,0.16)] rounded-[10px] flex flex-col justify-center p-4 md:p-5 h-full w-[280px] md:w-[372px] gap-4 md:gap-10">
                                <div
                                    class="bg-white/50 shadow-lg flex justify-center items-center w-[100px] md:w-[144px] h-[60px] md:h-[92px] rounded">
                                    @if ($testimonial_item->image)
                                        <img src="{{ $testimonial_item->image }}" alt="{{ $testimonial_item->image }}"
                                            class="object-cover w-[100px] md:w-[144px] h-[60px] md:h-[92px] rounded">
                                    @else
                                        <svg width="110" height="97" viewBox="0 0 110 97" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M30.5556 6.0625C23.8142 6.0625 18.3333 11.4998 18.3333 18.1875V60.625C18.3333 67.3127 23.8142 72.75 30.5556 72.75H97.7778C104.519 72.75 110 67.3127 110 60.625V18.1875C110 11.4998 104.519 6.0625 97.7778 6.0625H30.5556ZM75.625 26.2771L93.9583 53.5584C94.8941 54.9604 94.9896 56.7412 94.1875 58.2189C93.3854 59.6967 91.8385 60.625 90.1389 60.625H62.6389H53.4722H38.1944C36.4375 60.625 34.8333 59.6209 34.0694 58.0484C33.3056 56.476 33.5156 54.6004 34.6233 53.2363L46.8455 38.0801C47.724 37.0002 49.0226 36.375 50.4167 36.375C51.8108 36.375 53.1285 37.0002 53.9879 38.0801L57.2917 42.1723L67.9861 26.2582C68.8455 25.0078 70.2778 24.25 71.8056 24.25C73.3333 24.25 74.7656 25.0078 75.625 26.2771ZM36.6667 24.25C36.6667 22.6421 37.3105 21.1001 38.4566 19.9632C39.6026 18.8262 41.157 18.1875 42.7778 18.1875C44.3985 18.1875 45.9529 18.8262 47.099 19.9632C48.245 21.1001 48.8889 22.6421 48.8889 24.25C48.8889 25.8579 48.245 27.3999 47.099 28.5368C45.9529 29.6738 44.3985 30.3125 42.7778 30.3125C41.157 30.3125 39.6026 29.6738 38.4566 28.5368C37.3105 27.3999 36.6667 25.8579 36.6667 24.25ZM9.16667 22.7344C9.16667 20.2146 7.12326 18.1875 4.58333 18.1875C2.0434 18.1875 0 20.2146 0 22.7344V65.1719C0 79.3998 11.6302 90.9375 25.9722 90.9375H87.0833C89.6233 90.9375 91.6667 88.9104 91.6667 86.3906C91.6667 83.8709 89.6233 81.8438 87.0833 81.8438H25.9722C16.691 81.8438 9.16667 74.3793 9.16667 65.1719V22.7344Z"
                                                fill="white" />
                                        </svg>
                                    @endif
                                </div>

                                <div>
                                    <p
                                        class="text-[12px] md:text-[14px] text-[#585858] text-justify line-clamp-3 md:line-clamp-5 lg:line-clamp-7">
                                        {{ $testimonial_item->message }}
                                    </p>
                                </div>

                                <div>
                                    <h6 class="text-[16px] md:text-[18px] font-bold mb-1">{{ $testimonial_item->name }}
                                    </h6>
                                    <div class="flex items-center gap-2">
                                        @for ($i = 0; $i < $testimonial_item->rating; $i++)
                                            <svg width="14" height="13" viewBox="0 0 14 13" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M6.32031 0.921875C6.60156 0.359375 7.39844 0.382812 7.65625 0.921875L9.20312 4.03906L12.625 4.53125C13.2344 4.625 13.4688 5.375 13.0234 5.82031L10.5625 8.23438L11.1484 11.6328C11.2422 12.2422 10.5859 12.7109 10.0469 12.4297L7 10.8125L3.92969 12.4297C3.39062 12.7109 2.73438 12.2422 2.82812 11.6328L3.41406 8.23438L0.953125 5.82031C0.507812 5.375 0.742188 4.625 1.35156 4.53125L4.79688 4.03906L6.32031 0.921875Z"
                                                    fill="#FFC72C" />
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    @foreach (range(1, 6) as $i)
                        <div class="h-[250px] md:h-[426px] mx-2 md:mx-[20px]">
                            <div
                                class="bg-white shadow-[2px_12px_26px_0px_rgba(0,0,0,0.16)] rounded-[10px] flex flex-col justify-center p-4 md:p-5 h-full w-[280px] md:w-[372px] gap-4 md:gap-10">
                                <div
                                    class="bg-[#bebebe] relative animate-pulse shadow-lg flex justify-center items-center p-6 md:p-10 w-[100px] md:w-[144px] h-[60px] md:h-[92px] rounded">
                                    <svg width="110" height="97" viewBox="0 0 110 97" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M30.5556 6.0625C23.8142 6.0625 18.3333 11.4998 18.3333 18.1875V60.625C18.3333 67.3127 23.8142 72.75 30.5556 72.75H97.7778C104.519 72.75 110 67.3127 110 60.625V18.1875C110 11.4998 104.519 6.0625 97.7778 6.0625H30.5556ZM75.625 26.2771L93.9583 53.5584C94.8941 54.9604 94.9896 56.7412 94.1875 58.2189C93.3854 59.6967 91.8385 60.625 90.1389 60.625H62.6389H53.4722H38.1944C36.4375 60.625 34.8333 59.6209 34.0694 58.0484C33.3056 56.476 33.5156 54.6004 34.6233 53.2363L46.8455 38.0801C47.724 37.0002 49.0226 36.375 50.4167 36.375C51.8108 36.375 53.1285 37.0002 53.9879 38.0801L57.2917 42.1723L67.9861 26.2582C68.8455 25.0078 70.2778 24.25 71.8056 24.25C73.3333 24.25 74.7656 25.0078 75.625 26.2771ZM36.6667 24.25C36.6667 22.6421 37.3105 21.1001 38.4566 19.9632C39.6026 18.8262 41.157 18.1875 42.7778 18.1875C44.3985 18.1875 45.9529 18.8262 47.099 19.9632C48.245 21.1001 48.8889 22.6421 48.8889 24.25C48.8889 25.8579 48.245 27.3999 47.099 28.5368C45.9529 29.6738 44.3985 30.3125 42.7778 30.3125C41.157 30.3125 39.6026 29.6738 38.4566 28.5368C37.3105 27.3999 36.6667 25.8579 36.6667 24.25ZM9.16667 22.7344C9.16667 20.2146 7.12326 18.1875 4.58333 18.1875C2.0434 18.1875 0 20.2146 0 22.7344V65.1719C0 79.3998 11.6302 90.9375 25.9722 90.9375H87.0833C89.6233 90.9375 91.6667 88.9104 91.6667 86.3906C91.6667 83.8709 89.6233 81.8438 87.0833 81.8438H25.9722C16.691 81.8438 9.16667 74.3793 9.16667 65.1719V22.7344Z"
                                            fill="white" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-[12px] md:text-[14px] text-[#585858]">
                                    <div
                                        class="bg-[#bebebe] rounded-[10px] w-full p-4 relative shadow-md animate-pulse lg:h-[100px] h-[50px]">
                                    </div>
                                    </p>
                                </div>

                                <div>
                                    <h6 class="text-[16px] md:text-[18px] font-bold mb-3">
                                        <div
                                            class="bg-[#bebebe] rounded-[10px] w-full p-4 relative shadow-md animate-pulse">
                                        </div>
                                    </h6>
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="bg-[#bebebe] rounded-[10px] w-full p-4 relative shadow-md animate-pulse">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="flex mt-4 gap-4 md:gap-10">
            <button id="prev"
                class="h-[40px] w-[40px] md:h-[56px] md:w-[56px] border-[1px] border-[#002469] text-center rounded-[50px] flex justify-center items-center">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M6.75 8.25L3 12M3 12L6.75 15.75M3 12H21" stroke="#002469" stroke-width="1.5"
                        stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
            <button id="next"
                class="h-[40px] w-[40px] md:h-[56px] md:w-[56px] border-[1px] border-[#002469] text-center rounded-[50px] flex justify-center items-center">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.25 8.25L21 12M21 12L17.25 15.75M21 12H3" stroke="#002469" stroke-width="1.5"
                        stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        </div>
    </div>

    <div class="relative z-[999] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true"
        id="modal-testimonial">
        <div class="fixed inset-0 bg-black/75 transition-opacity" aria-hidden="true"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div
                    class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-start">
                                <form id="testimonialForm" enctype="multipart/form-data">
                                    <div id="alert-testimonial" class="hidden flex items-center p-4 mb-4 border-t-4"
                                        role="alert">
                                        <svg class="shrink-0 w-4 h-4" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path
                                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                                        </svg>
                                        <div class="ms-3 text-sm font-medium">
                                            <!-- Pesan akan diubah melalui JavaScript -->
                                        </div>
                                        <button type="button"
                                            class="ms-auto -mx-1.5 -my-1.5 p-1.5 rounded-lg focus:ring-2 inline-flex items-center justify-center h-8 w-8"
                                            data-dismiss-target="#alert-testimonial" aria-label="Close">
                                            <svg class="w-3 h-3" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 14 14">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="space-y-12">
                                        <div class="border-gray-900/10 pb-12">
                                            <h2 id="testimonialTitle" class="text-base/7 font-semibold text-gray-900">
                                                Testimonial</h2>
                                            <p id="testimonialDescription" class="mt-1 text-sm/6 text-gray-600">
                                                Testimonial Anda sangat berarti bagi kami dan akan membantu orang lain
                                                mengenal lebih dekat Kampung Kreasi. Yuk, tulis pengalaman Anda
                                                sekarang!"
                                            </p>
                                            <div id="formFields"
                                                class="mt-10 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                                                <div id="photoField" class="col-span-full">
                                                    <label for="photo"
                                                        class="block text-sm/6 font-medium text-gray-900">Foto</label>
                                                    <div class="mt-2 flex items-center gap-x-3">
                                                        <div id="photoContainer" class="w-20 h-20">
                                                            <svg id="photoIcon" class="size-20 text-gray-300"
                                                                viewBox="0 0 24 24" fill="currentColor"
                                                                aria-hidden="true">
                                                                <path fill-rule="evenodd"
                                                                    d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"
                                                                    clip-rule="evenodd" />
                                                            </svg>
                                                        </div>
                                                        <button id="changePhotoButton" type="button"
                                                            class="rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 ring-1 shadow-xs ring-gray-300 ring-inset hover:bg-gray-50 cursor-pointer">Klik
                                                            (Masukan Foto)</button>
                                                        <input type="file" class="hidden" id="inputFilePhoto"
                                                            accept=".png, .jpg, .jpeg">
                                                    </div>
                                                </div>

                                                <div class="col-span-full">
                                                    <label for="rating"
                                                        class="block text-sm font-medium text-gray-900">Rating</label>
                                                    <div id="ratingContainer" class="flex space-x-1 mt-2">
                                                    </div>
                                                </div>

                                                <div id="nameField" class="col-span-full">
                                                    <label for="name"
                                                        class="block text-sm/6 font-medium text-gray-900">Nama
                                                        lengkap</label>
                                                    <div class="mt-2">
                                                        <div
                                                            class="flex items-center rounded-md bg-white pl-3 outline-1 -outline-offset-1 outline-gray-300 focus-within:outline-2 focus-within:-outline-offset-2 focus-within:outline-indigo-600">
                                                            <input id="nameInput" type="text" name="name"
                                                                class="block min-w-0 grow py-1.5 pr-3 pl-1 text-base text-gray-900 placeholder:text-gray-400 focus:outline-none sm:text-sm/6"
                                                                placeholder="Nama...">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="messageField" class="col-span-full">
                                                    <label for="message"
                                                        class="block text-sm/6 font-medium text-gray-900">Pesan</label>
                                                    <div class="mt-2">
                                                        <textarea id="messageInput" name="message" placeholder="Tuliskan pesanmu..." rows="3"
                                                            class="block w-full rounded-md bg-white px-3 py-1 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6"></textarea>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="button"
                            class="inline-flex submit-button-testimonial cursor-pointer w-full justify-center rounded-md bg-[#FFFFFF] px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-[#FFFFFF] sm:ml-3 sm:w-auto">Tambahkan</button>
                        <button type="button" id="modalClose"
                            class="mt-3 inline-flex cursor-pointer w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 shadow-xs ring-gray-300 ring-inset hover:bg-gray-50 sm:mt-0 sm:w-auto">Batalkan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
