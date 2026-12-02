<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-autumn-cream leading-tight">
            Pakketdetails
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-autumn-surface overflow-hidden shadow-lg border border-autumn-brown/20 p-6">
                @if(session("success"))
                    <div class="bg-autumn-orange/20 border border-autumn-orange text-autumn-cream px-4 py-3 rounded-none mb-6">
                        {{ session("success") }}
                    </div >
                @endif

                <div class="flex justify-between items-center mb-6 print:hidden">
                    <h2 class="text-2xl font-bold text-autumn-cream">Pakketdetails</h2>
                    <a href="{{ route('packages.index') }}" class="text-autumn-cream/60 hover:text-autumn-cream transition">
                        &larr; Terug naar lijst
                    </a>
                </div >

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Details Section -->
                    <div id="details-section" class="space-y-4">
                        <div class="border-b border-autumn-brown/20 pb-2">
                            <p class="text-sm text-autumn-cream/60">Tracking Nummer</p>
                            <p class="text-lg font-mono font-bold text-autumn-cream">{{ $package->tracking_number }}</p>
                        </div >
                        <div class="border-b border-autumn-brown/20 pb-2">
                            <p class="text-sm text-autumn-cream/60">Status</p>
                            <p class="text-lg font-semibold text-autumn-orange">{{ __($package->current_status) }}</p>
                        </div >
                        <div class="border-b border-autumn-brown/20 pb-2">
                            <p class="text-sm text-autumn-cream/60">Bestemming</p>
                            <p class="text-lg text-autumn-cream">{{ $package->destination_province }}</p>
                        </div >
                        <div class="border-b border-autumn-brown/20 pb-2">
                            <p class="text-sm text-autumn-cream/60">Gewicht</p>
                            <p class="text-lg text-autumn-cream">{{ $package->weight_grams }}g</p>
                        </div >
                        <div class="border-b border-autumn-brown/20 pb-2">
                            <p class="text-sm text-autumn-cream/60">Verzendkosten</p>
                            <p class="text-lg text-autumn-cream">€{{ number_format($package->shipping_cost_cents / 100, 2) }}</p>
                        </div >
                        <div class="border-b border-autumn-brown/20 pb-2">
                            <p class="text-sm text-autumn-cream/60">Gemaakt op</p>
                            <p class="text-lg text-autumn-cream">{{ $package->created_at->format('d M, Y H:i') }}</p>
                        </div >
                        <div class="border-b border-autumn-brown/20 pb-2">
                            <p class="text-sm text-autumn-cream/60">E-mail van ontvanger</p>
                            <p class="text-lg text-autumn-cream">{{ $package->receiver_email ?? 'N/A' }}</p>
                        </div >
                        <div class="border-b border-autumn-brown/20 pb-2">
                            <p class="text-sm text-autumn-cream/60">E-mail van verzender</p>
                            <p class="text-lg text-autumn-cream">{{ $package->sender_email ?? 'N/A' }}</p>
                        </div >
                        <div class="border-b border-autumn-brown/20 pb-2">
                            <p class="text-sm text-autumn-cream/60">Adres van ontvanger</p>
                            <p class="text-lg text-autumn-cream">
                                {{ $package->receiver_street ?? '' }} {{ $package->receiver_house_number ?? '' }}{{ $package->receiver_house_number_suffix ? ' ' . $package->receiver_house_number_suffix : '' }}
                                <br>
                                {{ $package->receiver_city ?? '' }}
                            </p>
                        </div >
                    </div >

                    <!-- QR Code Section -->
                    <div id="printable-qr-section" class="flex flex-col items-center justify-center bg-autumn-bg rounded-none p-6 border border-autumn-brown/30">
                        <div class="bg-white p-4 shadow-md border border-autumn-brown/10">
                             <div class="flex justify-center items-center">
                                {!! $qrSvg !!}
                             </div >
                        </div >

                        <!-- Info for printing (hidden on screen, shown during print) -->
                        <div id="qr-print-info" class="hidden mt-4 text-center text-sm text-black">
                            <p class="font-bold text-lg">[[ $package->tracking_number ]]</p>
                            <p class="mt-1 text-base">{{ $package->receiver_street ?? '' }} {{ $package->receiver_house_number ?? '' }}{{ $package->receiver_house_number_suffix ? ' ' . $package->receiver_house_number_suffix : '' }}</p>
                            <p class="text-base">{{ $package->receiver_city ?? '' }}</p>
                            <hr class="my-2 border-black">
                            <p class="text-xs italic text-gray-600">Sender: {{ $package->sender->name ?? 'N/A' }}</p>
                        </div >
                        
                        <div class="mt-6 flex gap-2">
                            <button onclick="printQrCode()" class="px-4 py-2 bg-autumn-orange text-white text-sm font-bold rounded-none hover:bg-autumn-brown transition">
                                Print QR Code
                            </button>
                            <button onclick="printLabel()" class="px-4 py-2 bg-autumn-surface border border-autumn-cream text-autumn-cream text-sm font-bold rounded-none hover:bg-autumn-brown transition">
                                Print Label
                            </button>
                        </div >
                    </div >
                </div >

                <div id="status-history-section" class="mt-12 print-hide">
                    <h3 class="text-xl font-bold text-autumn-cream mb-6">Statusgeschiedenis</h3>
                    <div class="relative border-l-4 border-autumn-orange/30 ml-3 space-y-6">
                        @foreach($package->statusHistory as $history)
                            <div class="mb-10 ml-6">
                                <span class="absolute flex items-center justify-center w-6 h-6 bg-autumn-orange rounded-none -left-3 ring-8 ring-autumn-surface">
                                    <div class="w-3 h-3 bg-autumn-cream rounded-none"></div >
                                </span >
                                <h4 class="text-lg font-semibold text-autumn-cream">{{ __($history->status) }}</h4>
                                <time class="block mb-2 text-sm font-normal text-autumn-cream/60">
                                    {{ $history->created_at->format('d M, Y H:i') }}
                                </time>
                            </div >
                        @endforeach
                    </div >
                </div >

                <div id="return-section" class="mt-12 print-hide">
                    @if(Auth::check() && (Auth::user()->id === $package->receiver_id || Auth::user()->hasRole('Admin')) && $package->current_status === 'Geleverd')
                        <div class="bg-autumn-surface border border-autumn-orange/30 p-6 rounded-none">
                            <h2 class="text-xl font-bold text-autumn-cream mb-4">Retour Aanvragen</h2>
                            <form action="{{ route('packages.return.store', $package) }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <label for="reason" class="block text-sm font-medium text-autumn-cream mb-2">Reden voor retour:</label>
                                    <textarea id="reason" name="reason" rows="3" required class="w-full bg-autumn-bg border border-autumn-brown rounded-none text-autumn-cream focus:border-autumn-orange focus:ring-0"></textarea>
                                </div >
                                <button type="submit" class="w-full bg-autumn-orange text-white py-3 px-6 rounded-none font-bold hover:bg-autumn-brown transition shadow-md">
                                    Verzoek Indienen
                                </button>
                            </form>
                        </div >
                    @elseif($package->current_status === 'Geleverd')
                        <div class="bg-autumn-surface border border-autumn-brown/30 p-4 rounded-none text-center">
                            <p class="text-sm text-autumn-cream/60 italic">Retourverzoek is niet mogelijk voor dit pakket (mogelijk buiten de 30 dagen termijn).</p>
                        </div >
                    @endif
                </div >
            </div >
        </div >
    </div >

    <!-- PRINT TEMPLATES (Hidden by default) -->
    <div id="print-area-qr" class="hidden">
        <div class="flex flex-col items-center justify-center p-6">
            <div class="bg-white p-4 shadow-md border border-autumn-brown/10">
                <div class="flex justify-center items-center">
                    {!! $qrSvg !!}
                </div >
            </div >
            <div id="qr-print-info-container" class="mt-4 text-center text-sm text-black">
                <p class="font-bold text-lg">[[ $package->tracking_number ]]</p>
                <p class="mt-1 text-base">{{ $package->receiver_street ?? '' }} {{ $package->receiver_house_number ?? '' }}{{ $package->receiver_house_number_suffix ? ' ' . $package->receiver_house_number_suffix : '' }}</p>
                <p class="text-base">{{ $package->receiver_city ?? '' }}</p>
                <hr class="my-2 border-black">
                <p class="text-xs italic text-gray-600">Sender: {{ $package->sender->name ?? 'N/A' }}</p>
            </div >
        </div >
    </div >

    <div id="print-area-label" class="hidden">
        <div class="label-container bg-white shadow-xl">
            <div class="text-center border-b-2 border-black pb-2">
                <h1 class="text-2xl font-black uppercase tracking-tighter">Shipping Label</h1>
                <p class="text-lg font-mono font-bold">{{ $package->tracking_number }}</p>
            </div >
            <div class="flex justify-center py-4">
                <div class="p-2 border border-gray-300">
                    {!! $qrSvg !!}
                </div >
            </div >
            <div class="flex-grow space-y-6">
                <div class="text-left">
                    <p class="text-xs font-bold uppercase text-gray-500 mb-1">From (Sender)</p>
                    <p class="text-md font-bold">{{ $package->company_name ?? 'Unknown Sender' }}</p>
                    <p class="text-sm">{{ $package->sender_email ?? '' }}</p>
                </div >
                <div class="text-left">
                    <p class="text-xs font-bold uppercase text-gray-500 mb-1">To (Recipient)</p>
                    <p class="text-xl font-black uppercase">{{ $package->receiver_city ?? '' }}</p>
                    <p class="text-lg font-bold">{{ $package->receiver_street ?? '' }} {{ $package->receiver_house_number ?? '' }}{{ $package->receiver_house_number_suffix ? ' ' . $package->receiver_house_number_suffix : '' }}</p>
                    <p class="text-md">{{ $package->receiver_city ?? '' }}</p>
                </div >
            </div >
            <div class="text-center border-t-2 border-black pt-2">
                <div class="flex justify-between text-xs font-bold uppercase">
                    <span>Weight: {{ $package->weight_grams }}g</span>
                    <span class="text-black">Status: {{ __($package->current_status) }}</span>
                </div >
            </div >
        </div >
    </div >
