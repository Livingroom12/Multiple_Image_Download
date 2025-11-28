<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Jobs\DownloadImageJob;
use App\Jobs\DownloadColoredImageJob;

class ImageDownloadController extends Controller
{
    /**
     * Download normal images and queue them to daily folder
     */
    public function downloadImage()
    {
        set_time_limit(0);

        // Fetch image list from API
        $response = Http::get("http://ionicsolutions.in/ColoringBook/index.php/Number/gimg/c/daily");

        if (!$response->successful()) {
            return response()->json([
                "status"  => false,
                "message" => "API error"
            ], 500);
        }

        $data = $response->json()['data'];
        $data = array_slice($data, 0, 10);   // dowload 10 Images
        $finalData = [];

        foreach ($data as $item) {

            // Queue Job
            DownloadImageJob::dispatch($item);

            $imgUrl = "https://ionicsolutions.in/ColoringBook/thumb/" .
                      $item['category'] . "/t/" .
                      $item['fileName'] . ".png";

            $finalData[] = [
                "key"       => $item['key'],
                "fileName"  => $item['fileName'],
                "category"  => $item['category'],
                "timeStamp" => $item['timeStamp'],
                // "imageUrl"  => $imgUrl,
            ];
        }

        return response()->json([
            "status"  => true,
            "data"    => $finalData,
            "message" => "All images have been queued for download to public/daily"
        ]);
    }

    /**
     * Download COLORED images (.colored.png) and queue them to daily-colored folder
     */
    public function downloadColoredImages()
    {
        set_time_limit(0);

        $response = Http::get("http://ionicsolutions.in/ColoringBook/index.php/Number/gimg/c/daily");

        if (!$response->successful()) {
            return response()->json([
                "status"  => false,
                "message" => "API error"
            ], 500);
        }

        $data = $response->json()['data'];
        $finalData = [];

        foreach ($data as $item) {

            // Queue Colored Image Job
            DownloadColoredImageJob::dispatch($item);

            $imgUrl = "https://ionicsolutions.in/ColoringBook/thumb/" .
                      $item['category'] . "/" .
                      $item['fileName'] . ".colored.png";

            $finalData[] = [
                "key"       => $item['key'],
                "fileName"  => $item['fileName'],
                "category"  => $item['category'],
                "timeStamp" => $item['timeStamp'],
                // "imageUrl"  => $imgUrl,
            ];
        }

        return response()->json([
            "status"  => true,
            "data"    => $finalData,
            "message" => "All colored images queued for download in public/daily-colored/"
        ]);
    }
}
