<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DownloadColoredImageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $item;

    public function __construct($item)
    {
        $this->item = $item;
    }

    public function handle()
    {
        $imgUrl = "https://ionicsolutions.in/ColoringBook/thumb/" .
                  $this->item['category'] . "/" .
                  $this->item['fileName'] . ".colored.png";

        $response = Http::get($imgUrl);

        if ($response->successful()) {
            Storage::disk('public')->put(
                'daily-colored/' . $this->item['fileName'] . '.colored.png',
                $response->body()
            );
        } else {
            Log::error("Failed to download colored image: " . $imgUrl);
        }
    }
}
