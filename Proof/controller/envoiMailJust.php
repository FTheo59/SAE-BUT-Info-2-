<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require 'vendor/autoload.php';

class Mail
{
    public function envoie()
    {
        //Create an instance; passing `true` enables exceptions
        $mail = new PHPMailer(true);

        try {
            //Server settings
            $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
            $mail->isSMTP();                                            //Send using SMTP
            $mail->Host = 'smtp.example.com';                     //Set the SMTP server to send through
            $mail->SMTPAuth = true;                                   //Enable SMTP authentication
            $mail->Username = 'user@example.com';                     //SMTP username
            $mail->Password = 'sldkfgjhsldfkgjhsdlfkgjh';                               //SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
            $mail->Port = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

            //Recipients
            $mail->setFrom($_SESSION['email'], 'Sae301');
            $mail->addAddress($_SESSION['email']);     //Add a recipient
            $mail->isHTML(true);//Set email format to HTML
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Envoie de justificatif';
            $mail->Body = '
        
        <style>
            .mdp{
                color: darkgrey;
                background: darkgrey;
                width: fit-content;
                padding: 2px;
                border-radius: 5px;
            }
    
            .mdp:hover{
                color: black;
                background: white;
            }
        </style>
    <body>
        <p>Bonjour, vous avez envoyé un justification. Elle a bien été envoyé avec succès.
        </p>
        <p>Cordialement,</p>
        <p>Stage UPHF</p>
    </body>
        ';
            $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

            $mail->send();
            echo 'Message has been sent';
        } catch
        (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }
}

$controller = new Mail();
$controller->envoie();

?>