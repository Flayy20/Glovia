<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Glovia - Menjembatani Dunia Melalui Bahasa Isyarat')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "text-secondary": "#6B7280",
                        "primary": "#0036a3",
                        "secondary-fixed": "#dbe3f0",
                        "border": "#E5E7EB",
                        "on-primary-container": "#c2cdff",
                        "secondary": "#575f6a",
                        "on-tertiary-fixed-variant": "#862300",
                        "tertiary-container": "#a52d00",
                        "surface-container-lowest": "#ffffff",
                        "secondary-fixed-dim": "#bfc7d4",
                        "surface-container": "#ededf9",
                        "on-tertiary-fixed": "#3a0a00",
                        "success": "#10B981",
                        "on-primary-fixed": "#00164f",
                        "on-secondary-fixed-variant": "#3f4752",
                        "inverse-on-surface": "#f0f0fc",
                        "primary-container": "#004ad8",
                        "tertiary-fixed": "#ffdbd1",
                        "surface-dim": "#d9d9e5",
                        "on-secondary": "#ffffff",
                        "on-error": "#ffffff",
                        "surface-bright": "#faf8ff",
                        "surface-container-low": "#f3f2ff",
                        "on-surface": "#191b23",
                        "surface-container-high": "#e7e7f3",
                        "on-tertiary-container": "#ffc1b0",
                        "surface-tint": "#1351de",
                        "primary-fixed-dim": "#b6c4ff",
                        "tertiary-fixed-dim": "#ffb59f",
                        "outline": "#737686",
                        "primary-fixed": "#dce1ff",
                        "tertiary": "#7c2000",
                        "inverse-primary": "#b6c4ff",
                        "on-background": "#191b23",
                        "background": "#F9FAFB",
                        "error-container": "#ffdad6",
                        "on-surface-variant": "#434655",
                        "on-tertiary": "#ffffff",
                        "outline-variant": "#c3c5d7",
                        "surface": "#FFFFFF",
                        "on-secondary-fixed": "#141c25",
                        "surface-container-highest": "#e2e1ed",
                        "inverse-surface": "#2e3039",
                        "secondary-container": "#dbe3f0",
                        "on-primary": "#ffffff",
                        "text-primary": "#111827",
                        "surface-variant": "#e2e1ed",
                        "on-primary-fixed-variant": "#003bb0",
                        "on-error-container": "#93000a",
                        "error": "#ba1a1a"
                    },
                    borderRadius: { DEFAULT: "0.25rem", lg: "0.5rem", xl: "0.75rem", full: "9999px" },
                    spacing: { "padding-card": "24px", "margin-page": "24px", "base": "8px", "gap-grid": "16px", "touch-target": "44px" },
                    fontFamily: { "body-md": ["Inter"], "headline-lg": ["Inter"], "label-sm": ["Inter"], "label-md": ["Inter"], "headline-sm": ["Inter"] },
                    fontSize: {
                        "body-md": ["14px", {"lineHeight": "21px", "fontWeight": "400"}],
                        "headline-lg": ["24px", {"lineHeight": "32px", "fontWeight": "700"}],
                        "label-sm": ["11px", {"lineHeight": "14px", "letterSpacing": "0.02em", "fontWeight": "600"}],
                        "label-md": ["12px", {"lineHeight": "16px", "fontWeight": "500"}],
                        "headline-sm": ["18px", {"lineHeight": "24px", "fontWeight": "600"}]
                    },
                    animation: { "fade-up": "fadeUp 0.8s ease-out forwards", "fade-in": "fadeIn 1s ease-out forwards" },
                    keyframes: {
                        "fadeUp": { "0%": { opacity: "0", transform: "translateY(20px)" }, "100%": { opacity: "1", transform: "translateY(0)" } },
                        "fadeIn": { "0%": { opacity: "0" }, "100%": { opacity: "1" } }
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; display: inline-block; line-height: 1; }
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; }
        .reveal { opacity: 0; }
        .reveal.active { animation: fadeUp 0.8s ease-out forwards; }
        .interactive-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .interactive-card:hover { transform: translateY(-8px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); border-color: rgba(0, 54, 163, 0.3); }
        html { scroll-behavior: smooth; }
        section[id] { scroll-margin-top: 80px; }
        .nav-link.active {
            color: #0036a3 !important;
            font-weight: 700;
            border-bottom: 2px solid #0036a3;
            padding-bottom: 4px;
        }
        .nav-link:hover { color: #0036a3 !important; }
    </style>
    @stack('styles')
</head>
<body class="bg-background text-on-surface">
    <header class="w-full sticky top-0 z-50 bg-surface border-b border-border animate-fade-in">
        <nav class="flex justify-between items-center px-margin-page max-w-7xl mx-auto py-4">
            <a class="flex items-center gap-2 hover:opacity-80 transition-opacity" href="{{ route('landing') }}">
                <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">badge</span>
                <span class="text-headline-sm font-headline-sm text-primary">Glovia</span>
            </a>
            <div class="hidden md:flex items-center gap-8">
                <a href="#fitur" class="nav-link font-body-md text-body-md text-text-secondary transition-colors duration-200" data-target="fitur">Fitur</a>
                <a href="#cara-kerja" class="nav-link font-body-md text-body-md text-text-secondary transition-colors duration-200" data-target="cara-kerja">Cara Kerja</a>
            </div>
        </nav>
    </header>

    <main>@yield('content')</main>

    <footer class="w-full py-12 mt-auto bg-surface-container-lowest border-t border-border reveal active">
        <div class="flex flex-col md:flex-row justify-between items-center px-margin-page gap-gap-grid max-w-7xl mx-auto">
            <a class="flex items-center gap-2 hover:opacity-80 transition-opacity" href="{{ route('landing') }}">
                <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">badge</span>
                <span class="text-headline-sm font-headline-sm text-primary">Glovia</span>
            </a>
            <p class="font-label-md text-label-md text-text-secondary text-center md:text-right">© 2026 Glovia. Memberdayakan Komunikasi Tanpa Batas.</p>
        </div>
    </footer>

    <script>
        // ========== PERBAIKAN TOTAL MENU AKTIF ==========
        (function() {
            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('.nav-link');
            
            // Fungsi untuk menentukan section mana yang paling terlihat
            function getCurrentVisibleSection() {
                let bestSection = null;
                let maxVisibleArea = 0;
                const viewportTop = window.scrollY;
                const viewportBottom = viewportTop + window.innerHeight;
                
                sections.forEach(section => {
                    const rect = section.getBoundingClientRect();
                    const sectionTop = rect.top + window.scrollY;
                    const sectionBottom = sectionTop + rect.height;
                    
                    // Hitung area visible section di viewport
                    const visibleTop = Math.max(viewportTop, sectionTop);
                    const visibleBottom = Math.min(viewportBottom, sectionBottom);
                    const visibleArea = Math.max(0, visibleBottom - visibleTop);
                    
                    if (visibleArea > maxVisibleArea) {
                        maxVisibleArea = visibleArea;
                        bestSection = section;
                    }
                });
                
                return bestSection ? bestSection.getAttribute('id') : 'fitur';
            }
            
            function updateActiveMenu() {
                const currentId = getCurrentVisibleSection();
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('data-target') === currentId) {
                        link.classList.add('active');
                    }
                });
            }
            
            // Handle smooth scroll manual untuk mencegah konflik
            function smoothScrollTo(targetId) {
                const targetElement = document.getElementById(targetId);
                if (!targetElement) return;
                
                // Scroll manual
                targetElement.scrollIntoView({ behavior: 'smooth' });
                
                // Update menu setelah scroll selesai (delay)
                setTimeout(() => {
                    updateActiveMenu();
                }, 600);
            }
            
            // Event klik menu
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('data-target');
                    smoothScrollTo(targetId);
                });
            });
            
            // Event scroll dengan throttling
            let ticking = false;
            window.addEventListener('scroll', () => {
                if (!ticking) {
                    requestAnimationFrame(() => {
                        updateActiveMenu();
                        ticking = false;
                    });
                    ticking = true;
                }
            });
            
            // Inisialisasi
            updateActiveMenu();
        })();

        // Animasi reveal (Intersection Observer)
        const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        // Efek hover icon
        document.querySelectorAll('.group, .interactive-card').forEach(el => {
            el.addEventListener('mouseenter', () => {
                const icon = el.querySelector('.material-symbols-outlined');
                if (icon) icon.style.fontVariationSettings = "'FILL' 1";
            });
            el.addEventListener('mouseleave', () => {
                const icon = el.querySelector('.material-symbols-outlined');
                if (icon) icon.style.fontVariationSettings = "'FILL' 0";
            });
        });
    </script>
    @stack('scripts')
</body>
</html>