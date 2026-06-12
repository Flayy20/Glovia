@php
    $activeMenu = $activeMenu ?? 'penerjemah';
@endphp

<aside class="fixed left-0 top-0 h-full w-64 bg-surface border-r border-border flex flex-col p-4 gap-2 z-50">
    <div class="flex items-center h-16 px-4 mb-4">
        <a href="{{ route('landing') }}" class="flex items-center gap-2 hover:opacity-80 transition-opacity">
            <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">badge</span>
            <span class="text-lg font-bold text-primary">Glovia</span>
        </a>
    </div>
    <nav class="flex flex-col gap-1 flex-grow">
        <!-- Penerjemah -->
        <a href="{{ route('dashboard') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-150 text-sm font-medium
                  {{ $activeMenu == 'penerjemah' ? 'bg-secondary-container text-primary font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
            <span class="material-symbols-outlined text-[22px]">translate</span>
            <span>Penerjemah</span>
        </a>
        <!-- Riwayat -->
        <a href="{{ route('history') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-150 text-sm font-medium
                  {{ $activeMenu == 'riwayat' ? 'bg-secondary-container text-primary font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
            <span class="material-symbols-outlined text-[22px]">history</span>
            <span>Riwayat</span>
        </a>
        <!-- Kamus Gesture -->
        <a href="{{ route('gesture') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-150 text-sm font-medium
                  {{ $activeMenu == 'gesture' ? 'bg-secondary-container text-primary font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
            <span class="material-symbols-outlined text-[22px]">menu_book</span>
            <span>Kamus Gesture</span>
        </a>
        <!-- Pengaturan -->
        <a href="{{ route('settings') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-150 text-sm font-medium
                  {{ $activeMenu == 'pengaturan' ? 'bg-secondary-container text-primary font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
            <span class="material-symbols-outlined text-[22px]">settings</span>
            <span>Pengaturan</span>
        </a>
    </nav>
</aside>