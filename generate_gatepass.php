<?php
session_start();
require_once 'db.php';
require('fpdf186/fpdf.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['request_id']) || intval($_GET['request_id']) <= 0) {
    die("❌ Invalid or missing request ID");
}
$request_id = intval($_GET['request_id']);

// Fetch approved gatepass request
$stmt = $mysqli->prepare("SELECT student_id, reason, request_date FROM gatepass_requests WHERE id=? AND hod_status='Approved'");
$stmt->bind_param("i", $request_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) die("❌ No approved gatepass found.");
$request = $result->fetch_assoc();
$student_id = $request['student_id'];
$stmt->close();

function saveImageTemp($imgBlob, $prefix='img') {
    if (empty($imgBlob)) return false;
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_buffer($finfo, $imgBlob);
    finfo_close($finfo);
    if (!in_array($mime,['image/jpeg','image/png','image/jpg'])) return false;
    $ext = ($mime==='image/png')?'.png':'.jpg';
    $tmpFile = tempnam(sys_get_temp_dir(), $prefix).$ext;
    file_put_contents($tmpFile, $imgBlob);
    return $tmpFile;
}

// Fetch student details
$stmt = $mysqli->prepare("SELECT * FROM users WHERE id=? AND role='student'");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch Coordinator & HOD (same department)
$stmt = $mysqli->prepare("SELECT * FROM users WHERE role='coordinator' AND department=? LIMIT 1");
$stmt->bind_param("s", $student['department']);
$stmt->execute();
$coordinator = $stmt->get_result()->fetch_assoc();
$stmt->close();

$stmt = $mysqli->prepare("SELECT * FROM users WHERE role='hod' AND department=? LIMIT 1");
$stmt->bind_param("s", $student['department']);
$stmt->execute();
$hod = $stmt->get_result()->fetch_assoc();
$stmt->close();

$tmpFiles = [];
$tmpStudentPhoto = saveImageTemp($student['photo'], 'student');
$tmpCoordSign = saveImageTemp($coordinator['sign_photo'], 'coordsign');
$tmpHodSign = saveImageTemp($hod['sign_photo'], 'hodsign');
if ($tmpStudentPhoto) $tmpFiles[] = $tmpStudentPhoto;
if ($tmpCoordSign) $tmpFiles[] = $tmpCoordSign;
if ($tmpHodSign) $tmpFiles[] = $tmpHodSign;

// College logo
$logoUrl = "https://1.bp.blogspot.com/-Aah7uObQS5I/X-3R9CGHz3I/AAAAAAAAKVs/cBt_t0OpdpE-JYpkj5fD3ZCkwPPRJgkMACLcBGAsYHQ/s781/output-onlinepngtools.png";
$tmpLogo = tempnam(sys_get_temp_dir(), 'logo') . '.png';
file_put_contents($tmpLogo, file_get_contents($logoUrl));
$tmpFiles[] = $tmpLogo;

// PDF
$pdf = new FPDF();
$pdf->AddPage();

// Draw page border
$pdf->SetLineWidth(1);
$pdf->Rect(5, 5, $pdf->GetPageWidth()-10, $pdf->GetPageHeight()-10);

// Header: College logo
$pdf->Image($tmpLogo, 15, 15, 25);

// College Name - use MultiCell to wrap text
$pdf->SetFont('Arial','B',14);
$pdf->SetXY(45, 18);
$pdf->MultiCell(140, 7, "Shree Siddheshwar Women's College of Engineering, Solapur", 0, 'L');

// Add space between logo and student details box
$pdf->Ln(25);

// Student details box
$boxX = 15;
$boxY = $pdf->GetY();
$boxWidth = 180;
$boxHeight = 60;
$pdf->SetFillColor(230, 230, 250); // Light background
$pdf->Rect($boxX, $boxY, $boxWidth, $boxHeight, 'F');

// Student photo
$photoWidth = 50;
$photoHeight = 60;
if ($tmpStudentPhoto) {
    $pdf->Image($tmpStudentPhoto, $boxX + 5, $boxY + 2, $photoWidth, $photoHeight);
}

// Student details
$pdf->SetXY($boxX + $photoWidth + 15, $boxY + 5);
$pdf->SetFont('Arial','',12);
$pdf->Cell(40,6,"Name:",0,0);
$pdf->Cell(0,6,$student['name'],0,1);

$pdf->SetX($boxX + $photoWidth + 15);
$pdf->Cell(40,6,"PRN No:",0,0);
$pdf->Cell(0,6,$student['prn_no'],0,1);

$pdf->SetX($boxX + $photoWidth + 15);
$pdf->Cell(40,6,"Class:",0,0);
$pdf->Cell(0,6,$student['class'],0,1);

$pdf->SetX($boxX + $photoWidth + 15);
$pdf->Cell(40,6,"Department:",0,0);
$pdf->Cell(0,6,$student['department'],0,1);

$pdf->SetX($boxX + $photoWidth + 15);
$pdf->Cell(40,6,"Reason:",0,0);
$pdf->MultiCell(0,6,$request['reason']);

$pdf->SetX($boxX + $photoWidth + 15);
$pdf->Cell(40,6,"Request Date:",0,0);
$pdf->Cell(0,6,$request['request_date'],0,1);

$pdf->Ln($boxHeight - 40);

// Approvals
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,"Approvals",0,1,'C');
$pdf->Ln(5);
$y = $pdf->GetY();
if ($tmpCoordSign) $pdf->Image($tmpCoordSign, 40, $y, 40, 20);
if ($tmpHodSign) $pdf->Image($tmpHodSign, 130, $y, 40, 20);

$pdf->SetY($y + 25);
$pdf->SetFont('Arial','',12);
$pdf->Cell(80,10,"Coordinator Signature",0,0,'C');
$pdf->Cell(80,10,"HOD Signature",0,1,'C');

$pdf->Ln(15);
$pdf->SetFont('Arial','I',10);
$pdf->Cell(0,10,"Approved by HOD. Student may leave campus.",0,1,'C');

// Output PDF
$pdf->Output();

// Cleanup
foreach($tmpFiles as $file) @unlink($file);
?>
