<?php

require_once __DIR__ . '/vendor/autoload.php';

use Mamsoom2206\WeatherApp\WeatherService;

$weatherService = new WeatherService();
// $city = 'Patna';
if (count($argv) < 2) {
  echo "Please provide a city name\nCorrect Usage: php weather.php <city>\n";
  exit(1);
}
$city = $argv[1];
$weather = $weatherService->getWeather($city);
echo "Weather in $city:\n";
echo "Temperature: {$weather['temperature']}°C\n";
echo "Description: {$weather['description']}\n";
echo "Icon: {$weather['icon']}\n";
echo "Humidity: {$weather['humidity']}%\n";
echo "Wind Speed: {$weather['wind_speed']} m/s\n";
echo "Wind Direction: {$weather['wind_direction']}°\n";
echo "Wind Gust: {$weather['wind_gust']} m/s\n";
echo "Wind Direction Text: {$weather['wind_direction_text']}\n";
echo "Wind Direction Degree: {$weather['wind_direction_degree']}°\n";
echo "Wind Direction Text: {$weather['wind_direction_text']}\n";
  print_r($weather);
?>