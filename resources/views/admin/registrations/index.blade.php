<x-layouts.app title="Registration Validation">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Registration Validation') }}
        </h2>
    </x-slot>

    @livewire('admin.registration-list')
</x-layouts.app>
