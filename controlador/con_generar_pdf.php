<?php 
session_start();
if(!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'ADMINISTRADOR') {
    header("Location: ../vista/vis_inicio_sesion.php"); exit();
}

require_once '../modelo/mod_conexion.php';
require_once '../modelo/mod_auditoria.php';

if(isset($_POST['periodo'])){
    $periodo = $_POST['periodo'];
    $conexion = new Conexion();
    $db = $conexion->getConexion();

    if(!$db) die("Error de conexión");

    $audit = new Auditoria($db);
    $stat_resol = $audit->estadisticaResuelto($periodo);

    $html = '
    <html>
    <head>
        <style>
            body { font-family: sans-serif; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
            th { background-color: #f4f4f4; }
            .total { background-color: #eee; font-weight: bold; }
        </style>
    </head>
    <body>
        <h2>Reporte de Auditoría - Periodo: '.strtoupper($periodo).'</h2>
        <table>
            <thead>
                <tr>
                    <th>Técnico</th>
                    <th>Casos Resueltos</th>
                    <th>Veces que Delegó</th>
                    <th>Total Actividad</th>
                </tr>
            </thead>
            <tbody>';

    $t_res = 0; $t_del = 0;

    foreach ($stat_resol as $stat) {
        $total_act = $stat['CASOS_RESUELTOS'] + $stat['VECES_DELEGADO'];
        $t_res += $stat['CASOS_RESUELTOS'];
        $t_del += $stat['VECES_DELEGADO'];
        
        $html .= '
            <tr>
                <td>' . htmlspecialchars($stat['PERSONA']) . '</td>
                <td>' . $stat['CASOS_RESUELTOS'] . '</td>
                <td>' . $stat['VECES_DELEGADO'] . '</td>
                <td>' . $total_act . '</td>
            </tr>';
    }

    $html .= '
            <tr class="total">
                <td>TOTAL GENERAL</td>
                <td>' . $t_res . '</td>
                <td>' . $t_del . '</td>
                <td>' . ($t_res + $t_del) . '</td>
            </tr>
            </tbody>
        </table>
    </body>
    </html>';
    $dompdf_autoload = '../dompdf/vendor/autoload.php';

    if (file_exists($dompdf_autoload)) {
        require_once $dompdf_autoload;
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        
        $nombre_archivo = 'auditoria_' . $periodo . '_' . date('Y-m-d') . '.pdf';
        $dompdf->stream($nombre_archivo, array("Attachment" => true));
    } else {
        echo $html; 
    }
}
?>