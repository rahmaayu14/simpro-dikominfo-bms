<x-layouts.app.sidebar :title="$title ?? null">
    <flux:main>
        {{ $slot }}
    </flux:main>
    
    @if(auth()->check() && auth()->user()->isMahasiswa())
        @livewire('components.chatbot')
    @endif
</x-layouts.app.sidebar>
