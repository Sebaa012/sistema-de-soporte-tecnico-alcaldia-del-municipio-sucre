<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportar Problema - Soporte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/9c24df651e.js" crossorigin="anonymous"></script>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="text-center mt-3">
            <a href="../index.php" class="btn btn-outline-primary btn-sm shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Volver a la página principal
            </a>
        </div>
        <br>
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <?php 
                if (isset($_GET['success'])) {
                    echo '<div class="alert alert-success shadow-sm text-center border-0">
                            <i class="fas fa-check-circle me-2"></i>Ticket registrado exitosamente
                          </div>';
                } else if (isset($_GET['error'])) {
                    echo '<div class="alert alert-danger shadow-sm text-center border-0">
                            <i class="fas fa-exclamation-circle me-2"></i>Error al registrar el ticket
                          </div>';
                }
                ?>
                
                <div class="card shadow border-0 overflow-hidden">
                    <div class="card-header bg-success text-white text-center py-4">
                        <i class="fas fa-tools fa-2x mb-2"></i>
                        <h3 class="card-title mb-0">Generar Ticket</h3>
                        <small class="opacity-75">Soporte Técnico Alcaldía del Municipio Sucre</small>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="../controlador/con_ticket.php">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Nombre</label>
                                    <input type="text" class="form-control" name="nombre" required 
                                           pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+" 
                                           title="Solo se permiten letras y espacios. No use emojis.">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Apellido</label>
                                    <input type="text" class="form-control" name="apellido" required 
                                           pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+" 
                                           title="Solo se permiten letras y espacios. No use emojis.">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Teléfono</label>
                                <input type="text" class="form-control" name="telf_tick" required 
                                       pattern="[0-9]+" 
                                       title="Solo se permiten números."
                                       maxlength="11" placeholder="Ej: 04121234567">
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Departamento</label>
                                    <select class="form-select" name="departamento" required>
                                        <option value="DESPACHO">DESPACHO</option>
                                        <option value="DIRECCIÓN GENERAL">DIRECCIÓN GENERAL</option>
                                        <option value="ADMINISTRACIÓN">ADMINISTRACIÓN</option>
                                        <option value="RECURSOS HUMANOS" selected>RECURSOS HUMANOS</option>
                                        <option value="PRESUPUESTO">PRESUPUESTO</option>
                                        <option value="OTROS">OTROS</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Oficina</label>
                                    <input type="text" class="form-control" name="oficina" required 
                                           pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+" 
                                           title="Solo se permiten letras y espacios. No use emojis.">
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Piso</label>
                                    <select class="form-select" name="piso" required>
                                        <?php for($i=1; $i<=5; $i++) echo "<option value='$i'>$i</option>"; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Tipo de Problema</label>
                                <select class="form-select" name="problema" required>
                                    <option value="Problemas de Internet" selected>Problemas de Internet</option>
                                    <option value="Problemas Impresora">Problemas Impresora</option>
                                    <option value="Equipo no Enciende">Equipo no Enciende</option>
                                    <option value="Teléfono no llama/recibe">Teléfono no llama/recibe</option>
                                    <option value="OTROS">OTROS</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Detalles del Incidente</label>
                                <textarea class="form-control" name="detalle" rows="3" 
                                          placeholder="Describa el problema... No use emojis." required 
                                          pattern="[\x20-\x7EáéíóúÁÉÍÓÚñÑ\s\.,;]+"
                                          title="No se permiten emojis o caracteres especiales no estándar."></textarea>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg fw-bold shadow-sm" name="boton_reporte" value="1">
                                    <i class="fas fa-paper-plane me-2"></i>ENVIAR REPORTE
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