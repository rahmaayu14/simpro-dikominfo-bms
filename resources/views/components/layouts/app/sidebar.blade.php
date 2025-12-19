<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-gray-50">
        <flux:sidebar sticky stashable class="border-e border-navy-800/20 bg-navy-900">
            <flux:sidebar.toggle class="lg:hidden text-white" icon="x-mark" />

            <a href="{{ route("dashboard") }}" class="me-5 ms-2 flex items-center space-x-3 rtl:space-x-reverse py-2">
                <div class="bg-white rounded-lg p-1.5">
                    <img src="{{ asset('icon.png') }}" alt="Dinkominfo Banyumas" class="h-8 w-8">
                </div>
                <div class="flex flex-col">
                    <span class="text-white font-bold text-sm tracking-tight leading-tight">Dinkominfo</span>
                    <span class="text-gray-300 text-xs">Kabupaten Banyumas</span>
                </div>
            </a>

            <div class="mt-6">
                <flux:navlist variant="outline">
                    @if(auth()->user()->isAdmin())
                        <flux:navlist.group class="grid">
                            <p class="px-3 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Menu Admin</p>
                            <flux:navlist.item icon="squares-2x2" :href="route('admin.dashboard')" :current="request()->routeIs('admin.dashboard')" wire:navigate class="!text-gray-100 hover:!text-white hover:!bg-navy-700/60 data-[current]:!bg-navy-600 data-[current]:!text-white rounded-lg mx-2">Dashboard</flux:navlist.item>
                            <flux:navlist.item icon="folder" :href="route('admin.projects.index')" :current="request()->routeIs('admin.projects.*')" wire:navigate class="!text-gray-100 hover:!text-white hover:!bg-navy-700/60 data-[current]:!bg-navy-600 data-[current]:!text-white rounded-lg mx-2">Kelola Project</flux:navlist.item>
                            <flux:navlist.item icon="clipboard-document-check" :href="route('admin.registrations.index')" :current="request()->routeIs('admin.registrations.*')" wire:navigate class="!text-gray-100 hover:!text-white hover:!bg-navy-700/60 data-[current]:!bg-navy-600 data-[current]:!text-white rounded-lg mx-2">Validasi Pendaftaran</flux:navlist.item>
                            <flux:navlist.item icon="document-text" :href="route('admin.proposals.index')" :current="request()->routeIs('admin.proposals.*')" wire:navigate class="!text-gray-100 hover:!text-white hover:!bg-navy-700/60 data-[current]:!bg-navy-600 data-[current]:!text-white rounded-lg mx-2">Kelola Proposal</flux:navlist.item>
                            <flux:navlist.item icon="academic-cap" :href="route('admin.mahasiswa.index')" :current="request()->routeIs('admin.mahasiswa.*')" wire:navigate class="!text-gray-100 hover:!text-white hover:!bg-navy-700/60 data-[current]:!bg-navy-600 data-[current]:!text-white rounded-lg mx-2">Kelola Mahasiswa</flux:navlist.item>
                            <flux:navlist.item icon="megaphone" :href="route('admin.announcements.index')" :current="request()->routeIs('admin.announcements.*')" wire:navigate class="!text-gray-100 hover:!text-white hover:!bg-navy-700/60 data-[current]:!bg-navy-600 data-[current]:!text-white rounded-lg mx-2">Kelola Pengumuman</flux:navlist.item>
                            <flux:navlist.item icon="chat-bubble-left-right" :href="route('admin.chatbots.index')" :current="request()->routeIs('admin.chatbots.*')" wire:navigate class="!text-gray-100 hover:!text-white hover:!bg-navy-700/60 data-[current]:!bg-navy-600 data-[current]:!text-white rounded-lg mx-2">Kelola Chatbot</flux:navlist.item>
                        </flux:navlist.group>
                    @else
                        <flux:navlist.group class="grid">
                            <p class="px-3 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Menu</p>
                            <flux:navlist.item icon="squares-2x2" :href="route('mahasiswa.dashboard')" :current="request()->routeIs('mahasiswa.dashboard')" wire:navigate class="!text-gray-100 hover:!text-white hover:!bg-navy-700/60 data-[current]:!bg-navy-600 data-[current]:!text-white rounded-lg mx-2">Dashboard</flux:navlist.item>
                            <flux:navlist.item icon="magnifying-glass" :href="route('mahasiswa.projects.index')" :current="request()->routeIs('mahasiswa.projects.index')" wire:navigate class="!text-gray-100 hover:!text-white hover:!bg-navy-700/60 data-[current]:!bg-navy-600 data-[current]:!text-white rounded-lg mx-2">Explore Project</flux:navlist.item>
                            <flux:navlist.item icon="briefcase" :href="route('mahasiswa.projects.my')" :current="request()->routeIs('mahasiswa.projects.my')" wire:navigate class="!text-gray-100 hover:!text-white hover:!bg-navy-700/60 data-[current]:!bg-navy-600 data-[current]:!text-white rounded-lg mx-2">My Project</flux:navlist.item>
                        </flux:navlist.group>
                    @endif
                </flux:navlist>
            </div>

            <flux:spacer />

            <div class="border-t border-navy-700 pt-4 mt-4">
                <flux:dropdown class="hidden lg:block" position="bottom" align="start">
                    <flux:profile
                        :name="auth()->user()->name"
                        :initials="auth()->user()->initials()"
                        icon:trailing="chevrons-up-down"
                        class="!text-white hover:bg-navy-700/60 rounded-lg [&>span]:!text-white [&_svg]:!text-gray-300"
                    />

                    <flux:menu class="w-[220px]">
                        <flux:menu.radio.group>
                            <div class="p-0 text-sm font-normal">
                                <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                    <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                        <span class="flex h-full w-full items-center justify-center rounded-lg bg-navy-700 text-white">
                                            {{ auth()->user()->initials() }}
                                        </span>
                                    </span>
                                    <div class="grid flex-1 text-start text-sm leading-tight">
                                        <span class="truncate font-semibold text-navy-900">{{ auth()->user()->name }}</span>
                                        <span class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</span>
                                    </div>
                                </div>
                            </div>
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <flux:menu.radio.group>
                            <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                                {{ __('Log Out') }}
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            </div>
        </flux:sidebar>

        <flux:header class="lg:hidden bg-navy-900 border-b border-navy-700">
            <flux:sidebar.toggle class="lg:hidden text-white" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                    class="text-white"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span class="flex h-full w-full items-center justify-center rounded-lg bg-navy-700 text-white">
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>
                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
