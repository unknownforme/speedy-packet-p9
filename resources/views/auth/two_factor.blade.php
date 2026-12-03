<x-app-layout>
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 p-8 bg-white shadow-2xl cubic">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    Verificatie Vereist
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Voer de 6-cijferige code in die naar uw e-mail is gestuurd.
                </p>
            </div>

            <form class="mt-8 space-y-6" action="{{ route('two_factor.verify') }}" method="POST">
                @csrf
                <div class="rounded-md shadow-sm -space-y-px">
                    <div class="relative">
                        <label for="code" class="sr-only">Verificatiecode</label>
                        <input id="code" name="code" type="text" required autofocus maxlength="6" autocomplete="one-time-code"
                            class="appearance-none rounded-none relative block w-full px-10 py-4 border border-gray-300 placeholder-gray-400 text-gray-900 rounded-none focus:outline-none focus:ring-orange-500 focus:border-orange-500 focus:z-50 sm:text-lg font-mono tracking-widest"
                            placeholder="123456">
                        
                        @error('code')
                            <div class="mt-2 p-2 bg-red-50 border border-red-400 text-red-700 text-sm rounded-none">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center justify-center">
                    <button type="submit" class="group relative w-full flex justify-center py-4 px-4 border border-transparent text-base font-bold rounded-none bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors duration-200 shadow-lg">
                        VERIFIEER CODE
                    </button>
                </div >
            </form>

            <div class="text-center">
                @if (session('status'))
                    <div class="mb-4 font-medium text-green-600 text-sm">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('two_factor.resend') }}">
                    @csrf
                    <button type="submit" class="text-sm font-bold text-orange-600 hover:text-orange-500 underline transition-colors duration-200">
                        Stuur een nieuwe code
                    </button>
                </form>
            </div>
        </div >
    </div >
</x-app-layout>
