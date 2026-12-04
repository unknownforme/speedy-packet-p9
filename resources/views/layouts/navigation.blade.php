<nav x-data="{ open: false }" class="bg-autumn-surface border-b border-autumn-brown/20">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ url('/') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-autumn-orange" />
                    </a>
                </div>
                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    @if(Auth::user()->hasRole('Admin'))
                        <x-nav-link :href="route('packages.index')" :active="request()->routeIs('packages.*')">
                            {{ __('Pakketten') }}
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('packages.index')" :active="request()->routeIs('packages.*')">
                            {{ __('Mijn Pakketten') }}
                        </x-nav-link>
                    @endif
                    @if(Auth::user()->hasAnyRole(['Koerier', 'Admin']))
                        <x-nav-link :href="route('courier.index')" :active="request()->routeIs('courier.*')">
                            {{ __('Koerier') }}
                        </x-nav-link>
                    @endif
                    @if(Auth::user()->hasAnyRole(['Distributiemedewerker', 'Admin']))
                        <x-nav-link :href="route('distribution.index')" :active="request()->routeIs('distribution.*')">
                            {{ __('Distributie') }}
                        </x-nav-link>
                    @endif
                    @if(Auth::user()->hasRole('Admin'))
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            {{ __('Admin paneel') }}
                        </x-nav-link>
                    @endif

                    {{-- @if(Auth::user()->hasRole('Admin') || Auth::user()->hasRole('can_be_admin'))
                        <div class="relative" x-data="{ open: false }" @click="open = !open" @click.outside="open = false">
                            <button class="inline-flex items-center px-3 py-2 border border-autumn-orange text-sm font-medium text-autumn-orange hover:text-white hover:bg-autumn-orange transition duration-150 rounded-none">
                                🎭 Rol: {{ session('impersonated_role') ?? 'Admin' }}
                            </button>
                            <div x-show="open" class="absolute right-0 z-50 mt-2 w-48 rounded-none shadow-lg bg-autumn-surface ring-1 ring-black ring-opacity-5">
                                <div class="py-1">
                                    <form action="{{ route('admin.switch_role') }}" method="POST" class="block w-full">
                                        @csrf
                                        <button type="submit" name="role" value="Admin" class="block w-full text-left px-4 py-2 text-sm text-autumn-cream hover:bg-autumn-brown hover:text-white">Admin</button>
                                        <button type="submit" name="role" value="Koerier" class="block w-full text-left px-4 py-2 text-sm text-autumn-cream hover:bg-autumn-brown hover:text-white">Koerier</button>
                                        <button type="submit" name="role" value="Distributiemedewerker" class="block w-full text-left px-4 py-2 text-sm text-autumn-cream hover:bg-autumn-brown hover:text-white">Distributie</button>
                                    </form>
                                    <hr class="border-autumn-brown/20 my-1">
                                    <form action="{{ route('admin.stop_impersonation') }}" method="POST" class="block w-full">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-red-900/20 transition">Stop Impersonatie</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif --}}
                </div>
            </div>
            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium text-autumn-cream hover:text-autumn-orange transition duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('profiel') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                        this.closest('form').submit();">
                                {{ __('uitloggen') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-none text-autumn-cream hover:text-autumn-orange hover:bg-autumn-surface focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('packages.index')" :active="request()->routeIs('packages.*')">
                {{ __('Pakketten') }}
            </x-responsive-nav-link>
            @if(Auth::user()->hasAnyRole(['Koerier', 'Admin']))
                <x-responsive-nav-link :href="route('courier.index')" :active="request()->routeIs('courier.*')">
                    {{ __('Koerier') }}
                </x-responsive-nav-link>
            @endif
            @if(Auth::user()->hasAnyRole(['Distributiemedewerker', 'Admin']))
                <x-responsive-nav-link :href="route('distribution.index')" :active="request()->routeIs('distribution.*')">
                    {{ __('Distributie') }}
                </x-responsive-nav-link>
            @endif
            @if(Auth::user()->hasRole('Admin'))
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    {{ __('Admin paneel') }}
                </x-responsive-nav-link>
            @endif

            {{-- @if(Auth::user()->hasRole('Admin') || Auth::user()->hasRole('can_be_admin'))
                <div class="relative" x-data="{ open: false }" @click="open = !open" @click.outside="open = false">
                    <button class="inline-flex items-center px-3 py-2 border border-autumn-orange text-sm font-medium text-autumn-orange hover:text-white hover:bg-autumn-orange transition duration-150 rounded-none">
                        🎭 Rol: {{ session('impersonated_role') ?? 'Admin' }}
                    </button>
                    <div x-show="open" class="absolute right-0 z-50 mt-2 w-48 rounded-none shadow-lg bg-autumn-surface ring-1 ring-black ring-opacity-5">
                        <div class="py-1">
                            <form action="{{ route('admin.switch_role') }}" method="POST" class="block w-full">
                                @csrf
                                <button type="submit" name="role" value="Admin" class="block w-full text-left px-4 py-2 text-sm text-autumn-cream hover:bg-autumn-brown hover:text-white">Admin</button>
                                <button type="submit" name="role" value="Koerier" class="block w-full text-left px-4 py-2 text-sm text-autumn-cream hover:bg-autumn-brown hover:text-white">Koerier</button>
                                <button type="submit" name="role" value="Distributiemedewerker" class="block w-full text-left px-4 py-2 text-sm text-autumn-cream hover:bg-autumn-brown hover:text-white">Distributie</button>
                            </form>
                            <hr class="border-autumn-brown/20 my-1">
                            <form action="{{ route('admin.stop_impersonation') }}" method="POST" class="block w-full">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-red-900/20 transition">Stop Impersonatie</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif --}}
        </div>
        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-autumn-brown/20">
            <div class="px-4">
                <div class="font-medium text-base text-autumn-cream">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-autumn-cream/60">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('profiel') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('uitloggen') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
