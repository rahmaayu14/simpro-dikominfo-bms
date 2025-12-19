<div>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-navy-900">Dashboard</h1>
                <p class="text-slate-500 mt-1">Selamat datang di panel admin SIMPRO</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
                <a href="{{ route('admin.projects.index') }}" wire:navigate
                   class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md hover:border-navy-300 transition-all group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium">Total Project</p>
                            <p class="text-2xl font-bold text-navy-900 mt-1">{{ $stats['total_projects'] }}</p>
                        </div>
                        <div class="w-10 h-10 bg-navy-100 rounded-lg flex items-center justify-center group-hover:bg-navy-200 transition-colors">
                            <svg class="w-5 h-5 text-navy-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                            </svg>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.projects.index', ['statusFilter' => 'open']) }}" wire:navigate
                   class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md hover:border-emerald-300 transition-all group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium">Project Terbuka</p>
                            <p class="text-2xl font-bold text-navy-900 mt-1">{{ $stats['open_projects'] }}</p>
                        </div>
                        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center group-hover:bg-emerald-200 transition-colors">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.mahasiswa.index') }}" wire:navigate
                   class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md hover:border-sky-300 transition-all group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium">Total Mahasiswa</p>
                            <p class="text-2xl font-bold text-navy-900 mt-1">{{ $stats['total_students'] }}</p>
                        </div>
                        <div class="w-10 h-10 bg-sky-100 rounded-lg flex items-center justify-center group-hover:bg-sky-200 transition-colors">
                            <svg class="w-5 h-5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.registrations.index', ['stageFilter' => 'submitted']) }}" wire:navigate
                   class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md hover:border-amber-300 transition-all group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium">Menunggu Validasi</p>
                            <p class="text-2xl font-bold text-navy-900 mt-1">{{ $stats['pending_registrations'] }}</p>
                        </div>
                        <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center group-hover:bg-amber-200 transition-colors">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.registrations.index', ['stageFilter' => 'project_ongoing']) }}" wire:navigate
                   class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md hover:border-indigo-300 transition-all group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium">Project Berjalan</p>
                            <p class="text-2xl font-bold text-navy-900 mt-1">{{ $stats['ongoing_projects'] }}</p>
                        </div>
                        <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center group-hover:bg-indigo-200 transition-colors">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                    </div>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-navy-900">Mahasiswa per Kampus</h3>
                        <p class="text-sm text-slate-500 mt-0.5">Distribusi mahasiswa berdasarkan institusi</p>
                    </div>
                    <div class="p-6">
                        @if($studentsByInstitution->count() > 0)
                            @php 
                                $total = $studentsByInstitution->sum('count');
                                $colors = ['#2B3D5B', '#7C8594', '#94A3B8', '#64748B', '#475569', '#334155'];
                                $offset = 0;
                            @endphp
                            <div class="flex items-center gap-6">
                                <div class="relative w-40 h-40 flex-shrink-0">
                                    <svg viewBox="0 0 36 36" class="w-full h-full transform -rotate-90">
                                        @foreach($studentsByInstitution->take(6) as $index => $item)
                                            @php
                                                $percentage = ($item->count / $total) * 100;
                                                $dashArray = $percentage . ' ' . (100 - $percentage);
                                                $color = $colors[$index % count($colors)];
                                            @endphp
                                            <circle
                                                cx="18" cy="18" r="15.915"
                                                fill="transparent"
                                                stroke="{{ $color }}"
                                                stroke-width="3.5"
                                                stroke-dasharray="{{ $dashArray }}"
                                                stroke-dashoffset="{{ -$offset }}"
                                                class="transition-all duration-500"
                                            />
                                            @php $offset += $percentage; @endphp
                                        @endforeach
                                    </svg>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="text-center">
                                            <p class="text-2xl font-bold text-navy-900">{{ $total }}</p>
                                            <p class="text-xs text-slate-500">Total</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-1 space-y-2">
                                    @foreach($studentsByInstitution->take(6) as $index => $item)
                                        @php $color = $colors[$index % count($colors)]; @endphp
                                        <div class="flex items-center gap-2">
                                            <div class="w-3 h-3 rounded-full flex-shrink-0" style="background-color: {{ $color }}"></div>
                                            <span class="text-sm text-navy-800 truncate flex-1" title="{{ $item->institution }}">{{ Str::limit($item->institution, 25) }}</span>
                                            <span class="text-sm font-medium text-slate-600">{{ $item->count }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="text-center py-8 text-slate-500">
                                <p>Belum ada data institusi</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-navy-900">Status Pendaftaran</h3>
                        <p class="text-sm text-slate-500 mt-0.5">Distribusi tahapan pendaftaran project</p>
                    </div>
                    <div class="p-6">
                        @if($registrationsByStatus->count() > 0)
                            @php $totalRegs = $registrationsByStatus->sum(); @endphp
                            <div class="space-y-4">
                                @php
                                    $colors = [
                                        'Menunggu' => ['bg' => 'bg-amber-500', 'light' => 'bg-amber-100'],
                                        'Review Dokumen' => ['bg' => 'bg-violet-500', 'light' => 'bg-violet-100'],
                                        'Wawancara' => ['bg' => 'bg-indigo-500', 'light' => 'bg-indigo-100'],
                                        'Sedang Berjalan' => ['bg' => 'bg-sky-500', 'light' => 'bg-sky-100'],
                                        'Selesai' => ['bg' => 'bg-emerald-500', 'light' => 'bg-emerald-100'],
                                        'Ditolak' => ['bg' => 'bg-rose-500', 'light' => 'bg-rose-100'],
                                    ];
                                @endphp
                                @foreach($registrationsByStatus as $label => $count)
                                    <div>
                                        <div class="flex justify-between text-sm mb-1.5">
                                            <span class="text-navy-800 font-medium">{{ $label }}</span>
                                            <span class="text-slate-500">{{ $count }} ({{ round(($count / $totalRegs) * 100) }}%)</span>
                                        </div>
                                        <div class="w-full bg-gray-100 rounded-full h-2">
                                            <div class="{{ $colors[$label]['bg'] ?? 'bg-slate-500' }} h-2 rounded-full transition-all" style="width: {{ ($count / $totalRegs) * 100 }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-slate-500">
                                <p>Belum ada data pendaftaran</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-navy-900">Pendaftaran Terbaru</h3>
                        <p class="text-sm text-slate-500 mt-0.5">5 pendaftaran terakhir</p>
                    </div>
                    @if($recentRegistrations->count() > 0)
                        <a href="{{ route('admin.registrations.index') }}" wire:navigate
                           class="text-sm text-navy-700 hover:text-navy-900 font-medium">
                            Lihat Semua
                        </a>
                    @endif
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        @forelse($recentRegistrations as $registration)
                            <a href="{{ route('admin.registrations.show', $registration->id) }}" wire:navigate
                               class="flex items-center justify-between p-3 bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-navy-900 truncate">{{ $registration->user->name }}</p>
                                    <p class="text-xs text-slate-500 truncate">{{ $registration->project->title }}</p>
                                </div>
                                <div class="ml-4 flex-shrink-0">
                                    <span class="px-2.5 py-1 text-xs font-medium rounded-full
                                        @if($registration->current_stage === 'submitted') bg-amber-50 text-amber-700 border border-amber-200
                                        @elseif($registration->current_stage === 'document_review') bg-violet-50 text-violet-700 border border-violet-200
                                        @elseif($registration->current_stage === 'interview') bg-indigo-50 text-indigo-700 border border-indigo-200
                                        @elseif($registration->current_stage === 'project_ongoing') bg-sky-50 text-sky-700 border border-sky-200
                                        @elseif($registration->current_stage === 'completed') bg-emerald-50 text-emerald-700 border border-emerald-200
                                        @elseif($registration->current_stage === 'rejected') bg-rose-50 text-rose-700 border border-rose-200
                                        @else bg-slate-50 text-slate-700 border border-slate-200 @endif">
                                        {{ $registration->stage_label }}
                                    </span>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-8 text-slate-500">
                                <p>Tidak ada pendaftaran terbaru</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
