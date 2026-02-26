<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class FetchWeather extends Command
{
    protected $signature = 'weather:fetch {city=Kumanovo}';
    protected $description = 'Fetch weather from WeatherAPI';

    public function handle(): int
    {
        $city = $this->argument('city');

        $key = env('WEATHERAPI_KEY');
        $base = env('WEATHERAPI_BASE_URL');

        if (!$key || !$base) {
            $this->error('API key or base URL missing in .env');
            return self::FAILURE;
        }

        $response = Http::withOptions([
            'verify' => false
        ])->get(rtrim($base, '/') . '/v1/current.json', [
            'key' => $key,
            'q' => $city,
            'aqi' => 'no',
        ]);

        if (!$response->successful()) {
            $this->error('API request failed: ' . $response->status());
            $this->line($response->body());
            return self::FAILURE;
        }

        $data = $response->json();

        $this->info('Weather fetched successfully');
        $this->line(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
