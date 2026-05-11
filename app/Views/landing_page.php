<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Studenia | Portal Persiapan TOP PTN & Kedinasan</title>
    <meta name="description" content="Tampilan landing page Studenia dengan desain modern untuk portal pelajar persiapan PTN dan Kedinasan.">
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
                        primary: '#221B5D',
                        secondary: '#5B5DCF',
                        accent: '#FFC82C',
                        surface: '#F6F4FF',
                        surface2: '#F0F1FF',
                        text: '#12123E',
                        muted: '#5F5F8D'
                    },
                    boxShadow: {
                        soft: '0 24px 50px rgba(34, 27, 93, 0.12)'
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
            background: #ffffff;
            color: #12123E;
        }
        .gradient-ring {
            background: radial-gradient(circle at center, rgba(255, 200, 44, 0.16), transparent 36%);
        }
        .accent-ring {
            border: 4px solid rgba(255, 200, 44, 0.32);
        }
    </style>
</head>
<body class="antialiased">

<main class="relative overflow-hidden bg-white">
    <div class="absolute right-0 top-24 h-56 w-56 rounded-full gradient-ring blur-3xl opacity-70"></div>
    <div class="absolute left-0 top-40 h-40 w-40 rounded-full bg-[#E8D8FF] opacity-80"></div>

    <header class="relative z-10 border-b border-slate-200 bg-white/90 backdrop-blur-sm">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 lg:px-8">
            <a href="#beranda" class="inline-flex items-center gap-3 text-lg font-semibold text-primary">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-primary text-white shadow-soft">S</span>
                Studenia
            </a>
            <nav class="hidden items-center gap-8 text-sm font-medium text-muted md:flex">
                <a href="#beranda" class="hover:text-primary">Beranda</a>
                <a href="#fitur" class="hover:text-primary">Fitur</a>
                <a href="#mengapa" class="hover:text-primary">Mengapa</a>
                <a href="#faq" class="hover:text-primary">FAQ</a>
            </nav>
            <div class="hidden items-center gap-3 md:flex">
                <a href="/login" class="rounded-full border border-slate-300 px-5 py-2 text-sm font-semibold text-primary transition hover:border-primary hover:bg-primary/10">Login</a>
                <a href="/register" class="rounded-full bg-primary px-5 py-2 text-sm font-semibold text-white shadow-soft transition hover:bg-[#1A1349]">Daftar Sekarang</a>
            </div>
        </div>
    </header>

    <section id="beranda" class="relative mx-auto flex max-w-7xl flex-col gap-12 px-5 py-16 lg:flex-row lg:items-center lg:justify-between lg:px-8">
        <div class="relative max-w-2xl space-y-7">
            <div class="inline-flex items-center gap-3 rounded-full border border-secondary/20 bg-secondary/10 px-4 py-2 text-sm font-semibold text-secondary">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-secondary text-white">01</span>
                Platform Terlengkap Teman Perjuanganmu
            </div>
            <div class="space-y-6">
                <h1 class="text-4xl font-extrabold tracking-tight text-primary sm:text-5xl">Tampilan Landing Page yang Mirip dengan Studenia</h1>
                <p class="max-w-xl text-base leading-7 text-muted">Layanan persiapan TOP PTN dan Kedinasan dengan modul lengkap, video pembelajaran, materi intensif, dan bimbingan ahli agar kamu siap meraih impian.</p>
            </div>
            <div class="grid max-w-xl grid-cols-1 gap-4 sm:grid-cols-2">
                <a href="/register" class="inline-flex items-center justify-center rounded-full bg-primary px-6 py-3 text-sm font-semibold text-white shadow-soft transition hover:bg-[#1A1349]">Lihat Paket Terbaik</a>
                <a href="#fitur" class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-primary transition hover:border-primary hover:bg-primary/10">Lihat keunggulan</a>
            </div>
            <div class="flex flex-wrap gap-4 text-sm text-muted md:gap-6">
                <div class="flex min-w-[160px] items-center gap-3 rounded-3xl bg-surface px-4 py-4 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary text-white">216</div>
                    <div>
                        <p class="text-sm font-semibold text-primary">TOP PTN</p>
                        <p class="text-xs">Telah dibantu</p>
                    </div>
                </div>
                <div class="flex min-w-[160px] items-center gap-3 rounded-3xl bg-surface px-4 py-4 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-accent text-primary">4.9</div>
                    <div>
                        <p class="text-sm font-semibold text-primary">Rating</p>
                        <p class="text-xs">Dari pengguna</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative mx-auto max-w-xl lg:mx-0">
            <div class="pointer-events-none absolute -left-10 top-8 h-28 w-28 rounded-full bg-secondary/30 blur-2xl"></div>
            <div class="relative overflow-hidden rounded-[36px] border border-slate-200 bg-[#FBF9FF] p-6 shadow-soft">
                <div class="absolute -right-8 top-1/4 h-24 w-24 rounded-full bg-accent/20"></div>
                <div class="absolute -left-12 bottom-0 h-20 w-20 rounded-full bg-secondary/20"></div>
                <div class="relative overflow-hidden rounded-[28px] bg-[#403EC8] p-5 text-white shadow-xl sm:p-7">
                    <div class="flex items-center justify-between text-sm uppercase tracking-[0.24em] text-white/70">
                        <span>Studenia</span>
                        <span>Portal Mobile</span>
                    </div>
                    <div class="mt-8 rounded-[24px] bg-[#241C6E] p-5">
                        <div class="mb-5 rounded-3xl bg-[#2C2388] p-4">
                            <p class="text-sm uppercase text-white/70">Akses di mana saja</p>
                            <h2 class="mt-3 text-3xl font-semibold">Belajar Online</h2>
                        </div>
                        <div class="grid gap-3 text-sm text-white/80 sm:grid-cols-2">
                            <div class="rounded-3xl bg-[#332B7B] p-4">
                                <p class="font-semibold">Video Pembelajaran</p>
                            </div>
                            <div class="rounded-3xl bg-[#332B7B] p-4">
                                <p class="font-semibold">Materi Uji SKD</p>
                            </div>
                            <div class="rounded-3xl bg-[#332B7B] p-4">
                                <p class="font-semibold">E-Book Materi</p>
                            </div>
                            <div class="rounded-3xl bg-[#332B7B] p-4">
                                <p class="font-semibold">Support 24/7</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="mx-auto max-w-7xl px-5 py-16 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.35em] text-secondary">Fitur Unggulan Studenia</p>
            <h2 class="mt-4 text-3xl font-semibold text-primary sm:text-4xl">Solusi lengkap untuk persiapan PTN & Kedinasan</h2>
            <p class="mt-4 text-base leading-7 text-muted">Fitur yang dirancang untuk memaksimalkan proses belajar dan memudahkan akses kapan saja.</p>
        </div>
        <div class="mt-12 grid gap-6 lg:grid-cols-3">
            <article class="rounded-[28px] border border-slate-200 bg-white p-7 shadow-soft">
                <h3 class="text-xl font-semibold text-primary">Paket Tryout UTBK-SKB Terupdate</h3>
                <p class="mt-4 text-sm leading-6 text-muted">Latihan soal terbaru disesuaikan dengan format ujian terkini serta pembahasan lengkap.</p>
            </article>
            <article class="rounded-[28px] border border-slate-200 bg-white p-7 shadow-soft">
                <h3 class="text-xl font-semibold text-primary">Paket Tryout SKD Kedinasan Terpopuler</h3>
                <p class="mt-4 text-sm leading-6 text-muted">Persiapan semua materi SKD dengan bank soal dan simulasi ujian.</p>
            </article>
            <article class="rounded-[28px] border border-slate-200 bg-white p-7 shadow-soft">
                <h3 class="text-xl font-semibold text-primary">E-book Materi UTBK-SKB</h3>
                <p class="mt-4 text-sm leading-6 text-muted">Materi ringkas, infografis, dan strategi belajar untuk memperkuat pemahaman.</p>
            </article>
            <article class="rounded-[28px] border border-slate-200 bg-white p-7 shadow-soft">
                <h3 class="text-xl font-semibold text-primary">E-book Materi SKD Kedinasan</h3>
                <p class="mt-4 text-sm leading-6 text-muted">Rangkuman materi SKD lengkap dengan latihan soal dan jawaban terbaik.</p>
            </article>
            <article class="rounded-[28px] border border-slate-200 bg-white p-7 shadow-soft">
                <h3 class="text-xl font-semibold text-primary">Video Pembelajaran</h3>
                <p class="mt-4 text-sm leading-6 text-muted">Belajar lewat video interaktif dengan penjelasan guru profesional.</p>
            </article>
            <article class="rounded-[28px] border border-slate-200 bg-white p-7 shadow-soft">
                <h3 class="text-xl font-semibold text-primary">Event Edukatif</h3>
                <p class="mt-4 text-sm leading-6 text-muted">Webinar dan kelas khusus untuk meningkatkan motivasi dan strategi belajar.</p>
            </article>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-16 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
            <div class="space-y-6">
                <p class="text-sm font-semibold uppercase tracking-[0.35em] text-secondary">Kamu Bisa Akses Kapan Saja</p>
                <h2 class="text-3xl font-semibold text-primary sm:text-4xl">Akses mudah dengan aplikasi mobile untuk belajar setiap hari.</h2>
                <p class="max-w-xl text-base leading-8 text-muted">Akses semua kelas, materi, dan latihan kapan saja dari ponselmu. Sistem kami dirancang agar kamu tetap fokus dan selalu siap hadapi ujian.</p>
                <div class="grid gap-4 sm:max-w-md sm:grid-cols-2">
                    <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-soft">
                        <p class="text-sm font-semibold text-primary">Belajar fleksibel</p>
                        <p class="mt-2 text-sm text-muted">Dari rumah, sekolah, atau tempat les.</p>
                    </div>
                    <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-soft">
                        <p class="text-sm font-semibold text-primary">Update berkala</p>
                        <p class="mt-2 text-sm text-muted">Materi dan soal selalu terbaru.</p>
                    </div>
                </div>
            </div>
            <div class="relative mx-auto max-w-md">
                <div class="absolute -left-8 top-10 h-24 w-24 rounded-full bg-secondary/20 blur-2xl"></div>
                <div class="rounded-[40px] border border-slate-200 bg-white p-6 shadow-soft">
                    <div class="overflow-hidden rounded-[32px] bg-gradient-to-br from-[#7B6BFF] to-[#3D2CD8] p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs uppercase tracking-[0.3em] text-white/70">Studenia App</p>
                                <p class="mt-2 text-2xl font-semibold">Hello, Zafran</p>
                            </div>
                            <div class="h-12 w-12 rounded-3xl bg-white/15"></div>
                        </div>
                        <div class="mt-10 space-y-4">
                            <div class="rounded-3xl bg-[#2C2388] p-4">
                                <p class="font-semibold">UTBK - Matematika</p>
                                <p class="mt-1 text-xs text-white/70">Sesi berikutnya jam 16.00</p>
                            </div>
                            <div class="rounded-3xl bg-[#2C2388] p-4">
                                <p class="font-semibold">Tryout SKD Kedinasan</p>
                                <p class="mt-1 text-xs text-white/70">Pilih paket latianmu</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="mengapa" class="mx-auto max-w-7xl px-5 py-16 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.35em] text-secondary">Mengapa Memilih Studenia?</p>
            <h2 class="mt-4 text-3xl font-semibold text-primary sm:text-4xl">Layanan yang dirancang untuk hasil maksimal.</h2>
        </div>
        <div class="mt-12 grid gap-6 lg:grid-cols-3">
            <article class="rounded-[32px] bg-primary px-6 py-8 text-white shadow-soft">
                <span class="text-4xl font-semibold text-white/90">01</span>
                <h3 class="mt-6 text-xl font-semibold">Pembelajaran Holistik</h3>
                <p class="mt-3 text-sm leading-7 text-white/80">Modul terstruktur untuk semua jenis ujian dan materi yang mudah dipahami.</p>
            </article>
            <article class="rounded-[32px] bg-slate-900 px-6 py-8 text-white shadow-soft">
                <span class="text-4xl font-semibold text-white/90">02</span>
                <h3 class="mt-6 text-xl font-semibold">Kurasi & Support</h3>
                <p class="mt-3 text-sm leading-7 text-white/80">Dukungan mentor dan sistem yang membantu perencanaan belajar.</p>
            </article>
            <article class="rounded-[32px] bg-primary px-6 py-8 text-white shadow-soft">
                <span class="text-4xl font-semibold text-white/90">03</span>
                <h3 class="mt-6 text-xl font-semibold">Hasil Data Maksimal</h3>
                <p class="mt-3 text-sm leading-7 text-white/80">Evaluasi berkala sehingga perbaikan belajar berjalan cepat.</p>
            </article>
            <article class="rounded-[32px] bg-slate-900 px-6 py-8 text-white shadow-soft">
                <span class="text-4xl font-semibold text-white/90">04</span>
                <h3 class="mt-6 text-xl font-semibold">Fleksibel</h3>
                <p class="mt-3 text-sm leading-7 text-white/80">Akses materi dan kelas kapanpun dari perangkat apa saja.</p>
            </article>
            <article class="rounded-[32px] bg-primary px-6 py-8 text-white shadow-soft">
                <span class="text-4xl font-semibold text-white/90">05</span>
                <h3 class="mt-6 text-xl font-semibold">Update Berkala</h3>
                <p class="mt-3 text-sm leading-7 text-white/80">Konten terbaru selalu tersedia sesuai kebutuhan ujian.</p>
            </article>
            <article class="rounded-[32px] bg-slate-900 px-6 py-8 text-white shadow-soft">
                <span class="text-4xl font-semibold text-white/90">06</span>
                <h3 class="mt-6 text-xl font-semibold">Bimbingan Ahli</h3>
                <p class="mt-3 text-sm leading-7 text-white/80">Mentor dan instruktur berpengalaman mendampingi setiap langkahmu.</p>
            </article>
        </div>
    </section>

    <section class="relative mx-auto max-w-7xl px-5 py-20 lg:px-8">
        <div class="absolute left-1/2 top-0 h-44 w-44 -translate-x-1/2 rounded-full bg-accent/20 blur-3xl"></div>
        <div class="rounded-[40px] bg-[#171134] px-8 py-14 text-white shadow-soft sm:px-12">
            <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.35em] text-secondary">Wujudkan Impian Raih TOP PTN & Kedinasan</p>
                    <h2 class="mt-6 text-3xl font-semibold sm:text-4xl">Bersama Studenia, persiapanmu jadi lebih terarah dan konsisten.</h2>
                    <p class="mt-5 max-w-xl text-base leading-8 text-white/70">Materi, simulasi, dan dukungan mentor dirancang untuk membantu setiap tahap persiapan ujian kamu.</p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="/register" class="inline-flex rounded-full bg-white px-6 py-3 text-sm font-semibold text-primary transition hover:bg-slate-100">Gabung Sekarang</a>
                        <a href="#faq" class="inline-flex rounded-full border border-white/30 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Pelajari Lebih Lanjut</a>
                    </div>
                </div>
                <div class="grid gap-6 sm:grid-cols-2">
                    <div class="rounded-[32px] bg-white/10 p-7">
                        <p class="text-3xl font-semibold">216+</p>
                        <p class="mt-3 text-sm text-white/70">Pelajar sukses masuk TOP PTN</p>
                    </div>
                    <div class="rounded-[32px] bg-white/10 p-7">
                        <p class="text-3xl font-semibold">50+</p>
                        <p class="mt-3 text-sm text-white/70">Materi dan latihan terlengkap</p>
                    </div>
                    <div class="rounded-[32px] bg-white/10 p-7">
                        <p class="text-3xl font-semibold">24/7</p>
                        <p class="mt-3 text-sm text-white/70">Akses dukungan dan kelas online</p>
                    </div>
                    <div class="rounded-[32px] bg-white/10 p-7">
                        <p class="text-3xl font-semibold">100%</p>
                        <p class="mt-3 text-sm text-white/70">Konten terupdate setiap musim ujian</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="faq" class="mx-auto max-w-7xl px-5 py-16 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
            <div class="space-y-6">
                <p class="text-sm font-semibold uppercase tracking-[0.35em] text-secondary">Pertanyaan yang Sering Ditanyakan</p>
                <h2 class="text-3xl font-semibold text-primary sm:text-4xl">Semua jawaban lengkap di satu tempat.</h2>
                <div class="space-y-4">
                    <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-soft">
                        <p class="font-semibold text-primary">Apakah materi UTBK dapat diakses offline?</p>
                        <p class="mt-3 text-sm leading-7 text-muted">Materi utama dapat diakses melalui aplikasi dan beberapa ebook dapat diunduh untuk digunakan offline.</p>
                    </div>
                    <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-soft">
                        <p class="font-semibold text-primary">Bagaimana cara mendapatkan bimbingan ahli?</p>
                        <p class="mt-3 text-sm leading-7 text-muted">Kamu bisa memilih paket yang sudah mencakup sesi mentor, review tryout, dan strategi belajar personal.</p>
                    </div>
                    <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-soft">
                        <p class="font-semibold text-primary">Apakah tersedia paket untuk kedinasan?</p>
                        <p class="mt-3 text-sm leading-7 text-muted">Ya, tersedia paket khusus SKD dan materi kedinasan lengkap dengan simulasi.</p>
                    </div>
                </div>
            </div>
            <div class="relative overflow-hidden rounded-[40px] bg-[#F5F5FF] p-6 shadow-soft md:p-8">
                <div class="absolute -right-10 top-10 h-24 w-24 rounded-full bg-accent/20 blur-3xl"></div>
                <div class="relative aspect-[4/3] rounded-[36px] border border-slate-200 bg-white p-6">
                    <div class="h-full rounded-[32px] bg-gradient-to-br from-primary to-secondary p-6 text-white">
                        <div class="flex items-center justify-between">
                            <span class="rounded-full bg-white/15 px-3 py-2 text-xs uppercase tracking-[0.28em]">Success Story</span>
                            <span class="text-xs">Studenia News</span>
                        </div>
                        <div class="mt-10 space-y-4">
                            <p class="text-xl font-semibold">Selamat Lulus!</p>
                            <p class="text-sm leading-6 text-white/80">Belajar terstruktur dan dukungan penuh membantu mereka meraih hasil maksimal.</p>
                        </div>
                        <div class="mt-auto flex items-center gap-4">
                            <div class="h-12 w-12 rounded-3xl bg-white/15"></div>
                            <div>
                                <p class="text-sm font-semibold">Nadia Putri</p>
                                <p class="text-xs text-white/70">Lulus PTN dan Kedinasan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-16 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.35em] text-secondary">Studenia untuk Semua</p>
            <h2 class="mt-4 text-3xl font-semibold text-primary sm:text-4xl">Rangkaian program untuk mendukung setiap tahap persiapanmu.</h2>
        </div>
        <div class="mt-12 grid gap-6 lg:grid-cols-3">
            <article class="overflow-hidden rounded-[32px] bg-white p-8 shadow-soft">
                <span class="text-4xl font-semibold text-primary">01.</span>
                <h3 class="mt-6 text-xl font-semibold text-primary">Pra Kampus</h3>
                <p class="mt-4 text-sm leading-7 text-muted">Simulasi pembelajaran untuk persiapan dasar dan pemahaman awal sebelum ujian.</p>
            </article>
            <article class="overflow-hidden rounded-[32px] bg-secondary/10 p-8 shadow-soft">
                <span class="text-4xl font-semibold text-primary">02.</span>
                <h3 class="mt-6 text-xl font-semibold text-primary">Kuliah</h3>
                <p class="mt-4 text-sm leading-7 text-muted">Materi lanjutan dan strategi nilai terbaik untuk target jurusan favorit.</p>
            </article>
            <article class="overflow-hidden rounded-[32px] bg-[#1F1B53] p-8 text-white shadow-soft">
                <span class="text-4xl font-semibold text-white">03.</span>
                <h3 class="mt-6 text-xl font-semibold">Pasca Kampus</h3>
                <p class="mt-4 text-sm leading-7 text-white/80">Bimbingan lanjutan untuk transisi perguruan tinggi dan pengembangan karier.</p>
            </article>
        </div>
    </section>

    <footer class="border-t border-slate-200 bg-[#0F0B2B] text-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-16 lg:grid-cols-3 lg:px-8">
            <div class="space-y-4">
                <p class="text-sm font-semibold uppercase tracking-[0.35em] text-secondary">Studenia</p>
                <p class="max-w-sm text-sm leading-7 text-white/70">Platform persiapan ujian perguruan tinggi dan kedinasan dengan materi, tryout, dan dukungan ahli.</p>
            </div>
            <div class="grid gap-4 text-sm text-white/70">
                <p class="font-semibold text-white">Alamat</p>
                <p>Jl. Pendidikan No. 12, Jakarta</p>
                <p class="font-semibold text-white">Support</p>
                <p>support@studenia.id</p>
            </div>
            <div class="grid gap-4 text-sm text-white/70">
                <p class="font-semibold text-white">Ikuti Kami</p>
                <p>Instagram / Youtube / TikTok</p>
                <a href="/register" class="inline-flex rounded-full bg-white px-5 py-2 text-sm font-semibold text-primary transition hover:bg-slate-100">Daftar Sekarang</a>
            </div>
        </div>
        <div class="border-t border-white/10 px-5 py-6 text-center text-xs text-white/60">
            © 2026 Studenia. All Rights Reserved.
        </div>
    </footer>
</main>

</body>
</html>
