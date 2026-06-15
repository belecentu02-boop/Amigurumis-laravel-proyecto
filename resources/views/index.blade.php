<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Amigurumis - Catálogo</title>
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
                <h4>Productos</h4>
                <a href="{{ route('amigurumis.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg"></i> Nuevo
                </a>
            </div>

            <div class="grid-3">
                
                <article class="card">
                    <div class="card-img-placeholder">🐻</div>                    
                    <div class="card-body">
                        <h5 class="card-title">Osito Café</h5>
                        <p class="card-desc">Amigurumi tejido a crochet con hilo marrón y relleno de vellón.</p>
                        <span class="badge">Disponible</span>
                        <p class="card-price">$3,500.00</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('amigurumis.edit') }}" class="btn btn-sm btn-outline-secondary w-50">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <button class="btn btn-outline-danger btn-sm" style="flex: 1; justify-content: center;" onclick="alert('Simulación: Amigurumi eliminado')">
                            <i class="bi bi-trash"></i> Borrar
                        </button>
                    </div>
                </article>

                <article class="card">
                    <div class="card-img-placeholder">🐱</div>
                    <div class="card-body">
                        <h5 class="card-title">Gatita Rosa</h5>
                        <p class="card-desc">Gatita con lacito, hilo rosa pastel y ojos de seguridad.</p>
                        <span class="badge vendido">Vendido</span>
                        <p class="card-price">$4,200.00</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('amigurumis.edit') }}" class="btn btn-sm btn-outline-secondary w-50">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <button class="btn btn-outline-danger btn-sm" style="flex: 1; justify-content: center;" onclick="alert('Simulación: Amigurumi eliminado')">
                            <i class="bi bi-trash"></i> Borrar
                        </button>
                    </div>
                </article>

                <article class="card">
                    <div class="card-img-placeholder">🐰</div>
                    <div class="card-body">
                        <h5 class="card-title">Conejito Blanco</h5>
                        <p class="card-desc">Conejito con orejas largas, hilo blanco y nariz bordada.</p>
                        <span class="badge reservado">Reservado</span>
                        <p class="card-price">$3,800.00</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('amigurumis.edit') }}" class="btn btn-sm btn-outline-secondary w-50">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <button class="btn btn-outline-danger btn-sm" style="flex: 1; justify-content: center;" onclick="alert('Simulación: Amigurumi eliminado')">
                            <i class="bi bi-trash"></i> Borrar
                        </button>
                    </div>
                </article>

            </div> </main>
    </div> </body>
</html>