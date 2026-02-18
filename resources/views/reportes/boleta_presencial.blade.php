<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Boleta Venta</title>
      <style>
        body {
            font-family: monospace;
            margin: 20px;
        }
        h1, h2, h3 {
            text-align: center;
        }
        table {
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            border-bottom: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        td{
            border: none;
        }
        th {
            background-color: #f2f2f2;
        }
        .flex {
            display: flex;
        }
        .flex-col {
            flex-direction: column;
        }
        .items-center {
            align-items: center;
        }
        .mb-4 {
            margin-bottom: 1rem;
        }
        .justify-center {
            justify-content: center;
        }
        .font-bold {
            font-weight: bold;
        }
      </style>
</head>
<body>
    ---------------------------------------------------------------------
    <div class="flex flex-col items-center mb-4 justify-center">
        <h1 class="font-bold">Tienda Store More</h1>
        <h2>RUC:1234567789</h2>
    </div>
  ---------------------------------------------------------------------
    <h2 class="font-bold">Boleta de Venta Electrónica</h2>
    <p><b>Cliente:</b> {{ $venta->cliente }}</p>
    <p><b>Fecha:</b> {{ $venta->fecha }}</p>
    <p><b>Método de Pago:</b> {{ $venta->metodo_pago }}</p>

    <table  width="100%">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cant.</th>
                <th>Precio U.</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($venta->detalles as $d)
                <tr>
                    <td>{{ $d->producto->nombre }}</td>
                    <td>{{ $d->cantidad }}</td>
                    <td>S/ {{ number_format($d->precio_unitario, 2) }}</td>
                    <td>S/ {{ number_format($d->precio_unitario * $d->cantidad, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    ---------------------------------------------------------------------
    <h3>Total: S/ {{ number_format($venta->total, 2) }}</h3>
    ---------------------------------------------------------------------
</body>
</html>
