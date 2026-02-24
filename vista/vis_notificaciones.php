<?php 
session_start();
if(!isset($_SESSION['usuario']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'TECNICO') {
    header("Location: vis_inicio_sesion.php"); exit();
}
$usuario = $_SESSION['usuario']; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disponibles - Soporte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/9c24df651e.js" crossorigin="anonymous"></script>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#"><i class="fas fa-bell me-2 text-warning"></i>SOPORTE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="ms-auto d-flex align-items-center flex-wrap">
                    <span class="navbar-text text-light me-3 small d-none d-md-inline">
                        <i class="fas fa-id-badge me-1 text-info"></i> C.I: <strong><?php echo $usuario; ?></strong>
                    </span>
                    <div class="navbar-nav flex-row gap-2">
                        <a class="nav-link active border-bottom border-warning" href="vis_notificaciones.php">Nuevos</a>
                        <a class="nav-link" href="vis_mis_incidentes.php">Mis Incidentes</a>
                        <a class="btn btn-sm btn-outline-danger ms-2" href="../controlador/con_cerrar_sesion.php"><i class="fas fa-power-off"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="text-center mb-3">
            <small class="text-muted"><i class="fas fa-map-marker-alt me-1 text-secondary"></i>Alcaldía del Municipio Sucre</small>
        </div>
        
        <div class="card shadow-sm border-0 overflow-hidden">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap">
                <h5 class="mb-0 fw-bold"><i class="fas fa-list me-2 text-primary"></i>Tickets por Atender</h5>
                <span class="badge bg-primary rounded-pill">Nuevos</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase">
                            <th>ID</th>
                            <th>Solicitante</th>
                            <th>Dep.</th>
                            <th>Oficina</th>
                            <th>Piso</th>
                            <th>Problema</th>
                            <th>Detalle</th>
                            <th>Fecha</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody id="TICKET" class="small"></tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/js/funcion-menu-principal.js"></script>
</body>
</html>