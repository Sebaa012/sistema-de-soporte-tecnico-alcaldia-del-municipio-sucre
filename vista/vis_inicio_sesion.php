<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soporte Técnico - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/9c24df651e.js" crossorigin="anonymous"></script>
</head>
<body class="bg-light vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="text-center mb-4">
                    <a href="../index.php" class="btn btn-outline-primary btn-sm shadow-sm">
                        <i class="fas fa-arrow-left me-1"></i> Volver a la página principal
                    </a>
                </div>
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-dark text-white text-center py-4">
                        <i class="fas fa-headset fa-2x mb-2 text-info"></i>
                        <h4 class="mb-0">SOPORTE TÉCNICO</h4>
                        <small class="text-info fw-bold">Alcaldía del Municipio Sucre</small>
                    </div>
                    <div class="card-body p-4">
                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger py-2 small text-center">
                                <i class="fas fa-exclamation-circle me-2"></i>Credenciales incorrectas
                            </div>
                        <?php endif; ?>
                        <form method="POST" action="../controlador/con_inicio_sesion.php">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Tipo de Usuario</label>
                                <select name="rol" class="form-select border-2">
                                    <option value="ADMINISTRADOR">ADMINISTRADOR</option>
                                    <option value="TECNICO">TÉCNICO</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Cédula</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-2 border-end-0"><i class="fas fa-id-card text-muted"></i></span>
                                    <input type="number" class="form-control border-2 border-start-0" name="cedula" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-2 border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" class="form-control border-2 border-start-0" name="clave" required>
                                </div>
                            </div>
                            
                            <button type="submit" name="boton_registro" value="1" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">
                                <i class="fas fa-sign-in-alt me-2"></i>ACCEDER
                            </button>
                        </form>
                    </div>
                </div> </div>
        </div>
    </div>

</body>
</html>