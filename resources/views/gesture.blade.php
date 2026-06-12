<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kamus Gesture - Glovia</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F9FAFB; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .bento-grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 16px; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; height: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e1ed; border-radius: 10px; }
        .alphabet-nav { scrollbar-width: none; }
        .alphabet-nav::-webkit-scrollbar { display: none; }
        @keyframes reveal { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .reveal-anim { animation: reveal 0.6s ease-out forwards; opacity: 0; }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#004AD8", success: "#10B981", background: "#F9FAFB",
                        surface: "#FFFFFF", border: "#E5E7EB", textSecondary: "#6B7280",
                        "primary-container": "#dce1ff", "on-primary-container": "#c2cdff",
                        "secondary-container": "#dbe3f0", "on-secondary-container": "#5d6570",
                        "error": "#ba1a1a", "error-container": "#ffdad6",
                        "outline": "#737686", "surface-bright": "#faf8ff",
                        "on-surface": "#191b23", "on-surface-variant": "#434655",
                    },
                    fontFamily: { 'inter': ['Inter'] }
                }
            }
        }
    </script>
</head>
<body class="text-on-surface">
    <!-- Sidebar -->
    @include('partials.sidebar', ['activeMenu' => 'gesture'])

    <!-- TopAppBar -->
    <header class="fixed top-0 right-0 w-[calc(100%-16rem)] h-16 bg-surface border-b border-border flex justify-between items-center px-6 z-40">
        <div class="flex items-center gap-4 flex-1">
            <div class="relative w-full max-w-md hover:shadow-sm">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
                <input class="w-full h-10 pl-10 pr-4 bg-background border border-outline-variant rounded-lg font-body-md text-body-md focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary" placeholder="Cari gesture (contoh: Halo, Terima Kasih)..." type="text">
            </div>
        </div>
        <div class="flex items-center gap-2"></div>
    </header>

    <!-- Main Content Area -->
    <main class="ml-64 mt-16 p-6">
        <div class="flex justify-between items-end mb-10 mt-4">
            <div>
                <h2 class="text-2xl font-bold text-on-surface">Kamus Gesture</h2>
                <p class="text-body-md text-secondary mt-1">Pelajari ribuan bahasa isyarat melalui perpustakaan visual kami yang terkurasi.</p>
            </div>
            <div class="flex gap-2">
                <span class="px-3 py-1 bg-success/10 text-success rounded-full text-label-sm font-bold flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-success"></span>
                    Sistem Aktif
                </span>
            </div>
        </div>

        <div class="bento-grid">
            <!-- Alphabet Quick-Nav -->
            <div class="col-span-12 bg-surface border border-border rounded-2xl p-3 flex items-center gap-3 alphabet-nav overflow-x-auto">
                <span class="text-label-md font-bold text-secondary px-3 shrink-0">A-Z</span>
                <div class="flex gap-1">
                    @php $letters = str_split('ABCDEFGHIJKLMNOPQRSTUVWXYZ'); @endphp
                    @foreach($letters as $letter)
                        <button class="w-9 h-9 flex items-center justify-center rounded-lg text-label-md font-bold text-on-surface-variant hover:bg-secondary-container hover:text-on-secondary-container transition-all">{{ $letter }}</button>
                    @endforeach
                </div>
            </div>

            <!-- Library Grid -->
            <div class="col-span-12">
                <div class="flex items-center justify-between mb-6 mt-8">
                    <h4 class="font-headline-sm text-headline-sm text-on-surface">Library Gesture: <span class="text-primary">Abjad</span></h4>
                    <div class="flex items-center gap-2">
                        <span class="text-label-md text-secondary">Urutkan:</span>
                        <select class="bg-transparent border-none text-label-md font-bold text-primary focus:ring-0 cursor-pointer">
                            <option>A - Z</option>
                            <option>Terpopuler</option>
                            <option>Baru Ditambahkan</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                    @php
                        $signs = [
                            ['title' => 'Apel', 'cat' => 'Abjad', 'letter' => 'A', 'img' => 'https://images.unsplash.com/photo-1516733968668-dbdce39c46ef?w=400&h=400&fit=crop'],
                            ['title' => 'Buku', 'cat' => 'Abjad', 'letter' => 'B', 'img' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=400&h=400&fit=crop'],
                            ['title' => 'Cinta', 'cat' => 'Abjad', 'letter' => 'C', 'img' => 'https://images.unsplash.com/photo-1518199266791-5375a83190b7?w=400&h=400&fit=crop'],
                            ['title' => 'Duduk', 'cat' => 'Abjad', 'letter' => 'D', 'img' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400&h=400&fit=crop'],
                            ['title' => 'Esok', 'cat' => 'Abjad', 'letter' => 'E', 'img' => 'https://images.unsplash.com/photo-1495360010541-f48722b34f7d?w=400&h=400&fit=crop'],
                            ['title' => 'Halo', 'cat' => 'Salam', 'letter' => null, 'img' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&h=400&fit=crop'],
                            ['title' => 'Siapa', 'cat' => 'Kata Tanya', 'letter' => null, 'img' => 'https://images.unsplash.com/photo-1516534775068-ba3e84529573?w=400&h=400&fit=crop'],
                            ['title' => 'Makan', 'cat' => 'Kata Kerja', 'letter' => null, 'img' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=400&h=400&fit=crop'],
                            ['title' => 'Tolong', 'cat' => 'Darurat', 'letter' => null, 'img' => 'https://images.unsplash.com/photo-1516585427167-9f4af9627e6c?w=400&h=400&fit=crop'],
                            ['title' => 'Maaf', 'cat' => 'Salam', 'letter' => null, 'img' => 'https://images.unsplash.com/photo-1501386761578-eac5c94b800a?w=400&h=400&fit=crop'],
                        ];
                        $displaySigns = array_merge($signs, $signs);
                    @endphp
                    @foreach($displaySigns as $index => $item)
                        <div class="reveal-anim bg-surface border border-border rounded-2xl overflow-hidden hover:shadow-lg hover:scale-[1.02] transition-all duration-300 flex flex-col group cursor-pointer" style="animation-delay: {{ ($index % 10) * 0.05 }}s">
                            <div class="aspect-square bg-surface-container-low relative overflow-hidden">
                                <img src="{{ $item['img'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                @if($item['letter'])
                                    <div class="absolute top-3 left-3 px-2.5 py-1 bg-white/95 backdrop-blur-sm rounded-lg text-label-sm font-bold text-primary border border-border shadow-sm z-10">{{ $item['letter'] }}</div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </div>
                            <div class="p-5">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h5 class="font-bold text-on-surface text-body-md group-hover:text-primary transition-colors">{{ $item['title'] }}</h5>
                                        <p class="text-label-md text-secondary mt-0.5">{{ $item['cat'] }}</p>
                                    </div>
                                    <button class="text-outline hover:text-error transition-all transform hover:scale-125 p-1">
                                        <span class="material-symbols-outlined text-[20px]">favorite</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-14 mb-8 flex justify-center">
                    <button class="px-10 h-12 border-2 border-primary text-primary font-bold rounded-xl hover:bg-primary hover:text-white transition-all active:scale-95 shadow-sm">Tampilkan Lebih Banyak</button>
                </div>
            </div>
        </div>
    </main>

    <script>
        const alphabetBtns = document.querySelectorAll('.alphabet-nav button');
        alphabetBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                alphabetBtns.forEach(b => b.classList.remove('bg-secondary-container', 'text-on-secondary-container'));
                btn.classList.add('bg-secondary-container', 'text-on-secondary-container');
                const cards = document.querySelectorAll('.reveal-anim');
                cards.forEach((card, i) => {
                    card.style.animation = 'none';
                    card.offsetHeight;
                    card.style.animation = `reveal 0.6s ease-out forwards ${ (i % 10) * 0.05 }s`;
                });
            });
        });
    </script>
</body>
</html>