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
                    <span class="px-2.5 py-1 text-xs font-medium text-navy-700 bg-gray-100 rounded-full">{{ ucfirst($project->category) }}</span>
                    <span class="px-2.5 py-1 text-xs font-medium text-navy-700 bg-gray-100 rounded-full">
                        {{ $project->status === 'open' ? 'Terbuka' : ($project->status === 'closed' ? 'Ditutup' : 'Diarsipkan') }}
                    </span>
                </div>

                <h1 class="text-3xl font-bold text-navy-900 mb-4">{{ $project->title }}</h1>

                <div class="prose max-w-none mb-6">
                    <p class="text-navy-700">{{ $project->description }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-gray-200 pt-6">
                    @if($project->mentor_name)
                    <div>
                        <h3 class="text-sm font-medium text-slate-500 mb-1">Mentor</h3>
                        <p class="text-navy-900">{{ $project->mentor_name }}</p>
                        @if($project->mentor_position)
                            <p class="text-sm text-slate-600">{{ $project->mentor_position }}</p>
                        @endif
                    </div>
                    @endif

                    @if($project->quota > 0)
                    <div>
                        <h3 class="text-sm font-medium text-slate-500 mb-1">Kuota Tersedia</h3>
                        <p class="text-navy-900">{{ $project->acceptedCount() }} / {{ $project->quota }} terisi</p>
                    </div>
                    @endif

                    @if($project->start_date && $project->end_date)
                    <div>
                        <h3 class="text-sm font-medium text-slate-500 mb-1">Durasi</h3>
                        <p class="text-navy-900">{{ $project->start_date->format('M d, Y') }} - {{ $project->end_date->format('M d, Y') }}</p>
                    </div>
                    @endif

                    @if($project->external_link)
                    <div>
                        <h3 class="text-sm font-medium text-slate-500 mb-1">Link Eksternal</h3>
                        <a href="{{ $project->external_link }}" target="_blank" class="text-navy-900 hover:text-navy-700 hover:underline font-medium">
                            Kunjungi Website
                        </a>
                    </div>
                    @endif
                </div>

                @if($project->requirements)
                <div class="mt-6 border-t border-gray-200 pt-6">
                    <h3 class="text-sm font-medium text-slate-500 mb-2">Persyaratan</h3>
                    <div class="text-navy-700 whitespace-pre-line">{{ $project->requirements }}</div>
                </div>
                @endif

                @if($project->document_file)
                <div class="mt-6 border-t border-gray-200 pt-6">
                    <h3 class="text-sm font-medium text-slate-500 mb-2">Dokumen Pendukung</h3>
                    <a href="{{ Storage::url($project->document_file) }}" target="_blank" 
                       class="inline-flex items-center px-4 py-2 bg-gray-100 rounded-lg text-sm font-medium text-navy-700 hover:bg-zinc-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download Dokumen
                    </a>
                </div>
                @endif
            </div>

            @if(!$hasRegistered && $project->isOpenForRegistration())
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mt-6">
                <h2 class="text-xl font-bold text-navy-900 mb-6">Daftar ke Project Ini</h2>

                <form wire:submit="register" class="space-y-6">
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <label class="block text-sm font-semibold text-navy-800 mb-3">Curriculum Vitae (CV)</label>

                        @if($existing_cv_path)
                            <div class="mb-3 p-3 bg-emerald-50 border border-emerald-200 rounded-lg flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                <div class="flex items-center space-x-2">
                                    <svg class="h-5 w-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="text-sm text-emerald-700 font-medium">CV dari profil Anda akan digunakan</span>
                                </div>
                                <a href="{{ Storage::url($existing_cv_path) }}" target="_blank"
                                    class="text-sm text-emerald-700 hover:text-emerald-800 font-medium underline whitespace-nowrap">
                                    Lihat CV
                                </a>
                            </div>
                            <p class="mb-3 text-sm text-slate-600">Ingin mengganti CV? Upload file baru di bawah (opsional):</p>
                        @endif

                        <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                            <label class="cursor-pointer inline-flex items-center px-4 py-2.5 bg-navy-700 hover:bg-navy-800 text-white rounded-lg text-sm font-medium transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                </svg>
                                Pilih File
                                <input wire:model="cv_file" type="file" accept=".pdf" class="hidden">
                            </label>
                            <span class="text-sm text-slate-500" wire:loading.remove wire:target="cv_file">
                                @if($cv_file)
                                    {{ $cv_file->getClientOriginalName() }}
                                @else
                                    Belum ada file dipilih
                                @endif
                            </span>
                            <span class="text-sm text-navy-700" wire:loading wire:target="cv_file">Mengupload...</span>
                        </div>
                        @error('cv_file') <span class="text-rose-600 text-sm mt-2 block">{{ $message }}</span> @enderror
                        <p class="mt-2 text-xs text-slate-500">Format PDF, maksimal 2MB. Upload CV baru akan otomatis memperbarui CV di profil Anda.</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <label class="block text-sm font-semibold text-navy-800 mb-3">Cover Letter</label>
                        
                        <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                            <label class="cursor-pointer inline-flex items-center px-4 py-2.5 bg-navy-700 hover:bg-navy-800 text-white rounded-lg text-sm font-medium transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                </svg>
                                Pilih File
                                <input wire:model="motivation_letter_file" type="file" accept=".pdf" class="hidden">
                            </label>
                            <span class="text-sm text-slate-500" wire:loading.remove wire:target="motivation_letter_file">
                                @if($motivation_letter_file)
                                    {{ $motivation_letter_file->getClientOriginalName() }}
                                @else
                                    Belum ada file dipilih
                                @endif
                            </span>
                            <span class="text-sm text-navy-700" wire:loading wire:target="motivation_letter_file">Mengupload...</span>
                        </div>
                        @error('motivation_letter_file') <span class="text-rose-600 text-sm mt-2 block">{{ $message }}</span> @enderror
                        <p class="mt-2 text-xs text-slate-500">Upload Cover Letter dalam format PDF, maksimal 2MB</p>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('mahasiswa.projects.index') }}" class="text-center px-4 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-navy-700 hover:bg-gray-50 transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2.5 bg-navy-700 text-white rounded-lg text-sm font-medium hover:bg-navy-800 transition-colors">
                            Kirim Lamaran
                        </button>
                    </div>
                </form>
            </div>
            @elseif($hasRegistered)
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
                <p class="text-yellow-800 font-medium">Anda sudah mendaftar ke project ini.</p>
                <a href="{{ route('mahasiswa.projects.my') }}" class="mt-2 inline-block text-navy-900 hover:text-navy-700 font-medium">
                    Lihat Status Pendaftaran Saya
                </a>
            </div>
            @else
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 text-center">
                <p class="text-slate-600 font-medium">Project ini saat ini tidak menerima pendaftaran.</p>
                <a href="{{ route('mahasiswa.projects.index') }}" class="mt-2 inline-block text-navy-900 hover:text-navy-700 font-medium">
                    Jelajahi Project Lain
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
