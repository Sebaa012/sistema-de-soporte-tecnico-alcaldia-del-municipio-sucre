<?php 
session_start();
if(!isset($_SESSION['usuario']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'ADMINISTRADOR') {
    header("Location: vis_inicio_sesion.php"); exit();  
}
include ("../controlador/con_admin_usuarios.php");
$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Personal - Soporte</title>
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
                <a href="vis_admin.php" class="btn btn-outline-light btn-sm me-2">Menú</a>
                <a class="btn btn-outline-danger btn-sm" href="../controlador/con_cerrar_sesion.php"><i class="fas fa-power-off"></i></a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="text-center mb-3">
            <small class="text-muted"><i class="fas fa-map-marker-alt me-1 text-secondary"></i>Alcaldía del Municipio Sucre</small>
        </div>
        
        <div class="card shadow-sm border-0 overflow-hidden">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap">
                <h5 class="mb-0 fw-bold"><i class="fas fa-users me-2 text-info"></i>Personal Registrado</h5>
                <a href="vis_registro.php" class="btn btn-primary btn-sm fw-bold"><i class="fas fa-plus me-1"></i>Nuevo</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase">
                            <th>ID</th><th>Nombre</th><th>Apellido</th><th>Teléfono</th><th>Clave</th><th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        <?php foreach($tecnicos as $tecnico): ?>
                        <tr>
                            <td><span class="badge bg-secondary">#<?php echo $tecnico['ID']; ?></span></td>
                            <td class="fw-bold"><?php echo $tecnico['PRI_NOMBRE'] ?></td>
                            <td><?php echo $tecnico['PRI_APELLIDO'] ?></td>
                            <td><?php echo $tecnico['TELEFONO'] ?></td>
                            <td>
                                <span class="text-muted small">
                                    <i class="fas fa-lock me-1"></i> Encriptada
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="../controlador/con_rud_admin.php" class="d-flex gap-1 justify-content-center">
                                    <input type="hidden" name="ID" value="<?php echo $tecnico['ID']; ?>">
                                    <button name="btn" value="ticket" class="btn btn-sm btn-info text-white" title="Ver Tickets"><i class="fas fa-ticket-alt"></i></button>
                                    <button name="btn" value="modif" class="btn btn-sm btn-warning" title="Editar"><i class="fas fa-edit"></i></button>
                                    <button name="btn" value="elim" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar usuario?')" title="Eliminar"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>