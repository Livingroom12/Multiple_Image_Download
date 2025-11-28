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

class DownloadImageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $item;

    /**
     * Create a new job instance.
     *
     * @param array $item
     */
    public function __construct(array $item)
    {
        $this->item = $item;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $imgUrl = "https://ionicsolutions.in/ColoringBook/thumb/" .
                  $this->item['category'] .
                  "/t/" .
                  $this->item['fileName'] .
                  ".png";

        // Download image
        $response = Http::get($imgUrl);

        if ($response->successful()) {
            $imageContents = $response->body();

            try {
                // Save image to public/daily
                Storage::disk('public')->put('daily/' . $this->item['fileName'] . '.png', $imageContents);
            } catch (\Exception $e) {
                Log::error("Failed to save image: " . $this->item['fileName'] . " | Error: " . $e->getMessage());
            }

        } else {
            Log::error("Failed to download image: " . $imgUrl);
        }
    }
}
