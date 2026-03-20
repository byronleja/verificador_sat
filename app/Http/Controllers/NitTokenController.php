<?php

namespace App\Http\Controllers;

use App\Http\Requests\VerificadorRequest;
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

    // 🔹 Formulario verificador
    public function create()
    {
        return view('verificador.form');
    }

    // 🔹 PROCESAR NITs Y VOLVER AL INICIO
    public function store(VerificadorRequest $request)
    {
        // Convertir líneas a arreglo de NITs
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

        // Token generado en landing
        $token = session('sat_token');

        try {
            // Llamada al SAT
            $result = $this->sat->consultarVerificador(
                $request->email,
                $nitSolicitante,
                $nits,
                $token
            );

            // 🔹 Después de la consulta → REGRESAR AL INICIO
            return redirect()
                ->route('landing')
                ->with('status', 'Consulta realizada correctamente.');

        } catch (Exception $e) {

            return back()->withErrors('Error en consulta SAT: ' . $e->getMessage());
        }
    }
}
