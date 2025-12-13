<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function getWeather(Request $request)
    {
        $city = $request->query('city'); // API uses query, not input()

        if (!$city) {
            return response()->json([
                'error' => 'City is required'
            ], 400);
        }

        $apiKey = 'df6a1d7a4cc363986ce15f05a4c444e7';
        $baseUrl = 'http://api.openweathermap.org/data/2.5/weather';

        $client = new Client();

        try {
            $response = $client->get($baseUrl, [
                'query' => [
                    'q' => $city,
                    'appid' => $apiKey,
                    'units' => 'metric',
                ],
            ]);

            $weatherData = json_decode($response->getBody(), true);

            return response()->json([
                'city' => $weatherData['name'],
                'temperature' => $weatherData['main']['temp'],
                'condition' => $weatherData['weather'][0]['main'],
                'humidity' => $weatherData['main']['humidity'],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'City not found or API error'
            ], 404);
        }
    }
}
