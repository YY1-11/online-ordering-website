<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
require __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;


$dompdf = new Dompdf;
$options = new Options;
$dompdf->set_option('debugKeepTemp', true);
$dompdf->set_option('isHtml5ParserEnabled', true);
$options->set('tempDir', '/tmp');
$options->set('chroot', __DIR__);
$dompdf = new Dompdf($options);

$dompdf->setPaper("A4", "portrait");

$dompdf->loadHtml($htmlInvoice);

$dompdf->render();
$dompdf->addInfo("Title", "Invoice");
$pdfOutput = $dompdf->output();

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'yuyan.cheung10@gmail.com';                     //SMTP username
    $mail->Password   = 'evjjszuaajgrclkk';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;            //Enable implicit TLS encryption
    $mail->Port       = 587;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('yuyan.cheung10@gmail.com', 'Tinco HK');
    $mail->addAddress($_SESSION['user_email']);     //Add a recipient
    

    //Attachments
    $mail->addStringAttachment($pdfOutput, 'invoice.pdf');      //Add attachments    

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Invoice';
    $mail->Body    = 'Please see attached invoice for your order. Contact us for further information.';

    $mail->send();
    header("Location: sentInvoice.php");
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}