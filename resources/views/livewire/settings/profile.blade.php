<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout heading="Profil" subheading="Perbarui nama dan alamat email Anda">
        @if (session()->has('profile-updated'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                {{ session('profile-updated') }}
            </div>
        @endif

        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <flux:input wire:model="name" label="Nama" type="text" required autofocus autocomplete="name" />

            <div>
                <flux:input wire:model="email" label="Email" type="email" required autocomplete="email" />

                @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&! auth()->user()->hasVerifiedEmail())
                    <div>
                        <flux:text class="mt-4">
                            Email Anda belum diverifikasi.

                            <flux:link class="text-sm cursor-pointer" wire:click.prevent="resendVerificationNotification">
                                Klik di sini untuk mengirim ulang email verifikasi.
                            </flux:link>
                        </flux:text>

                        @if (session('status') === 'verification-link-sent')
                            <flux:text class="mt-2 font-medium !dark:text-green-400 !text-green-600">
                                Link verifikasi baru telah dikirim ke alamat email Anda.
                            </flux:text>
                        @endif
                    </div>
                @endif
            </div>

            @if(!auth()->user()->isAdmin())
            <flux:input wire:model="institution" label="Nama Kampus/Sekolah" type="text" placeholder="Contoh: Universitas Telkom Purwokerto" />

            <flux:input wire:model="phone_number" label="Nomor Telepon" type="text" placeholder="Contoh: 081234567890" />

            <div>
                <label class="block text-sm font-medium text-navy-700 mb-2">Curriculum Vitae (CV)</label>

                @if($existing_cv_path)
                    <div class="mb-3 p-3 bg-gray-50 border border-gray-200 rounded-lg flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <svg class="h-5 w-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span class="text-sm text-navy-700">CV tersimpan</span>
                        </div>
                        <a href="{{ Storage::url($existing_cv_path) }}" target="_blank"
                            class="text-sm text-navy-900 hover:text-navy-700 font-medium underline">
                            Lihat CV
                        </a>
                    </div>
                @endif

                <input wire:model="cv_file" type="file" accept=".pdf"
                    class="w-full text-sm text-slate-500
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-lg file:border-0
                    file:text-sm file:font-semibold
                    file:bg-gray-100 file:text-navy-900
                    hover:file:bg-zinc-200">
                @error('cv_file') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                <p class="mt-1 text-sm text-slate-500">Format PDF, maksimal 2MB. CV ini akan otomatis digunakan saat mendaftar project.</p>
            </div>
            @endif

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full">Simpan</flux:button>
                </div>

                <x-action-message class="me-3" on="profile-updated">
                    Tersimpan.
                </x-action-message>
            </div>
        </form>
    </x-settings.layout>
</section>
