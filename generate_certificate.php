<?php
require('fpdf/fpdf.php');

$name = $_GET['name'];
$topic = $_GET['topic'];
$date = date("F j, Y", strtotime($_GET['date']));
$location = $_GET['location'];
$coordinator = $_GET['coordinator'];

class PDF extends FPDF {
    function Header() {
        // Full background in landscape (297mm wide, 210mm tall)
        $this->Image('background.jpg', 0, 0, 297, 210);
    }

    function Footer() {
        $this->SetY(-20);
        $this->SetFont('Times', '', 12);
        $this->Cell(0, 10, 'Generated on: ' . date("F j, Y, g:i a"), 0, 0, 'C');
    }
}

$pdf = new PDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetAutoPageBreak(false);


// Title
$pdf->SetFont('Times', 'B', 32);
$pdf->SetTextColor(0, 51, 102);
$pdf->Ln(40);
$pdf->Cell(0, 15, 'Certificate of Participation', 0, 1, 'C');

// Subtitle
$pdf->SetFont('Times', '', 20);
$pdf->SetTextColor(0);
$pdf->Ln(5);
$pdf->MultiCell(0, 10, "This is to certify that", 0, 'C');

// Name
$pdf->SetFont('Times', 'B', 28);
$pdf->SetTextColor(0, 0, 128);
$pdf->Cell(0, 15, strtoupper($name), 0, 1, 'C');

// Topic Line
$pdf->SetFont('Times', '', 20);
$pdf->SetTextColor(0);
$pdf->Ln(5);
$pdf->MultiCell(0, 10, "has successfully participated in the seminar on:", 0, 'C');

$pdf->Ln(2);
$pdf->SetFont('Times', 'I', 18);
$pdf->SetTextColor(100, 0, 0);
$pdf->MultiCell(0, 10, "\"$topic\"", 0, 'C');

// Date and Location
$pdf->Ln(5);
$pdf->SetFont('Times', '', 18);
$pdf->SetTextColor(0);
$pdf->MultiCell(0, 10, "held on $date at $location.", 0, 'C');

// Signature block
$pdf->SetY(150); // Push to near bottom but within 210mm
$pdf->SetFont('Times', 'B', 16);
$pdf->Cell(0, 8, $coordinator, 0, 1, 'R');

$pdf->SetFont('Times', '', 16);
$pdf->Cell(0, 10, '__________________________', 0, 1, 'R');
$pdf->Cell(0, 8, 'Seminar Coordinator', 0, 1, 'R');

// Output
$pdf->Output('D', 'Seminar_Certificate.pdf');
exit;
