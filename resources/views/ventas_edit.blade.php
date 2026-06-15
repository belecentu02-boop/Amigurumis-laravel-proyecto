<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Venta</title>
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
            <div class="form-card">
                <h5>Editar registro de venta</h5>
                
                <form onsubmit="alert('¡Simulación: Cambios en la venta guardados!'); window.location.href='{{ route('ventas.index') }}'; return false;">
                    <div class="form-group">
                        <label class="form-label">Amigurumi</label>
                        <select class="form-select" required>
                            <option>Osito Café — $3,500.00</option>
                            <option selected>Gatita Rosa — $4,200.00</option>
                            <option>Conejito Blanco — $3,800.00</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Nombre del cliente</label>
                        <input type="text" class="form-control" value="Martina López" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Precio final ($)</label>
                        <input type="number" step="0.01" class="form-control" value="4200.00" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Fecha de venta</label>
                        <input type="date" class="form-control" value="2026-06-12" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Notas</label>
                        <textarea class="form-control" rows="2">Se entregó con bolsa de regalo fucsia y tarjeta de agradecimiento.</textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                        <a href="{{ route('ventas.index') }}" class="btn btn-outline">Cancelar</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>
</html>