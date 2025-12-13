<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-300 to-cyan-400">

        <div class="bg-white/90 backdrop-blur-lg p-8 rounded-2xl shadow-xl w-full max-w-md">

            {{-- Logo --}}
            <div class="flex flex-col items-center mb-6">
                <svg width="65" height="65" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="40" stroke="#ff3b30" stroke-width="10" fill="none"/>
                    <circle cx="50" cy="50" r="20" stroke="#ff3b30" stroke-width="10" fill="none"/>
                </svg>
                <h1 class="text-3xl font-bold mt-2">
                    <span class="text-red-600">SEEE</span><span class="text-blue-700">arth</span>
                </h1>
            </div>

            <h2 class="text-xl font-semibold text-center text-gray-700 mb-2">See Weather with our SEEEarth Weather App.</h2>
            <p class="text-sm text-gray-500 text-center mb-6">
                Search any city to get real-time weather updates.
            </p>

            {{-- Search Form --}}
            <form action="/weather" method="GET">
                <input
                    type="text"
                    name="city"
                    placeholder="Enter city name..."
                    required
                    class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                >

                <button
                    type="submit"
                    class="w-full mt-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
                >
                    Check Weather
                </button>
            </form>

            {{-- Error --}}
            @if(isset($error))
                <div class="mt-4 bg-red-100 text-red-700 border-l-4 border-red-500 px-4 py-3 rounded">
                    {{ $error }}
                </div>
            @endif

            {{-- Weather Output --}}
            @if(isset($weatherData))
                <div class="mt-6 flex justify-center">
                    <div class="p-6 bg-blue-50 rounded-lg border-l-4 border-blue-600 w-full max-w-sm text-center">
                        <h3 class="text-lg font-bold text-blue-700 mb-3">
                            Weather in {{ $weatherData['name'] }}
                        </h3>

                        <div class="text-gray-700 space-y-2">
                            <p><strong>Temperature:</strong> {{ $weatherData['main']['temp'] }}°C</p>
                            <p><strong>Condition:</strong> {{ $weatherData['weather'][0]['description'] }}</p>
                            <p><strong>Humidity:</strong> {{ $weatherData['main']['humidity'] }}%</p>
                            <p><strong>Wind Speed:</strong> {{ $weatherData['wind']['speed'] }} m/s</p>
                        </div>
                    </div>
                </div>
            @endif


            {{-- Jetstream Auth Links --}}
            @if(Route::has('login'))
                <div class="mt-6 text-center">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-blue-700 font-semibold hover:underline">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-blue-700 font-semibold hover:underline">Log in</a>
                        <span class="mx-1">·</span>
                        <a href="{{ route('register') }}" class="text-blue-700 font-semibold hover:underline">Register</a>
                    @endauth
                </div>
            @endif

        </div>
    </div>
</x-guest-layout>
