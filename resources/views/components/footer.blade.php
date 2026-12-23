@php
    $footerPrograms = \App\Models\StudyProgram::query()->orderBy('id')->get();
@endphp

<footer class="bg-light-primary text-light-on-primary">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="flex flex-col gap-3">
            <div class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-headline-sm text-accent" aria-hidden="true">health_and_safety</span>
                <span class="font-headline text-title-lg">STIKes Banua Sehat</span>
            </div>
            <p class="font-body text-body-md text-light-on-primary-container">
                Jl. Ahmad Yani Km. 14, Gambut, Kabupaten Banjar, Kalimantan Selatan 70652
            </p>
        </div>

        <div class="flex flex-col gap-2.5">
            <h3 class="font-title text-title-md text-light-on-primary">Program Studi</h3>
            <ul class="flex flex-col gap-1.5 font-body text-body-md text-light-on-primary-container">
                @foreach ($footerPrograms as $program)
                    <li>
                        <a href="{{ route('program-studi') }}" class="hover:text-light-on-primary transition-colors duration-state-change">
                            {{ $program->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="flex flex-col gap-2.5">
            <h3 class="font-title text-title-md text-light-on-primary">Tautan Portal</h3>
            <ul class="flex flex-col gap-1.5 font-body text-body-md text-light-on-primary-container">
                <li><a href="{{ route('profil') }}" class="hover:text-light-on-primary transition-colors duration-state-change">Profil &amp; Visi-Misi</a></li>
                <li><a href="{{ route('berita.index') }}" class="hover:text-light-on-primary transition-colors duration-state-change">Berita &amp; Pengumuman</a></li>
                <li><a href="{{ route('lahan-praktik.index') }}" class="hover:text-light-on-primary transition-colors duration-state-change">Lahan Praktik Klinik</a></li>
                <li><a href="{{ route('fasilitas') }}" class="hover:text-light-on-primary transition-colors duration-state-change">Fasilitas Kampus</a></li>
            </ul>
        </div>

        <div class="flex flex-col gap-2.5">
            <h3 class="font-title text-title-md text-light-on-primary">Kontak Resmi</h3>
            <ul class="flex flex-col gap-1.5 font-body text-body-md text-light-on-primary-container">
                <li class="tabular-nums">Telp: (0511) 4220-819</li>
                <li>Email: info@stikesbanuasehat.ac.id</li>
                <li>Senin – Jumat, 08.00 – 16.00 WITA</li>
            </ul>
        </div>
    </div>

    <div class="border-t border-light-primary-container">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row sm:flex-wrap sm:items-center sm:justify-between gap-2 font-label text-label-md text-light-on-primary-container">
            <span>© 2026 STIKes Banua Sehat. Seluruh hak cipta dilindungi.</span>
            <span>Terakreditasi Institusi Baik Sekali — BAN-PT</span>
        </div>
    </div>
</footer>
