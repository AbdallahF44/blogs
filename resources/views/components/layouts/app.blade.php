<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('components.layouts.header')
</head>

<body class="min-h-screen font-sans antialiased bg-base-200">

    @include('components.layouts.nav')

    {{-- MAIN --}}
    <x-main>

        @if ($user = auth()->user())
            {{-- SIDEBAR --}}
            <x-slot:sidebar drawer="main-drawer" collapsible class="bg-base-100 lg:bg-inherit">

                {{-- BRAND --}}
                <x-app-brand class="px-5 pt-4" />

                {{-- MENU --}}
                <x-menu activate-by-route>
                    {{-- User --}}
                    <x-menu-separator />

                    <img class="h-30 w-30 m-auto rounded bg-neutral text-neutral-content"
                        src="{{ asset('storage/' . $user->image) }}">
                    <x-list-item :item="$user" value="name" sub-value="email" no-separator no-hover
                        class="-mx-2 !-my-2 rounded">
                        <x-slot:actions>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-circle btn-ghost btn-xs" title="logout">
                                    <x-icon name="o-power" class="w-4 h-4" />
                                </button>
                            </form>
                        </x-slot:actions>
                    </x-list-item>
                    @php
                        // جلب أسماء الرولز كأراي ثم تحويلها لسترينج مفصول بفاصلة ومسافة
                        $rolesString = $user->roles->pluck('name')->implode(', ');
                    @endphp

                    <div class="text-gray-500 ml-1">{{ $rolesString }}</div>


                    <x-menu-separator />

                    <x-menu-item title="Users" icon="o-users" link="{{ route('users') }}" />
                    @can('modify roles and permissions')
                        <x-menu-item title="Roles" icon="o-users" link="{{ route('roles') }}" />
                    @endcan
                    <x-menu-item title="Categories" icon="o-sparkles" link="{{ route('categories') }}" />
                    <x-menu-item title="Posts" icon="o-sparkles" link="{{ route('posts') }}" />
                    <x-menu-item title="Commments" icon="o-sparkles" link="{{ route('comments') }}" />

                    {{-- <x-menu-sub title="Settings" icon="o-cog-6-tooth">
                        <x-menu-item title="Wifi" icon="o-wifi" link="####" />
                        <x-menu-item title="Archives" icon="o-archive-box" link="####" />
                    </x-menu-sub> --}}
                </x-menu>
            </x-slot:sidebar>
        @endif

        {{-- The `$slot` goes here --}}
        <x-slot:content>
            {{ $slot }}
        </x-slot:content>
    </x-main>

    {{--  TOAST area --}}
    <x-toast />
</body>

</html>
