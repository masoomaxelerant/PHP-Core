<?php

namespace Mamsoom2206\WeatherApp;

use GuzzleHttp\Client;

class WeatherService
{
    private Client $client;

    public function __construct(
      private readonly string $apiKey = '15cee61df4334c46b1880621252411',
      private readonly string $apiUrl = 'https://api.weatherapi.com/v1/current.json',
    ) {
        $this->client = new Client();
    }

    public function getWeather(string $city): array
    {
        $response = $this->client->request('GET', $this->apiUrl, [
            'query' => [
                'key' => $this->apiKey,
                'q' => $city,
                'aqi' => 'no',
            ],
        ]);
        $weatherData = json_decode($response->getBody()->getContents(), true);
        return [
            'city' => $weatherData['location']['name'],
            'temperature' => $weatherData['current']['temp_c'],
            'description' => $weatherData['current']['condition']['text'],
            'icon' => $weatherData['current']['condition']['icon'],
            'humidity' => $weatherData['current']['humidity'],
            'wind_speed' => $weatherData['current']['wind_kph'] / 3.6, // Convert km/h to m/s
            'wind_direction' => $weatherData['current']['wind_degree'] ?? null,
            'wind_gust' => isset($weatherData['current']['gust_kph']) ? $weatherData['current']['gust_kph'] / 3.6 : null,
            'wind_direction_degree' => $weatherData['current']['wind_degree'] ?? null,
        ];
    }
}