<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout heading="Ubah Password" subheading="Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman">
        <form method="POST" wire:submit="updatePassword" class="mt-6 space-y-6">
            <flux:input
                wire:model="current_password"
                label="Password Saat Ini"
                type="password"
                required
                autocomplete="current-password"
            />
            <flux:input
                wire:model="password"
                label="Password Baru"
                type="password"
                required
                autocomplete="new-password"
            />
            <flux:input
                wire:model="password_confirmation"
                label="Konfirmasi Password"
                type="password"
                required
                autocomplete="new-password"
            />

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full">Simpan</flux:button>
                </div>

                <x-action-message class="me-3" on="password-updated">
                    Tersimpan.
                </x-action-message>
            </div>
        </form>
    </x-settings.layout>
</section>
