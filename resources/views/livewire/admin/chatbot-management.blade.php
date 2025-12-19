<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session()->has('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm sticky top-6">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-navy-900">
                                {{ $editingId ? 'Edit Node' : 'Tambah Node Baru' }}
                            </h3>
                        </div>
                        <div class="p-6">
                            <form wire:submit="save" class="space-y-4">
                                <div>
                                    <label for="label" class="block text-sm font-medium text-navy-700 mb-1">Label</label>
                                    <input wire:model="label" type="text" id="label" 
                                        placeholder="Contoh: Pendaftaran, Info Magang"
                                        class="w-full px-3 py-2 border border-zinc-300 rounded-lg text-sm focus:ring-2 focus:ring-zinc-900 focus:border-zinc-900">
                                    @error('label') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="type" class="block text-sm font-medium text-navy-700 mb-1">Tipe</label>
                                    <select wire:model="type" id="type" 
                                        class="w-full px-3 py-2 border border-zinc-300 rounded-lg text-sm focus:ring-2 focus:ring-zinc-900 focus:border-zinc-900">
                                        <option value="answer">Jawaban</option>
                                        <option value="menu">Menu (Sub-menu)</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="parent_id" class="block text-sm font-medium text-navy-700 mb-1">Parent</label>
                                    <select wire:model="parent_id" id="parent_id" 
                                        class="w-full px-3 py-2 border border-zinc-300 rounded-lg text-sm focus:ring-2 focus:ring-zinc-900 focus:border-zinc-900">
                                        <option value="">- Root (Utama) -</option>
                                        @foreach($parentOptions as $option)
                                            <option value="{{ $option->id }}">{{ $option->label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="response_text" class="block text-sm font-medium text-navy-700 mb-1">Response (Jawaban)</label>
                                    <textarea wire:model="response_text" id="response_text" rows="3" 
                                        placeholder="Masukkan jawaban yang akan ditampilkan..."
                                        class="w-full px-3 py-2 border border-zinc-300 rounded-lg text-sm focus:ring-2 focus:ring-zinc-900 focus:border-zinc-900"></textarea>
                                    @error('response_text') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="order" class="block text-sm font-medium text-navy-700 mb-1">Urutan</label>
                                        <input wire:model="order" type="number" id="order" min="0"
                                            class="w-full px-3 py-2 border border-zinc-300 rounded-lg text-sm focus:ring-2 focus:ring-zinc-900 focus:border-zinc-900">
                                    </div>
                                    <div class="flex items-end pb-2">
                                        <label class="flex items-center space-x-2 cursor-pointer">
                                            <input wire:model="is_active" type="checkbox" class="w-4 h-4 text-navy-900 border-zinc-300 rounded focus:ring-zinc-900">
                                            <span class="text-sm text-navy-700">Aktif</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="flex items-center space-x-3 pt-4">
                                    @if($editingId)
                                        <button type="button" wire:click="resetForm" class="flex-1 px-4 py-2 bg-white border border-zinc-300 rounded-lg text-sm font-medium text-navy-700 hover:bg-gray-50">
                                            Batal
                                        </button>
                                    @endif
                                    <button type="submit" class="flex-1 px-4 py-2 bg-navy-700 text-white rounded-lg text-sm font-medium hover:bg-navy-800" wire:loading.attr="disabled">
                                        <span wire:loading.remove>{{ $editingId ? 'Perbarui' : 'Simpan' }}</span>
                                        <span wire:loading>Menyimpan...</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-navy-900">Daftar Node Chatbot</h3>
                        </div>

                        <div class="p-6 border-b border-gray-200">
                            <input wire:model.live="search" type="text" placeholder="Cari label atau response..." 
                                class="w-full px-3 py-2 border border-zinc-300 rounded-lg text-sm focus:ring-2 focus:ring-zinc-900 focus:border-zinc-900">
                        </div>

                        <div class="p-6">
                            <div class="space-y-3">
                                @forelse($nodes as $node)
                                <div class="p-4 bg-gray-50 rounded-lg flex items-center justify-between">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="text-sm font-medium text-navy-900">{{ $node->label }}</span>
                                            <span class="px-2 py-0.5 text-xs font-medium rounded-full {{ $node->type === 'menu' ? 'bg-blue-50 text-blue-700' : 'bg-green-50 text-green-700' }}">
                                                {{ $node->type === 'menu' ? 'Menu' : 'Jawaban' }}
                                            </span>
                                            @if(!$node->is_active)
                                                <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-red-50 text-red-700">Nonaktif</span>
                                            @endif
                                        </div>
                                        @if($node->parent)
                                            <p class="text-xs text-slate-500">Parent: {{ $node->parent->label }}</p>
                                        @endif
                                        @if($node->response_text)
                                            <p class="text-sm text-slate-600 mt-1">{{ Str::limit($node->response_text, 80) }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2 ml-4">
                                        <button wire:click="openEditModal({{ $node->id }})" class="px-3 py-1 text-sm text-navy-700 hover:text-navy-900 font-medium">Edit</button>
                                        <button wire:click="delete({{ $node->id }})" wire:confirm="Hapus node ini?" class="px-3 py-1 text-sm text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                    </div>
                                </div>
                                @empty
                                <div class="text-center py-8 text-slate-500">
                                    <p>Tidak ada node chatbot ditemukan</p>
                                </div>
                                @endforelse
                            </div>

                            <div class="mt-4">
                                {{ $nodes->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
