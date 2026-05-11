<?php $this->section('content') ?>

<section class="rounded-2xl bg-gradient-to-r from-[#5660F4] to-[#6B5CE7] p-8 text-white shadow-lg">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-sm font-medium text-white/70">LHA 2023</p>
            <h1 class="mt-2 text-3xl font-bold">Laporan Hasil Analisis 2023</h1>
            <p class="mt-3 text-white/80">Analisis komprehensif data USM 2023 untuk persiapan 2025</p>
        </div>
        <div class="relative h-32 w-32 rounded-2xl bg-white/10 backdrop-blur-sm">
            <div class="absolute inset-0 flex items-center justify-center text-5xl">📄</div>
        </div>
    </div>
</section>

<section>
    <h2 class="mb-6 text-2xl font-bold text-slate-900">Ringkasan LHA 2023</h2>
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-xl font-bold text-slate-900 mb-4">Statistik UTBK 2023</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-slate-600">Peserta UTBK-SBMPTN:</span>
                    <span class="font-semibold text-slate-900">923.236 orang</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-600">Peserta UTBK-SBMPTN:</span>
                    <span class="font-semibold text-slate-900">679.612 orang</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-600">Rata-rata Nilai:</span>
                    <span class="font-semibold text-slate-900">512.45</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-600">Nilai Tertinggi:</span>
                    <span class="font-semibold text-slate-900">800.00</span>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-orange-50 to-red-50 border border-orange-200 p-6">
            <h3 class="text-xl font-bold text-slate-900 mb-4">Tren Passing Grade</h3>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-slate-600">UI Kedokteran:</span>
                        <span class="font-semibold text-slate-900">780+</span>
                    </div>
                    <div class="w-full bg-orange-200 rounded-full h-2">
                        <div class="bg-orange-500 h-2 rounded-full" style="width: 85%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-slate-600">ITB Teknik:</span>
                        <span class="font-semibold text-slate-900">720+</span>
                    </div>
                    <div class="w-full bg-orange-200 rounded-full h-2">
                        <div class="bg-orange-500 h-2 rounded-full" style="width: 75%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-slate-600">UGM Ekonomi:</span>
                        <span class="font-semibold text-slate-900">680+</span>
                    </div>
                    <div class="w-full bg-orange-200 rounded-full h-2">
                        <div class="bg-orange-500 h-2 rounded-full" style="width: 65%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <h2 class="mb-6 text-2xl font-bold text-slate-900">Analisis Per Provinsi</h2>
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-200">
                        <th class="text-left py-3 px-4 font-semibold text-slate-900">Provinsi</th>
                        <th class="text-center py-3 px-4 font-semibold text-slate-900">Peserta</th>
                        <th class="text-center py-3 px-4 font-semibold text-slate-900">Rata-rata</th>
                        <th class="text-center py-3 px-4 font-semibold text-slate-900">Tertinggi</th>
                        <th class="text-center py-3 px-4 font-semibold text-slate-900">Lolos PTN</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-slate-100">
                        <td class="py-3 px-4 text-slate-900 font-medium">DKI Jakarta</td>
                        <td class="py-3 px-4 text-center text-slate-600">45,231</td>
                        <td class="py-3 px-4 text-center text-slate-600">578.32</td>
                        <td class="py-3 px-4 text-center text-slate-600">798.45</td>
                        <td class="py-3 px-4 text-center text-green-600 font-semibold">78.5%</td>
                    </tr>
                    <tr class="border-b border-slate-100">
                        <td class="py-3 px-4 text-slate-900 font-medium">Jawa Barat</td>
                        <td class="py-3 px-4 text-center text-slate-600">89,456</td>
                        <td class="py-3 px-4 text-center text-slate-600">523.67</td>
                        <td class="py-3 px-4 text-center text-slate-600">785.23</td>
                        <td class="py-3 px-4 text-center text-green-600 font-semibold">65.2%</td>
                    </tr>
                    <tr class="border-b border-slate-100">
                        <td class="py-3 px-4 text-slate-900 font-medium">Jawa Timur</td>
                        <td class="py-3 px-4 text-center text-slate-600">76,234</td>
                        <td class="py-3 px-4 text-center text-slate-600">498.45</td>
                        <td class="py-3 px-4 text-center text-slate-600">767.89</td>
                        <td class="py-3 px-4 text-center text-green-600 font-semibold">58.7%</td>
                    </tr>
                    <tr class="border-b border-slate-100">
                        <td class="py-3 px-4 text-slate-900 font-medium">Jawa Tengah</td>
                        <td class="py-3 px-4 text-center text-slate-600">67,891</td>
                        <td class="py-3 px-4 text-center text-slate-600">476.23</td>
                        <td class="py-3 px-4 text-center text-slate-600">754.12</td>
                        <td class="py-3 px-4 text-center text-green-600 font-semibold">52.1%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section>
    <h2 class="mb-6 text-2xl font-bold text-slate-900">Paket LHA 2023</h2>
    <div class="rounded-2xl bg-gradient-to-r from-orange-50 to-red-50 border border-orange-200 p-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-2xl font-bold text-slate-900">Laporan Hasil Analisis Lengkap</h3>
                <p class="text-slate-600 mt-2">Data komprehensif USM 2023 untuk strategi persiapan 2025</p>
            </div>
            <span class="text-5xl">📊</span>
        </div>

        <div class="grid gap-6 lg:grid-cols-3 mb-8">
            <div>
                <h4 class="font-semibold text-slate-900 mb-3">Data Tersedia:</h4>
                <ul class="space-y-2 text-slate-600">
                    <li>✅ Statistik per provinsi</li>
                    <li>✅ Analisis per jurusan</li>
                    <li>✅ Tren passing grade</li>
                    <li>✅ Pola soal tiap subtes</li>
                    <li>✅ Prediksi 2025</li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-slate-900 mb-3">Analisis Mendalam:</h4>
                <ul class="space-y-2 text-slate-600">
                    <li>✅ Perbandingan UTBK vs SNMPTN</li>
                    <li>✅ Faktor kesulitan soal</li>
                    <li>✅ Strategi pengerjaan efektif</li>
                    <li>✅ Tips perbaikan skor</li>
                    <li>✅ Rekomendasi program</li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-slate-900 mb-3">Format Laporan:</h4>
                <ul class="space-y-2 text-slate-600">
                    <li>✅ PDF lengkap (200 halaman)</li>
                    <li>✅ Infografis interaktif</li>
                    <li>✅ Spreadsheet data mentah</li>
                    <li>✅ Video presentasi</li>
                    <li>✅ Update rutin</li>
                </ul>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 mb-6">
            <h4 class="font-semibold text-slate-900 mb-3">Apa Kata Pengguna:</h4>
            <div class="space-y-3">
                <div class="flex items-start gap-3">
                    <span class="text-orange-500">"</span>
                    <p class="text-slate-600 italic">"LHA ini sangat membantu saya memahami tren UTBK. Data yang lengkap dan analisisnya akurat!"</p>
                </div>
                <div class="text-right text-sm text-slate-500">- Rizki A., Lolos UI Kedokteran 2024</div>
            </div>
        </div>

        <div class="flex items-center justify-between pt-6 border-t border-orange-200">
            <span class="text-3xl font-bold text-orange-600">Rp 149.000</span>
            <button class="rounded-xl bg-orange-500 px-8 py-4 text-lg font-semibold text-white transition hover:bg-orange-600">Download LHA</button>
        </div>
    </div>
