<x-layouts.app title="Ajukan Project">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajukan Project Baru') }}
        </h2>
    </x-slot>

    @livewire('mahasiswa.create-proposal')
</x-layouts.app>
