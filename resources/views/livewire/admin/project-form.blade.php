<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-navy-900">{{ $projectId ? 'Edit Project' : 'Buat Project Baru' }}</h3>
                </div>

                <form wire:submit="save" class="p-6 space-y-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-navy-700 mb-1">Judul Project</label>
                        <flux:input wire:model="title" type="text" id="title" placeholder="Masukkan judul project" />
                        @error('title') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-navy-700 mb-1">Deskripsi</label>
                        <flux:textarea wire:model="description" id="description" rows="4" placeholder="Jelaskan detail project..." />
                        @error('description') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-navy-700 mb-1">Kategori</label>
                        <flux:select wire:model.live="category" id="category">
                            <option value="penelitian">Penelitian</option>
                            <option value="kolaborasi">Kolaborasi</option>
                        </flux:select>
                        @error('category') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="quota" class="block text-sm font-medium text-navy-700 mb-1">Kuota Peserta</label>
                        <flux:input wire:model="quota" type="number" id="quota" min="0" placeholder="Jumlah peserta maksimal" />
                        @error('quota') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-navy-700 mb-1">Tanggal Mulai</label>
                            <flux:input wire:model="start_date" type="date" id="start_date" />
                            @error('start_date') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="end_date" class="block text-sm font-medium text-navy-700 mb-1">Tanggal Selesai</label>
                            <flux:input wire:model="end_date" type="date" id="end_date" />
                            @error('end_date') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="mentor_name" class="block text-sm font-medium text-navy-700 mb-1">Nama Mentor</label>
                            <flux:input wire:model="mentor_name" type="text" id="mentor_name" placeholder="Nama lengkap mentor" />
                            @error('mentor_name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="mentor_position" class="block text-sm font-medium text-navy-700 mb-1">Posisi Mentor</label>
                            <flux:input wire:model="mentor_position" type="text" id="mentor_position" placeholder="Jabatan/posisi" />
                            @error('mentor_position') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="requirements" class="block text-sm font-medium text-navy-700 mb-1">Persyaratan</label>
                        <flux:textarea wire:model="requirements" id="requirements" rows="3" placeholder="Jelaskan persyaratan yang dibutuhkan..." />
                        @error('requirements') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-navy-700 mb-1">Dokumen Pendukung (Opsional)</label>
                        @if($existingDocumentFile)
                            <div class="mb-3 p-3 bg-gray-50 border border-gray-200 rounded-lg flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <svg class="h-5 w-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <span class="text-sm text-navy-700">Dokumen tersimpan</span>
                                </div>
                                <a href="{{ Storage::url($existingDocumentFile) }}" target="_blank"
                                    class="text-sm text-navy-900 hover:text-navy-700 font-medium underline">
                                    Lihat Dokumen
                                </a>
                            </div>
                        @endif
                        <input wire:model="documentFile" type="file" accept=".pdf"
                            class="w-full text-sm text-slate-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-lg file:border-0
                            file:text-sm file:font-semibold
                            file:bg-gray-100 file:text-navy-900
                            hover:file:bg-zinc-200">
                        @error('documentFile') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        <p class="mt-1 text-sm text-slate-500">Format PDF, maksimal 10MB. Dokumen ini akan ditampilkan ke mahasiswa yang melihat project.</p>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-navy-700 mb-1">Status</label>
                        <flux:select wire:model="status" id="status">
                            <option value="open">Terbuka</option>
                            <option value="closed">Ditutup</option>
                            <option value="archived">Diarsipkan</option>
                        </flux:select>
                        @error('status') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-zinc-300 rounded-lg font-medium text-sm text-navy-700 hover:bg-gray-50">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-navy-700 border border-transparent rounded-lg font-medium text-sm text-white hover:bg-navy-800">
                            {{ $projectId ? 'Perbarui' : 'Simpan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
