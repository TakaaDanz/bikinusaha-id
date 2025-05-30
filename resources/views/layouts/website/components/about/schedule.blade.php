<section class="schedule" id="schedule">
    <div class="relative px-[90px] mt-30 hidden lg:block">
        <img src="{{ asset('assets/website/img/about/bg-schedule.png') }}"
            class="lg:h-[600px] w-full object-cover rounded-[10px]" alt="banner.png">
        <div
            class="absolute top-0 left-0 h-full flex flex-col justify-center bg-opacity-50 rounded-[20px] lg:w-full px-[90px] space-y-4">
            <h6 class="text-white lg:text-[28px] font-bold mb-3 text-center">Jadwal Toko Kami</h6>
            <p class="text-white lg:mb-10 lg:text-[20px] text-center font-light">Hubungi admin kami untuk janji temu di
                office terkait konsultasi</p>
            <div class="w-full px-[90px]">
                <div
                    class="grid grid-cols-8 gap-1 mb-3 text-white bg-white/20 p-5 rounded-[8px] border-[1px] border-white">
                    <div class="font-bold text-center text-[20px]">
                        Status
                    </div>
                    <div class="font-bold text-center text-[20px]">
                        Senin
                    </div>
                    <div class="font-bold text-center text-[20px]">
                        Selasa
                    </div>
                    <div class="font-bold text-center text-[20px]">
                        Rabu
                    </div>
                    <div class="font-bold text-center text-[20px]">
                        Kamis
                    </div>
                    <div class="font-bold text-center text-[20px]">
                        Jumat
                    </div>
                    <div class="font-bold text-center text-[20px]">
                        Sabtu
                    </div>
                    <div class="font-bold text-center text-[20px]">
                        Minggu
                    </div>
                </div>
                <div class="grid grid-cols-8 gap-1 mb-3 text-white p-5">
                    <div class="font-bold text-center text-[20px]">
                        Buka
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->senin_open : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->selasa_open : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->rabu_open : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->kamis_open : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->jumat_open : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->sabtu_open : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->minggu_open : '-' }}
                    </div>
                </div>
                <div class="grid grid-cols-8 gap-1 mb-3 text-white p-5">
                    <div class="font-bold text-center text-[20px]">
                        Istirahat
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->senin_break : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->selasa_break : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->rabu_break : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->kamis_break : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->jumat_break : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->sabtu_break : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->minggu_break : '-' }}
                    </div>
                </div>
                <div class="grid grid-cols-8 gap-1 mb-3 text-white p-5">
                    <div class="font-bold text-center text-[20px]">
                        Tutup
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->senin_close : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->selasa_close : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->rabu_close : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->kamis_close : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->jumat_close : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->sabtu_close : '-' }}
                    </div>
                    <div class="text-center text-[20px] font-normal">
                        {{ isset($schedules) ? $schedules->minggu_close : '-' }}
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-1 mb-3 text-white p-5 text-center">
                    <h6 class="text-[20px] italic font-normal">*Silahkan lihat informasi kami dengan teliti</h6>
                </div>
            </div>
        </div>
    </div>
    <div class="container mx-auto px-4 lg:hidden mt-20">
        <div class="bg-blue-900 text-white p-6 rounded-lg shadow-lg">
            <h2 class="text-center text-2xl font-bold">Jadwal Toko Kami</h2>
            <p class="text-center text-sm mb-4">Hubungi admin kami untuk janji temu di office terkait konsultasi</p>

            <!-- Table Desktop -->
            <div class="hidden md:block">
                <table class="w-full border-collapse border border-white text-center">
                    <thead>
                        <tr class="bg-white/20">
                            <th class="border border-white p-2">Status</th>
                            <th class="border border-white p-2">Senin</th>
                            <th class="border border-white p-2">Selasa</th>
                            <th class="border border-white p-2">Rabu</th>
                            <th class="border border-white p-2">Kamis</th>
                            <th class="border border-white p-2">Jumat</th>
                            <th class="border border-white p-2">Sabtu</th>
                            <th class="border border-white p-2">Minggu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border border-white p-2 font-bold">Buka</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->senin_open : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->selasa_open : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->rabu_open : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->kamis_open : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->jumat_open : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_open : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->minggu_open : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2 font-bold">Istirahat</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->senin_break : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->selasa_break : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->rabu_break : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->kamis_break : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->jumat_break : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_break : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->minggu_break : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2 font-bold">Tutup</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->senin_close : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->selasa_close : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->rabu_close : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->kamis_close : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->jumat_close : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_close : '-' }}</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->minggu_close : '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Table Mobile -->
            <div class="md:hidden overflow-x-auto mb-3">
                <table class="w-full border-collapse border border-white text-center text-sm">
                    <thead>
                        <tr class="bg-white/20">
                            <th class="border border-white p-2">Hari</th>
                            <th class="border border-white p-2">Jam Buka</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border border-white p-2">Senin</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_open : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Selasa</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_open : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Rabu</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_open : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Kamis</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_open : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Jumat</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_open : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Sabtu</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_open : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Minggu</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_open : '-' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="md:hidden overflow-x-auto mb-3">
                <table class="w-full border-collapse border border-white text-center text-sm">
                    <thead>
                        <tr class="bg-white/20">
                            <th class="border border-white p-2">Hari</th>
                            <th class="border border-white p-2">Jam Istirahat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border border-white p-2">Senin</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_break : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Selasa</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_break : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Rabu</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_break : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Kamis</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_break : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Jumat</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_break : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Sabtu</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_break : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Minggu</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_break : '-' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="md:hidden overflow-x-auto mb-3">
                <table class="w-full border-collapse border border-white text-center text-sm">
                    <thead>
                        <tr class="bg-white/20">
                            <th class="border border-white p-2">Hari</th>
                            <th class="border border-white p-2">Jam Tutup</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border border-white p-2">Senin</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_close : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Selasa</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_close : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Rabu</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_close : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Kamis</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_close : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Jumat</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_close : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Sabtu</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_close : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-white p-2">Minggu</td>
                            <td class="border border-white p-2">
                                {{ isset($schedules) ? $schedules->sabtu_close : '-' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p class="text-center text-xs italic mt-4">*Silahkan lihat informasi kami dengan teliti</p>
        </div>
    </div>
</section>
