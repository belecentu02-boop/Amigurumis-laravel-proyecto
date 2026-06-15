<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Venta</title>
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
                <h5>Registrar venta</h5>
                
                <form onsubmit="alert('¡Simulación: Venta guardada con éxito!'); window.location.href='{{ route('ventas.index') }}'; return false;">
                    <div class="form-group">
                        <label class="form-label">Amigurumi</label>
                        <select class="form-select" required>
                            <option value="">Seleccioná...</option>
                            <option>Osito Café — $3,500.00</option>
                            <option>Gatita Rosa — $4,200.00</option>
                            <option>Conejito Blanco — $3,800.00</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Nombre del cliente</label>
                        <input type="text" class="form-control" placeholder="Ej: Belén Gómez" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Precio final ($)</label>
                        <input type="number" step="0.01" class="form-control" placeholder="0.00" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Fecha de venta</label>
                        <input type="date" class="form-control" value="2026-06-15" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Notas</label>
                        <textarea class="form-control" rows="2" placeholder="Detalles de la entrega o envoltorio..."></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="{{ route('ventas.index') }}" class="btn btn-outline">Cancelar</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>
</html>