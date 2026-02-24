<?php 
session_start();
if(!isset($_SESSION['usuario']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'ADMINISTRADOR') {
    header("Location: vis_inicio_sesion.php"); exit();
}
$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Soporte</title>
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
                <a href="vis_admin.php" class="btn btn-outline-light btn-sm">Volver</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="text-center mb-3">
            <small class="text-muted"><i class="fas fa-map-marker-alt me-1 text-secondary"></i>Alcaldía del Municipio Sucre</small>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 overflow-hidden">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-user-plus me-2"></i>Registrar Nuevo Usuario</h5>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <form method="POST" action="../controlador/con_registro_usuarios.php">
                            <div class="row g-3">
                                <div class="col-12 mb-2">
                                    <label class="form-label small fw-bold text-muted">ROL DEL SISTEMA</label>
                                    <select name="rol" class="form-select border-2" required>
                                        <option value="" disabled selected>Seleccione...</option>
                                        <option value="ADMINISTRADOR">ADMINISTRADOR</option>
                                        <option value="TECNICO">TÉCNICO</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">PRIMER NOMBRE</label>
                                    <input type="text" class="form-control" name="pri_nombre" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">SEGUNDO NOMBRE</label>
                                    <input type="text" class="form-control" name="seg_nombre" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">PRIMER APELLIDO</label>
                                    <input type="text" class="form-control" name="pri_apellido" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">SEGUNDO APELLIDO</label>
                                    <input type="text" class="form-control" name="seg_apellido" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">CÉDULA</label>
                                    <input type="number" class="form-control" name="cedula" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">TELÉFONO</label>
                                    <input type="text" class="form-control" name="telefono" required>
                                </div>
                                <div class="col-12 mt-4">
                                    <div class="p-3 bg-light rounded border-start border-4 border-primary">
                                        <label class="form-label small fw-bold text-primary"><i class="fas fa-key me-2"></i>CONTRASEÑA</label>
                                        <input type="password" class="form-control" name="clave" placeholder="Asigne una contraseña" required>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <button type="submit" name="boton_registro" value="1" class="btn btn-primary px-5 fw-bold shadow-sm">
                                    <i class="fas fa-save me-2"></i>GUARDAR USUARIO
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