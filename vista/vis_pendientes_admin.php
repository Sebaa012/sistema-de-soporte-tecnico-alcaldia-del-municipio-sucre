<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendientes de Delegación - Soporte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/9c24df651e.js" crossorigin="anonymous"></script>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <span class="navbar-brand fw-bold text-warning">
                <i class="fas fa-exclamation-triangle me-2"></i>DELEGACIONES PEND.
            </span>
            <a href="vis_admin.php" class="btn btn-sm btn-outline-light">Regresar</a>
        </div>
    </nav>
    <div class="container-fluid py-4 px-4">
        <div class="text-center mb-3">
            <small class="text-muted"><i class="fas fa-map-marker-alt me-1 text-secondary"></i>Alcaldía del Municipio Sucre</small>
        </div>
        
        <div class="card shadow-sm border-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-warning"> 
                        <tr class="small text-uppercase">
                            <th>ID</th>
                            <th>Solicitante</th>
                            <th>Dep.</th>
                            <th>Oficina</th>
                            <th>Piso</th>
                            <th>Problema</th>
                            <th>Detalle</th>
                            <th>Fecha Pnd.</th>
                            <th class="text-center">Reasignar Técnico</th>
                        </tr>
                    </thead>
                    <tbody id="ASPENDIENTES" class="small">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../js/funcion-pendientes.js"></script>
</body>
</html>