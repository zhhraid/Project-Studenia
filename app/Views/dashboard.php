<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Studenia</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#5B5DCF',
                        secondary: '#221B5D',
                        accent: '#3AD24D',
                        surface: '#F3F3FF',
                        text: '#1F1B4C',
                        muted: '#7778A5'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">
<div class="flex min-h-screen">
    <aside class="fixed left-0 top-0 z-40 h-full w-64 bg-gradient-to-b from-[#4D46D8] to-[#3A3BA5] text-white shadow-lg">
        <div class="border-b border-white/10 px-6 py-8">
            <div class="inline-flex items-center gap-2 text-lg font-bold">
                <div class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-white/20 text-sm">📚</div>
                Dashboard
            </div>
        </div>
        <nav class="space-y-1 px-3 py-6">
            <a href="/dashboard" class="block rounded-lg bg-white/20 px-4 py-3 text-sm font-semibold text-white">📊 Dashboard</a>
            <a href="/dashboard/tryout-utbk" class="block px-4 py-3 text-sm font-medium text-white/70 hover:text-white">📌 TUR Undangan Tes</a>
            <a href="/dashboard/utbk-2025" class="block px-4 py-3 text-sm font-medium text-white/70 hover:text-white">✏️ UTBK 2025</a>
            <a href="/dashboard/skd-2025" class="block px-4 py-3 text-sm font-medium text-white/70 hover:text-white">📝 SKD 2025</a>
            <a href="/dashboard/simak-ui-2025" class="block px-4 py-3 text-sm font-medium text-white/70 hover:text-white">🎯 SIMAK UI 2025</a>
            <a href="/dashboard/stan-2025" class="block px-4 py-3 text-sm font-medium text-white/70 hover:text-white">🏢 STAN 2025</a>
            <a href="/dashboard/uka-2-dtps" class="block px-4 py-3 text-sm font-medium text-white/70 hover:text-white">🎓 UKA 2 DTPs</a>
            <a href="/dashboard/pembahasan-usm" class="block px-4 py-3 text-sm font-medium text-white/70 hover:text-white">💬 Pembahasan USM</a>
            <a href="/dashboard/lha-2023" class="block px-4 py-3 text-sm font-medium text-white/70 hover:text-white">📄 LHA 2023</a>
            <a href="/dashboard/challenge" class="block px-4 py-3 text-sm font-medium text-white/70 hover:text-white">🏆 Challenge</a>
        </nav>
    </aside>

    <main class="ml-64 flex-1">
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/80 backdrop-blur-sm">
            <div class="flex items-center justify-between px-8 py-4">
                <div class="text-2xl font-bold text-slate-900">Dashboard</div>
                <div class="flex items-center gap-6">
                    <button class="relative inline-flex h-10 w-10 items-center justify-center rounded-full hover:bg-slate-100">
                        <span class="text-xl">🔔</span>
                        <span class="absolute top-2 right-2 inline-flex h-3 w-3 rounded-full bg-red-500"></span>
                    </button>
                    <button class="inline-flex h-10 w-10 items-center justify-center rounded-full hover:bg-slate-100">
                        ⚙️
                    </button>
                    <button class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-primary text-white">
                        👤
                    </button>
                </div>
            </div>
        </header>

        <div class="space-y-8 px-8 py-8">
            <?= $this->include('dashboard/home') ?>
        </div>
    </main>
