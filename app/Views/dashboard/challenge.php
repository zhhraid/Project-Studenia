<?php $this->section('content') ?>

<section class="rounded-2xl bg-gradient-to-r from-[#5660F4] to-[#6B5CE7] p-8 text-white shadow-lg">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-sm font-medium text-white/70">Challenge</p>
            <h1 class="mt-2 text-3xl font-bold">Challenge Studenia</h1>
            <p class="mt-3 text-white/80">Tantang dirimu dengan program challenge untuk meningkatkan kemampuan</p>
        </div>
        <div class="relative h-32 w-32 rounded-2xl bg-white/10 backdrop-blur-sm">
            <div class="absolute inset-0 flex items-center justify-center text-5xl">🏆</div>
        </div>
    </div>
</section>

<section>
    <h2 class="mb-6 text-2xl font-bold text-slate-900">Challenge Aktif</h2>
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-900">UTBK Challenge 30 Hari</h3>
                <span class="text-3xl">⚡</span>
            </div>
            <p class="text-slate-600 mb-4">Tantang dirimu menyelesaikan 30 hari challenge UTBK dengan target skor harian</p>
            <div class="flex items-center justify-between mb-4">
                <div class="text-sm text-slate-500">
                    <div>Progress: 12/30 hari</div>
                    <div class="w-full bg-slate-200 rounded-full h-2 mt-1">
                        <div class="bg-yellow-500 h-2 rounded-full" style="width: 40%"></div>
                    </div>
                </div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">Sedang Berjalan</span>
            </div>
            <button class="w-full rounded-xl bg-yellow-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-yellow-600">Lanjutkan Challenge</button>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-900">SKD Speed Challenge</h3>
                <span class="text-3xl">🎯</span>
            </div>
            <p class="text-slate-600 mb-4">Challenge kecepatan mengerjakan SKD dengan target waktu dan akurasi</p>
            <div class="flex items-center justify-between mb-4">
                <div class="text-sm text-slate-500">
                    <div>Best Score: 145/150</div>
                    <div class="w-full bg-slate-200 rounded-full h-2 mt-1">
                        <div class="bg-green-500 h-2 rounded-full" style="width: 97%"></div>
                    </div>
                </div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Completed</span>
            </div>
            <button class="w-full rounded-xl bg-green-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-green-600">Ulangi Challenge</button>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-900">Matematika Dasar Challenge</h3>
                <span class="text-3xl">🔢</span>
            </div>
            <p class="text-slate-600 mb-4">Kuasai konsep matematika dasar dengan challenge bertingkat</p>
            <div class="flex items-center justify-between mb-4">
                <div class="text-sm text-slate-500">
                    <div>Level: Advanced</div>
                    <div class="w-full bg-slate-200 rounded-full h-2 mt-1">
                        <div class="bg-blue-500 h-2 rounded-full" style="width: 75%"></div>
                    </div>
                </div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">In Progress</span>
            </div>
            <button class="w-full rounded-xl bg-blue-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-600">Lanjutkan</button>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-900">Bahasa Inggris Challenge</h3>
                <span class="text-3xl">📚</span>
            </div>
            <p class="text-slate-600 mb-4">Tingkatkan kemampuan bahasa Inggris dengan challenge harian</p>
            <div class="flex items-center justify-between mb-4">
                <div class="text-sm text-slate-500">
                    <div>Streak: 7 hari</div>
                    <div class="w-full bg-slate-200 rounded-full h-2 mt-1">
                        <div class="bg-purple-500 h-2 rounded-full" style="width: 60%"></div>
                    </div>
                </div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">Active</span>
            </div>
            <button class="w-full rounded-xl bg-purple-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-purple-600">Lanjutkan Streak</button>
        </div>
    </div>
</section>

