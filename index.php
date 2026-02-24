<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soporte Técnico - Alcaldía del Municipio Sucre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container-fluid bg-primary text-white py-5 mb-5 shadow">
        <div class="row justify-content-center text-center">
            <div class="col-md-8">
                <i class="fas fa-tools fa-3x mb-4"></i>
                <h1 class="display-4 fw-bold mb-3">Sistema de Soporte Técnico</h1>
                <p class="fs-5">Alcaldía del Municipio Sucre</p>
            </div>
        </div>
    </div>

 

    <div class="container">
        <div class="row justify-content-center g-4">
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-body text-center p-5">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-sign-in-alt fa-2x text-white"></i>
                        </div>
                        <h3 class="card-title text-dark mb-3">Iniciar Sesión</h3>
                        <p class="text-muted mb-4">Accede a tu cuenta existente</p>
                        <form method="POST" action="vista/vis_inicio_sesion.php">
                            <button type="submit" class="btn btn-primary btn-lg px-4 py-2" name="boton_registro" value="1">
                                <i class="fas fa-arrow-right me-2"></i>Ingresar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-body text-center p-5">
                        <div class="bg-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-bug fa-2x text-white"></i>
                        </div>
                        <h3 class="card-title text-dark mb-3">Reportar Problema</h3>
                        <p class="text-muted mb-4">Reporta un problema técnico</p>
                        <form method="POST" action="vista/vis_menu.php">
                            <button type="submit" class="btn btn-warning btn-lg px-4 py-2" name="boton_reporte" value="1">
                                <i class="fas fa-paper-plane me-2"></i>Reportar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white mt-5 py-4">
        <div class="container">
            <div class="row text-center">
                <div class="col-12">
                    <p class="mb-0">&copy; 2026 Alcaldía del Municipio Sucre - <a href="">Estudiantes de la UNEXCA</a></p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>