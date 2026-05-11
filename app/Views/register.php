<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun | Studenia</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#5B5DCF',
                        accent: '#3AD24D',
                        surface: '#F3F3FF',
                        surface2: '#EFEFFF',
                        text: '#1F1B4C',
                        muted: '#7778A5'
                    },
                    boxShadow: {
                        fancy: '0 35px 80px rgba(51, 41, 132, 0.2)'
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
            background: linear-gradient(135deg, #5660F4 0%, #634ECA 45%, #6D5DD7 100%);
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#5660F4] via-[#6750D8] to-[#7B4CF1] text-slate-900">
<main class="relative flex min-h-screen items-center justify-center px-4 py-16 sm:px-6 lg:px-8">
    <div class="pointer-events-none absolute top-0 left-1/2 h-48 w-48 -translate-x-1/2 rounded-full bg-white/15 blur-3xl"></div>
    <div class="pointer-events-none absolute right-10 top-24 h-32 w-32 rounded-full bg-[#3AD24D]/20 blur-3xl"></div>
    <div class="pointer-events-none absolute left-10 bottom-20 h-28 w-28 rounded-full bg-[#FFFFFF]/15 blur-3xl"></div>

    <div class="relative z-10 w-full max-w-2xl rounded-[32px] bg-white/95 p-8 shadow-fancy backdrop-blur-xl sm:p-12">
        <div class="flex flex-col items-center text-center">
            <svg class="h-24 w-24" viewBox="0 0 120 120" fill="none">
                <circle cx="60" cy="35" r="8" fill="#FF6B6B"/>
                <circle cx="75" cy="45" r="8" fill="#FFD93D"/>
                <circle cx="80" cy="62" r="8" fill="#6BCB77"/>
                <circle cx="70" cy="78" r="8" fill="#4D96FF"/>
                <circle cx="50" cy="82" r="8" fill="#A78BFA"/>
                <circle cx="30" cy="78" r="8" fill="#F472B6"/>
                <circle cx="20" cy="62" r="8" fill="#FF8C42"/>
                <circle cx="25" cy="45" r="8" fill="#667EEA"/>
                <circle cx="40" cy="35" r="8" fill="#FF6B6B"/>
                <circle cx="60" cy="60" r="5" fill="#1F1B4C"/>
                <path d="M60 60 L60 110 M40 95 L80 95 M45 100 L75 100 M50 105 L70 105" stroke="#1F1B4C" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <p class="mt-4 text-sm font-semibold text-slate-500">studenia.id</p>
            <h1 class="mt-4 text-2xl font-semibold text-slate-900">Daftar Akun Baru</h1>
            <p class="mt-2 text-3xl font-bold text-slate-900">Studenia</p>
            <p class="mt-3 text-sm text-slate-500">isi data diri Anda untuk memulai</p>
        </div>

        <form action="/dashboard" method="post" class="mt-10 space-y-5">
            <div class="grid gap-5 lg:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">WhatsApp</label>
                    <div class="flex items-center gap-2 rounded-3xl border border-slate-200 bg-white px-4 py-3 shadow-sm focus-within:border-[#5B5DCF]">
                        <span class="font-semibold text-slate-600">+62</span>
                        <input type="tel" name="phone" placeholder="813xxxxxxxx" class="w-full bg-transparent text-sm text-slate-700 outline-none" />
                    </div>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Nama Lengkap</label>
                    <div class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white px-3 py-3 shadow-sm focus-within:border-[#5B5DCF]">
                        <span class="text-slate-400">👤</span>
                        <input type="text" name="fullname" placeholder="Masukkan nama lengkap" class="w-full bg-transparent text-sm text-slate-700 outline-none" />
                    </div>
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                <div class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white px-3 py-3 shadow-sm focus-within:border-[#5B5DCF]">
                    <span class="text-slate-400">✉</span>
                    <input type="email" name="email" placeholder="masukkan email Anda" class="w-full bg-transparent text-sm text-slate-700 outline-none" />
                </div>
            </div>

            <div class="grid gap-5 lg:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
                    <div class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white px-3 py-3 shadow-sm focus-within:border-[#5B5DCF]">
                        <span class="text-slate-400">🔒</span>
                        <input type="password" name="password" placeholder="Minimal 7 karakter" class="w-full bg-transparent text-sm text-slate-700 outline-none" />
                        <button type="button" class="text-slate-400 hover:text-slate-600">👁</button>
                    </div>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Konfirmasi Password</label>
                    <div class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white px-3 py-3 shadow-sm focus-within:border-[#5B5DCF]">
                        <span class="text-slate-400">🔒</span>
                        <input type="password" name="confirm_password" placeholder="Ulangi password" class="w-full bg-transparent text-sm text-slate-700 outline-none" />
                        <button type="button" class="text-slate-400 hover:text-slate-600">👁</button>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full rounded-3xl bg-gradient-to-r from-[#6E56DB] to-[#7B68EE] px-5 py-3 text-sm font-semibold text-white shadow-lg transition hover:shadow-xl">Lengkapi data →</button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">Sudah punya akun? <a href="/login" class="font-semibold text-[#5B5DCF] hover:text-[#3A44E7]">Masuk</a></p>
    </div>

    <a href="https://wa.me/6281234567890" class="absolute bottom-8 right-8 inline-flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg transition hover:scale-105">
        <span class="text-2xl">💬</span>
    </a>
</main>
</body>
</html>
