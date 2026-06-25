<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiController extends Controller
{
    private $api;

    public function __construct()
    {
        $this->api = "https://pokeapi.co/api/v2/pokemon?offset=0&limit=20";
    }

    public function getPokemon(Request $request)
    {
        try {
            $limit  = $request->query('limit', 20);
            $offset = $request->query('offset', 0);

            $response = Http::get("https://pokeapi.co/api/v2/pokemon?offset={$offset}&limit={$limit}");

            if ($response->successful()) {
                $result = $response->json();
                return response()->json([
                    'status' => 'success',
                    'code'   => $response->status(),
                    'data'   => $result['results'],
                    'limit'  => $limit,
                    'offset' => $offset,
                    'total'  => $result['count'],
                ]);
            } else {
                return response()->json([
                    'status'  => 'error',
                    'code'    => $response->status(),
                    'message' => 'Failed to fetch Pokémon data',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'code'    => 500,
                'message' => 'An error occurred while fetching Pokémon data',
            ]);
        }
    }
}
