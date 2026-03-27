<?php
require('fpdf.php');

$v = $_GET['vehicle_number'];
$fine = $_GET['fine'];

$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Parking Ticket',0,1,'C');

$pdf->Ln(10);

$pdf->SetFont('Arial','',12);
$pdf->Cell(50,10,'Vehicle Number:',0,0);
$pdf->Cell(50,10,$v,0,1);

$pdf->Cell(50,10,'Fine:',0,0);
$pdf->Cell(50,10,'Rs '.$fine,0,1);

$pdf->Cell(50,10,'Status:',0,0);
$pdf->Cell(50,10,'Paid',0,1);

$pdf->Output();
?>