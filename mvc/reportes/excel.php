<?php

require_once dirname(__DIR__) . '/libs/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;

$spreadsheet = new Spreadsheet();
$hoja = $spreadsheet->getActiveSheet();
$hoja->setTitle('Reservas Hotel');

$azulOscuro = '0F172A';
$dorado     = 'B48C3C';
$doradoClaro= 'D4AF5F';
$grisFondo  = 'F8F8F8';
$blanco     = 'FFFFFF';

$nombreUsuario = trim(($usuario['name'] ?? 'Usuario') . ' ' . ($usuario['last_name'] ?? ''));
$hoja->setCellValue('A1', 'HOTEL BELLA VISTA — SENA IBAGUÉ');
$hoja->mergeCells('A1:K1');
$hoja->getStyle('A1')->applyFromArray([
    'font'      => ['bold' => true, 'size' => 16, 'color' => ['argb' => 'FF' . $blanco]],
    'fill'      => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FF' . $azulOscuro]],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
]);
$hoja->getRowDimension(1)->setRowHeight(30);

$hoja->setCellValue('A2', 'Reporte de Reservas — ' . $nombreUsuario);
$hoja->mergeCells('A2:K2');
$hoja->getStyle('A2')->applyFromArray([
    'font'      => ['bold' => true, 'size' => 11, 'color' => ['argb' => 'FF' . $blanco]],
    'fill'      => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FF' . $dorado]],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
]);
$hoja->getRowDimension(2)->setRowHeight(22);

$hoja->setCellValue('A3', 'Generado: ' . date('d/m/Y H:i:s'));
$hoja->mergeCells('A3:K3');
$hoja->getStyle('A3')->applyFromArray([
    'font'      => ['italic' => true, 'size' => 9, 'color' => ['argb' => 'FF555555']],
    'fill'      => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FFF0F0F0']],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
]);
$hoja->getRowDimension(3)->setRowHeight(16);

$cabeceras = [
    'A' => 'ID',
    'B' => 'Habitación',
    'C' => 'Piso',
    'D' => 'Tipo',
    'E' => 'Fecha Entrada',
    'F' => 'Fecha Salida',
    'G' => 'Noches',
    'H' => 'Personas',
    'I' => 'Comida',
    'J' => 'Método Pago',
    'K' => 'Total (COP)',
];

$filaCabecera = 5;
foreach ($cabeceras as $col => $texto) {
    $hoja->setCellValue($col . $filaCabecera, $texto);
}

$hoja->getStyle("A{$filaCabecera}:K{$filaCabecera}")->applyFromArray([
    'font' => [
        'bold'  => true,
        'size'  => 10,
        'color' => ['argb' => 'FF' . $blanco],
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'color'    => ['argb' => 'FF' . $azulOscuro],
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical'   => Alignment::VERTICAL_CENTER,
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color'       => ['argb' => 'FF' . $dorado],
        ],
    ],
]);
$hoja->getRowDimension($filaCabecera)->setRowHeight(20);

$fila     = $filaCabecera + 1;
$totalSum = 0;
$n        = 0;

foreach ($reservas as $r) {
    $n++;

    $d1     = new DateTime($r['fecha_entrada']);
    $d2     = new DateTime($r['fecha_salida']);
    $noches = $d1->diff($d2)->days;

    $hoja->setCellValue("A{$fila}", $r['id']);
    $hoja->setCellValue("B{$fila}", 'Hab. ' . ($r['habitacion'] ?? ''));
    $hoja->setCellValue("C{$fila}", 'Piso ' . ($r['piso'] ?? ''));
    $hoja->setCellValue("D{$fila}", $r['tipo_habitacion'] ?? '');
    $hoja->setCellValue("E{$fila}", date('d/m/Y', strtotime($r['fecha_entrada'])));
    $hoja->setCellValue("F{$fila}", date('d/m/Y', strtotime($r['fecha_salida'])));
    $hoja->setCellValue("G{$fila}", $noches . ' noche(s)');
    $hoja->setCellValue("H{$fila}", $r['numero_personas'] ?? 1);
    $hoja->setCellValue("I{$fila}", $r['comida'] ?? '');
    $hoja->setCellValue("J{$fila}", $r['metodo_pago'] ?? '');
    $hoja->setCellValue("K{$fila}", $r['precio'] ?? 0);

    $fondoFila = ($n % 2 === 0) ? 'FF' . $grisFondo : 'FF' . $blanco;

    $hoja->getStyle("A{$fila}:K{$fila}")->applyFromArray([
        'font'      => ['size' => 9],
        'fill'      => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => $fondoFila]],
        'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        'borders'   => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color'       => ['argb' => 'FFDCDCDC'],
            ],
        ],
    ]);

    $hoja->getStyle("A{$fila}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $hoja->getStyle("G{$fila}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $hoja->getStyle("H{$fila}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $hoja->getStyle("K{$fila}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

    $hoja->getStyle("K{$fila}")
         ->getNumberFormat()
         ->setFormatCode('"$"#,##0');

    $totalSum += ($r['precio'] ?? 0);
    $fila++;
}

$filaSeparador = $fila;
$filaTotal     = $fila + 1;

$hoja->setCellValue("A{$filaTotal}", 'TOTAL GENERAL (' . $n . ' reserva(s))');
$hoja->mergeCells("A{$filaTotal}:J{$filaTotal}");
$hoja->setCellValue("K{$filaTotal}", $totalSum);

$hoja->getStyle("A{$filaTotal}:K{$filaTotal}")->applyFromArray([
    'font' => [
        'bold'  => true,
        'size'  => 11,
        'color' => ['argb' => 'FF' . $blanco],
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'color'    => ['argb' => 'FF' . $azulOscuro],
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_RIGHT,
        'vertical'   => Alignment::VERTICAL_CENTER,
    ],
]);

$hoja->getStyle("K{$filaTotal}")->applyFromArray([
    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FF' . $dorado]],
]);
$hoja->getStyle("K{$filaTotal}")
     ->getNumberFormat()
     ->setFormatCode('"$"#,##0');
$hoja->getRowDimension($filaTotal)->setRowHeight(22);

$anchos = [
    'A' => 8,
    'B' => 14,
    'C' => 10,
    'D' => 20,
    'E' => 14,
    'F' => 14,
    'G' => 13,
    'H' => 10,
    'I' => 18,
    'J' => 18,
    'K' => 16,
];
foreach ($anchos as $col => $ancho) {
    $hoja->getColumnDimension($col)->setWidth($ancho);
}

$hoja->getStyle("A{$filaCabecera}:K" . ($filaTotal))->applyFromArray([
    'borders' => [
        'outline' => [
            'borderStyle' => Border::BORDER_MEDIUM,
            'color'       => ['argb' => 'FF' . $dorado],
        ],
    ],
]);

$hoja->getStyle("A{$filaCabecera}:K{$filaCabecera}")->getBorders()
     ->getBottom()->setBorderStyle(Border::BORDER_MEDIUM)
     ->getColor()->setARGB('FF' . $dorado);

$nombreArchivo = 'reservas_'
    . preg_replace('/\s+/', '_', $nombreUsuario) . '_'
    . date('Ymd_His')
    . '.xlsx';

$rutaReportes = __DIR__ . '/' . $nombreArchivo;
$writer = new Xlsx($spreadsheet);
$writer->save($rutaReportes);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
header('Cache-Control: max-age=0');
$writer->save('php://output');
exit;
