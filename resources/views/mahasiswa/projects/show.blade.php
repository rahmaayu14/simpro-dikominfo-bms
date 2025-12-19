<x-layouts.app title="Project Details">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Project Details') }}
        </h2>
    </x-slot>

    @livewire('mahasiswa.project-detail', ['slug' => $slug])
</x-layouts.app>
