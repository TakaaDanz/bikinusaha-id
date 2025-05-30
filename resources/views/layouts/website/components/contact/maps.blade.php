<section class="maps" id="maps">
    <div class="flex items-center justify-center mt-30 lg:mx-[90px] gap-30">
        <iframe
            src="https://www.google.com/maps?q={{ $contacts->latitude ?? '-6.595038' }},{{ $contacts->longitude ?? '106.816635' }}&hl=id&z=15&output=embed"
            style="border:0; width: 100%; height: 456px;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</section>
