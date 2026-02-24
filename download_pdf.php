


<?php
require('fpdf/fpdf.php'); // Include the FPDF library

// Database connection
$db = new mysqli('localhost', 'root', '', 'hrm');
$eid = $_GET['eid'];
$type = $_GET['type']; // Get the type (data_security or emergency_contact)

// Create a new PDF document
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

if ($type == 'data_security') {
    // Fetch Data Security information
    $data_security = $db->query("SELECT * FROM personal_info WHERE eid='$eid'")->fetch_assoc();

    // Add Data Security Section
    $pdf->Cell(0, 10, 'Employee Data Security', 0, 1, 'C');
    $pdf->Ln(10);

    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(50, 10, 'Username:', 1);
    $pdf->Cell(100, 10, $data_security['username'], 1, 1);

    $pdf->Cell(50, 10, 'Password:', 1);
    $pdf->Cell(100, 10, $data_security['password'], 1, 1);

    $pdf->Cell(50, 10, 'Nationality:', 1);
    $pdf->Cell(100, 10, $data_security['nationality'], 1, 1);

    $pdf->Cell(50, 10, 'Religion:', 1);
    $pdf->Cell(100, 10, $data_security['religion'], 1, 1);

    $pdf->Cell(50, 10, 'Marital Status:', 1);
    $pdf->Cell(100, 10, $data_security['marital'], 1, 1);

    $pdf->Cell(50, 10, 'Employment of Spouse:', 1);
    $pdf->Cell(100, 10, $data_security['supose'], 1, 1);

    $pdf->Cell(50, 10, 'No. of Children:', 1);
    $pdf->Cell(100, 10, $data_security['child'], 1, 1);

    $filename = 'Data_Security.pdf';
} elseif ($type == 'emergency_contact') {
    // Fetch Emergency Contact information
    $emergency_contact = $db->query("SELECT * FROM emergency_contact WHERE eid='$eid'")->fetch_assoc();

    // Add Emergency Contact Section
    $pdf->Cell(0, 10, 'Emergency Contact', 0, 1, 'C');
    $pdf->Ln(10);

    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(50, 10, 'Primary Contact Name:', 1);
    $pdf->Cell(100, 10, $emergency_contact['pname'], 1, 1);

    $pdf->Cell(50, 10, 'Primary Relationship:', 1);
    $pdf->Cell(100, 10, $emergency_contact['prel'], 1, 1);

    $pdf->Cell(50, 10, 'Primary Phone:', 1);
    $pdf->Cell(100, 10, $emergency_contact['pnum'], 1, 1);

    $pdf->Cell(50, 10, 'Secondary Contact Name:', 1);
    $pdf->Cell(100, 10, $emergency_contact['sname'], 1, 1);

    $pdf->Cell(50, 10, 'Secondary Relationship:', 1);
    $pdf->Cell(100, 10, $emergency_contact['srel'], 1, 1);

    $pdf->Cell(50, 10, 'Secondary Phone:', 1);
    $pdf->Cell(100, 10, $emergency_contact['snum'], 1, 1);

    $filename = 'Emergency_Contact.pdf';
} else {
    // Handle invalid type
    die('Invalid type specified.');
}

// Output the PDF
$pdf->Output('D', $filename);
?>
