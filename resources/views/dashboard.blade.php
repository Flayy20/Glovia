<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DASBOR PENERJEMAH - Glovia</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .ai-glow { box-shadow: 0 0 20px rgba(16, 185, 129, 0.4); }
        .bento-grid { display: grid; grid-template-columns: repeat(10, 1fr); gap: 16px; }
        @keyframes fadeInScale { from { opacity: 0; transform: translateY(10px) scale(0.98); } to { opacity: 1; transform: translateY(0) scale(1); } }
        @keyframes pulse-ring { 0% { transform: scale(0.8); opacity: 0.5; } 50% { transform: scale(1.1); opacity: 0.8; } 100% { transform: scale(0.8); opacity: 0.5; } }
        .animate-fade-in { animation: fadeInScale 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .animate-pulse-slow { animation: pulse-ring 2s infinite ease-in-out; }
        .stagger-1 { animation-delay: 0.1s; opacity: 0; }
        .stagger-2 { animation-delay: 0.2s; opacity: 0; }
        .stagger-3 { animation-delay: 0.3s; opacity: 0; }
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
    @include('partials.sidebar', ['activeMenu' => 'penerjemah'])

    <!-- Header -->
    <header class="fixed top-0 right-0 left-64 h-16 bg-surface/80 backdrop-blur-md border-b border-border flex justify-between items-center px-6 z-40">
        <h2 class="text-xl font-bold text-primary">DASBOR PENERJEMAH</h2>
    </header>

    <!-- Main Content -->
    <main class="ml-64 pt-20 p-6 min-h-screen">
        <div class="bento-grid">
            <!-- Card Kamera AI -->
            <div class="bg-surface border border-border rounded-xl p-6 shadow-sm hover:shadow-md transition-all col-span-10 animate-fade-in stagger-1">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-headline-sm flex items-center gap-2">
                        <div class="relative flex items-center justify-center">
                            <span id="cameraStatusDot" class="absolute inline-flex h-3 w-3 rounded-full bg-gray-400"></span>
                            <span class="material-symbols-outlined text-primary relative">videocam</span>
                        </div>
                        Kamera AI
                    </h3>
                    <div class="flex gap-2">
                        <button id="btnBukaKamera" class="px-4 py-1 bg-primary text-white text-xs font-bold rounded-lg hover:bg-blue-700 transition-all active:scale-95">Buka Kamera</button>
                        <button id="btnTutupKamera" class="px-4 py-1 border border-gray-300 text-gray-700 text-xs font-bold rounded-lg hover:bg-gray-100 transition-all active:scale-95">Tutup Kamera</button>
                    </div>
                </div>
                <div class="relative w-full aspect-video rounded-xl bg-black overflow-hidden border border-gray-200 group">
                    <video id="webcamVideo" class="w-full h-full object-cover hidden" autoplay playsinline muted></video>
                    <div id="cameraPlaceholder" class="w-full h-full bg-black flex items-center justify-center">
                        <span class="text-white/50 text-sm">Kamera dalam keadaan mati</span>
                    </div>
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="w-48 h-48 border-2 border-green-400 ai-glow rounded-2xl transition-all duration-700">
                            <div class="absolute -top-2 -left-2 w-6 h-6 border-t-4 border-l-4 border-primary"></div>
                            <div class="absolute -top-2 -right-2 w-6 h-6 border-t-4 border-r-4 border-primary"></div>
                            <div class="absolute -bottom-2 -left-2 w-6 h-6 border-b-4 border-l-4 border-primary"></div>
                            <div class="absolute -bottom-2 -right-2 w-6 h-6 border-b-4 border-r-4 border-primary"></div>
                        </div>
                    </div>
                    <div class="absolute bottom-4 left-4 bg-black/50 backdrop-blur-md px-3 py-1 rounded text-white text-xs flex items-center gap-2 border border-white/10">
                        <span class="material-symbols-outlined text-xs animate-spin">precision_manufacturing</span>
                        <span id="latencyText">Tracking Latency: -- ms</span>
                    </div>
                </div>
            </div>

            <!-- Card Hasil Terjemahan -->
            <div class="bg-surface border border-border rounded-xl p-6 shadow-sm hover:shadow-md transition-all flex flex-col col-span-10 animate-fade-in stagger-2">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-headline-sm">Hasil Terjemahan</h3>
                    <span class="text-xs text-gray-500 flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                        ISL → Bahasa Indonesia
                    </span>
                </div>
                <div class="flex-1 flex flex-col justify-center items-center text-center px-4 py-8">
                    <p class="text-4xl font-bold text-primary mb-8 transition-all duration-500" id="translation-output">"Terima kasih banyak"</p>
                </div>
                <div class="flex gap-3 mt-auto">
                    <button class="flex-1 flex items-center justify-center gap-2 py-3 border border-primary text-primary rounded-lg font-semibold hover:bg-primary hover:text-white transition-all active:scale-95 group" onclick="alert('Memutar suara...')">
                        <span class="material-symbols-outlined group-hover:scale-110 transition-transform">volume_up</span>
                        Dengarkan Suara
                    </button>
                    <button class="flex items-center justify-center w-12 h-12 border border-gray-200 text-gray-500 rounded-lg hover:bg-gray-100 hover:text-primary transition-all active:scale-90" title="Salin Teks" onclick="copyTranslation()">
                        <span class="material-symbols-outlined">content_copy</span>
                    </button>
                </div>
            </div>

            <!-- Card Aksi Cepat -->
            <div class="col-span-10 bg-surface border border-border rounded-xl p-6 shadow-sm hover:shadow-md transition-all mt-4 animate-fade-in stagger-3">
                <div class="flex items-center gap-4 mb-4">
                    <h3 class="font-headline-sm">Aksi Cepat</h3>
                    <div class="h-px flex-1 bg-gray-200"></div>
                </div>
                <div class="flex flex-wrap gap-3">
                    <button class="px-5 py-2 rounded-full border border-primary text-primary font-medium hover:bg-primary hover:text-white hover:-translate-y-1 transition-all active:scale-95">Saya butuh bantuan</button>
                    <button class="px-5 py-2 rounded-full border border-primary text-primary font-medium hover:bg-primary hover:text-white hover:-translate-y-1 transition-all active:scale-95">Terima kasih</button>
                    <button class="px-5 py-2 rounded-full border border-primary text-primary font-medium hover:bg-primary hover:text-white hover:-translate-y-1 transition-all active:scale-95">Maaf, bisa diulang?</button>
                    <button class="px-5 py-2 rounded-full border border-primary text-primary font-medium hover:bg-primary hover:text-white hover:-translate-y-1 transition-all active:scale-95">Tunggu sebentar</button>
                    <button class="w-10 h-10 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center hover:bg-primary hover:text-white hover:rotate-90 transition-all active:scale-90">
                        <span class="material-symbols-outlined">add</span>
                    </button>
                </div>
            </div>
        </div>
    </main>

    <script>
        // ==================== KAMERA ====================
        const video = document.getElementById('webcamVideo');
        const placeholder = document.getElementById('cameraPlaceholder');
        const btnBuka = document.getElementById('btnBukaKamera');
        const btnTutup = document.getElementById('btnTutupKamera');
        const statusDot = document.getElementById('cameraStatusDot');
        const latencySpan = document.getElementById('latencyText');

        let mediaStream = null;
        let latencyInterval = null;

        function updateCameraStatus(isOn) {
            if (isOn) {
                statusDot.className = "absolute inline-flex h-3 w-3 rounded-full bg-green-500 animate-pulse";
                latencySpan.innerText = "Tracking Latency: 12ms";
            } else {
                statusDot.className = "absolute inline-flex h-3 w-3 rounded-full bg-gray-400";
                latencySpan.innerText = "Tracking Latency: -- ms";
            }
        }

        async function startCamera() {
            try {
                if (mediaStream) stopCameraTracks();
                const stream = await navigator.mediaDevices.getUserMedia({ video: true });
                mediaStream = stream;
                video.srcObject = stream;
                video.classList.remove('hidden');
                placeholder.classList.add('hidden');
                updateCameraStatus(true);
                if (latencyInterval) clearInterval(latencyInterval);
                latencyInterval = setInterval(() => {
                    if (mediaStream && video.readyState === 4) {
                        const fakeLatency = Math.floor(Math.random() * (20 - 8 + 1) + 8);
                        latencySpan.innerText = `Tracking Latency: ${fakeLatency}ms`;
                    }
                }, 2000);
            } catch (err) {
                console.error("Gagal mengakses kamera:", err);
                alert("Tidak dapat mengakses kamera. Pastikan izin kamera diberikan.");
            }
        }

        function stopCamera() {
            if (mediaStream) {
                stopCameraTracks();
                video.srcObject = null;
            }
            video.classList.add('hidden');
            placeholder.classList.remove('hidden');
            updateCameraStatus(false);
            if (latencyInterval) clearInterval(latencyInterval);
        }

        function stopCameraTracks() {
            if (mediaStream) {
                mediaStream.getTracks().forEach(track => track.stop());
                mediaStream = null;
            }
        }

        btnBuka.addEventListener('click', startCamera);
        btnTutup.addEventListener('click', stopCamera);

        // ==================== TERJEMAHAN ====================
        const output = document.getElementById('translation-output');
        const phrases = ["Halo, apa kabar?", "Terima kasih banyak", "Senang bertemu Anda"];
        let i = 0;
        setInterval(() => {
            output.style.opacity = '0';
            output.style.transform = 'translateY(10px)';
            setTimeout(() => {
                i = (i + 1) % phrases.length;
                output.innerText = `"${phrases[i]}"`;
                output.style.opacity = '1';
                output.style.transform = 'translateY(0)';
            }, 300);
        }, 10000);

        function copyTranslation() {
            const text = output.innerText.replace(/"/g, '');
            navigator.clipboard.writeText(text).then(() => alert("Teks disalin: " + text));
        }

        document.querySelectorAll('.bg-surface').forEach(card => {
            card.addEventListener('mousedown', () => card.style.transform = 'scale(0.995)');
            card.addEventListener('mouseup', () => card.style.transform = 'scale(1)');
            card.addEventListener('mouseleave', () => card.style.transform = 'scale(1)');
        });
    </script>
</body>
</html>