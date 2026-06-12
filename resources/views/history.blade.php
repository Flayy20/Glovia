<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Terjemahan - Glovia</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .bento-card { background-color: #FFFFFF; border: 1px solid #E5E7EB; border-radius: 16px; transition: all 150ms ease-in-out; }
        @keyframes fadeInSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-entrance { animation: fadeInSlideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        .history-item-hover:hover { background-color: #F3F4F6; box-shadow: inset 4px 0 0 0 #0036a3; }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#0036a3", success: "#10B981", background: "#F9FAFB",
                        surface: "#FFFFFF", border: "#E5E7EB", textSecondary: "#6B7280",
                        "primary-container": "#dce1ff", "on-primary-container": "#c2cdff",
                        "secondary-container": "#dbe3f0", "on-secondary-container": "#5d6570",
                        "error": "#ba1a1a", "error-container": "#ffdad6",
                        "outline": "#737686", "surface-bright": "#faf8ff",
                    },
                    fontFamily: { 'inter': ['Inter'] }
                }
            }
        }
    </script>
</head>
<body class="bg-background font-inter">
    <!-- Sidebar -->
    @include('partials.sidebar', ['activeMenu' => 'riwayat'])

    <!-- Main Content -->
    <main class="ml-64 min-h-screen flex flex-col">
        <header class="sticky top-0 w-full h-16 bg-surface border-b border-border flex justify-between items-center px-6 z-40">
            <h2 class="font-headline-sm text-primary font-bold">Riwayat Terjemahan</h2>
            <div class="flex items-center gap-4">
                <button class="material-symbols-outlined p-2 hover:bg-gray-100 rounded-full transition-all">settings</button>
            </div>
        </header>

        <div class="p-6 grid grid-cols-10 gap-4 flex-grow">
            <!-- Statistics Card -->
            <section class="col-span-10 bento-card p-6 flex items-center justify-between animate-entrance" style="animation-delay: 0.1s">
                <div class="flex flex-col gap-1">
                    <span class="text-textSecondary text-xs uppercase tracking-wider">Total Terjemahan Hari Ini</span>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-bold text-primary">124</span>
                        <span class="text-success text-xs flex items-center">
                            <span class="material-symbols-outlined text-[14px]">arrow_upward</span> 12%
                        </span>
                    </div>
                </div>
                <div class="w-px h-12 bg-border"></div>
                <div class="flex flex-col gap-1">
                    <span class="text-textSecondary text-xs uppercase tracking-wider">Rata-rata Durasi Sesi</span>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-bold text-on-surface">14:20</span>
                        <span class="text-textSecondary text-xs">menit</span>
                    </div>
                </div>
                <div class="w-px h-12 bg-border"></div>
                <div class="flex flex-col gap-1">
                    <span class="text-textSecondary text-xs uppercase tracking-wider">Akurasi AI</span>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-bold text-primary">98.4%</span>
                        <span class="text-success text-xs">Optimal</span>
                    </div>
                </div>
            </section>

            <!-- Translation List -->
            <section class="col-span-10 lg:col-span-7 bento-card flex flex-col overflow-hidden animate-entrance" style="animation-delay: 0.2s">
                <div class="p-6 border-b border-border flex justify-between items-center bg-surface-bright">
                    <h3 class="font-headline-sm font-semibold">Aktivitas Terkini</h3>
                </div>
                <div class="overflow-y-auto max-h-[600px] divide-y divide-border">
                    <!-- Item 1 -->
                    <div class="p-6 flex items-center justify-between transition-all duration-200 group cursor-pointer history-item-hover animate-entrance" style="animation-delay: 0.3s">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container">
                                <span class="material-symbols-outlined">front_hand</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-body-md font-semibold text-on-surface">"Terima kasih atas bantuannya"</span>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-xs text-textSecondary">09:45 AM</span>
                                    <span class="w-1 h-1 bg-border rounded-full"></span>
                                    <span class="text-xs text-primary font-semibold">BISINDO → Teks</span>
                                </div>
                            </div>
                        </div>
                        <button class="p-2 text-error hover:bg-error-container rounded-lg transition-all opacity-0 group-hover:opacity-100">
                            <span class="material-symbols-outlined">delete</span>
                        </button>
                    </div>
                    <!-- Item 2 -->
                    <div class="p-6 flex items-center justify-between transition-all duration-200 group cursor-pointer history-item-hover animate-entrance" style="animation-delay: 0.4s">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center text-on-secondary-container">
                                <span class="material-symbols-outlined">keyboard</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-body-md font-semibold text-on-surface">"Bagaimana kabar Anda hari ini?"</span>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-xs text-textSecondary">08:12 AM</span>
                                    <span class="w-1 h-1 bg-border rounded-full"></span>
                                    <span class="text-xs text-secondary font-semibold">Teks → Gesture</span>
                                </div>
                            </div>
                        </div>
                        <button class="p-2 text-error hover:bg-error-container rounded-lg transition-all opacity-0 group-hover:opacity-100">
                            <span class="material-symbols-outlined">delete</span>
                        </button>
                    </div>
                    <!-- Item 3 -->
                    <div class="p-6 flex items-center justify-between transition-all duration-200 group cursor-pointer history-item-hover animate-entrance" style="animation-delay: 0.5s">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container">
                                <span class="material-symbols-outlined">front_hand</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-body-md font-semibold text-on-surface">"Senang bertemu dengan Anda"</span>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-xs text-textSecondary">Kemarin, 19:30</span>
                                    <span class="w-1 h-1 bg-border rounded-full"></span>
                                    <span class="text-xs text-primary font-semibold">SIBI → Teks</span>
                                </div>
                            </div>
                        </div>
                        <button class="p-2 text-error hover:bg-error-container rounded-lg transition-all opacity-0 group-hover:opacity-100">
                            <span class="material-symbols-outlined">delete</span>
                        </button>
                    </div>
                    <!-- Item 4 -->
                    <div class="p-6 flex items-center justify-between transition-all duration-200 group cursor-pointer history-item-hover animate-entrance" style="animation-delay: 0.6s">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center text-on-secondary-container">
                                <span class="material-symbols-outlined">record_voice_over</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-body-md font-semibold text-on-surface">"Bisa tolong ulangi?"</span>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-xs text-textSecondary">Kemarin, 15:20</span>
                                    <span class="w-1 h-1 bg-border rounded-full"></span>
                                    <span class="text-xs text-secondary font-semibold">Suara → Teks</span>
                                </div>
                            </div>
                        </div>
                        <button class="p-2 text-error hover:bg-error-container rounded-lg transition-all opacity-0 group-hover:opacity-100">
                            <span class="material-symbols-outlined">delete</span>
                        </button>
                    </div>
                </div>
            </section>

            <!-- Filters & Search -->
            <section class="col-span-10 lg:col-span-3 bento-card p-6 flex flex-col gap-6 animate-entrance" style="animation-delay: 0.25s">
                <div>
                    <h3 class="font-headline-sm font-semibold mb-4">Cari &amp; Filter</h3>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-textSecondary text-[20px]">search</span>
                        <input class="w-full pl-10 pr-4 py-3 bg-surface border border-border rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent outline-none text-sm transition-all" placeholder="Cari terjemahan..." type="text">
                    </div>
                </div>
                <div class="flex flex-col gap-4">
                    <span class="text-xs text-textSecondary uppercase tracking-widest">Kategori</span>
                    <div class="flex flex-col gap-3">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input class="w-5 h-5 rounded border-border text-primary focus:ring-primary" type="checkbox">
                            <span class="text-sm group-hover:text-primary transition-colors">Penting</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input checked class="w-5 h-5 rounded border-border text-primary focus:ring-primary" type="checkbox">
                            <span class="text-sm group-hover:text-primary transition-colors">Umum</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input class="w-5 h-5 rounded border-border text-primary focus:ring-primary" type="checkbox">
                            <span class="text-sm group-hover:text-primary transition-colors">Pekerjaan</span>
                        </label>
                    </div>
                </div>
                <div class="flex flex-col gap-4">
                    <span class="text-xs text-textSecondary uppercase tracking-widest">Rentang Waktu</span>
                    <select class="w-full px-4 py-3 bg-surface border border-border rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary appearance-none">
                        <option>7 Hari Terakhir</option>
                        <option>30 Hari Terakhir</option>
                        <option>Tahun Ini</option>
                        <option>Pilih Tanggal...</option>
                    </select>
                </div>
                <button class="w-full bg-secondary-container text-on-secondary-container py-3 rounded-lg text-xs font-medium hover:bg-gray-300 transition-colors mt-auto">Reset Filter</button>
            </section>

            <!-- Weekly Summary -->
            <section class="col-span-10 bento-card p-6 flex flex-col gap-4 animate-entrance" style="animation-delay: 0.35s">
                <div class="flex justify-between items-center">
                    <h3 class="font-headline-sm font-semibold">Ringkasan Mingguan</h3>
                    <span class="text-xs text-textSecondary">Sen, 12 Okt - Min, 18 Okt</span>
                </div>
                <div class="h-32 w-full mt-4 flex items-end justify-between px-2 gap-4">
                    <div class="flex-grow h-full relative group"><div class="absolute bottom-0 w-full bg-primary-container rounded-t-lg transition-all group-hover:bg-primary" style="height: 40%"></div><span class="absolute -bottom-6 left-1/2 -translate-x-1/2 text-xs text-textSecondary">S</span></div>
                    <div class="flex-grow h-full relative group"><div class="absolute bottom-0 w-full bg-primary-container rounded-t-lg transition-all group-hover:bg-primary" style="height: 60%"></div><span class="absolute -bottom-6 left-1/2 -translate-x-1/2 text-xs text-textSecondary">S</span></div>
                    <div class="flex-grow h-full relative group"><div class="absolute bottom-0 w-full bg-primary rounded-t-lg transition-all" style="height: 85%"></div><span class="absolute -bottom-6 left-1/2 -translate-x-1/2 text-xs text-textSecondary">R</span></div>
                    <div class="flex-grow h-full relative group"><div class="absolute bottom-0 w-full bg-primary-container rounded-t-lg transition-all group-hover:bg-primary" style="height: 55%"></div><span class="absolute -bottom-6 left-1/2 -translate-x-1/2 text-xs text-textSecondary">K</span></div>
                    <div class="flex-grow h-full relative group"><div class="absolute bottom-0 w-full bg-primary-container rounded-t-lg transition-all group-hover:bg-primary" style="height: 70%"></div><span class="absolute -bottom-6 left-1/2 -translate-x-1/2 text-xs text-textSecondary">J</span></div>
                    <div class="flex-grow h-full relative group"><div class="absolute bottom-0 w-full bg-primary-container rounded-t-lg transition-all group-hover:bg-primary" style="height: 45%"></div><span class="absolute -bottom-6 left-1/2 -translate-x-1/2 text-xs text-textSecondary">S</span></div>
                    <div class="flex-grow h-full relative group"><div class="absolute bottom-0 w-full bg-primary-container rounded-t-lg transition-all group-hover:bg-primary" style="height: 30%"></div><span class="absolute -bottom-6 left-1/2 -translate-x-1/2 text-xs text-textSecondary">M</span></div>
                </div>
                <div class="h-6"></div>
            </section>
        </div>
    </main>

    <script>
        document.querySelectorAll('.bento-card').forEach(card => {
            card.addEventListener('mousedown', () => card.style.transform = 'scale(0.995)');
            card.addEventListener('mouseup', () => card.style.transform = 'scale(1)');
        });
        const searchInput = document.querySelector('input[type="text"]');
        if (searchInput) {
            searchInput.addEventListener('focus', () => searchInput.parentElement.classList.add('ring-2', 'ring-primary/20'));
            searchInput.addEventListener('blur', () => searchInput.parentElement.classList.remove('ring-2', 'ring-primary/20'));
        }
    </script>
</body>
</html>