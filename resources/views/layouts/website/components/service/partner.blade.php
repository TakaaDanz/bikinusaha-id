<section class="partner" id="partner">
    <div class="flex flex-col items-center justify-center mt-30">
        <h2 class="text-[24px] font-bold text-gray-800 mb-6">Partnership Kami</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 px-4">
            @foreach (range(1, 4) as $item)
                <div class="rounded-2xl p-4 flex items-center justify-center">
                    <img src="{{ asset('assets/website/img/partner/partner-' . $item . '.png') }}"
                        alt="Partner {{ $item }}" class="h-16 object-contain">
                </div>
            @endforeach
        </div>
    </div>
</section>

