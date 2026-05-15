<?php

class ReservaController {

    public function exportarExcel($reservas, $usuario) {
        $nombreUsuario = ($usuario['name'] ?? 'usuario') . '_' . ($usuario['last_name'] ?? '');
        $nombreArchivo = 'reservas_' . preg_replace('/\s+/', '_', $nombreUsuario) . '_' . date('Ymd_His') . '.xls';
        $rutaReportes  = dirname(__DIR__) . '/reportes/' . $nombreArchivo;

        $html  = "<!DOCTYPE html><html><head><meta charset='UTF-8'></head><body>\n";
        $html .= "<h2>Reservas de " . htmlspecialchars($nombreUsuario) . "</h2>\n";
        $html .= "<p>Generado: " . date('d/m/Y H:i:s') . "</p>\n";
        $html .= "<table border='1' cellpadding='5' cellspacing='0'>\n";
        $html .= "<thead><tr>
            <th>ID</th>
            <th>Habitación</th>
            <th>Piso</th>
            <th>Tipo</th>
            <th>Fecha Entrada</th>
            <th>Fecha Salida</th>
            <th>N° Personas</th>
            <th>Comida</th>
            <th>Servicios Adicionales</th>
            <th>Método de Pago</th>
            <th>Total (COP)</th>
        </tr></thead>\n<tbody>\n";

        $total = 0;
        foreach ($reservas as $r) {
            $html .= "<tr>
                <td>{$r['id']}</td>
                <td>Hab. " . htmlspecialchars($r['habitacion'] ?? '') . "</td>
                <td>Piso " . htmlspecialchars($r['piso'] ?? '') . "</td>
                <td>" . htmlspecialchars($r['tipo_habitacion'] ?? '') . "</td>
                <td>" . date('d/m/Y', strtotime($r['fecha_entrada'])) . "</td>
                <td>" . date('d/m/Y', strtotime($r['fecha_salida'])) . "</td>
                <td>{$r['numero_personas']}</td>
                <td>" . htmlspecialchars($r['comida'] ?? '') . "</td>
                <td>" . htmlspecialchars($r['servicios_adicionales'] ?? '') . "</td>
                <td>" . htmlspecialchars($r['metodo_pago'] ?? '') . "</td>
                <td>$ " . number_format($r['precio'] ?? 0, 0, ',', '.') . "</td>
            </tr>\n";
            $total += ($r['precio'] ?? 0);
        }

        $html .= "<tr><td colspan='10'><strong>TOTAL GENERAL</strong></td>
                       <td><strong>$ " . number_format($total, 0, ',', '.') . " COP</strong></td></tr>\n";
        $html .= "</tbody></table></body></html>";

        @file_put_contents($rutaReportes, $html);

        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
        header('Cache-Control: max-age=0');
        echo $html;
        exit;
    }
}
?>
