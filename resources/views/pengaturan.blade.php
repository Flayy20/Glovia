<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - Glovia</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "surface-variant": "#e2e1ed",
                        "on-secondary": "#ffffff",
                        "success": "#10B981",
                        "error-container": "#ffdad6",
                        "on-primary-fixed": "#00164f",
                        "on-error": "#ffffff",
                        "primary-container": "#004ad8",
                        "primary-fixed": "#dce1ff",
                        "surface-bright": "#faf8ff",
                        "tertiary": "#7c2000",
                        "surface-container-high": "#e7e7f3",
                        "surface": "#FFFFFF",
                        "secondary-fixed": "#dbe3f0",
                        "on-primary": "#ffffff",
                        "on-tertiary-fixed-variant": "#862300",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-fixed-variant": "#003bb0",
                        "secondary-fixed-dim": "#bfc7d4",
                        "background": "#F9FAFB",
                        "tertiary-container": "#a52d00",
                        "secondary-container": "#dbe3f0",
                        "on-secondary-fixed-variant": "#3f4752",
                        "surface-tint": "#1351de",
                        "on-secondary-fixed": "#141c25",
                        "secondary": "#575f6a",
                        "tertiary-fixed-dim": "#ffb59f",
                        "on-secondary-container": "#5d6570",
                        "inverse-on-surface": "#f0f0fc",
                        "on-surface-variant": "#434655",
                        "on-tertiary-fixed": "#3a0a00",
                        "tertiary-fixed": "#ffdbd1",
                        "on-primary-container": "#c2cdff",
                        "outline-variant": "#c3c5d7",
                        "on-tertiary": "#ffffff",
                        "surface-dim": "#d9d9e5",
                        "primary": "#0036a3",
                        "on-background": "#191b23",
                        "outline": "#737686",
                        "error": "#ba1a1a",
                        "on-error-container": "#93000a",
                        "inverse-primary": "#b6c4ff",
                        "on-surface": "#191b23",
                        "surface-container-highest": "#e2e1ed",
                        "primary-fixed-dim": "#b6c4ff",
                        "on-tertiary-container": "#ffc1b0",
                        "surface-container": "#ededf9",
                        "text-secondary": "#6B7280",
                        "text-primary": "#111827",
                        "surface-container-low": "#f3f2ff",
                        "inverse-surface": "#2e3039",
                        "border": "#E5E7EB"
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },
                    spacing: {
                        "margin-page": "24px",
                        "gap-grid": "16px",
                        "base": "8px",
                        "padding-card": "24px",
                        "touch-target": "44px"
                    },
                    fontFamily: {
                        "label-md": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "headline-sm": ["Inter"],
                        "label-sm": ["Inter"]
                    },
                    fontSize: {
                        "label-md": ["12px", {"lineHeight": "16px", "fontWeight": "500"}],
                        "body-md": ["14px", {"lineHeight": "21px", "fontWeight": "400"}],
                        "headline-lg": ["24px", {"lineHeight": "32px", "fontWeight": "700"}],
                        "headline-sm": ["18px", {"lineHeight": "24px", "fontWeight": "600"}],
                        "label-sm": ["11px", {"lineHeight": "14px", "letterSpacing": "0.02em", "fontWeight": "600"}]
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        body {
            background-color: #F9FAFB;
            font-family: 'Inter', sans-serif;
            color: #191B23;
        }
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 16px;
        }
        input[type="range"] {
            -webkit-appearance: none;
            width: 100%;
            height: 6px;
            background: #dbe3f0;
            border-radius: 5px;
            outline: none;
        }
        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 18px;
            height: 18px;
            background: #004ad8;
            cursor: pointer;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.15s ease;
        }
        input[type="range"]::-webkit-slider-thumb:hover {
            transform: scale(1.1);
        }
        .toggle-checkbox:checked + .toggle-label {
            background-color: #004ad8;
        }
        .toggle-checkbox:checked + .toggle-label .toggle-dot {
            transform: translateX(100%);
        }
        .settings-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .settings-card:hover {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
        }
        .fade-in-section {
            animation: fadeIn 0.5s ease forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="flex min-h-screen">
    <!-- Sidebar reusable dengan activeMenu = 'pengaturan' -->
    @include('partials.sidebar', ['activeMenu' => 'pengaturan'])

    <!-- Main Content -->
    <main class="ml-64 flex-1 p-6">
        <!-- Top App Bar -->
        <header class="flex justify-between items-center top-0 mb-10 py-4">
            <div>
                <h2 class="text-2xl font-bold text-text-primary">Pengaturan</h2>
                <p class="text-xs text-secondary">Kelola preferensi aplikasi Anda</p>
            </div>
            <div class="flex items-center gap-4">
                <button class="p-2 text-secondary hover:bg-surface-variant rounded-full transition-colors"></button>
                <button class="p-2 text-secondary hover:bg-surface-variant rounded-full transition-colors"></button>
            </div>
        </header>

        <div class="max-w-6xl mx-auto">
            <div class="bento-grid fade-in-section">
                <!-- Aksesibilitas Card -->
                <section class="settings-card col-span-12 lg:col-span-6 bg-white p-6 rounded-xl border border-border hover:scale-[1.01] flex flex-col">
                    <h3 class="font-headline-sm text-headline-sm mb-6 flex items-center gap-2 text-on-surface">
                        <span class="material-symbols-outlined text-primary">accessibility_new</span>
                        Aksesibilitas
                    </h3>
                    <div class="flex flex-col gap-8 flex-1">
                        <!-- Dark Mode Toggle -->
                        <div class="group flex items-center justify-between p-2 -m-2 rounded-lg hover:bg-surface-container-low transition-colors duration-200">
                            <div>
                                <p class="font-body-md text-body-md font-semibold text-on-surface">Mode Gelap</p>
                                <p class="font-label-sm text-label-sm text-secondary">Gunakan tampilan visual yang lebih gelap.</p>
                            </div>
                            <div class="relative inline-block w-12 h-6 transition duration-200 ease-in-out">
                                <input class="toggle-checkbox absolute block w-0 h-0 opacity-0 cursor-pointer" id="dark-mode" type="checkbox">
                                <label class="toggle-label block overflow-hidden h-6 rounded-full bg-secondary-fixed cursor-pointer transition-colors duration-200" for="dark-mode">
                                    <span class="toggle-dot block w-4 h-4 mt-1 ml-1 bg-white rounded-full transition-transform duration-200 ease-in-out shadow-sm"></span>
                                </label>
                            </div>
                        </div>
                        <!-- High Contrast Toggle -->
                        <div class="group flex items-center justify-between p-2 -m-2 rounded-lg hover:bg-surface-container-low transition-colors duration-200">
                            <div>
                                <p class="font-body-md text-body-md font-semibold text-on-surface">Mode Kontras Tinggi</p>
                                <p class="font-label-sm text-label-sm text-secondary">Tingkatkan visibilitas teks dan elemen.</p>
                            </div>
                            <div class="relative inline-block w-12 h-6 transition duration-200 ease-in-out">
                                <input class="toggle-checkbox absolute block w-0 h-0 opacity-0 cursor-pointer" id="high-contrast" type="checkbox">
                                <label class="toggle-label block overflow-hidden h-6 rounded-full bg-secondary-fixed cursor-pointer transition-colors duration-200" for="high-contrast">
                                    <span class="toggle-dot block w-4 h-4 mt-1 ml-1 bg-white rounded-full transition-transform duration-200 ease-in-out shadow-sm"></span>
                                </label>
                            </div>
                        </div>
                        <!-- Font Size Slider -->
                        <div class="flex flex-col gap-3 p-2 -m-2 rounded-lg hover:bg-surface-container-low transition-colors duration-200">
                            <div class="flex justify-between">
                                <p class="font-body-md text-body-md font-semibold text-on-surface">Ukuran Font</p>
                                <span class="font-label-md text-label-md text-primary font-bold" id="font-size-label">Sedang</span>
                            </div>
                            <input id="font-size-slider" max="3" min="1" step="1" type="range" value="2">
                            <div class="flex justify-between font-label-sm text-label-sm text-secondary px-1">
                                <span>Kecil</span>
                                <span>Sedang</span>
                                <span>Besar</span>
                            </div>
                        </div>
                        <!-- Reduced Motion Toggle -->
                        <div class="group flex items-center justify-between p-2 -m-2 rounded-lg hover:bg-surface-container-low transition-colors duration-200">
                            <div>
                                <p class="font-body-md text-body-md font-semibold text-on-surface">Kurangi Efek Gerak</p>
                                <p class="font-label-sm text-label-sm text-secondary">Nonaktifkan animasi transisi UI.</p>
                            </div>
                            <div class="relative inline-block w-12 h-6 transition duration-200 ease-in-out">
                                <input class="toggle-checkbox absolute block w-0 h-0 opacity-0 cursor-pointer" id="reduced-motion" type="checkbox">
                                <label class="toggle-label block overflow-hidden h-6 rounded-full bg-secondary-fixed cursor-pointer transition-colors duration-200" for="reduced-motion">
                                    <span class="toggle-dot block w-4 h-4 mt-1 ml-1 bg-white rounded-full transition-transform duration-200 ease-in-out shadow-sm"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Preferensi Penerjemahan Card -->
                <section class="settings-card col-span-12 lg:col-span-6 bg-white p-6 rounded-xl border border-border hover:scale-[1.01] flex flex-col">
                    <h3 class="font-headline-sm text-headline-sm mb-6 flex items-center gap-2 text-on-surface">
                        <span class="material-symbols-outlined text-primary">sign_language</span>
                        Preferensi Penerjemahan
                    </h3>
                    <div class="flex flex-col gap-6 flex-1">
                        <div>
                            <label class="font-label-md text-label-md text-on-surface-variant mb-3 block font-semibold">Dialek Bahasa Isyarat</label>
                            <div class="grid grid-cols-2 gap-4">
                                <button class="flex items-center justify-center gap-2 p-3 rounded-lg border-2 border-primary bg-primary-fixed text-primary font-bold transition-all hover:bg-primary-container hover:text-white group">
                                    <span class="material-symbols-outlined text-[20px] group-hover:scale-110 transition-transform" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                    BISINDO
                                </button>
                                <button class="flex items-center justify-center gap-2 p-3 rounded-lg border-2 border-outline-variant text-secondary font-semibold hover:border-primary/50 transition-all hover:bg-surface-variant/30">
                                    SIBI
                                </button>
                            </div>
                            <p class="mt-2 font-label-sm text-label-sm text-secondary italic flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">info</span>
                                * BISINDO direkomendasikan untuk percakapan alami sehari-hari.
                            </p>
                        </div>
                        <div class="mt-auto">
                            <div class="flex justify-between mb-3">
                                <label class="font-label-md text-label-md text-on-surface-variant font-semibold">Kecepatan Deteksi AI</label>
                                <span class="font-label-sm text-label-sm text-success font-bold">Real-time (Optimum)</span>
                            </div>
                            <div class="flex gap-2 bg-surface-container-low p-1 rounded-lg">
                                <button class="flex-1 py-2 px-3 rounded-md text-secondary font-label-md text-label-md hover:bg-surface-variant/50 transition-all">Hemat Baterai</button>
                                <button class="flex-1 py-2 px-3 rounded-md bg-primary text-white shadow-md font-label-md text-label-md transition-all scale-105">Seimbang</button>
                                <button class="flex-1 py-2 px-3 rounded-md text-secondary font-label-md text-label-md hover:bg-surface-variant/50 transition-all">Performa Tinggi</button>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Action Footer -->
            <div class="mt-12 mb-20 flex justify-end gap-4 fade-in-section" style="animation-delay: 0.2s">
                <button class="px-8 h-11 border border-outline-variant rounded-lg font-label-md text-label-md text-on-surface-variant hover:bg-surface-variant/30 transition-all hover:shadow-sm">
                    Batalkan Perubahan
                </button>
                <button class="px-8 h-11 bg-primary text-white rounded-lg font-label-md text-label-md font-bold shadow-lg shadow-primary/20 hover:bg-primary-container transition-all hover:scale-[1.03] hover:shadow-xl active:scale-95">
                    Simpan Semua Perubahan
                </button>
            </div>
        </div>
    </main>

    <script>
        // Micro-interaction for toggles
        document.querySelectorAll('.toggle-checkbox').forEach(toggle => {
            toggle.addEventListener('change', function() {
                const label = this.nextElementSibling;
                if (this.checked) {
                    label.classList.add('bg-primary');
                    label.classList.remove('bg-secondary-fixed');
                } else {
                    label.classList.remove('bg-primary');
                    label.classList.add('bg-secondary-fixed');
                }
            });
        });

        // Font size slider label update
        const fontSlider = document.getElementById('font-size-slider');
        const fontLabel = document.getElementById('font-size-label');
        const sizes = ["Kecil", "Sedang", "Besar"];
        if (fontSlider) {
            fontSlider.addEventListener('input', function() {
                fontLabel.textContent = sizes[this.value - 1];
            });
        }

        // Dark Mode Simulation
        const darkModeToggle = document.getElementById('dark-mode');
        if (darkModeToggle) {
            darkModeToggle.addEventListener('change', function() {
                if (this.checked) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            });
        }

        // Simple high contrast simulation for UI
        const highContrastToggle = document.getElementById('high-contrast');
        if (highContrastToggle) {
            highContrastToggle.addEventListener('change', function() {
                if (this.checked) {
                    document.documentElement.style.setProperty('--primary', '#000000');
                    document.body.classList.add('contrast-125');
                } else {
                    document.documentElement.style.setProperty('--primary', '#0036a3');
                    document.body.classList.remove('contrast-125');
                }
            });
        }
    </script>
</body>
</html>