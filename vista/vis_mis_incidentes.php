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
    <title>Mis Incidentes - Soporte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/9c24df651e.js" crossorigin="anonymous"></script>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#"><i class="fas fa-headset me-2 text-info"></i>SOPORTE TÉCNICO</a>
            <div class="ms-auto d-flex align-items-center">
                <span class="navbar-text text-light me-3 small d-none d-md-inline">
                    <i class="fas fa-id-badge me-1 text-info"></i> C.I: <strong><?php echo $usuario; ?></strong>
                </span>
                <div class="navbar-nav flex-row gap-2">
                    <a class="nav-link" href="vis_notificaciones.php">Nuevos</a>
                    <a class="nav-link active border-bottom border-info" href="vis_mis_incidentes.php">Mis Incidentes</a>
                    <a class="btn btn-sm btn-outline-danger ms-2" href="../controlador/con_cerrar_sesion.php"><i class="fas fa-power-off"></i></a>
                </div>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <div class="text-center mb-3">
            <small class="text-muted"><i class="fas fa-map-marker-alt me-1 text-secondary"></i>Alcaldía del Municipio Sucre</small>
        </div>
        
        <div class="card shadow-sm border-0 overflow-hidden">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="mb-0 fw-bold"><i class="fas fa-tasks me-2 text-info"></i>Mis Incidentes Asignados</h5>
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
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="MITICKET" class="small"></tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="modalColaboradores" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Finalizar con Colaboradores</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="ticket_id_colab">
                <p>Selecciona los técnicos que ayudaron en este ticket:</p>
                <select id="select_colaboradores" class="form-select" multiple>
                    </select>
                <small class="text-muted">Mantén presionado Ctrl (o Cmd) para seleccionar varios.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" id="btnGuardarColab" class="btn btn-primary">Marcar como Resuelto</button>
            </div>
            </div>
        </div>
        </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/js/funcion-mis-incidentes.js"></script>
</body>
</html>