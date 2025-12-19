<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <h1 class="text-3xl font-bold text-navy-900">Halo, {{ $user->name }}</h1>
            <p class="text-slate-600 mt-2">Pilih kategori project yang ingin kamu ikuti.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <a href="https://magang.dinkominfo.banyumaskab.go.id" target="_blank"
                class="group bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg p-8 shadow-sm hover:shadow-md hover:border-zinc-300 transition-all">
                <div class="flex flex-col items-center text-center space-y-4">
                    <div class="p-4 bg-gray-100 rounded-full group-hover:bg-navy-700 transition-colors">
                        <svg class="h-8 w-8 text-navy-900 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-navy-900 mb-2">Project Magang</h3>
                        <p class="text-sm text-slate-600">Dapatkan pengalaman kerja profesional di industri</p>
                    </div>
                    <div class="inline-flex items-center text-sm font-medium text-navy-900">
                        Buka Portal <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </div>
                </div>
            </a>

            <a href="{{ route('mahasiswa.projects.index', ['category' => 'kolaborasi']) }}"
                class="group bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg p-8 shadow-sm hover:shadow-md hover:border-zinc-300 transition-all">
                <div class="flex flex-col items-center text-center space-y-4">
                    <div class="p-4 bg-gray-100 rounded-full group-hover:bg-navy-700 transition-colors">
                        <svg class="h-8 w-8 text-navy-900 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-navy-900 mb-2">Project Kolaborasi</h3>
                        <p class="text-sm text-slate-600">Kerjasama dengan institusi dan organisasi eksternal</p>
                    </div>
                    <div class="inline-flex items-center text-sm font-medium text-navy-900">
                        Lihat Project →
                    </div>
                </div>
            </a>

            <a href="{{ route('mahasiswa.projects.index', ['category' => 'penelitian']) }}"
                class="group bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg p-8 shadow-sm hover:shadow-md hover:border-zinc-300 transition-all">
                <div class="flex flex-col items-center text-center space-y-4">
                    <div class="p-4 bg-gray-100 rounded-full group-hover:bg-navy-700 transition-colors">
                        <svg class="h-8 w-8 text-navy-900 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-navy-900 mb-2">Project Penelitian</h3>
                        <p class="text-sm text-slate-600">Berkontribusi dalam penelitian akademik dan ilmiah</p>
                    </div>
                    <div class="inline-flex items-center text-sm font-medium text-navy-900">
                        Lihat Project →
                    </div>
                </div>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm">
                <div class="px-6 py-5 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-navy-900">Pengumuman Terbaru</h2>
                </div>
                @if($announcements->count() > 0)
                    <div class="divide-y divide-zinc-200">
                        @foreach($announcements as $announcement)
                            <div class="px-6 py-4">
                                <div class="flex items-start space-x-3">
                                    <div class="flex-shrink-0 mt-1">
                                        <svg class="h-5 w-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-sm font-medium text-navy-900">{{ $announcement->title }}</h3>
                                        <p class="text-sm text-slate-600 mt-1">{{ $announcement->message }}</p>
                                        <p class="text-xs text-slate-500 mt-2">{{ $announcement->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="px-6 py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                        </svg>
                        <p class="mt-2 text-sm text-slate-500">Belum ada pengumuman.</p>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm">
            <div class="px-6 py-5 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-navy-900">Project Terbaru</h2>
                    <a href="{{ route('mahasiswa.projects.index') }}"
                        class="text-sm font-medium text-navy-900 hover:text-navy-700">
                        Lihat Semua →
                    </a>
                </div>
            </div>
            <div class="divide-y divide-zinc-200">
                @forelse($latestProjects as $project)
                    <a href="{{ route('mahasiswa.projects.show', $project->slug) }}"
                        class="block hover:bg-gray-50 transition-colors">
                        <div class="px-6 py-4">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <h3 class="text-base font-medium text-navy-900 mb-1">{{ $project->title }}</h3>
                                    <p class="text-sm text-slate-600 line-clamp-2 mb-2">{{ $project->description }}</p>
                                    <div class="flex items-center space-x-4 text-xs">
                                        <span
                                            class="px-2.5 py-1 text-xs font-medium text-navy-700 bg-gray-100 rounded-full">{{ ucfirst($project->category) }}</span>
                                        @if ($project->quota > 0)
                                            <span
                                                class="text-slate-500">{{ $project->acceptedCount() }}/{{ $project->quota }}
                                                peserta</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <svg class="w-5 h-5 text-zinc-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-zinc-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-navy-900">Belum ada project tersedia</h3>
                        <p class="mt-1 text-sm text-slate-500">Project baru akan segera ditambahkan</p>
                    </div>
                @endforelse
            </div>
        </div>
        </div>
    </div>
</div>
