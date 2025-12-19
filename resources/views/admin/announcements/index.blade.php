<x-layouts.app title="Kelola Pengumuman">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Pengumuman') }}
        </h2>
    </x-slot>

    @livewire('admin.announcement-management')
</x-layouts.app>
