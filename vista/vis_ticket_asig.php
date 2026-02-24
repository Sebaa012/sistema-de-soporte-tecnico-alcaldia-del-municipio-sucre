<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle Asignación - Soporte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/9c24df651e.js" crossorigin="anonymous"></script>
    <?php include ("../controlador/con_rud_admin.php") ?>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark shadow-sm mb-4">
        <div class="container-fluid">
            <span class="navbar-brand fw-bold"><i class="fas fa-clipboard-check me-2 text-success"></i>DETALLE ASIGNACIÓN</span>
            <div class="ms-auto d-flex align-items-center flex-wrap">
                <span class="navbar-text text-light me-3 small">
                    <i class="fas fa-user-tag me-1 text-info"></i> Técnico: <strong><?php echo $cedula; ?></strong>
                </span>
                <a class="btn btn-sm btn-outline-light" href="../vista/vis_lista_tecnicos.php">Volver</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="text-center mb-3">
            <small class="text-muted"><i class="fas fa-map-marker-alt me-1 text-secondary"></i>Alcaldía del Municipio Sucre</small>
        </div>
        
        <div class="card shadow-sm border-0 overflow-hidden mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="mb-0 fw-bold"><i class="fas fa-list-ul me-2 text-primary"></i>Tickets asignados al personal</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase">
                            <th>ID</th>
                            <th>Solicitante</th>
                            <th>Departamento</th>
                            <th>Oficina</th>
                            <th>Piso</th>
                            <th>Problema</th>
                            <th>Detalle</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        <?php foreach($tickets as $ticket): ?>
                        <tr>
                            <td><span class="badge bg-dark">#<?php echo $ticket['ID_TICKET'] ?></span></td>
                            <td class="fw-bold"><?php echo $ticket['SOLICITANTE'] ?></td>
                            <td><?php echo $ticket['DEPARTAMENTO'] ?></td>
                            <td><span class="badge bg-secondary"><?php echo $ticket['OFICINA'] ?></span></td>
                            <td><span class="badge bg-secondary"><?php echo $ticket['PISO'] ?></span></td>
                            <td><?php echo $ticket['PROBLEMA'] ?></td>
                            <td><?php echo $ticket['DETALLE'] ?></td>
                            <td class="text-muted"><?php echo $ticket['SOLICITADO'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="text-center">
            <a href="../vista/vis_lista_tecnicos.php" class="btn btn-primary px-4 fw-bold shadow-sm"><i class="fas fa-arrow-left me-2"></i>Regresar</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>