<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-autumn-cream leading-tight">
            Nieuw pakket registreren
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-autumn-surface overflow-hidden shadow-lg border border-autumn-brown/20 p-6">
                <form action="{{ route('packages.store') }}" method="POST" class="space-y-6" id="packageForm">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        
                        <!-- LEFT COLUMN: PACKAGE DETAILS -->
                        <div class="space-y-8">
                            <!-- Company Name -->
                            <section>
                                <label for="company_name" class="block text-sm font-medium text-autumn-cream mb-1">Verzendende bedrijf</label>
                                <input type="text" name="company_name" id="company_name" placeholder="Bedrijfsnaam" class="block w-full rounded-none border-autumn-brown bg-autumn-bg text-autumn-cream shadow-sm focus:border-autumn-orange focus:ring-autumn-orange" required>
                            </section>

                            <!-- Physical Properties -->
                            <section class="space-y-4">
                                <h3 class="text-sm font-bold text-autumn-orange uppercase tracking-wider">Fysieke Eigenschappen</h3>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="weight_grams" class="block text-sm font-medium text-autumn-cream">Gewicht (gram)</label>
                                        <input type="number" name="weight_grams" id="weight_grams" value="500" class="block w-full rounded-none border-autumn-brown bg-autumn-bg text-autumn-cream shadow-sm focus:border-autumn-orange focus:ring-autumn-orange" required>
                                    </div>
                                    <div class="flex items-end pb-1">
                                        <span id="type_badge" class="px-3 py-1 rounded-none text-xs font-bold uppercase bg-autumn-brown text-autumn-cream" title="Klein: max 500g & 30cm | Gemiddeld: max 2kg & 50cm | Groot: >2kg of >50cm">Type: Berekenen...</span >
                                    </div>
                                </div>

                                <div class="grid grid-cols-3 gap-2">
                                    <div>
                                        <label for="length_cm" class="block text-xs text-autumn-cream">Lengte</label>
                                        <input type="number" name="length_cm" id="length_cm" value="10" class="block w-full rounded-none border-autumn-brown bg-autumn-bg text-autumn-cream shadow-sm focus:border-autumn-orange focus:ring-autumn-orange" required>
                                    </div>
                                    <div>
                                        <label for="width_cm" class="block text-xs text-autumn-cream">Breedte</label>
                                        <input type="number" name="width_cm" id="width_cm" value="10" class="block w-full rounded-none border-autumn-brown bg-autumn-bg text-autumn-cream shadow-sm focus:border-autumn-orange focus:ring-autumn-orange" required>
                                    </div>
                                    <div>
                                        <label for="height_cm" class="block text-xs text-autumn-cream">Hoogte</label>
                                        <input type="number" name="height_cm" id="height_cm" value="10" class="block w-full rounded-none border-autumn-brown bg-autumn-bg text-autumn-cream shadow-sm focus:border-autumn-orange focus:ring-autumn-orange" required>
                                    </div>
                                </div>
                            </section>

                            <!-- Classificatie Gids -->
                            <section>
                                <div class="p-3 border border-autumn-brown/20 bg-autumn-brown/5 text-[10px] text-autumn-cream/70 leading-tight">
                                    <div class="flex items-center mb-1 text-[9px] font-bold uppercase tracking-wider">
                                        <span class="mr-1">ℹ️</span>
                                        <span class="text-autumn-orange">Classificatie Gids</span >
                                    </div >
                                    <div class="grid grid-cols-3 gap-2 text-[9px]">
                                        <div><strong class="text-autumn-cream">Klein:</strong> &lt;500g &amp; &lt;30cm</div>
                                        <div><strong class="text-autumn-cream">Gemiddeld:</strong> &lt;5kg &amp; &lt;50cm</div>
                                        <div><strong class="text-autumn-cream">Groot:</strong> &gt;5kg of &gt;50cm</div>
                                    </div>
                                </div>
                            </section>

                            <!-- Verzending -->
                            <section class="space-y-4">
                                <h3 class="text-sm font-bold text-autumn-orange uppercase tracking-wider">Verzending</h3>
                                
                                <div id="service_selection_area" class="space-y-2">
                                    <label class="block text-xs font-medium text-gray-500 uppercase">Service Niveau</label>
                                    <div class="flex gap-6">
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" name="service_level" id="radio_standard" value="standard" class="w-5 h-5 text-autumn-orange border-autumn-brown focus:ring-autumn-orange" checked>
                                            <span class="ml-3 text-sm font-bold text-autumn-cream">Standaard</span >
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" name="service_level" id="radio_spoed" value="spoed" class="w-5 h-5 text-orange-600 border-autumn-brown focus:ring-orange-600 cursor-pointer">
                                            <span class="ml-3 text-sm font-bold text-orange-400">SPOED</span >
                                        </label>
                                    </div >
                                </div>

                                <div id="warning_area" class="hidden p-3 border border-red-800 bg-red-900/40 text-red-400 text-sm font-bold">
                                    ⚠️ Te zwaar voor onze levering (> 23kg)
                                </div>

                                <div class="p-3 border border-autumn-brown bg-autumn-bg">
                                    <label class="block text-xs font-medium text-gray-500 uppercase">Geselecteerde Methode</label>
                                    <div id="method_display" class="text-lg font-bold text-autumn-cream">Berekenen...</div >
                                    <input type="hidden" name="shipping_method_id" id="shipping_method_id" value="">
                                </div>
                            </section>
                        </div>

                        <!-- RIGHT COLUMN: RECEIVER DETAILS -->
                        <div class="space-y-8">
                            <!-- Receiver Info -->
                            <section class="space-y-4">
                                <h3 class="text-sm font-bold text-autumn-orange uppercase tracking-wider">Ontvanger Informatie</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label for="receiver_email" class="block text-sm font-medium text-autumn-cream">E-mail van ontvanger</label>
                                        <input type="email" name="receiver_email" id="receiver_email" placeholder="test@example.com" class="block w-full rounded-none border-autumn-brown bg-autumn-bg text-autumn-cream shadow-sm focus:border-autumn-orange focus:ring-autumn-orange" required>
                                    </div>
                                    <div>
                                        <label for="receiver_city" class="block text-sm font-medium text-autumn-cream">Stad</label>
                                        <input type="text" name="receiver_city" id="receiver_city" placeholder="Stad" class="block w-full rounded-none border-autumn-brown bg-autumn-bg text-autumn-cream shadow-sm focus:border-autumn-orange focus:ring-autumn-orange" required>
                                    </div>
                                    <div>
                                        <label for="receiver_street" class="block text-sm font-medium text-autumn-cream">Straatnaam</label>
                                        <input type="text" name="receiver_street" id="receiver_street" placeholder="Straatnaam" class="block w-full rounded-none border-autumn-brown bg-autumn-bg text-autumn-cream shadow-sm focus:border-autumn-orange focus:ring-autumn-orange" required>
                                    </div>
                                    <div class="flex gap-2">
                                        <div class="flex-grow">
                                            <label for="receiver_house_number" class="block text-sm font-medium text-autumn-cream">Nr.</label>
                                            <input type="number" name="receiver_house_number" id="receiver_house_number" placeholder="123" class="block w-full rounded-none border-autumn-brown bg-autumn-bg text-autumn-cream shadow-sm focus:border-autumn-orange focus:ring-autumn-orange" required>
                                        </div>
                                        <div class="w-1/3">
                                            <label for="receiver_house_number_suffix" class="block text-sm font-medium text-autumn-cream">Toevoeging</label>
                                            <input type="text" name="receiver_house_number_suffix" id="receiver_house_number_suffix" placeholder="A" class="block w-full rounded-none border-autumn-brown bg-autumn-bg text-autumn-cream shadow-sm focus:border-autumn-orange focus:ring-autumn-orange">
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <!-- Destination Province -->
                            <section class="pt-4 border-t border-autumn-brown/20">
                                <label for="destination_province" class="block text-sm font-medium text-autumn-cream mb-1">Bestemmingsprovincie</label>
                                <select name="destination_province" id="destination_province" class="block w-full rounded-none border-autumn-brown bg-autumn-bg text-autumn-cream shadow-sm focus:border-autumn-orange focus:ring-autumn-orange" required>
                                    @foreach($provinces as $province)
                                        <option value="{{ $province }}">{{ $province }}</option>
                                    @endforeach
                                </select>
                            </section>
                        </div>

                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end mt-6">
                        <button type="submit" id="submit_button" class="bg-autumn-orange hover:bg-autumn-brown text-white font-bold py-2 px-4 rounded-none transition duration-300 shadow-md">
                            Pakket registreren
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const methods = @json($methods) || [];
        const numericInputs = ['weight_grams', 'length_cm', 'width_cm', 'height_cm'];

        function calculate() {
            try {
                const weightEl = document.getElementById('weight_grams');
                const lengthEl = document.getElementById('length_cm');
                const widthEl = document.getElementById('width_cm');
                const heightEl = document.getElementById('height_cm');

                const weight = weightEl ? parseFloat(weightEl.value || 0) : 0;
                const length = lengthEl ? parseFloat(lengthEl.value || 0) : 0;
                const width = widthEl ? parseFloat(widthEl.value || 0) : 0;
                const height = heightEl ? parseFloat(heightEl.value || 0) : 0;
                
                // 1. Determine Package Type (Dutch Names)
                let type = 'Klein';
                if (weight > 5000 || length > 50 || width > 50 || height > 50) {
                    type = 'Groot';
                } else if (weight > 500 || length > 30 || width > 30 || height > 30) {
                    type = 'Gemiddeld';
                }

                // Update Type Badge
                const badge = document.getElementById('type_badge');
                if (badge) {
                    badge.textContent = 'Type: ' + type;
                    badge.className = 'px-3 py-1 rounded-none text-xs font-bold uppercase ' + 
                        (type === 'Klein' ? 'bg-autumn-brown text-autumn-cream' : 
                         type === 'Gemiddeld' ? 'bg-orange-700 text-white' : 'bg-red-800 text-white');
                    
                    const tooltips = {
                        'Klein': 'Max 500g en max 30cm per zijde',
                        'Gemiddeld': 'Max 5kg en max 50cm per zijde',
                        'Groot': 'Alles boven 5kg of groter dan 50cm'
                    };
                    badge.setAttribute('title', tooltips[type]);
                }

                // 2. Weight Limit Check (Internal Delivery)
                const isWithinWeightLimit = weight <= 23000;
                const serviceArea = document.getElementById('service_selection_area');
                const warningArea = document.getElementById('warning_area');
                const submitBtn = document.getElementById('submit_button');

                if (serviceArea && warningArea && submitBtn) {
                    if (isWithinWeightLimit) {
                        serviceArea.classList.remove('hidden');
                        warningArea.classList.add('hidden');
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    } else {
                        serviceArea.classList.add('hidden');
                        warningArea.classList.remove('hidden');
                        submitBtn.disabled = true;
                        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    }
                }

                // 3. Determine Service Level & Method
                const radioChecked = document.querySelector('input[name="service_level"]:checked');
                const selectedService = radioChecked ? radioChecked.value : 'standard';
                
                const display = document.getElementById('method_display');
                const hiddenInput = document.getElementById('shipping_method_id');
                
                let selectedMethod = null;
                if (isWithinWeightLimit && display && hiddenInput) {
                    for (const m of methods) {
                        const name = m.name.toLowerCase();
                        // Match type using Dutch keywords
                        const typeMatch = name.includes(type.toLowerCase()) ||
                                        (type === 'Klein' && name.includes('klein')) ||
                                        (type === 'Gemiddeld' && name.includes('gemiddeld')) ||
                                        (type === 'Groot' && name.includes('groot'));

                        const spoedMatch = selectedService === 'spoed' ? 
                            (name.includes('spoed') || name.includes('express')) : 
                            (!name.includes('spoed') && !name.includes('express'));
                        
                        if (typeMatch && spoedMatch) {
                            selectedMethod = m;
                            break;
                        }
                    }

                    // Fallback
                    if (!selectedMethod) {
                        for (const m of methods) {
                            const name = m.name.toLowerCase();
                            const typeMatch = name.includes(type.toLowerCase()) ||
                                            (type === 'Klein' && name.includes('klein')) ||
                                            (type === 'Gemiddeld' && name.includes('gemiddeld')) ||
                                            (type === 'Groot' && name.includes('groot'));
                            if (typeMatch) {
                                selectedMethod = m;
                                break;
                            }
                        }
                    }

                    if (selectedMethod) {
                        display.textContent = selectedMethod.name + ' (€' + (selectedMethod.price_cents / 100).toFixed(2) + ')';
                        hiddenInput.value = selectedMethod.id;
                    } else {
                        display.textContent = isWithinWeightLimit ? 'Berekenen...' : 'N/A';
                        hiddenInput.value = '';
                    }
                }
            } catch (err) {
                console.error('Calculation error:', err);
            }
        }

        // Listen for changes
        numericInputs.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('input', calculate);
                el.addEventListener('change', calculate);
            }
        });

        // Handle radio buttons specifically
        document.querySelectorAll('input[name="service_level"]').forEach(radio => {
            radio.addEventListener('change', calculate);
        });

        // Initial run
        calculate();
    </script>
</x-app-layout>