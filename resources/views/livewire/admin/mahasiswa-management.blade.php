<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-navy-900">Kelola Data Mahasiswa</h3>
                    <p class="text-sm text-slate-600 mt-1">Lihat dan kelola data mahasiswa yang terdaftar</p>
                </div>

                <div class="p-6 border-b border-gray-200 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <flux:input wire:model.live="search" type="text" placeholder="Cari nama atau email..." />
                    </div>
                    <div>
                        <flux:select wire:model.live="filterInstitution">
                            <option value="">Semua Institusi</option>
                            @foreach($institutions as $institution)
                                <option value="{{ $institution }}">{{ $institution }}</option>
                            @endforeach
                        </flux:select>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-zinc-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Mahasiswa</th>

                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Institusi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">No. Telepon</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Pendaftaran</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Bergabung</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-zinc-200">
                            @forelse($mahasiswa as $mhs)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 bg-zinc-200 rounded-full flex items-center justify-center">
                                                <span class="text-slate-600 font-medium text-sm">{{ strtoupper(substr($mhs->name, 0, 2)) }}</span>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-navy-900">{{ $mhs->name }}</div>
                                                <div class="text-sm text-slate-500">{{ $mhs->email }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="text-sm text-navy-900">{{ $mhs->institution ?? '-' }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-navy-900">{{ $mhs->phone_number ?? $mhs->phone ?? '-' }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-blue-50 text-blue-700">
                                            {{ $mhs->project_registrations_count }} project
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                        {{ $mhs->created_at->format('d M Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        <h3 class="mt-2 text-sm font-medium text-navy-900">Tidak ada mahasiswa ditemukan</h3>
                                        <p class="mt-1 text-sm text-slate-500">Coba ubah filter pencarian Anda.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($mahasiswa->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $mahasiswa->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
