<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WeatherService
{
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = env('https://api.openweathermap.org/data/2.5');
    }

    public function getCurrentWeather($city)
    {
        $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
            'q' => $city,
            'appid' => $this->apiKey,
            'units' => 'metric',
            'lang' => 'fr',
        ]);

        return $response->json();
    }

    public function getWeatherHistory($lat, $lon, $timestamp)
    {
        $response = Http::get('https://api.openweathermap.org/data/2.5/onecall/timemachine', [
            'lat' => $lat,
            'lon' => $lon,
            'dt' => $timestamp,
            'appid' => $this->apiKey,
            'units' => 'metric',
            'lang' => 'fr',
        ]);

        return $response->json();
    }
}