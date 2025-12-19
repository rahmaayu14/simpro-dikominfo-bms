<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-navy-900">My Projects</h2>
                <p class="mt-2 text-slate-600">Lacak status pendaftaran dan pengajuan project Anda</p>
            </div>

            <div class="mb-6 border-b border-gray-200">
                <nav class="-mb-px flex space-x-8">
                    <button wire:click="$set('activeTab', 'registrations')"
                        class="py-4 px-1 border-b-2 font-medium text-sm transition-colors
                            @if($activeTab === 'registrations') border-zinc-900 text-navy-900 @else border-transparent text-slate-500 hover:text-navy-700 hover:border-zinc-300 @endif">
                        Pendaftaran Project
                    </button>
                    <button wire:click="$set('activeTab', 'proposals')"
                        class="py-4 px-1 border-b-2 font-medium text-sm transition-colors
                            @if($activeTab === 'proposals') border-zinc-900 text-navy-900 @else border-transparent text-slate-500 hover:text-navy-700 hover:border-zinc-300 @endif">
                        Pengajuan Project
                    </button>
                </nav>
            </div>

            @if($activeTab === 'registrations')
            @forelse($registrations as $registration)
                <div class="bg-white rounded-xl shadow-sm mb-6 overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $registration->project->title }}
                                </h3>
                                <div class="flex items-center space-x-4 text-sm text-gray-600">
                                    <span
                                        class="px-3 py-1 rounded-full font-medium
                                    @if ($registration->project->category === 'penelitian') bg-blue-100 text-blue-800
                                    @elseif($registration->project->category === 'kolaborasi') bg-purple-100 text-purple-800
                                    @else bg-green-100 text-green-800 @endif">
                                        {{ ucfirst($registration->project->category) }}
                                    </span>
                                    <span>Didaftar: {{ $registration->submitted_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                            <div>
                                @if ($registration->current_stage === 'completed' && $registration->certificate_file)
                                    <a href="{{ route('certificate.show', $registration->id) }}" target="_blank"
                                        class="inline-flex items-center px-4 py-2 bg-navy-700 text-white rounded-lg hover:bg-navy-800 transition-colors">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                            </path>
                                        </svg>
                                        Unduh Sertifikat
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        @if ($registration->current_stage === 'rejected')
                            <div class="text-center py-8">
                                <div
                                    class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-100 mb-4">
                                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </div>
                                <h4 class="text-lg font-semibold text-red-600 mb-2">Lamaran Ditolak</h4>
                                <p class="text-sm text-gray-600">Sayangnya, lamaran Anda tidak diterima.</p>
                            </div>
                        @else
                            <div class="relative">
                                <div class="absolute top-5 left-0 right-0 h-1 bg-gray-200"></div>

                                <div class="absolute top-5 left-0 h-1 bg-navy-600 transition-all duration-500"
                                    style="width: {{ $this->getStageProgress($registration->current_stage) }}%"></div>

                                <div class="relative flex justify-between">
                                    @php
                                        $stages = [
                                            'submitted' => [
                                                'label' => 'Diajukan',
                                                'icon' =>
                                                    'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                                            ],
                                            'document_review' => [
                                                'label' => 'Peninjauan Dokumen',
                                                'icon' =>
                                                    'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                                            ],
                                            'interview' => [
                                                'label' => 'Wawancara',
                                                'icon' =>
                                                    'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
                                            ],
                                            'project_ongoing' => [
                                                'label' => 'Project Berjalan',
                                                'icon' =>
                                                    'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
                                            ],
                                            'completed' => [
                                                'label' => 'Selesai',
                                                'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                                            ],
                                        ];
                                        $currentStageIndex = array_search(
                                            $registration->current_stage,
                                            array_keys($stages),
                                        );
                                    @endphp

                                    @foreach ($stages as $stageKey => $stageData)
                                        @php
                                            $stageIndex = array_search($stageKey, array_keys($stages));
                                            $isCompleted = $stageIndex < $currentStageIndex;
                                            $isCurrent = $stageKey === $registration->current_stage;
                                            $isPending = $stageIndex > $currentStageIndex;
                                        @endphp

                                        <div class="flex flex-col items-center" style="width: 20%;">
                                            <div
                                                class="relative z-10 flex items-center justify-center w-10 h-10 rounded-full border-2 transition-all duration-300
                                        @if ($isCompleted) bg-navy-600 border-navy-600
                                        @elseif($isCurrent) bg-white border-navy-600
                                        @else bg-white border-gray-300 @endif">
                                                @if ($isCompleted)
                                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                @elseif($isCurrent)
                                                    <div class="w-3 h-3 rounded-full bg-navy-600"></div>
                                                @else
                                                    <div class="w-3 h-3 rounded-full bg-gray-300"></div>
                                                @endif
                                            </div>

                                            <div class="mt-3 text-center">
                                                <p
                                                    class="text-xs font-medium @if ($isCurrent) text-indigo-600 @else text-gray-600 @endif">
                                                    {{ $stageData['label'] }}
                                                </p>
                                                @if ($isCurrent && $registration->{$stageKey . '_at'})
                                                    <p class="text-xs text-gray-500 mt-1">
                                                        {{ $registration->{$stageKey . '_at'}->format('M d') }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mt-8 p-4 bg-indigo-50 rounded-lg">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-indigo-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h4 class="text-sm font-medium text-indigo-900">
                                            Status Saat Ini: {{ $stages[$registration->current_stage]['label'] }}
                                        </h4>
                                        <p class="mt-1 text-sm text-indigo-700">
                                            @if ($registration->current_stage === 'submitted')
                                                Lamaran Anda telah dikirim dan menunggu peninjauan.
                                            @elseif($registration->current_stage === 'document_review')
                                                Dokumen Anda sedang ditinjau oleh admin.
                                            @elseif($registration->current_stage === 'interview')
                                                Anda lolos seleksi dokumen. Silakan tunggu instruksi lebih lanjut untuk
                                                wawancara.
                                            @elseif($registration->current_stage === 'project_ongoing')
                                                Selamat! Anda telah diterima. Project sedang berjalan.
                                            @elseif($registration->current_stage === 'completed')
                                                Anda telah menyelesaikan project dengan sukses!
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-navy-900">Belum ada pendaftaran</h3>
                    <p class="mt-1 text-sm text-slate-500">Mulai dengan menjelajahi project yang tersedia.</p>
                    <div class="mt-6">
                        <a href="{{ route('mahasiswa.projects.index') }}" class="inline-flex items-center px-4 py-2 bg-navy-700 text-white rounded-lg hover:bg-navy-800">
                            Jelajahi Project
                        </a>
                    </div>
                </div>
            @endforelse
            @endif

            @if($activeTab === 'proposals')
                @forelse($proposals as $proposal)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm mb-6 p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1">
                                <h3 class="text-xl font-semibold text-navy-900 mb-2">{{ $proposal->title }}</h3>
                                <div class="flex items-center space-x-4 text-sm text-slate-600">
                                    <span class="px-2.5 py-1 text-xs font-medium rounded-full
                                        @if($proposal->category === 'penelitian') bg-blue-50 text-blue-700 border border-blue-200
                                        @else bg-purple-50 text-purple-700 border border-purple-200 @endif">
                                        {{ ucfirst($proposal->category) }}
                                    </span>
                                    <span>Diajukan: {{ $proposal->created_at->format('d M Y') }}</span>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <button wire:click="openDetailModal({{ $proposal->id }})"
                                    class="px-3 py-1.5 text-sm font-medium text-navy-700 border border-zinc-300 rounded-lg hover:bg-gray-50 transition">
                                    Lihat Detail
                                </button>
                                <span class="px-3 py-1.5 text-sm font-medium rounded-full
                                    @if($proposal->status === 'pending') bg-yellow-50 text-yellow-700 border border-yellow-200
                                    @elseif($proposal->status === 'accepted') bg-green-50 text-green-700 border border-green-200
                                    @else bg-red-50 text-red-700 border border-red-200 @endif">
                                    @if($proposal->status === 'pending') Menunggu Review
                                    @elseif($proposal->status === 'accepted') Diterima
                                    @else Ditolak @endif
                                </span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h4 class="text-sm font-medium text-navy-700 mb-2">Deskripsi Ide:</h4>
                            <p class="text-sm text-slate-600 line-clamp-3">{{ Str::limit($proposal->description, 200) }}</p>
                        </div>

                        @if($proposal->status === 'pending')
                            <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                                <p class="text-sm text-yellow-800">
                                    <svg class="inline h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Pengajuan Anda sedang direview oleh Admin. Harap tunggu 3-5 hari kerja.
                                </p>
                            </div>
                        @elseif($proposal->status === 'accepted')
                            <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                                <p class="text-sm text-green-800">
                                    <svg class="inline h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Selamat! Pengajuan Anda telah diterima.
                                </p>
                            </div>
                        @else
                            <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                                <p class="text-sm text-red-800">
                                    <svg class="inline h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Mohon maaf, pengajuan Anda tidak dapat diterima.
                                </p>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-navy-900">Belum ada pengajuan</h3>
                        <p class="mt-1 text-sm text-slate-500">Usulkan ide project Anda sendiri untuk direview Admin.</p>
                        <div class="mt-6">
                            <a href="{{ route('mahasiswa.proposals.create') }}" class="inline-flex items-center px-4 py-2 bg-navy-700 text-white rounded-lg hover:bg-navy-800">
                                Ajukan Project Baru
                            </a>
                        </div>
                    </div>
                @endforelse
            @endif
        </div>
    </div>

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
                        <h3 class="text-lg font-semibold text-navy-900">Detail Pengajuan Project</h3>
                        <button @click="$wire.closeDetailModal()" class="text-zinc-400 hover:text-slate-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="p-6 space-y-6">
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
                        </div>

                        <div>
                            <p class="text-sm text-slate-500">
                                Diajukan pada: {{ $selectedProposal->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>

                        <div>
                            <h5 class="text-sm font-medium text-navy-700 mb-2">Deskripsi Ide Project</h5>
                            <div class="p-4 bg-gray-50 rounded-lg">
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
                                <h5 class="text-sm font-medium text-red-700 mb-2">Alasan Penolakan</h5>
                                <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                                    <p class="text-sm text-red-700 whitespace-pre-wrap">{{ $selectedProposal->feedback }}</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="border-t border-gray-200 px-6 py-4 flex justify-end">
                        <button @click="$wire.closeDetailModal()"
                            class="px-4 py-2 bg-navy-700 text-white rounded-lg text-sm font-medium hover:bg-navy-800">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
