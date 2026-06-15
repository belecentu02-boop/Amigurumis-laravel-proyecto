<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Material</title>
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
            <div class="form-card">
                <h5>Nuevo material</h5>
                
                <form onsubmit="alert('¡Simulación: Material guardado!'); window.location.href='{{ route('materiales.index') }}'; return false;">
                    <div class="form-group">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" placeholder="Ej: Hilo Cisne Super" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tipo</label>
                        <select class="form-select" required>
                            <option value="">Seleccioná...</option>
                            <option>Hilo</option>
                            <option>Relleno</option>
                            <option>Ojos</option>
                            <option>Aguja</option>
                            <option>Otro</option>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Marca</label>
                            <input type="text" class="form-control" placeholder="Ej: Neve">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Color</label>
                            <input type="text" class="form-control" placeholder="Ej: Celeste Verde">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Precio unitario ($)</label>
                            <input type="number" step="0.01" class="form-control" placeholder="0.00" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Unidad</label>
                            <select class="form-select" required>
                                <option value="">Seleccioná...</option>
                                <option>metro</option>
                                <option>gramo</option>
                                <option>unidad</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Stock actual</label>
                        <input type="number" step="0.01" class="form-control" value="0">
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="{{ route('materiales.index') }}" class="btn btn-outline">Cancelar</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>
</html>