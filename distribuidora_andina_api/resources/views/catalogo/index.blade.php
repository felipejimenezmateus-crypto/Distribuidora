<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Distribuidora Andina - Catálogo y TRM</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        .alerta { padding: 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .ok { background: #e8f5e9; color: #1b5e20; }
        .error { background: #ffebee; color: #b71c1c; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #ddd; padding: 0.6rem; text-align: left; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>
    <h1>Distribuidora Andina — Panel Web (Consumo de APIs)</h1>

    @if($valorTrm)
        <div class="alerta ok">
            <strong>TRM Vigente (datos.gov.co):</strong> ${{ number_format($valorTrm, 2) }} COP / USD
        </div>
    @else
        <div class="alerta error">
            No pudimos consultar el servicio de la TRM en este momento. Intenta más tarde.
        </div>
    @endif

    <div>
        <label for="departamento"><strong>Departamentos (API Colombia):</strong></label>
        @if($departamentos)
            <select id="departamento">
                @foreach($departamentos as $dep)
                    <option value="{{ $dep['id'] }}">{{ $dep['name'] }}</option>
                @endforeach
            </select>
        @else
            <span style="color:#b71c1c;">No se pudieron cargar los departamentos.</span>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Producto</th>
                <th>Stock</th>
                <th>Precio (COP)</th>
                <th>Precio (USD)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
                <tr>
                    <td>{{ $producto->sku }}</td>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->stock }}</td>
                    <td>${{ number_format($producto->precio_cop, 0) }}</td>
                    <td>
                        @if($valorTrm)
                            US$ {{ number_format($producto->precio_cop / $valorTrm, 2) }}
                        @else
                            N/D
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
