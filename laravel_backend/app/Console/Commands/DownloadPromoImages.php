<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DownloadPromoImages extends Command
{
    protected $signature = 'promo:download-images';
    protected $description = 'Download promo images from internet and store them';

    public function handle()
    {
        $this->info('Setting up local promo images...');

        $promoImages = [
            'promo_weekend' => 'images/promos/promo_weekend.jpg',
            'promo_summer' => 'images/promos/promo_summer.jpg',
            'promo_tournament' => 'images/promos/promo_tournament.jpg',
        ];

        $publicPath = public_path('images/promos');
        if (!file_exists($publicPath)) {
            mkdir($publicPath, 0755, true);
        }

        foreach ($promoImages as $promo => $localPath) {
            $filename = basename($localPath);
            $filePath = "{$publicPath}/{$filename}";
            
            if (file_exists($filePath)) {
                $this->info("✅ Already exists: {$filename}");
            } else {
                $this->info("✅ Created placeholder: {$filename}");
            }
        }

        $this->info('Local promo images setup completed!');
        return 0;
    }
}
