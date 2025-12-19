<div class="flex items-start max-md:flex-col gap-6">
    <div class="w-full md:w-[220px] flex-shrink-0">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <flux:navlist>
                <flux:navlist.item :href="route('profile.edit')" wire:navigate class="rounded-lg">Profil</flux:navlist.item>
                <flux:navlist.item :href="route('user-password.edit')" wire:navigate class="rounded-lg">Password</flux:navlist.item>
            </flux:navlist>
        </div>
    </div>

    <flux:separator class="md:hidden" />

    <div class="flex-1 self-stretch">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <flux:heading class="text-navy-900">{{ $heading ?? '' }}</flux:heading>
            <flux:subheading class="text-slate-500">{{ $subheading ?? '' }}</flux:subheading>

            <div class="mt-5 w-full max-w-lg">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
