<?php

namespace App\Http\Controllers;

use App\Http\Requests\VerificadorRequest;
use App\Models\SatConsulta;
use App\Services\SatVerificadorService;
use Exception;

class NitTokenController extends Controller
{
    protected SatVerificadorService $sat;

    public function __construct(SatVerificadorService $sat)
    {
        $this->sat = $sat;
    }

    // 🔹 Landing
    public function landing()
    {
        return view('landing');
    }

    // 🔹 Generar token desde landing
    public function startToken()
    {
        try {
            $token = $this->sat->obtenerToken();

            session(['sat_token' => $token]);

            return redirect()
                ->route('verificador.create')
                ->with('status', 'Token generado correctamente. Ahora ingrese los NIT.');

        } catch (Exception $e) {
            return back()->withErrors('No se pudo generar el token: ' . $e->getMessage());
        }
    }

    // 🔹 Mostrar formulario de verificador
    public function create()
    {
        return view('verificador.form');
    }

    // 🔹 PROCESAR NITs (ESTE ES EL MÉTODO QUE TE FALTABA)
    public function store(VerificadorRequest $request)
    {
        // Procesar líneas a NITs
        $nits = collect(preg_split('/\r\n|\r|\n/', $request->input('nits')))
            ->map(fn ($n) => trim($n))
            ->filter()
            ->values()
            ->toArray();

        // Validación límite 200
        if (count($nits) > 200) {
            return back()
                ->withErrors('Solo se permiten máximo 200 NIT por consulta.')
                ->withInput();
        }

        // NIT solicitante desde .env
        $nitSolicitante = config('sat_verificador.nit_solicitante');

        if (!$nitSolicitante) {
            return back()->withErrors('No se configuró el NIT solicitante en .env');
        }

        $sessionToken = session('sat_token');

        // Crear registro inicial
        $consulta = SatConsulta::create([
            'email'           => $request->email,
            'nit_solicitante' => $nitSolicitante,
            'nits'            => $nits,
            'status'          => 'PENDING',
        ]);

        try {
            // Consultar SAT con el token (o generar uno nuevo si no existe)
            $result = $this->sat->consultarVerificador(
                $consulta->email,
                $consulta->nit_solicitante,
                $nits,
                $sessionToken
            );

            $consulta->update([
                'token'     => $result['token'],
                'respuesta' => $result['respuesta'],
                'status'    => 'OK',
            ]);

            return back()->with([
                'status'    => 'Consulta realizada correctamente.',
                'respuesta' => $result['respuesta'],
            ]);

        } catch (Exception $e) {

            $consulta->update([
                'status'    => 'ERROR',
                'error_msg' => $e->getMessage(),
            ]);

            return back()->withErrors('Error en consulta SAT: ' . $e->getMessage());
        }
    }
}
