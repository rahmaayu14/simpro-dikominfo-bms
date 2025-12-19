<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session()->has('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-navy-900">Kelola Project</h3>
                    <a href="{{ route('admin.projects.create') }}"
                        class="inline-flex items-center px-4 py-2 bg-navy-700 border border-transparent rounded-lg font-medium text-sm text-white hover:bg-navy-800">
                        Buat Project Baru
                    </a>
                </div>

                <div class="p-6 border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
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
                        <div>
                            <flux:select wire:model.live="statusFilter">
                                <option value="">Semua Status</option>
                                <option value="open">Terbuka</option>
                                <option value="closed">Ditutup</option>
                                <option value="archived">Diarsipkan</option>
                            </flux:select>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-zinc-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">
                                        Judul</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">
                                        Kategori</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">
                                        Kuota</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">
                                        Status</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-zinc-200">
                                @forelse($projects as $project)
                                    <tr>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-navy-900">{{ $project->title }}</div>
                                            <div class="text-sm text-slate-500">Created:
                                                {{ $project->created_at->format('M d, Y') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                class="px-2.5 py-1 text-xs font-medium text-navy-700 bg-gray-100 rounded-full">
                                                {{ ucfirst($project->category) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                            {{ $project->acceptedCount() }} / {{ $project->quota }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                class="px-2.5 py-1 text-xs font-medium rounded-full
                                            @if ($project->status === 'open') bg-green-50 text-green-700 border border-green-200
                                            @elseif($project->status === 'closed') bg-red-50 text-red-700 border border-red-200
                                            @else bg-gray-100 text-navy-700 @endif\">
                                            {{ $project->status === 'open' ? 'Terbuka' : ($project->status === 'closed' ? 'Ditutup' : 'Diarsipkan') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-3">
                                        <a href="{{ route('admin.projects.show', $project->id) }}" wire:navigate
                                            class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                                        <a href="{{ route('admin.projects.edit', $project->id) }}"
                                            class="text-navy-900 hover:text-navy-700 font-medium">Edit</a>
                                        <button wire:click="deleteProject({{ $project->id }})"
                                            wire:confirm="Apakah Anda yakin ingin menghapus project ini?"
                                            class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                    </td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-sm text-slate-500">
                                            Tidak ada project ditemukan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $projects->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($showDetailModal && $selectedProject)
    <div x-data="{ open: @entangle('showDetailModal') }"
         x-show="open"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="modal-title"
         role="dialog"
         aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="open"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-navy-700 bg-opacity-75 transition-opacity"
                 @click="$wire.closeDetailModal()"></div>

            <div x-show="open"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                <div class="bg-white">
                    <div class="p-6 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-navy-900">Detail Project</h3>
                            <button wire:click="closeDetailModal" class="text-zinc-400 hover:text-slate-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="p-6 space-y-6 max-h-96 overflow-y-auto">
                        <div>
                            <h4 class="text-lg font-semibold text-navy-900">{{ $selectedProject->title }}</h4>
                            <p class="text-sm text-slate-500 mt-1">{{ ucfirst($selectedProject->category) }} • {{ $selectedProject->status === 'open' ? 'Terbuka' : ($selectedProject->status === 'closed' ? 'Ditutup' : 'Diarsipkan') }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-slate-600">{{ $selectedProject->description }}</p>
                        </div>

                        @if($selectedProject->document_file)
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-navy-700">Dokumen Pendukung</span>
                                <a href="{{ Storage::url($selectedProject->document_file) }}" target="_blank" class="text-sm text-navy-900 hover:text-navy-700 font-medium underline">Download</a>
                            </div>
                        </div>
                        @endif

                        <div>
                            <h5 class="text-sm font-medium text-navy-700 mb-3">Pendaftar ({{ $selectedProject->registrations->count() }})</h5>
                            @if($selectedProject->registrations->count() > 0)
                                <div class="space-y-2">
                                    @foreach($selectedProject->registrations as $registration)
                                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-navy-900">{{ $registration->user->name }}</p>
                                                <p class="text-xs text-slate-500">{{ $registration->user->email }}</p>
                                            </div>
                                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                                @if($registration->current_stage === 'submitted') bg-yellow-50 text-yellow-700
                                                @elseif($registration->current_stage === 'project_ongoing') bg-blue-50 text-blue-700
                                                @elseif($registration->current_stage === 'completed') bg-green-50 text-green-700
                                                @elseif($registration->current_stage === 'rejected') bg-red-50 text-red-700
                                                @else bg-gray-100 text-navy-700 @endif">
                                                {{ $registration->stage_label }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-slate-500">Belum ada pendaftar</p>
                            @endif
                        </div>
                    </div>

                    <div class="p-6 border-t border-gray-200 flex justify-end">
                        <button wire:click="closeDetailModal" class="px-4 py-2 bg-gray-100 text-navy-700 rounded-lg text-sm font-medium hover:bg-zinc-200">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