</div>
</body>
</html>
            <a href="#" class="block px-4 py-3 text-sm font-medium text-white/70 hover:text-white">🎯 SIMAK UI 2025</a>
            <a href="#" class="block px-4 py-3 text-sm font-medium text-white/70 hover:text-white">🏢 STAN 2025</a>
            <a href="#" class="block px-4 py-3 text-sm font-medium text-white/70 hover:text-white">🎓 UKA 2 DTPs</a>
            <a href="#" class="block px-4 py-3 text-sm font-medium text-white/70 hover:text-white">💬 Pembahasan USM</a>
            <a href="#" class="block px-4 py-3 text-sm font-medium text-white/70 hover:text-white">📄 LHA 2023</a>
            <a href="#" class="block px-4 py-3 text-sm font-medium text-white/70 hover:text-white">🏆 Challenge</a>
        </nav>
    </aside>

    <main class="ml-64 flex-1">
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/80 backdrop-blur-sm">
            <div class="flex items-center justify-between px-8 py-4">
                <div class="text-2xl font-bold text-slate-900">Dashboard</div>
                <div class="flex items-center gap-6">
                    <button class="relative inline-flex h-10 w-10 items-center justify-center rounded-full hover:bg-slate-100">
                        <span class="text-xl">🔔</span>
                        <span class="absolute top-2 right-2 inline-flex h-3 w-3 rounded-full bg-red-500"></span>
                    </button>
                    <button class="inline-flex h-10 w-10 items-center justify-center rounded-full hover:bg-slate-100">
                        ⚙️
                    </button>
                    <button class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-primary text-white">
                        👤
                    </button>
                </div>
            </div>
        </header>

        <div class="space-y-8 px-8 py-8">
            <section class="rounded-2xl bg-gradient-to-r from-[#5660F4] to-[#6B5CE7] p-8 text-white shadow-lg">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-white/70">Mar 11, 2026</p>
                        <h1 class="mt-2 text-3xl font-bold">Selamat Datang, Zhahra! 👋</h1>
                        <p class="mt-3 text-white/80">Selamat kembali, semoga hari anda menyenangkan!</p>
                    </div>
                    <div class="relative h-32 w-32 rounded-2xl bg-white/10 backdrop-blur-sm">
                        <div class="absolute inset-0 flex items-center justify-center text-5xl">🎓</div>
                    </div>
                </div>
            </section>

            <section>
                <h2 class="mb-6 text-2xl font-bold text-slate-900">Program</h2>
                <div class="grid gap-5 lg:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-semibold text-slate-500">FUN MARATHON TRYOUT</h3>
                                <p class="mt-2 text-xs text-slate-400">Materi</p>
                            </div>
                            <span class="text-3xl">📚</span>
                        </div>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="inline-block rounded-full bg-[#E7E0FF] px-3 py-1 text-xs font-semibold text-primary">TUR UTBK 2025</span>
                        </div>
                        <button class="mt-4 w-full rounded-xl bg-primary px-3 py-2 text-sm font-semibold text-white transition hover:bg-[#4A4BB5]">Lihat Paket</button>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-semibold text-slate-500">UTBK 2025 Persiapan Maksimal</h3>
                                <p class="mt-2 text-xs text-slate-400">Materi</p>
                            </div>
                            <span class="text-3xl">✏️</span>
                        </div>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="inline-block rounded-full bg-[#FFE5CC] px-3 py-1 text-xs font-semibold text-orange-600">UTBK 2025</span>
                        </div>
                        <button class="mt-4 w-full rounded-xl bg-orange-500 px-3 py-2 text-sm font-semibold text-white transition hover:bg-orange-600">Lihat Paket</button>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-semibold text-slate-500">SKD SEKOIN Strategi Jitu</h3>
                                <p class="mt-2 text-xs text-slate-400">Materi</p>
                            </div>
                            <span class="text-3xl">🎯</span>
                        </div>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="inline-block rounded-full bg-[#FFD93D]/20 px-3 py-1 text-xs font-semibold text-yellow-700">SKD 2025</span>
                        </div>
                        <button class="mt-4 w-full rounded-xl bg-yellow-500 px-3 py-2 text-sm font-semibold text-white transition hover:bg-yellow-600">Lihat Paket</button>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-semibold text-slate-500">SIMAK UI 2025 Full Persiapan</h3>
                                <p class="mt-2 text-xs text-slate-400">Materi</p>
                            </div>
                            <span class="text-3xl">📘</span>
                        </div>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="inline-block rounded-full bg-[#D4E5FF] px-3 py-1 text-xs font-semibold text-blue-600">SIMAK UI 2025</span>
                        </div>
                        <button class="mt-4 w-full rounded-xl bg-blue-500 px-3 py-2 text-sm font-semibold text-white transition hover:bg-blue-600">Lihat Paket</button>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-semibold text-slate-500">PKN STAN 2025 Rahasia Lolos</h3>
                                <p class="mt-2 text-xs text-slate-400">Materi</p>
                            </div>
                            <span class="text-3xl">🏢</span>
                        </div>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="inline-block rounded-full bg-[#E5F5FF] px-3 py-1 text-xs font-semibold text-teal-600">PKN STAN 2025</span>
                        </div>
                        <button class="mt-4 w-full rounded-xl bg-teal-500 px-3 py-2 text-sm font-semibold text-white transition hover:bg-teal-600">Lihat Paket</button>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-semibold text-slate-500">SKD & TPA TBI 2025 Intensif</h3>
                                <p class="mt-2 text-xs text-slate-400">Materi</p>
                            </div>
                            <span class="text-3xl">🎓</span>
                        </div>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="inline-block rounded-full bg-[#F0E5FF] px-3 py-1 text-xs font-semibold text-purple-600">SKD TPA 2025</span>
                        </div>
                        <button class="mt-4 w-full rounded-xl bg-purple-500 px-3 py-2 text-sm font-semibold text-white transition hover:bg-purple-600">Lihat Paket</button>
                    </div>
                </div>
            </section>

            <section>
                <h2 class="mb-6 text-2xl font-bold text-slate-900">Layanan Belajarmu</h2>
                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="rounded-2xl bg-gradient-to-br from-[#5B5DCF] to-[#4A4BB5] p-8 text-white shadow-lg">
                        <span class="text-5xl">🏠</span>
                        <h3 class="mt-4 text-lg font-bold">Pra Kampus</h3>
                        <p class="mt-2 text-sm text-white/80">Persiapan Awal Sebelum Ujian Bergabung Dengan Komunitas Belajar</p>
                    </div>
                    <div class="rounded-2xl bg-gradient-to-br from-[#6B5CE7] to-[#5642B8] p-8 text-white shadow-lg">
                        <span class="text-5xl">🎓</span>
                        <h3 class="mt-4 text-lg font-bold">Kampus</h3>
                        <p class="mt-2 text-sm text-white/80">Materi Intensif & Support Mentor Untuk Meraih Target Jurusan</p>
                    </div>
                    <div class="rounded-2xl bg-gradient-to-br from-[#7B6BFF] to-[#6856D8] p-8 text-white shadow-lg">
                        <span class="text-5xl">🚀</span>
                        <h3 class="mt-4 text-lg font-bold">Pasca Kampus</h3>
                        <p class="mt-2 text-sm text-white/80">Panduan Transisi & Pengembangan Karier Setelah Lulus Ujian</p>
                    </div>
                </div>
            </section>

            <section>
                <h2 class="mb-6 text-2xl font-bold text-slate-900">FAQ</h2>
                <div class="space-y-4">
                    <div class="rounded-xl border border-slate-200 bg-white p-6">
                        <button class="flex w-full items-center justify-between text-left">
                            <span class="font-semibold text-slate-900">Apa itu Studenia?</span>
                            <span class="text-slate-400">+</span>
                        </button>
                        <p class="mt-2 hidden text-sm text-slate-600">Studenia adalah platform persiapan ujian perguruan tinggi dan kedinasan dengan materi lengkap, tryout, dan dukungan mentor profesional.</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-6">
                        <button class="flex w-full items-center justify-between text-left">
                            <span class="font-semibold text-slate-900">Bagaimana cara menggunakan platform?</span>
                            <span class="text-slate-400">+</span>
                        </button>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-6">
                        <button class="flex w-full items-center justify-between text-left">
                            <span class="font-semibold text-slate-900">Apakah ada garansi hasil?</span>
                            <span class="text-slate-400">+</span>
                        </button>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-6">
                        <button class="flex w-full items-center justify-between text-left">
                            <span class="font-semibold text-slate-900">Berapa biaya untuk bergabung?</span>
                            <span class="text-slate-400">+</span>
                        </button>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-6">
                        <button class="flex w-full items-center justify-between text-left">
                            <span class="font-semibold text-slate-900">Apakah mentor kami berpengalaman?</span>
                            <span class="text-slate-400">+</span>
                        </button>
                    </div>
                </div>
            </section>

            <section>
                <h2 class="mb-6 text-2xl font-bold text-slate-900">Tim Studenia</h2>
                <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-yellow-400 via-yellow-300 to-orange-300 p-8 shadow-lg">
                    <p class="text-center text-sm font-semibold text-slate-700">Bergabunglah dengan ratusan pelajar yang telah berhasil masuk PTN dan Kedinasan bersama tim profesional Studenia.</p>
                </div>
            </section>

            <footer class="border-t border-slate-200 py-8 text-center text-sm text-slate-600">
                <p>&copy; 2026 Studenia. All Rights Reserved.</p>
            </footer>
        </div>
    </main>
</div>
</body>
</html>
