<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-autumn-cream leading-tight">
            Gebruikersbeheer
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-autumn-cream">Gebruikersbeheer</h2>
            <p class="text-autumn-cream/60">Beheer alle geregistreerde gebruikers in het systeem.</p>
        </div>

        <!-- Filter Section -->
        <div class="bg-autumn-surface p-6 rounded-none border border-autumn-brown/20 mb-8">
            <form action="{{ route('admin.users') }}" method="GET" class="flex flex-wrap items-end gap-4">
                <div class="flex-1 min-w-[250px]">
                    <label for="role" class="block text-sm font-medium text-autumn-cream mb-2">Filter op Rol</label>
                    <select name="role" id="role" class="w-full bg-autumn-bg border border-autumn-brown text-autumn-cream rounded-none focus:ring-autumn-orange focus:border-autumn-orange py-2 px-3">
                        <option value="">Alle Rollen</option>
                        <option value="Admin" {{ $roleFilter == 'Admin' ? 'selected' : '' }}>Admin</option>
                        <option value="Koerier" {{ $roleFilter == 'Koerier' ? 'selected' : '' }}>Koerier</option>
                        <option value="Distributiemedewerker" {{ $roleFilter == 'Distributiemedewerker' ? 'selected' : '' }}>Distributiemedewerker</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-autumn-orange text-white px-6 py-2 rounded-none font-semibold hover:bg-autumn-brown transition duration-300">
                        Filter
                    </button>
                    @if($roleFilter)
                        <a href="{{ route('admin.users') }}" class="bg-autumn-cream text-autumn-brown px-6 py-2 rounded-none font-semibold hover:bg-autumn-orange hover:text-white transition duration-300">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- User Table -->
        <div class="bg-autumn-surface border border-autumn-brown/20 overflow-hidden">
            <table class="min-w-full divide-y divide-autumn-brown/20">
                <thead class="bg-autumn-brown/40">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-autumn-cream uppercase tracking-wider">Naam</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-autumn-cream uppercase tracking-wider">E-mail</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-autumn-cream uppercase tracking-wider">Rollen</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-autumn-cream uppercase tracking-wider">Geregistreerd</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-autumn-brown/20">
                    @forelse($users as $user)
                        <tr class="hover:bg-autumn-orange/5 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-autumn-cream font-medium">{{ $user->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-autumn-cream/70">{{ $user->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex gap-2">
                                    @foreach($user->roles as $role)
                                        <span class="px-2 py-1 text-xs font-semibold bg-autumn-brown text-autumn-orange rounded-none border border-autumn-orange/30">
                                            {{ $role->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-autumn-cream/60">
                                {{ $user->created_at->format('d M Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-sm text-autumn-cream/50 italic">
                                Geen gebruikers gevonden.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>