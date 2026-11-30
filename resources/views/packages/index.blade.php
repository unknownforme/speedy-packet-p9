<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-autumn-cream leading-tight">
            Mijn zendingen
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-autumn-cream">Mijn zendingen</h2>
                <div class="flex gap-2">
                    <a href="{{ route('packages.create') }}" class="bg-autumn-orange text-white px-4 py-2 rounded-none font-bold hover:bg-autumn-brown transition duration-300 shadow-md">
                        + nieuw pakket
                    </a>
                </div>
            </div>

            <!-- Filter Form -->
            <div class="mb-8 bg-autumn-surface/50 border border-autumn-brown/20 p-4 rounded-none">
                <form action="{{ route('packages.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">
                    <div class="flex-1 min-w-[200px]">
                        <label for="status" class="block text-xs font-bold text-autumn-cream/60 uppercase mb-1">Status</label>
                        <input type="text" name="status" id="status" value="{{ request('status') }}" placeholder="bijv. In transit" class="w-full bg-autumn-bg border border-autumn-brown/30 text-autumn-cream px-3 py-2 rounded-none focus:outline-none focus:border-autumn-orange">
                    </div>
                    <div class="flex-1 min-w-[200px]">
                        <label for="province" class="block text-xs font-bold text-autumn-cream/60 uppercase mb-1">Provincie</label>
                        <input type="text" name="province" id="province" value="{{ request('province') }}" placeholder="bijv. Groningen" class="w-full bg-autumn-bg border border-autumn-brown/30 text-autumn-cream px-3 py-2 rounded-none focus:outline-none focus:border-autumn-orange">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-autumn-orange text-white px-6 py-2 font-bold hover:bg-autumn-brown transition duration-300">
                            Filter
                        </button>
                        <a href="{{ route('packages.index') }}" class="bg-autumn-brown/20 text-autumn-cream px-6 py-2 font-bold hover:bg-autumn-brown/40 transition duration-300 border border-autumn-brown/30">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-autumn-surface overflow-hidden shadow-md border border-autumn-brown/20">
                <table class="min-w-full divide-y divide-autumn-brown/20">
                    <thead class="bg-autumn-surface">
                        <tr class="border-b border-autumn-brown/20">
                            <th class="px-6 py-3 text-left text-xs font-medium text-autumn-cream/60 uppercase tracking-wider">Tracking Nummer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-autumn-cream/60 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-autumn-cream/60 uppercase tracking-wider">Bestemming</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-autumn-cream/60 uppercase tracking-wider">Gemaakt</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-autumn-cream/60 uppercase tracking-wider">Acties</th>
                        </tr>
                    </thead>
                    <tbody class="bg-autumn-surface divide-y divide-autumn-brown/20">
                        @forelse($packages as $package)
                            <tr class="hover:bg-autumn-surface/50 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-mono font-bold text-autumn-cream">{{ $package->tracking_number }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-autumn-cream/70">
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-none bg-autumn-orange/20 text-autumn-orange border border-autumn-orange/30">
                                        {{ __($package->current_status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-autumn-cream/70">{{ $package->destination_province }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-autumn-cream/70">{{ $package->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('packages.show', $package->id) }}" class="text-autumn-orange hover:text-autumn-cream transition duration-150">Bekijk Details</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-autumn-cream/50">Geen pakketten gevonden.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>