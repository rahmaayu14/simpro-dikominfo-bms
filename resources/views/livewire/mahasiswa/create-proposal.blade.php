<div>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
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
                    <h3 class="text-lg font-semibold text-navy-900">Ajukan Project Baru</h3>
                    <p class="text-sm text-slate-600 mt-1">Usulkan ide project Anda untuk direview oleh Admin</p>
                </div>

                <form wire:submit="submit" class="p-6 space-y-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-navy-700 mb-1">Judul Project</label>
                        <flux:input wire:model="title" type="text" id="title" placeholder="Contoh: Sistem Manajemen Perpustakaan Digital" />
                        @error('title') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-navy-700 mb-1">Kategori</label>
                        <flux:select wire:model="category" id="category">
                            <option value="penelitian">Penelitian</option>
                            <option value="kolaborasi">Kolaborasi</option>
                        </flux:select>
                        @error('category') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        <p class="mt-1 text-sm text-slate-500">Magang tidak tersedia untuk pengajuan mahasiswa</p>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-navy-700 mb-1">Deskripsi Ide Project</label>
                        <flux:textarea wire:model="description" id="description" rows="8"
                            placeholder="Jelaskan ide project Anda secara detail: latar belakang, tujuan, manfaat, dan rencana implementasi..." />
                        @error('description') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        <p class="mt-1 text-sm text-slate-500">Minimal 100 karakter. Jelaskan sejelas mungkin agar Admin dapat memahami ide Anda.</p>
                    </div>

                    <div>
                        <label for="supportingFile" class="block text-sm font-medium text-navy-700 mb-1">
                            Berkas Pendukung <span class="text-zinc-400 font-normal">(Opsional)</span>
                        </label>
                        <div class="mt-1">
                            <input 
                                type="file" 
                                wire:model="supportingFile" 
                                id="supportingFile"
                                accept=".pdf"
                                class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-navy-700 hover:file:bg-zinc-200 cursor-pointer"
                            />
                        </div>
                        <div wire:loading wire:target="supportingFile" class="mt-2 text-sm text-slate-500 flex items-center">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-slate-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Mengupload file...
                        </div>
                        @if($supportingFile)
                            <div class="mt-2 text-sm text-green-600 flex items-center">
                                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $supportingFile->getClientOriginalName() }}
                            </div>
                        @endif
                        @error('supportingFile') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        <p class="mt-1 text-sm text-slate-500">Format: PDF, maksimal 5MB. Contoh: kuesioner, proposal awal, dokumen pendukung lainnya.</p>
                    </div>

                    <div class="flex items-center justify-end space-x-4 pt-4">
                        <a href="{{ route('mahasiswa.projects.index') }}" class="px-4 py-2 bg-white border border-zinc-300 rounded-lg text-sm font-medium text-navy-700 hover:bg-gray-50">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2 bg-navy-700 text-white rounded-lg text-sm font-medium hover:bg-navy-800">
                            Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-6 bg-gray-50 border border-gray-200 rounded-lg p-4">
                <div class="flex items-start space-x-3">
                    <svg class="h-5 w-5 text-slate-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="flex-1">
                        <h4 class="text-sm font-medium text-navy-900">Catatan Penting</h4>
                        <ul class="mt-2 text-sm text-slate-600 space-y-1 list-disc list-inside">
                            <li>Pengajuan akan direview oleh Admin dalam 3-5 hari kerja</li>
                            <li>Pastikan deskripsi ide project jelas dan lengkap</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
