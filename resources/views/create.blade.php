<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Amigurumi - Calculador</title>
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
                <h5>Nuevo amigurumi</h5>
                
                <form onsubmit="alert('¡Simulación: Guardado con éxito!'); window.location.href='{{ route('amigurumis.index') }}'; return false;">
                    <div class="form-group">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" placeholder="Ej: Jirafa de apego" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" rows="2" placeholder="Detalles del tejido..."></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Foto</label>
                        <input type="file" class="form-control" accept="image/*">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Horas trabajadas</label>
                            <input type="number" step="0.5" id="horas" class="form-control" required oninput="calcularPrecio()">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Valor por hora ($)</label>
                            <input type="number" step="0.01" id="valor_hora" class="form-control" value="500" oninput="calcularPrecio()">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Costo de materiales ($)</label>
                        <input type="number" step="0.01" id="costo_materiales" class="form-control" value="0" oninput="calcularPrecio()">
                    </div>

                    <div class="calculador">
                        <div class="calculador-row">
                            <span>Costo total estimado:</span>
                            <span id="costo_estimado" class="valor">$0.00</span>
                        </div>
                        <div class="calculador-row">
                            <span>Precio sugerido de venta (2x):</span>
                            <span id="precio_sugerido" class="valor sugerido">$0.00</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Precio de venta ($)</label>
                        <input type="number" step="0.01" id="precio_venta" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Estado</label>
                        <select class="form-select">
                            <option value="disponible">Disponible</option>
                            <option value="reservado">Reservado</option>
                            <option value="vendido">Vendido</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="{{ route('amigurumis.index') }}" class="btn btn-outline">Cancelar</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
    function calcularPrecio() {
        const horas = parseFloat(document.getElementById('horas').value) || 0;
        const valorHora = parseFloat(document.getElementById('valor_hora').value) || 0;
        const costoMateriales = parseFloat(document.getElementById('costo_materiales').value) || 0;

        const costoTotal = (horas * valorHora) + costoMateriales;
        const precioSugerido = costoTotal * 2;

        document.getElementById('costo_estimado').textContent = '$' + costoTotal.toFixed(2);
        document.getElementById('precio_sugerido').textContent = '$' + precioSugerido.toFixed(2);
        document.getElementById('precio_venta').value = precioSugerido.toFixed(2);
    }
    </script>
</body>
</html>