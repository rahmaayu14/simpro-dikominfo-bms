<x-layouts.app title="Available Projects">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Available Projects') }}
        </h2>
    </x-slot>

    @livewire('mahasiswa.project-list')
</x-layouts.app>
