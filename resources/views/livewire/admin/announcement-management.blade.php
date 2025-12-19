<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-navy-900">Kelola Pengumuman</h1>
                <p class="text-slate-600 mt-2">Buat dan kelola pengumuman untuk mahasiswa</p>
            </div>
            <button wire:click="openCreateModal"
                class="px-4 py-2 bg-navy-700 text-white rounded-lg hover:bg-navy-800 transition-colors">
                + Buat Pengumuman
            </button>
        </div>

        @if (session()->has('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <table class="min-w-full divide-y divide-zinc-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">
                            Judul
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">
                            Pesan
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">
                            Tanggal
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-zinc-200">
                    @forelse($announcements as $announcement)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-navy-900">{{ $announcement->title }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-slate-600 line-clamp-2">{{ Str::limit($announcement->message, 80) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button wire:click="toggleActive({{ $announcement->id }})"
                                    class="px-2.5 py-1 text-xs font-medium rounded-full {{ $announcement->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-slate-600' }}">
                                    {{ $announcement->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                {{ $announcement->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm space-x-2">
                                <button wire:click="openEditModal({{ $announcement->id }})"
                                    class="text-slate-600 hover:text-navy-900">
                                    Edit
                                </button>
                                <button wire:click="delete({{ $announcement->id }})"
                                    wire:confirm="Yakin ingin menghapus pengumuman ini?"
                                    class="text-red-600 hover:text-red-900">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">
                                Belum ada pengumuman. Klik tombol "Buat Pengumuman" untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($announcements->hasPages())
            <div class="mt-4">
                {{ $announcements->links() }}
            </div>
        @endif
    </div>

    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy-700 bg-opacity-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-navy-900">
                        {{ $editingId ? 'Edit Pengumuman' : 'Buat Pengumuman Baru' }}
                    </h3>
                </div>

                <div class="px-6 py-4">
                    <form wire:submit.prevent="save" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-navy-700 mb-1">Judul Pengumuman</label>
                            <input type="text" wire:model="title" required
                                class="w-full px-3 py-2 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-zinc-900 focus:border-transparent">
                            @error('title') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-navy-700 mb-1">Pesan</label>
                            <textarea wire:model="message" rows="6" required
                                class="w-full px-3 py-2 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-zinc-900 focus:border-transparent"></textarea>
                            @error('message') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center space-x-2">
                            <input type="checkbox" wire:model="is_active" id="is_active"
                                class="w-4 h-4 text-navy-900 border-zinc-300 rounded focus:ring-zinc-900">
                            <label for="is_active" class="text-sm text-navy-700">Aktifkan pengumuman</label>
                        </div>

                        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200 mt-6">
                            <button type="button" wire:click="closeModal"
                                class="px-4 py-2 text-sm text-navy-700 bg-white border border-zinc-300 rounded-lg hover:bg-gray-50 transition-colors">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-4 py-2 text-sm text-white bg-navy-700 rounded-lg hover:bg-navy-800 transition-colors">
                                {{ $editingId ? 'Perbarui' : 'Simpan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
