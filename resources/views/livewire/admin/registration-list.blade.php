<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session()->has('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-navy-900">Validasi Pendaftaran</h3>
                </div>

                <div class="p-6 border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <flux:input wire:model.live="search" type="text" placeholder="Cari Nama..." />
                        </div>
                        <div>
                            <flux:select wire:model.live="stageFilter">
                                <option value="">Semua Tahap</option>
                                <option value="submitted">Diajukan</option>
                                <option value="document_review">Peninjauan Dokumen</option>
                                <option value="interview">Wawancara</option>
                                <option value="project_ongoing">Project Berjalan</option>
                                <option value="completed">Selesai</option>
                                <option value="rejected">Ditolak</option>
                            </flux:select>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-zinc-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Mahasiswa</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Project</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Tahap Saat Ini</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Tanggal Daftar</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-zinc-200">
                                @forelse($registrations as $registration)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-navy-900">{{ $registration->user->name }}</div>
                                        <div class="text-sm text-slate-500">{{ $registration->user->email }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-navy-900">{{ $registration->project->title }}</div>
                                        @if($registration->cv_file)
                                            <a href="{{ Storage::url($registration->cv_file) }}" target="_blank" class="text-xs text-navy-900 hover:text-navy-700 font-medium">View CV</a>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 text-xs font-medium rounded-full
                                            @if($registration->current_stage === 'submitted') bg-yellow-50 text-yellow-700 border border-yellow-200
                                            @elseif($registration->current_stage === 'document_review') bg-blue-50 text-blue-700 border border-blue-200
                                            @elseif($registration->current_stage === 'interview') bg-purple-50 text-purple-700 border border-purple-200
                                            @elseif($registration->current_stage === 'project_ongoing') bg-indigo-50 text-indigo-700 border border-indigo-200
                                            @elseif($registration->current_stage === 'completed') bg-green-50 text-green-700 border border-green-200
                                            @elseif($registration->current_stage === 'rejected') bg-red-50 text-red-700 border border-red-200
                                            @endif">
                                            {{ $registration->stage_label }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                        {{ $registration->submitted_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                        <a href="{{ route('admin.registrations.show', $registration->id) }}"
                                            class="text-navy-900 hover:text-navy-700 font-medium">
                                            Lihat Detail
                                        </a>
                                        @if($registration->isActive())
                                            @if($registration->current_stage !== 'project_ongoing')
                                                <button wire:click="approve({{ $registration->id }})" wire:confirm="Setujui pendaftaran ini?" class="text-green-600 hover:text-green-800 font-medium">Setujui</button>
                                            @endif
                                            <button wire:click="reject({{ $registration->id }})" wire:confirm="Tolak pendaftaran ini?" class="text-red-600 hover:text-red-800 font-medium">Tolak</button>
                                        @else
                                            <span class="text-slate-500 font-medium">{{ $registration->current_stage === 'completed' ? 'Selesai' : 'Ditolak' }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-sm text-slate-500">
                                        Tidak ada pendaftaran ditemukan
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $registrations->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
