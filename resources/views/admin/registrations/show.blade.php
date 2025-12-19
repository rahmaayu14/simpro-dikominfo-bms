<x-layouts.app title="Detail Pendaftaran">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Pendaftaran') }}
        </h2>
    </x-slot>

    @livewire('admin.registration-detail', ['id' => $id])
</x-layouts.app>
