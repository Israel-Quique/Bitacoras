<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\FuelLogController as WebFuelLogController;
use Illuminate\Http\Request;

class FuelScrapeApiController extends Controller
{
    public function scrapeFromQr(Request $request)
    {
        return app(WebFuelLogController::class)->scrapeFromQr($request);
    }
}

