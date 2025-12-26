<?php

namespace App\Services\Api;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProdutoApiService
{
  public function syncDescricao($codProd, $descricao)
  {
    try {
      $response = Http::withToken(env('API_TOKEN'))
        ->patch(env('API_BASE_URL') . "/produto/$codProd", [
          'descricao' => $descricao,
        ]);

      if (!$response->successful()) {
        Log::error('Erro API produtos/sync: ' . $response->body());

        dd($response->body());

        return false;
      }

      return true;
    } catch (\Exception $e) {
      dd($e);
      Log::error('Erro API produtos/sync: ' . $e->getMessage());

      return false;
    }
  }
}
