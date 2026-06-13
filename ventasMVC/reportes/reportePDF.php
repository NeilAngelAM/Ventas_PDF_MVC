<?php

require_once "../config/Conexion.php";
require_once "../librerias/fpdf/fpdf.php";

$conexion = new Conexion();

$pdo = $conexion->conectar();

$sql = $pdo->prepare(
    "SELECT * FROM productos
     ORDER BY id DESC"
);

$sql->execute();

$productos = $sql->fetchAll(PDO::FETCH_ASSOC);

$pdf = new FPDF();

$pdf->AddPage();

$pdf->SetFont(
    'Arial',
    'B',
    16
);

$pdf->Cell(
    190,
    10,
    'REPORTE DE PRODUCTOS',
    1,
    1,
    'C'
);

$pdf->Ln(5);

$pdf->SetFont(
    'Arial',
    'B',
    10
);

$pdf->Cell(20,10,'ID',1);
$pdf->Cell(80,10,'NOMBRE',1);
$pdf->Cell(40,10,'STOCK',1);
$pdf->Cell(40,10,'PRECIO',1);

$pdf->Ln();

$pdf->SetFont(
    'Arial',
    '',
    10
);

foreach($productos as $producto){

    $pdf->Cell(
        20,
        10,
        $producto['id'],
        1
    );

    $pdf->Cell(
        80,
        10,
        utf8_decode(
            $producto['nombre']
        ),
        1
    );

    $pdf->Cell(
        40,
        10,
        $producto['stock'],
        1
    );

    $pdf->Cell(
        40,
        10,
        $producto['precio'],
        1
    );

    $pdf->Ln();

}

$pdf->Output();