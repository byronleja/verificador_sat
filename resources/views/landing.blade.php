<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Generar Tokens - Verificador SAT </title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- CSS externo (ruta relativa) --}}
    <link rel="stylesheet" href="css/landing.css">
</head>
<body>

<nav class="navbar navbar-custom">
    <div class="container-fluid px-4 py-2">
        <h1 class="fw-semibold container text-center"> <span >Verificador SAT integrado Zeta Gas </span> </h1>
    </div>
</nav>

<div class="main-content">
    {{-- para la imagen de fondo del proyecto --}}
 {{-- <div class="mb-5 text-center">
            <img src="{{ asset('assets/compiled/png/logo.png') }}" width="100" alt="Logo">
        </div> --}}
    <div>

        {{-- Mensajes de error o estado --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        {{-- IMPORTANTE: este form es el que debe sacar de landing --}}
        <form method="POST" action="{{ url('start-token') }}">
            @csrf
            <button type="submit" class="btn btn-consultar">
                Consultar
            </button>
        </form>

        <div class="subtitle">
            Presione para iniciar la generación de token
        </div>
    </div>
</div>

<footer>
    <div class="container text-center">
        © 2024 Verificador SAT.
    </div>
</footer>

</body>
</html>
