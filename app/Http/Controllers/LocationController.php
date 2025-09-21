<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LocationController extends Controller
{
    private $apiToken;

    public function __construct()
    {
        // yahan apna Universal Tutorial API ka token paste karo
        $this->apiToken = "YOUR_API_TOKEN";
    }

    // Get all countries
    public function getCountries()
    {
        $response = Http::withHeaders([
            "Authorization" => "Bearer " . $this->apiToken,
            "Accept" => "application/json",
        ])->get("https://www.universal-tutorial.com/api/countries/");

        return response()->json($response->json());
    }

    // Get states by country
    public function getStates($country)
    {
        $response = Http::withHeaders([
            "Authorization" => "Bearer " . $this->apiToken,
            "Accept" => "application/json",
        ])->get("https://www.universal-tutorial.com/api/states/" . $country);

        return response()->json($response->json());
    }

    // Get cities by state
    public function getCities($state)
    {
        $response = Http::withHeaders([
            "Authorization" => "Bearer " . $this->apiToken,
            "Accept" => "application/json",
        ])->get("https://www.universal-tutorial.com/api/cities/" . $state);

        return response()->json($response->json());
    }
}
