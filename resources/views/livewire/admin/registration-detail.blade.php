@php
use Illuminate\Support\Facades\Storage;
@endphp

<div>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session()->has('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm mb-6 p-8">
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-2xl font-bold text-navy-900">Detail Pendaftaran</h1>
                    <span class="px-3 py-1.5 text-sm font-medium rounded-full
                        @if($registration->current_stage === 'submitted') bg-yellow-50 text-yellow-700 border border-yellow-200
                        @elseif($registration->current_stage === 'document_review') bg-blue-50 text-blue-700 border border-blue-200
                        @elseif($registration->current_stage === 'interview') bg-purple-50 text-purple-700 border border-purple-200
                        @elseif($registration->current_stage === 'project_ongoing') bg-indigo-50 text-indigo-700 border border-indigo-200
                        @elseif($registration->current_stage === 'completed') bg-green-50 text-green-700 border border-green-200
                        @elseif($registration->current_stage === 'rejected') bg-red-50 text-red-700 border border-red-200
                        @endif">
                        {{ $registration->stage_label }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="text-sm font-medium text-slate-500 mb-2">Informasi Mahasiswa</h3>
                        <div class="space-y-2">
                            <div>
                                <span class="text-sm text-slate-600">Nama:</span>
                                <p class="text-base font-medium text-navy-900">{{ $registration->user->name }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-slate-600">Email:</span>
                                <p class="text-base text-navy-900">{{ $registration->user->email }}</p>
                            </div>
                            @if($registration->user->institution)
                            <div>
                                <span class="text-sm text-slate-600">Institusi:</span>
                                <p class="text-base text-navy-900">{{ $registration->user->institution }}</p>
                            </div>
                            @endif
                            @if($registration->user->phone_number)
                            <div>
                                <span class="text-sm text-slate-600">No. Telepon:</span>
                                <p class="text-base text-navy-900">{{ $registration->user->phone_number }}</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-medium text-slate-500 mb-2">Informasi Project</h3>
                        <div class="space-y-2">
                            <div>
                                <span class="text-sm text-slate-600">Judul:</span>
                                <p class="text-base font-medium text-navy-900">{{ $registration->project->title }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-slate-600">Kategori:</span>
                                <p class="text-base text-navy-900">{{ ucfirst($registration->project->category) }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-slate-600">Tanggal Daftar:</span>
                                <p class="text-base text-navy-900">{{ $registration->submitted_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                @if($registration->cv_file)
                <div class="mb-6 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                    <h3 class="text-sm font-medium text-navy-700 mb-2">Curriculum Vitae</h3>
                    <a href="{{ Storage::url($registration->cv_file) }}" target="_blank"
                        class="inline-flex items-center text-sm font-medium text-navy-900 hover:text-navy-700">
                        <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download CV
                    </a>
                </div>
                @endif

                @if($registration->motivation_letter_file)
                <div class="mb-6">
                    <h3 class="text-sm font-medium text-navy-700 mb-2">Cover Letter</h3>
                    <a href="{{ Storage::disk('public')->url($registration->motivation_letter_file) }}" target="_blank"
                        class="inline-flex items-center text-sm font-medium text-navy-900 hover:text-navy-700">
                        <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download Cover Letter
                    </a>
                </div>
                @endif

                @if($registration->current_stage === 'project_ongoing' && !$registration->certificate_file)
                <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <h3 class="text-sm font-medium text-blue-900 mb-3">Terbitkan Sertifikat</h3>
                    <p class="text-sm text-blue-700 mb-3">Klik tombol di bawah untuk generate dan terbitkan sertifikat otomatis berdasarkan data mahasiswa.</p>
                    <button wire:click="generateCertificate" wire:confirm="Terbitkan sertifikat untuk mahasiswa ini? Project akan ditandai selesai."
                        class="px-4 py-2 bg-navy-700 text-white rounded-lg text-sm font-medium hover:bg-navy-800">
                         Terbitkan Sertifikat
                    </button>
                </div>
                @endif

                @if($registration->certificate_file)
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <h3 class="text-sm font-medium text-green-900 mb-2">Sertifikat Tersedia</h3>
                    <a href="{{ route('certificate.show', $registration->id) }}" target="_blank"
                        class="inline-flex items-center text-sm font-medium text-green-700 hover:text-green-900">
                        <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Lihat Sertifikat
                    </a>
                </div>
                @endif

                @if($registration->isActive() && $registration->current_stage !== 'project_ongoing')
                <div class="flex items-center space-x-4 pt-6 border-t border-gray-200">
                    <button wire:click="approve" wire:confirm="Setujui ke tahap berikutnya?"
                        class="px-6 py-2.5 bg-navy-700 text-white rounded-lg text-sm font-medium hover:bg-navy-800">
                        Setujui
                    </button>
                    <button wire:click="reject" wire:confirm="Tolak pendaftaran ini?"
                        class="px-6 py-2.5 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700">
                        Tolak
                    </button>
                    <a href="{{ route('admin.registrations.index') }}"
                        class="px-6 py-2.5 bg-white border border-zinc-300 rounded-lg text-sm font-medium text-navy-700 hover:bg-gray-50">
                        Kembali
                    </a>
                </div>
                @else
                <div class="pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.registrations.index') }}"
                        class="inline-flex px-6 py-2.5 bg-navy-700 text-white rounded-lg text-sm font-medium hover:bg-navy-800">
                        Kembali ke Daftar
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
