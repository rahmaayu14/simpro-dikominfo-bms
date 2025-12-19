<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('admin.projects.index') }}" wire:navigate class="text-sm text-slate-600 hover:text-navy-900 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Kembali ke Daftar Project
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-start justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-navy-900">{{ $project->title }}</h1>
                            <div class="flex items-center gap-3 mt-2">
                                <span class="px-2.5 py-1 text-xs font-medium text-navy-700 bg-gray-100 rounded-full">
                                    {{ ucfirst($project->category) }}
                                </span>
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full
                                    @if($project->status === 'open') bg-green-50 text-green-700 border border-green-200
                                    @elseif($project->status === 'closed') bg-red-50 text-red-700 border border-red-200
                                    @else bg-gray-100 text-navy-700 @endif">
                                    {{ $project->status === 'open' ? 'Terbuka' : ($project->status === 'closed' ? 'Ditutup' : 'Diarsipkan') }}
                                </span>
                            </div>
                        </div>
                        <a href="{{ route('admin.projects.edit', $project->id) }}" 
                           class="px-4 py-2 bg-navy-700 text-white rounded-lg text-sm font-medium hover:bg-navy-800">
                            Edit Project
                        </a>
                    </div>
                </div>

                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-sm font-medium text-navy-700 mb-2">Deskripsi</h3>
                    <p class="text-slate-600">{{ $project->description }}</p>
                </div>

                <div class="p-6 border-b border-gray-200 grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-xs text-slate-500">Kuota</p>
                        <p class="text-sm font-medium text-navy-900">{{ $project->acceptedCount() }} / {{ $project->quota }}</p>
                    </div>
                    @if($project->start_date)
                    <div>
                        <p class="text-xs text-slate-500">Tanggal Mulai</p>
                        <p class="text-sm font-medium text-navy-900">{{ $project->start_date->format('d M Y') }}</p>
                    </div>
                    @endif
                    @if($project->end_date)
                    <div>
                        <p class="text-xs text-slate-500">Tanggal Selesai</p>
                        <p class="text-sm font-medium text-navy-900">{{ $project->end_date->format('d M Y') }}</p>
                    </div>
                    @endif
                    @if($project->mentor_name)
                    <div>
                        <p class="text-xs text-slate-500">Mentor</p>
                        <p class="text-sm font-medium text-navy-900">{{ $project->mentor_name }}</p>
                    </div>
                    @endif
                </div>

                @if($project->document_file)
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-sm font-medium text-navy-700 mb-2">Dokumen Pendukung</h3>
                    <a href="{{ Storage::url($project->document_file) }}" target="_blank" 
                       class="inline-flex items-center px-4 py-2 bg-gray-100 rounded-lg text-sm font-medium text-navy-700 hover:bg-zinc-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download Dokumen
                    </a>
                </div>
                @endif

                <div class="p-6">
                    <h3 class="text-sm font-medium text-navy-700 mb-4">Pendaftar ({{ $project->registrations->count() }})</h3>
                    @if($project->registrations->count() > 0)
                        <div class="space-y-3">
                            @foreach($project->registrations as $registration)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-navy-900">{{ $registration->user->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $registration->user->email }}</p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 text-xs font-medium rounded-full
                                            @if($registration->current_stage === 'submitted') bg-yellow-50 text-yellow-700
                                            @elseif($registration->current_stage === 'project_ongoing') bg-blue-50 text-blue-700
                                            @elseif($registration->current_stage === 'completed') bg-green-50 text-green-700
                                            @elseif($registration->current_stage === 'rejected') bg-red-50 text-red-700
                                            @else bg-gray-100 text-navy-700 @endif">
                                            {{ $registration->stage_label }}
                                        </span>
                                        <a href="{{ route('admin.registrations.show', $registration->id) }}" 
                                           class="text-sm text-slate-600 hover:text-navy-900 font-medium">Detail</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-slate-500">
                            <p>Belum ada pendaftar untuk project ini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
