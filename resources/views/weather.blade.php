<!DOCTYPE html>
<html>
<head>
    <title>Weather App</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        .container { background: white; padding: 20px; width: 400px; margin: auto; border-radius: 8px; }
        input, button { padding: 10px; width: 100%; margin-top: 10px; }
        button { background: #007bff; color: white; border: none; cursor: pointer; }
        .error { color: red; margin-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Weather Search</h2>

    <!-- Search Form -->
    <form action="/weather" method="GET">
        <input type="text" name="city" placeholder="Enter city name..." required>
        <button type="submit">Check Weather</button>
    </form>

    <!-- Error Message -->
    @if(isset($error))
        <p class="error">{{ $error }}</p>
    @endif

    <!-- Weather Data -->
    @if(isset($weatherData))
        <h3>Weather in {{ $weatherData['name'] }}</h3>
        <p>Temperature: {{ $weatherData['main']['temp'] }}°C</p>
        <p>Condition: {{ $weatherData['weather'][0]['description'] }}</p>
    @endif
</div>

</body>
</html>