<section>
    <h2 class="mb-6 text-2xl font-bold text-slate-900">Leaderboard</h2>
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-xl border border-yellow-200">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-yellow-500 flex items-center justify-center text-white font-bold">1</div>
                    <div>
                        <div class="font-semibold text-slate-900">Ahmad Rahman</div>
                        <div class="text-sm text-slate-500">UTBK Challenge - 850 poin</div>
                    </div>
                </div>
                <span class="text-2xl">🏆</span>
            </div>

            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-slate-50 to-slate-100 rounded-xl border border-slate-200">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-slate-500 flex items-center justify-center text-white font-bold">2</div>
                    <div>
                        <div class="font-semibold text-slate-900">Sari Puspita</div>
                        <div class="text-sm text-slate-500">SKD Challenge - 820 poin</div>
                    </div>
                </div>
                <span class="text-2xl">🥈</span>
            </div>

            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-orange-50 to-orange-100 rounded-xl border border-orange-200">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-orange-500 flex items-center justify-center text-white font-bold">3</div>
                    <div>
                        <div class="font-semibold text-slate-900">Budi Santoso</div>
                        <div class="text-sm text-slate-500">Math Challenge - 795 poin</div>
                    </div>
                </div>
                <span class="text-2xl">🥉</span>
            </div>

            <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-slate-200">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-slate-400 flex items-center justify-center text-white font-bold">4</div>
                    <div>
                        <div class="font-semibold text-slate-900">Zhahra</div>
                        <div class="text-sm text-slate-500">UTBK Challenge - 780 poin</div>
                    </div>
                </div>
                <span class="text-lg">🎖️</span>
            </div>
        </div>
    </div>
</section>

<section>
    <h2 class="mb-6 text-2xl font-bold text-slate-900">Reward & Achievement</h2>
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-2xl bg-gradient-to-br from-yellow-400 to-orange-500 p-6 text-white shadow-lg">
            <span class="text-4xl mb-4 block">🏆</span>
            <h3 class="text-lg font-bold mb-2">Champion Badge</h3>
            <p class="text-sm text-yellow-100 mb-4">Diberikan kepada pemenang challenge bulanan</p>
            <div class="text-xs bg-white/20 rounded-lg px-3 py-2">
                <div class="font-semibold">Reward: Diskon 50% paket premium</div>
            </div>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-blue-500 to-purple-600 p-6 text-white shadow-lg">
            <span class="text-4xl mb-4 block">🎯</span>
            <h3 class="text-lg font-bold mb-2">Accuracy Master</h3>
            <p class="text-sm text-blue-100 mb-4">Akurasi 95%+ dalam challenge</p>
            <div class="text-xs bg-white/20 rounded-lg px-3 py-2">
                <div class="font-semibold">Reward: Free tryout premium</div>
            </div>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-green-500 to-teal-600 p-6 text-white shadow-lg">
            <span class="text-4xl mb-4 block">⚡</span>
            <h3 class="text-lg font-bold mb-2">Speed Demon</h3>
            <p class="text-sm text-green-100 mb-4">Menyelesaikan challenge dalam waktu tercepat</p>
            <div class="text-xs bg-white/20 rounded-lg px-3 py-2">
                <div class="font-semibold">Reward: Voucher belanja online</div>
            </div>
        </div>
    </div>
</section>

<section>
    <h2 class="mb-6 text-2xl font-bold text-slate-900">Statistik Challenge</h2>
    <div class="grid gap-6 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm text-center">
            <div class="text-3xl font-bold text-blue-600 mb-2">1,247</div>
            <div class="text-sm text-slate-600">Peserta Aktif</div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm text-center">
            <div class="text-3xl font-bold text-green-600 mb-2">15,632</div>
            <div class="text-sm text-slate-600">Challenge Diselesaikan</div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm text-center">
            <div class="text-3xl font-bold text-purple-600 mb-2">89%</div>
            <div class="text-sm text-slate-600">Tingkat Kelulusan</div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm text-center">
            <div class="text-3xl font-bold text-orange-600 mb-2">4.8/5</div>
            <div class="text-sm text-slate-600">Rating Kepuasan</div>
        </div>
    </div>
</section>

<?php $this->endSection() ?>