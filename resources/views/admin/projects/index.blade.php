<x-layouts.app title="Manage Projects">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Projects') }}
        </h2>
    </x-slot>

    @livewire('admin.project-list')
</x-layouts.app>
