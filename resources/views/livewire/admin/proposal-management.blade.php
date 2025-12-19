<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session()->has('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center space-x-3">
                    <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-navy-900">Kelola Proposal Mahasiswa</h3>
                    <p class="text-sm text-slate-600 mt-1">Review dan kelola proposal project dari mahasiswa</p>
                </div>

                <div class="overflow-x-auto">
                    @if($proposals->count() > 0)
                        <table class="min-w-full divide-y divide-zinc-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Mahasiswa</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Judul Project</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Kategori</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-zinc-200">
                                @foreach($proposals as $proposal)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-navy-900">{{ $proposal->user->name }}</div>
                                            <div class="text-sm text-slate-500">{{ $proposal->user->email }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-navy-900">{{ $proposal->title }}</div>
                                            <div class="text-sm text-slate-600 line-clamp-2 max-w-md">{{ Str::limit($proposal->description, 100) }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $proposal->category === 'penelitian' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                                {{ ucfirst($proposal->category) }}
                                            </span>
                                            <span class="ml-2 px-2 py-1 text-xs font-medium rounded-full
                                                @if($proposal->status === 'pending') bg-yellow-100 text-yellow-800
                                                @elseif($proposal->status === 'accepted') bg-green-100 text-green-800
                                                @else bg-red-100 text-red-800 @endif">
                                                @if($proposal->status === 'pending') Pending
                                                @elseif($proposal->status === 'accepted') Diterima
                                                @else Ditolak @endif
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                            {{ $proposal->created_at->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <button wire:click="openDetailModal({{ $proposal->id }})"
                                                class="px-3 py-1.5 bg-gray-100 text-navy-700 rounded-lg hover:bg-zinc-200 transition">
                                                Detail
                                            </button>
                                            @if($proposal->status === 'pending')
                                                <button wire:click="accept({{ $proposal->id }})"
                                                    class="px-3 py-1.5 bg-navy-700 text-white rounded-lg hover:bg-navy-800 transition">
                                                    Terima
                                                </button>
                                                <button wire:click="openRejectModal({{ $proposal->id }})"
                                                    class="px-3 py-1.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                                    Tolak
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="px-6 py-4 border-t border-gray-200">
                            {{ $proposals->links() }}
                        </div>
                    @else
                        <div class="p-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-navy-900">Tidak ada proposal pending</h3>
                            <p class="mt-1 text-sm text-slate-500">Semua proposal telah direview.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($showRejectModal)
        <div x-data="{ open: @entangle('showRejectModal') }"
             x-show="open"
             x-cloak
             class="fixed inset-0 z-50 overflow-y-auto"
             aria-labelledby="modal-title"
             role="dialog"
             aria-modal="true">
            <div class="fixed inset-0 bg-navy-700 bg-opacity-75 transition-opacity"
                 @click="$wire.closeRejectModal()"></div>

            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="relative bg-white rounded-lg shadow-xl max-w-lg w-full p-6"
                     @click.stop>
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-navy-900">Tolak Proposal</h3>
                        <button @click="$wire.closeRejectModal()" class="text-zinc-400 hover:text-slate-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <form wire:submit="confirmReject">
                        <div class="mb-4">
                            <label for="rejectFeedback" class="block text-sm font-medium text-navy-700 mb-2">Alasan Penolakan</label>
                            <flux:textarea wire:model="rejectFeedback" id="rejectFeedback" rows="5"
                                placeholder="Jelaskan alasan mengapa proposal ditolak..." />
                            @error('rejectFeedback') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center justify-end space-x-3">
                            <button type="button" @click="$wire.closeRejectModal()"
                                class="px-4 py-2 bg-white border border-zinc-300 rounded-lg text-sm font-medium text-navy-700 hover:bg-gray-50">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700">
                                Tolak Proposal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if($showDetailModal && $selectedProposal)
        <div x-data="{ open: @entangle('showDetailModal') }"
             x-show="open"
             x-cloak
             class="fixed inset-0 z-50 overflow-y-auto"
             aria-labelledby="modal-title"
             role="dialog"
             aria-modal="true">
            <div class="fixed inset-0 bg-navy-700 bg-opacity-75 transition-opacity"
                 @click="$wire.closeDetailModal()"></div>

            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="relative bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto"
                     @click.stop>
                    <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-navy-900">Detail Proposal</h3>
                        <button @click="$wire.closeDetailModal()" class="text-zinc-400 hover:text-slate-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="p-6 space-y-6">
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <h5 class="text-sm font-medium text-navy-700 mb-2">Informasi Mahasiswa</h5>
                            <div class="flex items-center space-x-4">
                                <div class="h-12 w-12 bg-zinc-300 rounded-full flex items-center justify-center">
                                    <span class="text-slate-600 font-semibold text-lg">{{ substr($selectedProposal->user->name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <p class="font-medium text-navy-900">{{ $selectedProposal->user->name }}</p>
                                    <p class="text-sm text-slate-500">{{ $selectedProposal->user->email }}</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-xl font-semibold text-navy-900 mb-2">{{ $selectedProposal->title }}</h4>
                            <div class="flex items-center space-x-3">
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full
                                    @if($selectedProposal->category === 'penelitian') bg-blue-50 text-blue-700 border border-blue-200
                                    @else bg-purple-50 text-purple-700 border border-purple-200 @endif">
                                    {{ ucfirst($selectedProposal->category) }}
                                </span>
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full
                                    @if($selectedProposal->status === 'pending') bg-yellow-50 text-yellow-700 border border-yellow-200
                                    @elseif($selectedProposal->status === 'accepted') bg-green-50 text-green-700 border border-green-200
                                    @else bg-red-50 text-red-700 border border-red-200 @endif">
                                    @if($selectedProposal->status === 'pending') Menunggu Review
                                    @elseif($selectedProposal->status === 'accepted') Diterima
                                    @else Ditolak @endif
                                </span>
                            </div>
                            <p class="text-sm text-slate-500 mt-2">
                                Diajukan pada: {{ $selectedProposal->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>

                        <div>
                            <h5 class="text-sm font-medium text-navy-700 mb-2">Deskripsi Ide Project</h5>
                            <div class="p-4 bg-gray-50 rounded-lg max-h-64 overflow-y-auto">
                                <p class="text-sm text-slate-600 whitespace-pre-wrap break-words">{{ $selectedProposal->description }}</p>
                            </div>
                        </div>

                        @if($selectedProposal->supporting_file)
                            <div>
                                <h5 class="text-sm font-medium text-navy-700 mb-2">Berkas Pendukung</h5>
                                <a href="{{ Storage::url($selectedProposal->supporting_file) }}" target="_blank"
                                   class="inline-flex items-center px-4 py-2 bg-gray-100 text-navy-700 rounded-lg hover:bg-zinc-200 transition">
                                    <svg class="h-5 w-5 mr-2 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                                    </svg>
                                    Download PDF
                                </a>
                            </div>
                        @endif

                        @if($selectedProposal->status === 'rejected' && $selectedProposal->feedback)
                            <div>
                                <h5 class="text-sm font-medium text-red-700 mb-2">Feedback Penolakan</h5>
                                <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                                    <p class="text-sm text-red-700 whitespace-pre-wrap">{{ $selectedProposal->feedback }}</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="border-t border-gray-200 px-6 py-4 flex justify-end space-x-3">
                        @if($selectedProposal->status === 'pending')
                            <button wire:click="accept({{ $selectedProposal->id }})" wire:click.prefetch="closeDetailModal"
                                class="px-4 py-2 bg-navy-700 text-white rounded-lg text-sm font-medium hover:bg-navy-800">
                                Terima
                            </button>
                            <button wire:click="openRejectModal({{ $selectedProposal->id }})"
                                class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700">
                                Tolak
                            </button>
                        @endif
                        <button @click="$wire.closeDetailModal()"
                            class="px-4 py-2 bg-gray-100 text-navy-700 rounded-lg text-sm font-medium hover:bg-zinc-200">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