</section>

<section>
    <h2 class="mb-6 text-2xl font-bold text-slate-900">Prediksi 2025</h2>
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-900 mb-4">Tren Kesulitan Soal</h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-slate-600">Penalaran Matematika:</span>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Naik 15%</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-600">Penalaran Bahasa:</span>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">Stabil</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-600">Pengetahuan Kuantitatif:</span>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Turun 8%</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-600">Literasi Bahasa Indonesia:</span>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Naik 12%</span>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-900 mb-4">Rekomendasi Persiapan</h3>
            <div class="space-y-3">
                <div class="flex items-start gap-3">
                    <span class="text-blue-500 text-lg">•</span>
                    <span class="text-slate-600">Fokus pada penalaran matematika dengan latihan intensif</span>
                </div>
                <div class="flex items-start gap-3">
                    <span class="text-blue-500 text-lg">•</span>
                    <span class="text-slate-600">Perbanyak reading comprehension untuk literasi</span>
                </div>
                <div class="flex items-start gap-3">
                    <span class="text-blue-500 text-lg">•</span>
                    <span class="text-slate-600">Latihan CAT secara berkala untuk adaptasi</span>
                </div>
                <div class="flex items-start gap-3">
                    <span class="text-blue-500 text-lg">•</span>
                    <span class="text-slate-600">Target skor 650+ untuk PTN top</span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->endSection() ?>