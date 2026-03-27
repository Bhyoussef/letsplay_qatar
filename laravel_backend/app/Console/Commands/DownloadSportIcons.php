<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DownloadSportIcons extends Command
{
    protected $signature = 'sport:download-icons';
    protected $description = 'Download sport icons from internet and store them';

    public function handle()
    {
        $this->info('Downloading sport icons...');

        $sportIcons = [
            'football' => 'https://cdn-icons-png.flaticon.com/512/2945/2945494.png',
            'basketball' => 'https://cdn-icons-png.flaticon.com/512/2945/2945489.png',
            'tennis' => 'https://cdn-icons-png.flaticon.com/512/2945/2945490.png',
            'volleyball' => 'https://cdn-icons-png.flaticon.com/512/2945/2945491.png',
            'swimming' => 'https://cdn-icons-png.flaticon.com/512/2945/2945492.png',
            'squash' => 'https://cdn-icons-png.flaticon.com/512/2945/2945493.png',
            'padel' => 'https://cdn-icons-png.flaticon.com/512/2945/2945495.png',
        ];

        $publicPath = public_path('images/sports');
        if (!file_exists($publicPath)) {
            mkdir($publicPath, 0755, true);
        }

        foreach ($sportIcons as $sport => $url) {
            try {
                $this->info("Downloading {$sport} icon from: {$url}");
                
                $response = Http::get($url);
                if ($response->successful()) {
                    $filename = "{$sport}.png";
                    $filePath = "{$publicPath}/{$filename}";
                    
                    file_put_contents($filePath, $response->body());
                    $this->info("✅ Saved: {$filename}");
                } else {
                    $this->error("❌ Failed to download {$sport} icon");
                }
            } catch (\Exception $e) {
                $this->error("❌ Error downloading {$sport}: " . $e->getMessage());
            }
        }

        $this->info('Sport icons download completed!');
        return 0;
    }
}
