<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include ("../controlador/con_rud_admin.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario - Soporte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/9c24df651e.js" crossorigin="anonymous"></script>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="vis_admin.php"><i class="fas fa-user-shield me-2 text-info"></i>PANEL ADMIN</a>
            <div class="ms-auto d-flex align-items-center">
                <span class="navbar-text text-light me-3 small">
                    <i class="fas fa-id-badge me-1 text-info"></i> C.I: <strong><?php echo $usuario; ?></strong>
                </span>
                <a href="../vista/vis_lista_tecnicos.php" class="btn btn-outline-light btn-sm">Cancelar</a>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <div class="text-center mb-3">
            <small class="text-muted"><i class="fas fa-map-marker-alt me-1 text-secondary"></i>Alcaldía del Municipio Sucre</small>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-bold text-warning"><i class="fas fa-user-edit me-2"></i>Modificar Datos de Usuario</h5>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <form method="POST" action="../controlador/con_modificar_usuario.php">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">PRIMER NOMBRE</label>
                                    <input type="text" class="form-control" name="pri_nombre" value="<?php echo $tecnico['PRI_NOMBRE']; ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">SEGUNDO NOMBRE</label>
                                    <input type="text" class="form-control" name="seg_nombre" value="<?php echo $tecnico['SEG_NOMBRE']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">PRIMER APELLIDO</label>
                                    <input type="text" class="form-control" name="pri_apellido" value="<?php echo $tecnico['PRI_APELLIDO']; ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">SEGUNDO APELLIDO</label>
                                    <input type="text" class="form-control" name="seg_apellido" value="<?php echo $tecnico['SEG_APELLIDO']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">CÉDULA</label>
                                    <input type="text" class="form-control bg-light" name="cedula" value="<?php echo $tecnico['CEDULA']; ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">TELÉFONO</label>
                                    <input type="text" class="form-control" name="telefono" value="<?php echo $tecnico['TELEFONO']; ?>" required maxlength="11">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-muted">CLAVE (PASSWORD)</label>
                                    <input type="password" class="form-control" name="clave" value="<?php echo $tecnico['CLAVE']; ?>" required>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <a href="vis_lista_tecnicos.php" class="btn btn-light border px-4">Descartar</a>
                                <button type="submit" name="btn_actualizar" class="btn btn-warning px-5 fw-bold shadow-sm" onclick="return confirm('¿Está seguro?')">
                                    <i class="fas fa-sync-alt me-2"></i>GUARDAR CAMBIOS
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>