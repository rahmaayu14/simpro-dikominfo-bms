<div class="fixed bottom-6 right-6 z-50">
    @if($isOpen)
    <div class="mb-4 w-80 sm:w-96 bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg shadow-xl overflow-hidden transform transition-all duration-300 ease-out">
        <div class="bg-navy-700 px-4 py-3 flex items-center justify-between border-b border-zinc-800">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 bg-zinc-800 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-white font-semibold text-sm">Asisten Virtual</h3>
                    <p class="text-zinc-400 text-xs">Online</p>
                </div>
            </div>
            <button wire:click="toggleChat" class="text-zinc-400 hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div class="h-96 overflow-y-auto p-4 space-y-4 bg-gray-50">
            @foreach($messages as $msg)
                @if($msg['type'] === 'bot')
                <div class="flex items-start space-x-2">
                    <div class="w-7 h-7 bg-zinc-200 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg rounded-tl-none px-4 py-2 max-w-xs">
                        <p class="text-sm text-navy-800">{{ $msg['text'] }}</p>
                    </div>
                </div>
                @else
                <div class="flex items-start space-x-2 justify-end">
                    <div class="bg-navy-700 rounded-lg rounded-tr-none px-4 py-2 max-w-xs">
                        <p class="text-sm text-white">{{ $msg['text'] }}</p>
                    </div>
                </div>
                @endif
            @endforeach

            @if(count($menuNodes) > 0)
            <div class="flex flex-wrap gap-2 mt-4">
                @foreach($menuNodes as $node)
                <button wire:click="selectNode({{ $node->id }})"
                    class="px-4 py-2 bg-white border border-zinc-300 rounded-lg text-sm font-medium text-navy-700 hover:bg-gray-100 hover:border-zinc-400 transition-colors">
                    {{ $node->label }}
                </button>
                @endforeach
            </div>
            @endif

            @if(count($breadcrumbs) > 0)
            <div class="flex items-center space-x-2 mt-4">
                <button wire:click="goBack"
                    class="px-3 py-1.5 bg-zinc-200 rounded-lg text-xs font-medium text-navy-700 hover:bg-zinc-300 transition-colors">
                    ← Kembali
                </button>
                <button wire:click="resetChat"
                    class="px-3 py-1.5 bg-zinc-200 rounded-lg text-xs font-medium text-navy-700 hover:bg-zinc-300 transition-colors">
                    🏠 Menu Utama
                </button>
            </div>
            @endif
        </div>

        <form wire:submit="sendMessage" class="border-t border-gray-200 p-3 bg-white">
            <div class="flex space-x-2">
                <flux:input wire:model="message" type="text"
                       placeholder="Ketik pertanyaan Anda..."
                       class="flex-1"
                       autocomplete="off" />
                <button type="submit" class="bg-navy-700 text-white px-4 py-2 rounded-lg hover:bg-navy-800 transition-colors flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
    @endif

    <button wire:click="toggleChat"
            class="w-14 h-14 bg-navy-700 rounded-full shadow-lg hover:shadow-xl hover:bg-navy-800 transition-all duration-200 flex items-center justify-center text-white">
        @if($isOpen)
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        @else
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
            </svg>
        @endif
    </button>
</div>
