@php
    $sender = $package->sender;
    $receiver_address = $package->receiver_street . ' ' . $package->receiver_house_number . ($package->receiver_house_number_suffix ? ' ' . $package->receiver_house_number_suffix : '') . ', ' . $package->receiver_city;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name'viewport' content="width=device-width, initial-scale=1.0">
    <title>Shipping Label - {{ $package->tracking_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { margin: 0; padding: 0; }
            .no-print { display: none; }
        }
        body {
            font-family: 'sans-serif';
            background-color: white;
            color: black;
        }
        .label-container {
            width: 4in;
            height: 6.5in;
            padding: 0.2in;
            border: 2px solid black;
            margin: auto;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
    </style>
</head>
<body class="bg-gray-100">

    <div class="no-print flex justify-center py-4">
        <button onclick="window.print()" class="bg-autumn-orange text-white px-6 py-2 font-bold rounded-none hover:bg-autumn-brown transition">
            Print Label
        </button>
    </div>

    <div class="label-container bg-white shadow-xl">
        <!-- Header: Tracking Number -->
        <div class="text-center border-b-2 border-black pb-2">
            <h1 class="text-2xl font-black uppercase tracking-tighter">Shipping Label</h1>
            <p class="text-lg font-mono font-bold">{{ $package->tracking_number }}</p>
        </div>

        <!-- QR Code Section (Large and Centered) -->
        <div class="flex justify-center py-4">
            <div class="p-2 border border-gray-300">
                {!! $qrSvg !!}
            </div>
        </div>

        <!-- Address Section -->
        <div class="flex-grow space-y-6">
            <!-- FROM -->
            <div class="text-left">
                <p class="text-xs font-bold uppercase text-gray-500 mb-1">From (Sender)</p>
                <p class="text-md font-bold">{{ $sender->name ?? 'Unknown Sender' }}</p>
                <p class="text-sm">{{ $package->sender_email ?? '' }}</p>
                @if($package->company_name)
                    <p class="text-xs text-gray-600">{{ $package->company_name }}</p>
                @endif
            </div >

            <!-- TO -->
            <div class="text-left">
                <p class="text-xs font-bold uppercase text-gray-500 mb-1">To (Recipient)</p>
                <p class="text-xl font-black uppercase">{{ $package->receiver_city ?? '' }}</p>
                <p class="text-lg font-bold">{{ $package->receiver_street ?? '' }} {{ $package->receiver_house_number ?? '' }}{{ $package->receiver_house_number_suffix ? ' ' . $package->receiver_house_number_suffix : '' }}</p>
                <p class="text-md">{{ $package->receiver_city ?? '' }}</p>
            </div>
        </div>

        <!-- Footer: Status/Weight -->
        <div class="text-center border-t-2 border-black pt-2">
            <div class="flex justify-between text-xs font-bold uppercase">
                <span>Weight: {{ $package->weight_grams }}g</span>
                <span>Status: {{ __($package->current_status) }}</span>
            </div>
        </div>
    </div>

</body>
</html>
