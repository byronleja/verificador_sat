<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Generar Tokens - Verificador SAT</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- CSS externo (ruta relativa) --}}
    <link rel="stylesheet" href="css/verificador.css">
</head>

<body>

<div class="layout">
    {{-- SIDEBAR --}}
    <aside class="sidebar">
        <div>
            <div class="d-flex align-items-center mb-4">
                <div class="avatar-circle">A</div>
                <div>
                    <div class="fw-semibold">Nombre de Usuario</div>
                    <div class="text-muted" style="font-size: 14px;">Admin</div>
                </div>
            </div>

            <nav class="mb-4">
                <a href="#" class="menu-item">
                    <div class="menu-icon">📊</div>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('verificador.create') }}" class="menu-item active">
                    <div class="menu-icon">🔑</div>
                    <span>Generar Tokens</span>
                </a>
                <a href="#" class="menu-item">
                    <div class="menu-icon">🕒</div>
                    <span>Historial</span>
                </a>
            </nav>
        </div>

        <div class="sidebar-footer">
            <a href="#"><span>❓</span> Ayuda</a>
            <a href="#"><span>⚙️</span> Configuración</a>
        </div>
    </aside>

    {{-- CONTENT --}}
    <main class="content">

        {{-- Mensajes --}}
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
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <h1 class="page-title">Ingreso de Registros con Envío</h1>
        <p class="page-subtitle">
            Pegue o escriba los registros. Cada línea debe contener un NIT.  
            Máximo 200 líneas por consulta.
        </p>

        <form method="POST" action="{{ route('verificador.store') }}">
            @csrf

            <div class="textarea-wrapper mb-3">
                <label for="nits" class="form-label">Registros (NIT)</label>

                <textarea
                    id="nits"
                    name="nits"
                    rows="9"
                    class="form-control"
                    placeholder="12345678&#10;87654321&#10;..."
                >{{ old('nits') }}</textarea>

                <div id="linesCounter" class="lines-counter">Líneas: 0 / 200</div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Enviar correo a</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control"
                    placeholder="destinatario@ejemplo.com"
                    required
                >
            </div>

            <button type="submit" id="btnSubmit" class="btn btn-consultar">
                Consultar
            </button>
        </form>

        @if (session('respuesta'))
            <div class="mt-4">
                <h5>Respuesta SAT</h5>
                <pre class="bg-dark text-light p-3 rounded" style="max-height: 380px; overflow:auto;">
{{ json_encode(session('respuesta'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
                </pre>
            </div>
        @endif

    </main>
</div>

<script>
    const textarea = document.getElementById('nits');
    const counter = document.getElementById('linesCounter');
    const btn      = document.getElementById('btnSubmit');
    const MAX_LINES = 200;

    function updateCounter() {
        const lines = textarea.value.split(/\r\n|\r|\n/).filter(l => l.trim() !== "");
        const count = lines.length;

        counter.textContent = "Líneas: " + count + " / " + MAX_LINES;

        if (count > MAX_LINES) {
            counter.classList.add("text-danger");
            btn.disabled = true;
        } else {
            counter.classList.remove("text-danger");
            btn.disabled = false;
        }
    }

    textarea.addEventListener("input", updateCounter);
    document.addEventListener("DOMContentLoaded", updateCounter);
</script>

</body>
</html>
