<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Amigurumis - Materiales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar">
        <a href="index.html" class="navbar-brand">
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
                <h4>Materiales</h4>
                <a href="{{ route('materiales.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg"></i> Nuevo material
                </a>
            </div>

            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th>Color</th>
                            <th>Precio</th>
                            <th>Unidad</th>
                            <th>Stock</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Hilo Algodón 8/6</td>
                            <td>Hilo</td>
                            <td>Rosa Pastel</td>
                            <td>$1,200.00</td>
                            <td>gramo</td>
                            <td>150</td>
                            <td>
                                <a href="{{ route('materiales.edit') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button class="btn btn-outline-danger btn-sm" style="padding: 3px 8px;" onclick="alert('Simulación: Material eliminado')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>Vellón Siliconado Premium</td>
                            <td>Relleno</td>
                            <td>Blanco</td>
                            <td>$2,500.00</td>
                            <td>gramo</td>
                            <td>500</td>
                            <td>
                                <a href="{{ route('materiales.edit') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button class="btn btn-outline-danger btn-sm" style="padding: 3px 8px;" onclick="alert('Simulación: Material eliminado')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>Ojos de Seguridad 10mm</td>
                            <td>Ojos</td>
                            <td>Negro</td>
                            <td>$150.00</td>
                            <td>unidad</td>
                            <td>24</td>
                            <td>
                                <a href="{{ route('materiales.edit') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button class="btn btn-outline-danger btn-sm" style="padding: 3px 8px;" onclick="alert('Simulación: Material eliminado')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div> </main>
    </div> </body>
</html>