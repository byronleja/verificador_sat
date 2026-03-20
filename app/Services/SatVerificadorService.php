<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class SatVerificadorService
{
    protected string $tokenUrl;
    protected string $apiUrl;
    protected string $user;
    protected string $pass;

    public function __construct()
    {
        $this->tokenUrl = config('sat_verificador.token_url');
        $this->apiUrl   = config('sat_verificador.api_url');
        $this->user     = config('sat_verificador.user');
        $this->pass     = config('sat_verificador.pass');
    }

  public function obtenerToken()
{
    // Construcción del encabezado Authorization: Basic base64(user:pass)
    $basicAuth = base64_encode($this->user . ':' . $this->pass);

    // Enviar solicitud al SAT
    $response = Http::withHeaders([
        'Authorization' => 'Basic ' . $basicAuth,
        'Content-Type'  => 'application/x-www-form-urlencoded',
    ])->asForm()->post($this->tokenUrl, [
        'grant_type' => 'client_credentials'
    ]);

    // Validar si hubo error
    if ($response->failed()) {
        throw new \Exception(
            'Error al generar token SAT: ' . $response->body()
        );
    }

    // Retornar el token de acceso
    return $response->json()['access_token'];
}


    public function consultarVerificador(string $email, string $nitSolicitante, array $nits, ?string $token = null): array
{
    // Si no viene token, lo genera aquí
    $token = $token ?: $this->obtenerToken();

    $payload = [
        'email'          => $email,
        'nitSolicitante' => $nitSolicitante,
        'nits'           => $nits,
    ];

    $response = Http::withToken($token)->post($this->apiUrl, $payload);

    if ($response->failed()) {
        throw new Exception('Error al consultar verificador SAT.');
    }

    return [
        'token'     => $token,
        'payload'   => $payload,
        'respuesta' => $response->json(),
    ];
}

}
