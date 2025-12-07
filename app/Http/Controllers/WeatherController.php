<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function getWeather(Request $request)
    {
        $city = $request->input('city'); // Get city name from request

        // If no city entered, return page without data
        if (!$city) {
            return view('weather');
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

            // ❗ Check if API returned an error
            if (isset($weatherData['cod']) && $weatherData['cod'] != 200) {
                return view('weather', ['error' => 'City not found!']);
            }

            return view('weather', ['weatherData' => $weatherData]);

        } catch (\Exception $e) {
            // ❗ Catch all errors (invalid city, network failure, etc.)
            return view('weather', ['error' => 'City not found or API error.']);
        }
    }
}
