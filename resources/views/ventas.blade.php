<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Amigurumis - Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('amigurumis.index') }}" class="navbar-brand">
            <i class="bi bi-yarn me-2"></i>🧶 Mis Amigurumis
        </a>
    </nav>

    <div class="wrapper">
        
        <aside class="sidebar">
            <nav>
                <a href="{{ route('amigurumis.index') }}" class="nav-link">
                    <i class="bi bi-heart-fill"></i> Amigurumis
                </a>
                
                <a href="{{ route('materiales.index') }}" class="nav-link">
                    <i class="bi bi-basket3"></i> Materiales
                </a>
                
                <a href="{{ route('ventas.index') }}" class="nav-link">
                    <i class="bi bi-cash-coin"></i> Ventas
                </a>
            </nav>
        </aside>

        <main class="content">
            
            <div class="content-bubble page-header">
                <h4>Ventas</h4>
                <a href="{{ route('ventas.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg"></i> Nueva venta
                </a>
            </div>

            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>Amigurumi</th>
                            <th>Cliente</th>
                            <th>Precio</th>
                            <th>Ganancia</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Gatita Rosa</td>
                            <td>Martina López</td>
                            <td>$4,200.00</td>
                            <td class="ganancia">$2,700.00</td>
                            <td>12/06/2026</td>
                            <td>
                                <a href="{{ route('ventas.edit') }}" class="btn btn-sm btn-outline-secondary d-inline me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button class="btn btn-outline-danger btn-sm" style="padding: 3px 8px;" onclick="alert('Simulación: Registro de venta eliminado')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>Osito Café</td>
                            <td>Juan Pérez</td>
                            <td>$3,500.00</td>
                            <td class="ganancia">$2,000.00</td>
                            <td>10/06/2026</td>
                            <td>
                                <a href="{{ route('ventas.edit') }}" class="btn btn-sm btn-outline-secondary d-inline me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button class="btn btn-outline-danger btn-sm" style="padding: 3px 8px;" onclick="alert('Simulación: Registro de venta eliminado')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div> </main>
    </div> </body>
</html>