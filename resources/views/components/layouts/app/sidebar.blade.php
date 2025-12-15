<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo />
            </a>

            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Platform')" class="grid">
                    <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
                </flux:navlist.group>

                @if(auth()->user()?->role === 'staff')
                <flux:navlist.group :heading="__('Staff')" class="grid">
                    <flux:navlist.item icon="computer-desktop" :href="route('staff.dashboard')" :current="request()->routeIs('staff.dashboard')" wire:navigate>{{ __('PC Sessions') }}</flux:navlist.item>
                </flux:navlist.group>
                @endif

                @if(auth()->user()?->role === 'manager')
                <flux:navlist.group :heading="__('Manager')" class="grid">
                    <flux:navlist.item icon="chart-bar" :href="route('manager.dashboard')" :current="request()->routeIs('manager.dashboard')" wire:navigate>{{ __('Analytics') }}</flux:navlist.item>
                    <flux:navlist.item icon="document-text" :href="route('manager.reports.daily')" :current="request()->routeIs('manager.reports.daily')" wire:navigate>{{ __('Daily Report') }}</flux:navlist.item>
                    <flux:navlist.item icon="calendar" :href="route('manager.reports.monthly')" :current="request()->routeIs('manager.reports.monthly')" wire:navigate>{{ __('Monthly Report') }}</flux:navlist.item>
                </flux:navlist.group>
                @endif

                @if(auth()->user()?->role === 'supervisor')
                <flux:navlist.group :heading="__('Supervisor')" class="grid">
                    <flux:navlist.item icon="computer-desktop" :href="route('supervisor.dashboard', ['tab' => 'sessions'])" :current="request()->routeIs('supervisor.dashboard') && request()->get('tab', 'sessions') === 'sessions'" wire:navigate>{{ __('PC Sessions') }}</flux:navlist.item>
                    <flux:navlist.item icon="users" :href="route('supervisor.dashboard', ['tab' => 'players'])" :current="request()->routeIs('supervisor.dashboard') && request()->get('tab') === 'players'" wire:navigate>{{ __('Team Players') }}</flux:navlist.item>
                    <flux:navlist.item icon="calendar" :href="route('supervisor.dashboard', ['tab' => 'schedules'])" :current="request()->routeIs('supervisor.dashboard') && request()->get('tab') === 'schedules'" wire:navigate>{{ __('Schedules') }}</flux:navlist.item>
                    <flux:navlist.item icon="clipboard-document-check" :href="route('supervisor.dashboard', ['tab' => 'attendance'])" :current="request()->routeIs('supervisor.dashboard') && request()->get('tab') === 'attendance'" wire:navigate>{{ __('Attendance') }}</flux:navlist.item>
                </flux:navlist.group>
                @endif
            </flux:navlist>

            <flux:spacer />

            <!-- Desktop User Menu -->
            <flux:dropdown class="hidden lg:block" position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon:trailing="chevrons-up-down"
                    data-test="sidebar-menu-button"
                />

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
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
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full" data-test="logout-button">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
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
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full" data-test="logout-button">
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
