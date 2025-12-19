<x-layouts.app title="Create Project">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Project') }}
        </h2>
    </x-slot>

    @livewire('admin.project-form')
</x-layouts.app>
