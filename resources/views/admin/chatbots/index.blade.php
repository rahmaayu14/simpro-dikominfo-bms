<x-layouts.app title="Kelola Chatbot">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Chatbot FAQ') }}
        </h2>
    </x-slot>

    @livewire('admin.chatbot-management')
</x-layouts.app>
