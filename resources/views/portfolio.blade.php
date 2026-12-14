<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $meta['site_title'] }}</title>
    <meta name="description" content="{{ $meta['title'] }} — {{ $meta['subtitle'] }} | Portofolio Akademik Etika Profesi oleh {{ $home['identity']['nama_lengkap'] }} ({{ $home['identity']['universitas'] }}).">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,400i,500i&family=newsreader:400i,500i&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas text-zinc-900 antialiased selection:bg-sage-100 selection:text-sage-800">
    {{-- Sticky Top Navigation Bar --}}
    <header class="sticky top-0 z-40 border-b border-zinc-200/80 bg-white/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="#home" class="group flex items-center gap-3 focus:outline-none">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl border border-sage-200 bg-sage-100 text-xs font-bold tracking-wider text-sage-700 transition-colors group-hover:bg-sage-700 group-hover:text-white">
                    RS
                </span>
                <div class="leading-tight">
                    <span class="block text-sm font-semibold tracking-tight text-zinc-900">{{ $meta['title'] }}</span>
                    <span class="block text-[11px] font-medium text-zinc-500">{{ $meta['course_year'] }}</span>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <nav aria-label="Navigasi Utama" class="hidden items-center gap-1 md:flex">
                @foreach ($navigation as $index => $item)
                    <a
                        href="#{{ $item['id'] }}"
                        data-nav-link="{{ $item['id'] }}"
                        class="rounded-lg px-3 py-1.5 text-sm font-medium text-zinc-600 transition-colors hover:bg-sage-50 hover:text-sage-800 {{ $index === 0 ? 'nav-link-active' : '' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                    @if (! $loop->last)
                        <span class="text-zinc-300 select-none" aria-hidden="true">|</span>
                    @endif
                @endforeach
            </nav>

            {{-- Mobile Menu Toggle --}}
            <button
                id="mobile-menu-btn"
                type="button"
                aria-expanded="false"
                aria-controls="mobile-menu"
                aria-label="Buka menu navigasi"
                class="inline-flex items-center justify-center rounded-xl border border-zinc-200 bg-white p-2 text-zinc-700 transition-colors hover:bg-sage-50 hover:text-sage-800 md:hidden"
            >
                <svg id="menu-icon-open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <svg id="menu-icon-close" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <path d="M6 6l12 12M18 6l-12 12" />
                </svg>
            </button>
        </div>

        {{-- Mobile Dropdown Menu --}}
        <div id="mobile-menu" class="hidden border-t border-zinc-200/80 bg-white px-4 pb-4 pt-2 md:hidden">
            <nav aria-label="Navigasi Mobile" class="flex flex-col gap-1">
                @foreach ($navigation as $index => $item)
                    <a
                        href="#{{ $item['id'] }}"
                        data-nav-link="{{ $item['id'] }}"
                        class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-zinc-700 transition-colors hover:bg-sage-50 hover:text-sage-800 {{ $index === 0 ? 'nav-link-active' : '' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </header>

    <main>
        {{-- =================================================================
             01. HOME (Hero Section)
             ================================================================= --}}
        <section id="home" class="relative py-12 sm:py-16 lg:py-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                {{-- Academic Cover Card (echoing minimalist academic cover design) --}}
                <div class="academic-card mx-auto mb-8 px-6 py-10 text-center sm:px-12 sm:py-14">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-zinc-500">
                        {{ $meta['label'] }}
                    </p>
                    <h1 class="mt-4 text-3xl font-bold tracking-tight text-zinc-950 sm:text-5xl">
                        {{ $meta['title'] }}
                    </h1>
                    <p class="mx-auto mt-3.5 max-w-2xl text-lg italic text-zinc-600 sm:text-xl" style="font-family: var(--font-serif);">
                        {{ $meta['subtitle'] }}
                    </p>
                    <div class="mx-auto my-6 h-0.5 w-14 rounded-full bg-sage-400"></div>
                    <p class="inline-flex items-center gap-2 rounded-full border border-sage-200 bg-sage-50 px-4 py-1.5 text-sm font-medium text-sage-800">
                        <span class="h-1.5 w-1.5 rounded-full bg-sage-500"></span>
                        {{ $meta['course_year'] }}
                    </p>
                </div>

                {{-- Profile Photo + Compact Identity & Welcome Message --}}
                <div class="academic-card overflow-hidden p-6 sm:p-8 lg:p-10">
                    <div class="grid items-center gap-8 lg:grid-cols-12 lg:gap-10">
                        {{-- Portrait Frame --}}
                        <div class="flex justify-center lg:col-span-4">
                            <div class="relative w-56 sm:w-64 lg:w-full lg:max-w-[270px]">
                                <div class="overflow-hidden rounded-2xl border border-sage-200 bg-sage-50 p-2 shadow-xs">
                                    <div class="aspect-[3/4] overflow-hidden rounded-xl bg-white">
                                        <img
                                            src="{{ asset($meta['profile_image']) }}"
                                            alt="Foto formal {{ $home['identity']['nama_lengkap'] }}"
                                            class="h-full w-full object-cover object-top"
                                        >
                                    </div>
                                </div>
                                <div class="mt-3 text-center">
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-sage-200 bg-sage-50 px-3 py-1 text-xs font-medium text-sage-700">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M12 3l8 4v6c0 5-3.5 7.5-8 8-4.5-.5-8-3-8-8V7l8-4z" />
                                        </svg>
                                        Mahasiswa K3 · Universitas Matana
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Compact Identity & Greeting --}}
                        <div class="lg:col-span-8">
                            <div class="mb-6">
                                <span class="text-xs font-semibold uppercase tracking-[0.16em] text-sage-600">01. Home — Identitas Ringkas</span>
                                <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-zinc-900 sm:text-3xl">
                                    {{ $home['identity']['nama_lengkap'] }}
                                </h2>
                            </div>

                            <dl class="grid gap-3 rounded-xl border border-zinc-200/80 bg-canvas p-4 sm:grid-cols-2 sm:p-5">
                                <div>
                                    <dt class="text-xs font-medium uppercase tracking-wider text-zinc-500">Nama Lengkap</dt>
                                    <dd class="mt-0.5 text-sm font-semibold text-zinc-900">{{ $home['identity']['nama_lengkap'] }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium uppercase tracking-wider text-zinc-500">NIM</dt>
                                    <dd class="mt-0.5 font-mono text-sm font-semibold text-zinc-900">{{ $home['identity']['nim'] }}</dd>
                                </div>
                                <div class="sm:col-span-2">
                                    <dt class="text-xs font-medium uppercase tracking-wider text-zinc-500">Program Studi &amp; Fakultas</dt>
                                    <dd class="mt-0.5 text-sm font-medium text-zinc-800">{{ $home['identity']['prodi_fakultas'] }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium uppercase tracking-wider text-zinc-500">Universitas</dt>
                                    <dd class="mt-0.5 text-sm font-medium text-zinc-800">{{ $home['identity']['universitas'] }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium uppercase tracking-wider text-zinc-500">Mata Kuliah</dt>
                                    <dd class="mt-0.5 text-sm font-medium text-sage-700">{{ $home['identity']['mata_kuliah'] }}</dd>
                                </div>
                            </dl>

                            <blockquote class="mt-6 border-l-2 border-sage-400 pl-4 text-sm leading-relaxed text-zinc-600 sm:text-[15px] sm:leading-7">
                                {{ $home['welcome_message'] }}
                            </blockquote>

                            <div class="mt-7 flex flex-wrap items-center gap-3">
                                <a
                                    href="#learning-materials"
                                    class="inline-flex items-center gap-2 rounded-xl bg-sage-700 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-sage-800"
                                >
                                    <span>Lihat Learning Materials</span>
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12h14M13 5l7 7-7 7" />
                                    </svg>
                                </a>
                                <a
                                    href="#about"
                                    class="inline-flex items-center gap-2 rounded-xl border border-zinc-200 bg-white px-5 py-2.5 text-sm font-semibold text-zinc-700 transition-colors hover:border-sage-300 hover:bg-sage-50 hover:text-sage-800"
                                >
                                    Profil &amp; Informasi Akademik
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- =================================================================
             02. ABOUT ME (Personal & Academic Information)
             ================================================================= --}}
        <section id="about" class="border-t border-zinc-200/70 py-14 sm:py-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="mb-8">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sage-600">02. ABOUT ME</p>
                    <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-zinc-950 sm:text-3xl">About Me</h2>
                    <p class="mt-1 text-base italic text-zinc-500">Personal &amp; Academic Information</p>
                </div>

                {{-- Main Two-Column Profile Card (Matching Mockup Layout) --}}
                <div class="academic-card p-6 sm:p-8 lg:p-10">
                    {{-- Header Row: Photo + Headline --}}
                    <div class="flex flex-col items-start gap-6 sm:flex-row sm:items-center">
                        <div class="h-36 w-28 shrink-0 overflow-hidden rounded-2xl border border-sage-200 bg-sage-100 p-1.5 sm:h-40 sm:w-32">
                            <img
                                src="{{ asset($meta['profile_image']) }}"
                                alt="Foto pribadi {{ $about['headline']['name'] }}"
                                class="h-full w-full rounded-xl object-cover object-top bg-white"
                            >
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold tracking-tight text-zinc-950 sm:text-3xl">
                                {{ $about['headline']['name'] }}
                            </h3>
                            <p class="mt-1 text-base italic text-zinc-700 sm:text-lg">
                                {{ $about['headline']['role'] }}
                            </p>
                            <p class="mt-1.5 inline-flex items-center gap-1.5 text-sm font-medium text-zinc-500">
                                <svg class="h-4 w-4 text-sage-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                    <path d="M6 12v5c3 3 9 3 12 0v-5" />
                                </svg>
                                {{ $about['headline']['institution'] }}
                            </p>
                        </div>
                    </div>

                    <hr class="my-8 border-zinc-200/80">

                    {{-- Personal & Academic Information Columns --}}
                    <div class="grid gap-8 md:grid-cols-2 md:gap-10">
                        {{-- Personal Information --}}
                        <div>
                            <h4 class="mb-4 flex items-center gap-2 text-lg font-bold tracking-tight text-zinc-950">
                                <span class="h-2 w-2 rounded-full bg-sage-500"></span>
                                Personal Information
                            </h4>
                            <dl class="divide-y divide-zinc-100">
                                @foreach ($about['personal_info'] as $row)
                                    <div class="grid grid-cols-12 gap-2 py-2.5 text-sm">
                                        <dt class="col-span-5 text-zinc-500">{{ $row['label'] }}</dt>
                                        <dd class="col-span-7 font-medium text-zinc-900">{{ $row['value'] }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>

                        {{-- Academic Information --}}
                        <div>
                            <h4 class="mb-4 flex items-center gap-2 text-lg font-bold tracking-tight text-zinc-950">
                                <span class="h-2 w-2 rounded-full bg-sage-500"></span>
                                Academic Information
                            </h4>
                            <dl class="divide-y divide-zinc-100">
                                @foreach ($about['academic_info'] as $row)
                                    <div class="grid grid-cols-12 gap-2 py-2.5 text-sm">
                                        <dt class="col-span-5 text-zinc-500">{{ $row['label'] }}</dt>
                                        <dd class="col-span-7 font-medium text-zinc-900">{{ $row['value'] }}</dd>
                                    </div>
                                @endforeach
                            </dl>

                            <div class="mt-6 rounded-xl border border-sage-200/80 bg-sage-50/70 p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-sage-700">Fokus Kompetensi</p>
                                <div class="mt-2.5 flex flex-wrap gap-2">
                                    @foreach (['Keselamatan & Kesehatan Kerja', 'Etika Profesi', 'Analisis Risiko', 'Budaya Keselamatan', 'Integritas Profesional'] as $tag)
                                        <span class="rounded-full border border-sage-200 bg-white px-3 py-1 text-xs font-medium text-sage-800">
                                            {{ $tag }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Narrative Blocks: Deskripsi Diri, Latar Belakang, Minat, Organisasi, Motivasi, Tujuan --}}
                <div class="mt-8 grid gap-5 md:grid-cols-2">
                    @foreach ($about['narratives'] as $idx => $item)
                        <article class="academic-card academic-card-hover p-6 {{ $loop->first ? 'md:col-span-2' : '' }}">
                            <div class="flex items-start gap-4">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sage-100 text-sage-700">
                                    @switch($item['icon'])
                                        @case('user')
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 21a8 8 0 0 0-16 0" />
                                                <circle cx="12" cy="7" r="4" />
                                            </svg>
                                            @break
                                        @case('spark')
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 3l1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2z" />
                                            </svg>
                                            @break
                                        @case('users')
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                                <circle cx="9" cy="7" r="4" />
                                                <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                                            </svg>
                                            @break
                                        @case('compass')
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10" />
                                                <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" />
                                            </svg>
                                            @break
                                        @default
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10" />
                                                <circle cx="12" cy="12" r="6" />
                                                <circle cx="12" cy="12" r="2" />
                                            </svg>
                                    @endswitch
                                </div>
                                <div>
                                    <h4 class="text-base font-bold text-zinc-900">{{ $item['title'] }}</h4>
                                    <p class="mt-2 text-sm leading-relaxed text-zinc-600 sm:leading-7">
                                        {{ $item['content'] }}
                                    </p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- =================================================================
             03. LEARNING MATERIALS
             ================================================================= --}}
        <section id="learning-materials" class="border-t border-zinc-200/70 bg-white/50 py-14 sm:py-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sage-600">03. LEARNING MATERIALS</p>
                    <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-zinc-950 sm:text-3xl">Learning Materials</h2>
                    <p class="mt-3 text-sm leading-relaxed text-zinc-600 sm:text-base sm:leading-7">
                        {{ $learningMaterials['intro'] }}
                    </p>
                </div>

                <div class="mt-10 grid gap-7 lg:grid-cols-3">
                    @foreach ($learningMaterials['modules'] as $index => $module)
                        <div class="flex flex-col">
                            <h3 class="mb-3 text-sm font-bold tracking-tight text-zinc-900 sm:text-base">
                                {{ $module['module_heading'] }}
                            </h3>

                            <article class="academic-card academic-card-hover flex flex-1 flex-col p-6">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-zinc-500">
                                    {{ $module['tag'] }}
                                </p>

                                <h4 class="mt-3 text-xl font-bold leading-snug tracking-tight text-zinc-950">
                                    {{ $module['title'] }}
                                </h4>

                                <p class="mt-2 text-sm italic leading-relaxed text-zinc-600">
                                    {{ $module['subtitle'] }}
                                </p>

                                <p class="mt-4 line-clamp-3 text-xs leading-relaxed text-zinc-500">
                                    {{ $module['description'] }}
                                </p>

                                <hr class="my-5 border-zinc-200/80">

                                <div class="mt-auto">
                                    <div class="flex items-center gap-3.5">
                                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-sage-100 text-sage-700">
                                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                <polyline points="14 2 14 8 20 8" />
                                                <line x1="16" y1="13" x2="8" y2="13" />
                                                <line x1="16" y1="17" x2="8" y2="17" />
                                                <line x1="10" y1="9" x2="8" y2="9" />
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-bold text-zinc-900">{{ $module['assignment_title'] }}</p>
                                            <p class="text-xs text-zinc-500">{{ $module['assignment_type'] }}</p>
                                            <p class="text-xs text-zinc-500">{{ $module['author'] }}</p>
                                        </div>
                                    </div>

                                    <button
                                        type="button"
                                        data-open-module="{{ $index }}"
                                        class="mt-5 inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-sm font-semibold text-zinc-800 transition-colors hover:border-sage-400 hover:bg-sage-50 hover:text-sage-800 focus:outline-none focus:ring-2 focus:ring-sage-400/50"
                                    >
                                        <svg class="h-4 w-4 text-sage-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                                        </svg>
                                        <span>Read Full Assignment</span>
                                    </button>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- =================================================================
             04. PROJECTS
             ================================================================= --}}
        <section id="projects" class="border-t border-zinc-200/70 py-14 sm:py-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div class="max-w-2xl">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sage-600">04. PROJECTS</p>
                        <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-zinc-950 sm:text-3xl">Academic Projects &amp; Coursework</h2>
                        <p class="mt-2.5 text-sm leading-relaxed text-zinc-600 sm:text-base">
                            {{ $projects['intro'] }}
                        </p>
                    </div>

                    {{-- Filter Pills --}}
                    <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter jenis tugas">
                        <button
                            type="button"
                            data-project-filter="all"
                            class="cursor-pointer rounded-full border border-sage-700 bg-sage-700 px-4 py-1.5 text-xs font-semibold text-white transition-colors"
                        >
                            Semua ({{ count($projects['items']) }})
                        </button>
                        <button
                            type="button"
                            data-project-filter="individu"
                            class="cursor-pointer rounded-full border border-zinc-200 bg-white px-4 py-1.5 text-xs font-semibold text-zinc-600 transition-colors hover:border-sage-300 hover:text-sage-800"
                        >
                            Individu
                        </button>
                        <button
                            type="button"
                            data-project-filter="kelompok"
                            class="cursor-pointer rounded-full border border-zinc-200 bg-white px-4 py-1.5 text-xs font-semibold text-zinc-600 transition-colors hover:border-sage-300 hover:text-sage-800"
                        >
                            Kelompok 3
                        </button>
                    </div>
                </div>

                <div class="mt-9 space-y-6">
                    @foreach ($projects['items'] as $project)
                        <article
                            data-project-card
                            data-project-type="{{ $project['type_key'] }}"
                            class="academic-card academic-card-hover overflow-hidden p-6 sm:p-8"
                        >
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="inline-flex items-center rounded-full border {{ $project['type_key'] === 'kelompok' ? 'border-sage-300 bg-sage-100 text-sage-800' : 'border-zinc-200 bg-zinc-100 text-zinc-700' }} px-3 py-1 text-xs font-semibold">
                                        {{ $project['type'] }}
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-500">
                                        <svg class="h-3.5 w-3.5 text-sage-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                            <line x1="16" y1="2" x2="16" y2="6" />
                                            <line x1="8" y1="2" x2="8" y2="6" />
                                            <line x1="3" y1="10" x2="21" y2="10" />
                                        </svg>
                                        {{ $project['date'] }}
                                    </span>
                                </div>
                                <span class="font-mono text-xs text-zinc-400">{{ strtoupper($project['id']) }}</span>
                            </div>

                            <h3 class="mt-3.5 text-xl font-bold tracking-tight text-zinc-950 sm:text-2xl">
                                {{ $project['title'] }}
                            </h3>

                            <div class="mt-6 grid gap-6 lg:grid-cols-12">
                                {{-- Project Details 2x2 Grid --}}
                                <div class="grid gap-4 sm:grid-cols-2 lg:col-span-8">
                                    <div class="rounded-xl border border-zinc-200/70 bg-canvas p-4">
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-sage-700">Deskripsi Proyek</p>
                                        <p class="mt-1.5 text-sm leading-relaxed text-zinc-600">{{ $project['description'] }}</p>
                                    </div>
                                    <div class="rounded-xl border border-zinc-200/70 bg-canvas p-4">
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-sage-700">Tujuan Proyek</p>
                                        <p class="mt-1.5 text-sm leading-relaxed text-zinc-600">{{ $project['objective'] }}</p>
                                    </div>
                                    <div class="rounded-xl border border-zinc-200/70 bg-canvas p-4">
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-sage-700">Kontribusi Pribadi</p>
                                        <p class="mt-1.5 text-sm leading-relaxed text-zinc-600">{{ $project['contribution'] }}</p>
                                    </div>
                                    <div class="rounded-xl border border-sage-200/80 bg-sage-50/60 p-4">
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-sage-800">Hasil Proyek</p>
                                        <p class="mt-1.5 text-sm leading-relaxed text-zinc-700">{{ $project['outcome'] }}</p>
                                    </div>
                                </div>

                                {{-- Supporting Documentation Thumbnail & Links --}}
                                <div class="flex flex-col justify-between gap-4 lg:col-span-4">
                                    @if (! empty($project['photos']))
                                        <div class="space-y-3">
                                            @foreach ($project['photos'] as $photo)
                                                <button
                                                    type="button"
                                                    data-lightbox-trigger
                                                    data-lightbox-group="projects"
                                                    data-lightbox-src="{{ asset($photo['src']) }}"
                                                    data-lightbox-title="{{ $project['title'] }}"
                                                    data-lightbox-category="Dokumentasi Proyek · {{ $project['type'] }}"
                                                    data-lightbox-date="{{ $project['date'] }}"
                                                    data-lightbox-caption="{{ $photo['caption'] }}"
                                                    class="group relative block w-full cursor-pointer overflow-hidden rounded-xl border border-zinc-200 bg-sage-50 text-left transition-all hover:border-sage-400"
                                                >
                                                    <div class="aspect-[16/10] overflow-hidden">
                                                        <img
                                                            src="{{ asset($photo['src']) }}"
                                                            alt="{{ $photo['caption'] }}"
                                                            class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                                        >
                                                    </div>
                                                    <div class="flex items-center justify-between gap-2 border-t border-zinc-200/70 bg-white px-3 py-2">
                                                        <span class="truncate text-xs text-zinc-600">{{ $photo['caption'] }}</span>
                                                        <span class="shrink-0 text-[11px] font-semibold text-sage-700">Preview</span>
                                                    </div>
                                                </button>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div>
                                        <p class="mb-2 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">Tautan Dokumen &amp; Lampiran</p>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($project['links'] as $link)
                                                <a
                                                    href="{{ $link['url'] }}"
                                                    @if (str_starts_with($link['url'], 'http')) target="_blank" rel="noopener noreferrer" @endif
                                                    title="{{ $link['note'] ?? $link['label'] }}"
                                                    class="inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3.5 py-2 text-xs font-semibold text-zinc-700 transition-colors hover:border-sage-400 hover:bg-sage-50 hover:text-sage-800"
                                                >
                                                    @if ($link['type'] === 'pdf')
                                                        <svg class="h-3.5 w-3.5 text-sage-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                            <polyline points="14 2 14 8 20 8" />
                                                        </svg>
                                                    @elseif ($link['type'] === 'ppt')
                                                        <svg class="h-3.5 w-3.5 text-sage-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                            <rect x="2" y="3" width="20" height="14" rx="2" />
                                                            <line x1="8" y1="21" x2="16" y2="21" />
                                                            <line x1="12" y1="17" x2="12" y2="21" />
                                                        </svg>
                                                    @elseif ($link['type'] === 'video')
                                                        <svg class="h-3.5 w-3.5 text-sage-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                            <polygon points="5 3 19 12 5 21 5 3" />
                                                        </svg>
                                                    @else
                                                        <svg class="h-3.5 w-3.5 text-sage-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                                                            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                                                        </svg>
                                                    @endif
                                                    <span>{{ $link['label'] }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- =================================================================
             05. DOCUMENTATION (Photo Gallery with Lightbox)
             ================================================================= --}}
        <section id="documentation" class="border-t border-zinc-200/70 bg-white/50 py-14 sm:py-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sage-600">05. DOCUMENTATION</p>
                    <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-zinc-950 sm:text-3xl">Activity Documentation</h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-zinc-600 sm:text-base">
                        {{ $documentation['intro'] }}
                    </p>
                </div>

                {{-- Category Filter Pills --}}
                <div class="mt-7 flex flex-wrap items-center gap-2" role="group" aria-label="Filter kategori dokumentasi">
                    @foreach ($documentation['categories'] as $catIndex => $cat)
                        <button
                            type="button"
                            data-doc-filter="{{ $cat['key'] }}"
                            class="cursor-pointer rounded-full border px-4 py-1.5 text-xs font-semibold transition-colors {{ $catIndex === 0 ? 'border-sage-700 bg-sage-700 text-white' : 'border-zinc-200 bg-white text-zinc-600 hover:border-sage-300 hover:text-sage-800' }}"
                        >
                            {{ $cat['label'] }}
                        </button>
                    @endforeach
                </div>

                {{-- Gallery Grid --}}
                <div class="mt-8 grid gap-6 sm:grid-cols-2">
                    @foreach ($documentation['items'] as $doc)
                        <figure
                            data-doc-card
                            data-doc-category="{{ $doc['category'] }}"
                            class="academic-card academic-card-hover overflow-hidden"
                        >
                            <button
                                type="button"
                                data-lightbox-trigger
                                data-lightbox-group="documentation"
                                data-lightbox-src="{{ asset($doc['image']) }}"
                                data-lightbox-title="{{ $doc['title'] }}"
                                data-lightbox-category="{{ $doc['category_label'] }}"
                                data-lightbox-date="{{ $doc['date'] }}"
                                data-lightbox-caption="{{ $doc['caption'] }}"
                                class="group relative block w-full cursor-pointer overflow-hidden bg-sage-50 focus:outline-none"
                            >
                                <div class="aspect-[16/10] overflow-hidden">
                                    <img
                                        src="{{ asset($doc['image']) }}"
                                        alt="{{ $doc['title'] }}"
                                        class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                    >
                                </div>
                                <span class="absolute right-3 top-3 inline-flex items-center gap-1 rounded-full border border-white/80 bg-white/90 px-2.5 py-1 text-[11px] font-semibold text-sage-800 shadow-xs backdrop-blur-xs transition-colors group-hover:bg-sage-700 group-hover:text-white">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7" />
                                    </svg>
                                    Perbesar
                                </span>
                            </button>

                            <figcaption class="p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-full bg-sage-100 px-2.5 py-0.5 text-[11px] font-semibold text-sage-800">
                                        {{ $doc['category_label'] }}
                                    </span>
                                    <span class="text-xs text-zinc-400">{{ $doc['date'] }}</span>
                                </div>
                                <h3 class="mt-2.5 text-base font-bold text-zinc-900">{{ $doc['title'] }}</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-zinc-600">{{ $doc['caption'] }}</p>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- =================================================================
             06. REFLECTION (Structured Closing Reflection)
             ================================================================= --}}
        <section id="reflection" class="border-t border-zinc-200/70 py-14 sm:py-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sage-600">06. REFLECTION</p>
                    <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-zinc-950 sm:text-3xl">Final Course Reflection</h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-zinc-600 sm:text-base">
                        {{ $reflection['intro'] }}
                    </p>
                </div>

                <div class="mt-9 grid gap-5 md:grid-cols-2">
                    @foreach ($reflection['sections'] as $item)
                        <article class="academic-card academic-card-hover flex flex-col p-6 sm:p-7">
                            <div class="flex items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-sage-100 font-mono text-xs font-bold text-sage-800">
                                    {{ $item['number'] }}
                                </span>
                                <h3 class="text-base font-bold leading-snug text-zinc-950">
                                    {{ $item['title'] }}
                                </h3>
                            </div>
                            <p class="mt-3.5 text-sm leading-relaxed text-zinc-600 sm:leading-7">
                                {{ $item['content'] }}
                            </p>
                        </article>
                    @endforeach
                </div>

                {{-- Closing Academic Signature Card --}}
                <div class="academic-card mt-8 border-sage-200/90 bg-sage-50/70 px-6 py-8 text-center sm:px-10">
                    <p class="mx-auto max-w-2xl text-base italic leading-relaxed text-sage-800 sm:text-lg" style="font-family: var(--font-serif);">
                        “Keselamatan kerja bukan sekadar pemenuhan prosedur di atas kertas, melainkan wujud nyata dari integritas, kepedulian, dan keberanian moral seorang profesional.”
                    </p>
                    <div class="mx-auto my-4 h-0.5 w-10 rounded-full bg-sage-400"></div>
                    <p class="text-sm font-bold text-zinc-900">{{ $home['identity']['nama_lengkap'] }}</p>
                    <p class="text-xs text-zinc-500">
                        NIM {{ $home['identity']['nim'] }} · {{ $home['identity']['prodi_fakultas'] }} · {{ $home['identity']['universitas'] }}
                    </p>
                </div>
            </div>
        </section>
    </main>

    {{-- Minimalist Academic Footer --}}
    <footer class="border-t border-zinc-200/80 bg-white py-8">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 text-center sm:flex-row sm:px-6 sm:text-left lg:px-8">
            <div>
                <p class="text-sm font-semibold text-zinc-900">{{ $meta['title'] }}</p>
                <p class="text-xs text-zinc-500">
                    &copy; 2026 {{ $home['identity']['nama_lengkap'] }} · {{ $meta['course_year'] }} · {{ $home['identity']['universitas'] }}
                </p>
            </div>
            <a
                href="#home"
                class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-canvas px-4 py-1.5 text-xs font-semibold text-zinc-600 transition-colors hover:border-sage-300 hover:bg-sage-50 hover:text-sage-800"
            >
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 19V5M5 12l7-7 7 7" />
                </svg>
                Kembali ke Atas
            </a>
        </div>
    </footer>

    {{-- =================================================================
         INTERACTIVE MODAL: LEARNING MATERIALS ("Read Full Assignment")
         ================================================================= --}}
    <div
        id="assignment-modal"
        class="fixed inset-0 z-50 hidden"
        role="dialog"
        aria-modal="true"
        aria-hidden="true"
        aria-labelledby="modal-module-title"
    >
        <div id="assignment-modal-backdrop" class="modal-backdrop fixed inset-0 bg-zinc-950/50 backdrop-blur-xs"></div>

        <div class="fixed inset-0 flex items-center justify-center p-4 sm:p-6">
            <div class="modal-panel relative flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-2xl">
                {{-- Modal Header --}}
                <div class="flex items-start justify-between gap-4 border-b border-zinc-200/80 bg-canvas px-6 py-5">
                    <div>
                        <p id="modal-module-heading" class="text-xs font-bold uppercase tracking-wider text-sage-700"></p>
                        <p id="modal-module-tag" class="mt-1 text-[11px] font-semibold uppercase tracking-[0.14em] text-zinc-500"></p>
                    </div>
                    <button
                        type="button"
                        data-close-assignment
                        aria-label="Tutup modal tugas"
                        class="inline-flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-zinc-200 bg-white text-zinc-500 transition-colors hover:border-sage-300 hover:bg-sage-50 hover:text-sage-800"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M6 6l12 12M18 6l-12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Modal Scrollable Body --}}
                <div id="assignment-modal-scroll" class="overflow-y-auto px-6 py-6 sm:px-8">
                    <h3 id="modal-module-title" class="text-2xl font-bold leading-snug tracking-tight text-zinc-950"></h3>
                    <p id="modal-module-subtitle" class="mt-1.5 text-sm italic text-zinc-600 sm:text-base"></p>

                    <div class="mt-5 flex items-center gap-3 rounded-xl border border-zinc-200/80 bg-canvas p-3.5">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-sage-100 text-sage-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="16" y1="13" x2="8" y2="13" />
                                <line x1="16" y1="17" x2="8" y2="17" />
                            </svg>
                        </div>
                        <div>
                            <p id="modal-assignment-title" class="text-sm font-bold text-zinc-900"></p>
                            <p id="modal-assignment-meta" class="text-xs text-zinc-500"></p>
                        </div>
                    </div>

                    <div id="modal-highlights" class="mt-4 flex flex-wrap gap-2"></div>

                    <div class="mt-6 space-y-5">
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-[0.14em] text-zinc-500">Deskripsi Materi</h4>
                            <p id="modal-description" class="mt-2 text-sm leading-relaxed text-zinc-700 sm:text-[15px] sm:leading-7"></p>
                        </div>

                        <div class="rounded-xl border border-sage-200 bg-sage-50/75 p-5">
                            <h4 class="text-xs font-bold uppercase tracking-[0.14em] text-sage-800">Hal yang Dipelajari</h4>
                            <p id="modal-lessons" class="mt-2 text-sm leading-relaxed text-zinc-800 sm:text-[15px] sm:leading-7"></p>
                        </div>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="flex items-center justify-between gap-3 border-t border-zinc-200/80 bg-canvas px-6 py-4">
                    <div class="flex items-center gap-2">
                        <button
                            id="assignment-prev-btn"
                            type="button"
                            class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-zinc-200 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-700 transition-colors hover:border-sage-300 hover:bg-sage-50"
                        >
                            &larr; Sebelumnya
                        </button>
                        <span id="modal-module-counter" class="px-1 font-mono text-xs text-zinc-500"></span>
                        <button
                            id="assignment-next-btn"
                            type="button"
                            class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-zinc-200 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-700 transition-colors hover:border-sage-300 hover:bg-sage-50"
                        >
                            Berikutnya &rarr;
                        </button>
                    </div>

                    <button
                        type="button"
                        data-close-assignment
                        class="cursor-pointer rounded-xl bg-sage-700 px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-sage-800"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- =================================================================
         INTERACTIVE LIGHTBOX: DOCUMENTATION & PROJECT PHOTO PREVIEW
         ================================================================= --}}
    <div
        id="lightbox-modal"
        class="fixed inset-0 z-50 hidden"
        role="dialog"
        aria-modal="true"
        aria-hidden="true"
        aria-labelledby="lightbox-title"
    >
        <div id="lightbox-backdrop" class="modal-backdrop fixed inset-0 bg-zinc-950/75 backdrop-blur-xs"></div>

        <div class="fixed inset-0 flex items-center justify-center p-4 sm:p-6">
            <div class="modal-panel relative flex max-h-[92vh] w-full max-w-4xl flex-col overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-2xl">
                <div class="flex items-center justify-between gap-4 border-b border-zinc-200/80 px-5 py-3.5">
                    <div class="flex items-center gap-2.5">
                        <span id="lightbox-category" class="rounded-full bg-sage-100 px-3 py-0.5 text-xs font-semibold text-sage-800"></span>
                        <span id="lightbox-date" class="text-xs text-zinc-400"></span>
                    </div>
                    <button
                        type="button"
                        data-close-lightbox
                        aria-label="Tutup pratinjau foto"
                        class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg border border-zinc-200 bg-white text-zinc-500 transition-colors hover:bg-sage-50 hover:text-sage-800"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M6 6l12 12M18 6l-12 12" />
                        </svg>
                    </button>
                </div>

                <div class="relative flex items-center justify-center bg-sage-50 p-3 sm:p-5">
                    <button
                        id="lightbox-prev-btn"
                        type="button"
                        aria-label="Foto sebelumnya"
                        class="absolute left-3 top-1/2 z-10 -translate-y-1/2 cursor-pointer rounded-full border border-zinc-200 bg-white/95 p-2 text-zinc-700 shadow-sm transition-colors hover:bg-sage-700 hover:text-white"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 18l-6-6 6-6" />
                        </svg>
                    </button>

                    <img
                        id="lightbox-img"
                        src=""
                        alt=""
                        class="max-h-[58vh] w-auto rounded-xl border border-zinc-200/80 bg-white object-contain shadow-xs"
                    >

                    <button
                        id="lightbox-next-btn"
                        type="button"
                        aria-label="Foto berikutnya"
                        class="absolute right-3 top-1/2 z-10 -translate-y-1/2 cursor-pointer rounded-full border border-zinc-200 bg-white/95 p-2 text-zinc-700 shadow-sm transition-colors hover:bg-sage-700 hover:text-white"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 18l6-6-6-6" />
                        </svg>
                    </button>
                </div>

                <div class="border-t border-zinc-200/80 bg-white px-6 py-4">
                    <h3 id="lightbox-title" class="text-base font-bold text-zinc-900"></h3>
                    <p id="lightbox-caption" class="mt-1 text-sm leading-relaxed text-zinc-600"></p>
                </div>
            </div>
        </div>
    </div>

    {{-- Serialized Learning Materials Data for Modal --}}
    <script id="learning-modules-data" type="application/json">@json($learningMaterials['modules'])</script>
</body>
</html>
