<section class="partner" id="partner">
    <div class="flex flex-col items-center justify-center mt-10 md:mt-30">
        <h2 class="text-[24px] font-bold text-gray-800 mb-6">Distributor Resmi</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 px-2 md:px-4">
            @foreach ($partners as $partner_item)
                <div class="rounded-2xl p-4 flex items-center justify-center">
                    <img src="{{ $partner_item->image }}" alt="Partner {{ $partner_item->name }}"
                        class="h-12 sm:h-14 md:h-16 object-contain">
                </div>
            @endforeach
        </div>
    </div>
</section>