</div >

<style>
    @media print {
        @page {
            margin: 0;
        }
        body {
            background-color: white;
            margin: 0.5cm;
            padding: 0;
        }
        .print-active {
            display: block !important;
            visibility: visible !important;
        }
        .label-container {
            width: 4in;
            height: 6.3in;
            margin: 0 auto;
        }
    }
</style>

<script>
function printSection(id, replacePlaceholder = null) {
    const sections = [
        'main-navigation',
        'page-header',
        'details-section', 
        'printable-qr-section', 
        'status-history-section', 
        'return-section', 
        'print-area-qr', 
        'print-area-label'
    ];
    const states = {};
    const target = document.getElementById(id);

    if (!target) {
        console.error('Target section not found:', id);
        return;
    }

    // 1. Save states and hide all
    sections.forEach(secId => {
        const el = document.getElementById(secId);
        if (el) {
            states[secId] = el.style.display;
            el.style.display = 'none';
        }
    });

    // 2. Show the target
    target.style.display = 'block';
    target.classList.add('print-active');

    // 3. Handle placeholder replacement
    if (replacePlaceholder) {
        // We look for the placeholder in the raw text content of the target
        // Since we can't easily replace in Blade, we use a trick: 
        // we replace the text content of the element that contains the placeholder.
        const placeholder = '[[ $package->tracking_number ]]';
        const walker = document.createTreeWalker(target, NodeFilter.SHOW_TEXT, null, false);
        let node;
        while (node = walker.nextNode()) {
            if (node.nodeValue.includes(placeholder)) {
                node.nodeValue = node.nodeValue.replace(placeholder, replacePlaceholder);
            }
        }
    }

    // 4. Print
    window.print();

    // 5. Restore
    target.classList.remove('print-active');
    sections.forEach(secId => {
        const el = document.getElementById(secId);
        if (el && states[secId] !== undefined) {
            el.style.display = states[secId];
        }
    });
}

function printQrCode() {
    printSection('print-area-qr', '{{ $package->tracking_number }}');
}

function printLabel() {
    printSection('print-area-label');
}
</script>
</x-app-layout>
