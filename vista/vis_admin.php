<?php 
session_start();
if(!isset($_SESSION['usuario']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'ADMINISTRADOR') {
    header("Location: vis_inicio_sesion.php");
    exit();
}
$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Soporte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/9c24df651e.js" crossorigin="anonymous"></script>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="vis_admin.php"><i class="fas fa-user-shield me-2 text-info"></i>PANEL ADMIN</a>
            <div class="ms-auto d-flex align-items-center">
                <span class="navbar-text text-light me-3 small d-none d-md-inline">
                    <i class="fas fa-id-badge me-1 text-info"></i> C.I: <strong><?php echo $usuario; ?></strong>
                </span>
                <a class="btn btn-outline-danger btn-sm" href="../controlador/con_cerrar_sesion.php"><i class="fas fa-power-off"></i></a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="text-center mb-4">
            <small class="text-muted"><i class="fas fa-map-marker-alt me-1 text-secondary"></i>Alcaldía del Municipio Sucre</small>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-bold text-center"><i class="fas fa-th-large me-2 text-primary"></i>MENÚ DE GESTIÓN</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <a href="vis_ticket_admin.php" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center">
                                <i class="fas fa-clipboard-list fa-lg text-primary me-3"></i>
                                <span class="flex-grow-1 fw-semibold">Gestión de Tickets</span>
                                <i class="fas fa-chevron-right text-muted small"></i>
                            </a>
                            
                            <a href="vis_pendientes_admin.php" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center">
                                <i class="fas fa-exchange-alt fa-lg text-warning me-3"></i>
                                <span class="flex-grow-1 fw-semibold">Delegaciones Pendientes</span>
                                <span class="badge rounded-pill bg-warning text-dark me-2" id="badge-pendientes" style="display: none;">0</span>
                                <i class="fas fa-chevron-right text-muted small"></i>
                            </a>

                            <a href="vis_registro.php" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center">
                                <i class="fas fa-user-plus fa-lg text-success me-3"></i>
                                <span class="flex-grow-1 fw-semibold">Registro de Usuarios</span>
                                <i class="fas fa-chevron-right text-muted small"></i>
                            </a>
                            <a href="vis_lista_tecnicos.php" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center">
                                <i class="fas fa-users-cog fa-lg text-info me-3"></i>
                                <span class="flex-grow-1 fw-semibold">Gestión de Usuarios</span>
                                <i class="fas fa-chevron-right text-muted small"></i>
                            </a>
                            <button type="button" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center border-bottom-0" data-bs-toggle="modal" data-bs-target="#modalAuditoria">
                                <i class="fas fa-file-invoice fa-lg text-dark me-3"></i>
                                <span class="flex-grow-1 fw-semibold text-start">Auditorías de Sistema</span>
                                <i class="fas fa-chevron-right text-muted small"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalAuditoria" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title fs-6 fw-bold"><i class="fas fa-calendar-alt me-2 text-info"></i>GENERAR REPORTE</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="../controlador/con_generar_pdf.php" method="POST">
                    <div class="modal-body p-3 d-grid gap-2">
                        <button type="submit" name="periodo" value="semanal" class="btn btn-outline-secondary text-start"><i class="fas fa-calendar-week me-2"></i>Semanal</button>
                        <button type="submit" name="periodo" value="mensual" class="btn btn-outline-secondary text-start"><i class="fas fa-calendar-day me-2"></i>Mensual</button>
                        <button type="submit" name="periodo" value="trimestral" class="btn btn-outline-secondary text-start"><i class="fas fa-layer-group me-2"></i>Trimestral</button>
                        <button type="submit" name="periodo" value="anual" class="btn btn-outline-secondary text-start"><i class="fas fa-history me-2"></i>Anual</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>