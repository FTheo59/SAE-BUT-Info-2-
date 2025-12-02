<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require_once '../init.php';
class Mail
{
    public function envoieWithM($message, $mailS)
    {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'saebutinfo301@gmail.com';
            $mail->Password = 'xlfvpzyoyltmcqlz';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;
            //Recipients
            $mail->setFrom('saebutinfo301@gmail.com', 'Sae301');
            $mail->addAddress('oliviermirouan59@gmail.com');
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Envoie de justificatif';
            $mail->Body = $message;
            $mail -> SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );

            $mail->send();
            header('Location: ../Accueil/controleur/Accueil.php');
        } catch
        (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }
}

$controller = new Mail();

// verifier si c'est un envoie de justificatif
if (isset($_POST['Soumettre'])) {
    $controller->envoieWithM('<h1>Votre justificatif a bien été envoyée</h1><br><br>Cordialement,<br>GAE UPHF', $_SESSION['email']);
}
?>