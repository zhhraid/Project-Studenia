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
            <?php
            $uri = service('uri');
            $segment = $uri->getSegment(2); // Get the second segment after /dashboard

            switch ($segment) {
                case 'tryout-utbk':
                    echo view('dashboard/tryout-utbk');
                    break;
                case 'utbk-2025':
                    echo view('dashboard/utbk-2025');
                    break;
                case 'skd-2025':
                    echo view('dashboard/skd-2025');
                    break;
                case 'simak-ui-2025':
                    echo view('dashboard/simak-ui-2025');
                    break;
                case 'stan-2025':
                    echo view('dashboard/stan-2025');
                    break;
                case 'uka-2-dtps':
                    echo view('dashboard/uka-2-dtps');
                    break;
                case 'pembahasan-usm':
                    echo view('dashboard/pembahasan-usm');
                    break;
                case 'lha-2023':
                    echo view('dashboard/lha-2023');
                    break;
                case 'challenge':
                    echo view('dashboard/challenge');
                    break;
                default:
                    echo view('dashboard/home');
                    break;
            }
            ?>
        </div>
    </main>
</div>
</body>
</html>
