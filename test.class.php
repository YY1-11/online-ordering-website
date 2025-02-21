<?php

session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('error_log', __DIR__ . '/php-error.log');


// Require Composer's autoloader
require __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$path =  __DIR__ . '/admin/img/logo.png';
$type = pathinfo($path, PATHINFO_EXTENSION);
$data = file_get_contents($path);
$base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
// Create minimal HTML that uses the Base64 image
echo '
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PDF with JPEG Image</title>
  <style>
    body { font-family: sans-serif; }
    img { width: 250px; height: auto; }
  </style>
</head>
<body>
  <h1>Invoice</h1>
  <img src="' . $base64 . '" alt="Logo">
  <p>This PDF contains a JPEG image converted from a PNG.</p>
</body>
</html>
';

// // Configure Dompdf options
// $options = new Options();
// $options->setIsRemoteEnabled(true);
// $options->setIsHtml5ParserEnabled(true);
// $dompdf = new Dompdf($options);

// // Load HTML into Dompdf and set paper size/orientation
// $dompdf->loadHtml($html);
// $dompdf->setPaper('A4', 'portrait');

// // Render the HTML as PDF
// $dompdf->render();

// // Optionally, add metadata to the PDF
// $dompdf->addInfo("Title", "Invoice");

// // Output the PDF to the browser (set Attachment to 0 to display inline)
// $dompdf->stream("invoice.pdf", ["Attachment" => 0]);
?>






