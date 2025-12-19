<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-navy-900">Project Tersedia</h1>
                    <p class="text-slate-600 mt-2">Jelajahi dan daftar ke project penelitian, kolaborasi, dan magang</p>
                </div>
                <a href="{{ route('mahasiswa.proposals.create') }}" class="inline-flex items-center px-4 py-2 bg-navy-700 text-white rounded-lg text-sm font-medium hover:bg-navy-800">
                    <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Ajukan Project Baru
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm mb-6 p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <flux:input wire:model.live="search" type="text" placeholder="Cari project..." />
                    </div>
                    <div>
                        <flux:select wire:model.live="categoryFilter">
                            <option value="">Semua Kategori</option>
                            <option value="penelitian">Penelitian</option>
                            <option value="kolaborasi">Kolaborasi</option>
                            <option value="magang">Magang</option>
                        </flux:select>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($projects as $project)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow p-6">
                    <div class="space-y-3 mb-4">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 text-xs font-medium text-navy-700 bg-gray-100 rounded-full">{{ ucfirst($project->category) }}</span>
                            @if($project->isFull())
                                <span class="px-2.5 py-1 text-xs font-medium text-navy-700 bg-gray-100 rounded-full">Penuh</span>
                            @endif
                        </div>

                        <h3 class="text-lg font-semibold text-navy-900">{{ $project->title }}</h3>
                        <p class="text-sm text-slate-600 line-clamp-3">{{ $project->description }}</p>
                    </div>

                    <div class="py-4 border-t border-gray-200 space-y-2 text-sm text-slate-600">
                        @if($project->mentor_name)
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            {{ $project->mentor_name }}
                        </div>
                        @endif

                        @if($project->quota > 0)
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            {{ $project->acceptedCount() }} / {{ $project->quota }} terisi
                        </div>
                        @endif

                        @if($project->start_date && $project->end_date)
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ $project->start_date->format('M d') }} - {{ $project->end_date->format('M d, Y') }}
                        </div>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-gray-200">
                        <a href="{{ route('mahasiswa.projects.show', $project->slug) }}" class="block w-full text-center px-4 py-2 bg-navy-700 text-white text-sm font-medium rounded-lg hover:bg-navy-800 transition-colors">
                            Lihat Detail
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-navy-900">Tidak ada project ditemukan</h3>
                    <p class="mt-1 text-sm text-slate-500">Coba sesuaikan pencarian atau filter Anda.</p>
                </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $projects->links() }}
            </div>
        </div>
    </div>
</div>
