<?php
require('fpdf.php');


// Create a new PDF document
$pdf = new FPDF();
$pdf->AddPage();

// Set font
$pdf->SetFont('Arial', 'B', 16);

// Add a title
$pdf->Cell(0, 10, 'Personal Information', 0, 1, 'C');

// Add a line break
$pdf->Ln(10);

// Set font for content
$pdf->SetFont('Arial', '', 12);

// Add personal information fields
$pdf->Cell(40, 10, 'Nationality: ', 0, 0);
$pdf->Cell(100, 10, 'American', 0, 1); // Replace with dynamic data

$pdf->Cell(40, 10, 'Religion: ', 0, 0);
$pdf->Cell(100, 10, 'Christianity', 0, 1); // Replace with dynamic data

$pdf->Cell(40, 10, 'Marital Status: ', 0, 0);
$pdf->Cell(100, 10, 'Single', 0, 1); // Replace with dynamic data

$pdf->Cell(40, 10, 'Employment of Spouse: ', 0, 0);
$pdf->Cell(100, 10, 'N/A', 0, 1); // Replace with dynamic data

$pdf->Cell(40, 10, 'Number of Children: ', 0, 0);
$pdf->Cell(100, 10, '0', 0, 1); // Replace with dynamic data

// Output the PDF to the browser
$pdf->Output('D', 'personal_information.pdf'); // The 'D' forces download
?>
