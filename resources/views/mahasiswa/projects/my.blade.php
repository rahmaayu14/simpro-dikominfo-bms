<x-layouts.app title="My Applications">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Applications') }}
        </h2>
    </x-slot>

    @livewire('mahasiswa.my-projects')
</x-layouts.app>
