<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Studenia</title>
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

    <div class="relative z-10 w-full max-w-md rounded-[32px] bg-white/95 p-8 shadow-fancy backdrop-blur-xl sm:p-10">
        <div class="flex flex-col items-center text-center">
            <img src="/images/logo.png" alt="Studenia logo" class="h-20 w-auto p-2" />
            <h1 class="mt-6 text-2xl font-semibold text-slate-900">Selamat Datang!</h1>
            <p class="mt-2 text-sm text-slate-500">Silahkan login untuk melanjutkan</p>
        </div>

        <div class="mt-10 rounded-[28px] border border-slate-200 bg-surface p-5 shadow-sm">
            <div class="grid gap-3 rounded-[20px] bg-white p-2 shadow-sm sm:grid-cols-2">
                <button id="login-email-btn" type="button" class="rounded-[18px] bg-[#5B5DCF] px-4 py-3 text-sm font-semibold text-white shadow-inner transition">Email</button>
                <button id="login-wa-btn" type="button" class="rounded-[18px] bg-transparent px-4 py-3 text-sm font-semibold text-slate-500 transition hover:bg-slate-100">WhatsApp</button>
            </div>

            <form action="/dashboard" method="post" class="mt-8 space-y-5">
                <input type="hidden" name="login_method" id="login-method" value="email" />
                <div>
                    <label id="login-credential-label" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                    <div class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white px-3 py-3 shadow-sm focus-within:border-[#5B5DCF]">
                        <span id="login-credential-icon" class="text-slate-400">✉</span>
                        <input id="login-credential-input" type="email" name="credential" placeholder="masukkan email Anda" class="w-full bg-transparent text-sm text-slate-700 outline-none" />
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between">
                        <label class="text-sm font-semibold text-slate-700">Password</label>
                        <a href="#" class="text-sm font-semibold text-[#5B5DCF] hover:text-[#3A44E7]">Lupa Password?</a>
                    </div>
                    <div class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white px-3 py-3 shadow-sm focus-within:border-[#5B5DCF]">
                        <span class="text-slate-400">🔒</span>
                        <input type="password" name="password" placeholder="masukkan password Anda" class="w-full bg-transparent text-sm text-slate-700 outline-none" />
                        <button type="button" class="text-slate-400">👁</button>
                    </div>
                </div>
                <div class="flex items-center gap-3 text-sm text-slate-600">
                    <label class="inline-flex cursor-pointer items-center gap-2">
                        <input type="checkbox" class="h-4 w-4 rounded border-slate-300 text-[#5B5DCF] focus:ring-[#5B5DCF]" />
                        Ingat saya
                    </label>
                </div>
                <button type="submit" class="w-full rounded-3xl bg-[#5B5DCF] px-5 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-[#3A44E7]">Masuk →</button>
            </form>
        </div>

        <p class="mt-6 text-center text-sm text-slate-500">Belum punya akun? <a href="/register" class="font-semibold text-[#5B5DCF] hover:text-[#3A44E7]">Daftar Sekarang</a></p>
    </div>

    <a href="https://wa.me/6281234567890" class="absolute bottom-8 right-8 inline-flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg transition hover:scale-105">
        <span class="text-2xl">☎</span>
    </a>
</main>

<script>
    const emailBtn = document.getElementById('login-email-btn');
    const waBtn = document.getElementById('login-wa-btn');
    const methodInput = document.getElementById('login-method');
    const label = document.getElementById('login-credential-label');
    const icon = document.getElementById('login-credential-icon');
    const credentialInput = document.getElementById('login-credential-input');

    function setLoginMode(mode) {
        if (mode === 'whatsapp') {
            emailBtn.classList.remove('bg-[#5B5DCF]', 'text-white', 'shadow-inner');
            emailBtn.classList.add('bg-transparent', 'text-slate-500');
            waBtn.classList.remove('bg-transparent', 'text-slate-500');
            waBtn.classList.add('bg-[#5B5DCF]', 'text-white', 'shadow-inner');
            label.textContent = 'WhatsApp';
            icon.textContent = '📱';
            credentialInput.type = 'tel';
            credentialInput.name = 'credential';
            credentialInput.placeholder = 'masukkan nomor WhatsApp Anda';
            methodInput.value = 'whatsapp';
        } else {
            waBtn.classList.remove('bg-[#5B5DCF]', 'text-white', 'shadow-inner');
            waBtn.classList.add('bg-transparent', 'text-slate-500');
            emailBtn.classList.remove('bg-transparent', 'text-slate-500');
            emailBtn.classList.add('bg-[#5B5DCF]', 'text-white', 'shadow-inner');
            label.textContent = 'Email';
            icon.textContent = '✉';
            credentialInput.type = 'email';
            credentialInput.name = 'credential';
            credentialInput.placeholder = 'masukkan email Anda';
            methodInput.value = 'email';
        }
        credentialInput.focus();
    }

    emailBtn.addEventListener('click', () => setLoginMode('email'));
    waBtn.addEventListener('click', () => setLoginMode('whatsapp'));
</script>
</body>
</html>
