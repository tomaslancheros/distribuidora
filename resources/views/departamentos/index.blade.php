@extends('layouts.app')

@section('titulo', 'Departamentos de Colombia - Distribuidora Tomás Lancheros')

@section('contenido')

<div class="encabezado-seccion">
    <h1>Departamentos de Colombia</h1>
    <p>Datos consultados en tiempo real desde API Colombia</p>
</div>

@if (is_array($departamentos))
    <section class="selector-geografico" aria-labelledby="titulo-selector">
        <h2 id="titulo-selector">Consulta ciudades por departamento</h2>
        <div class="selector-geografico-campos">
            <label for="departamento">Departamento</label>
            <select id="departamento">
                <option value="">Selecciona un departamento</option>
                @foreach ($departamentos as $departamento)
                    <option value="{{ $departamento['id'] }}">{{ $departamento['name'] }}</option>
                @endforeach
            </select>

            <label for="ciudad">Ciudad</label>
            <select id="ciudad" disabled>
                <option value="">Selecciona primero un departamento</option>
            </select>
        </div>
        <p id="estado-ciudades" role="status" aria-live="polite"></p>
    </section>
@endif

@if (is_null($departamentos))
    <div class="sin-resultados">
        <h3>No pudimos consultar el servicio en este momento.</h3>
        <p>Intenta más tarde. Si el problema continúa, revisa tu conexión a internet.</p>
    </div>
@elseif (empty($departamentos))
    <div class="sin-resultados">
        <h3>El servicio no devolvió departamentos.</h3>
    </div>
@else
    <div class="tabla-contenedor" style="margin-top: 20px;">
        <table class="tabla">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Departamento</th>
                    <th>Población</th>
                    <th>Superficie (km²)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($departamentos as $departamento)
                    <tr>
                        <td>{{ $departamento['id'] ?? '—' }}</td>
                        <td>{{ $departamento['name'] ?? '—' }}</td>
                        <td>{{ isset($departamento['population']) ? number_format($departamento['population'], 0, ',', '.') : '—' }}</td>
                        <td>{{ $departamento['surface'] ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@if (is_array($departamentos))
    <script>
        const departamentoSelect = document.getElementById('departamento');
        const ciudadSelect = document.getElementById('ciudad');
        const estadoCiudades = document.getElementById('estado-ciudades');

        departamentoSelect.addEventListener('change', async () => {
            const departamentoId = departamentoSelect.value;
            ciudadSelect.replaceChildren(new Option('Cargando ciudades...', ''));
            ciudadSelect.disabled = true;
            estadoCiudades.textContent = '';

            if (!departamentoId) {
                ciudadSelect.replaceChildren(new Option('Selecciona primero un departamento', ''));
                return;
            }

            try {
                const response = await fetch(
                    `/departamentos/${encodeURIComponent(departamentoId)}/ciudades`,
                    { headers: { Accept: 'application/json' } }
                );

                if (!response.ok) {
                    throw new Error('El servicio no pudo entregar las ciudades.');
                }

                const result = await response.json();
                ciudadSelect.replaceChildren(new Option('Selecciona una ciudad', ''));
                result.data.forEach((ciudad) => {
                    ciudadSelect.add(new Option(ciudad.name, ciudad.id));
                });
                ciudadSelect.disabled = false;
            } catch {
                ciudadSelect.replaceChildren(new Option('No disponibles', ''));
                estadoCiudades.textContent = 'No pudimos cargar las ciudades. Intenta de nuevo más tarde.';
            }
        });
    </script>
@endif

@endsection
