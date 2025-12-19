<x-layouts.app title="Edit Project">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Project') }}
        </h2>
    </x-slot>

    @livewire('admin.project-form', ['id' => $id])
</x-layouts.app>
