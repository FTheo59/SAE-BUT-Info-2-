<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require __DIR__ . '/PHPMailer-master/src/Exception.php';
require __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-master/src/SMTP.php';
require_once __DIR__ . '/../init.php';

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
            $mail->addAddress($mailS);
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Envoie de justificatif';
            $mail->Body = $message;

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
if (isset($_POST['Soumettre']) && isset($_SESSION['email'])) {

    // Création d'un message HTML propre et stylisé
    $messageBody = '
    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #333; line-height: 1.6;">
        <div style="background-color: #f8f9fa; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
            <h2 style="color: #0056b3; margin-top: 0;">Confirmation de dépôt</h2>
            
            <p>Bonjour,</p>
            
            <p>Nous vous confirmons la bonne réception de votre <strong>justificatif d\'absence</strong>.</p>
            
            <p>Celui-ci a été transmis au service concerné et sera traité dans les meilleurs délais. Vous n\'avez aucune autre action à effectuer pour le moment.</p>
            
            <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
            
            <p style="font-size: 0.9em; color: #666;">
                Cordialement,<br>
                <strong>L\'équipe GAE - UPHF</strong>
            </p>
            
            <div style="font-size: 0.8em; color: #999; margin-top: 20px; text-align: center;">
                Ceci est un message automatique, merci de ne pas y répondre.
            </div>
        </div>
    </div>';

    // Envoi du mail avec le nouveau design
    $controller->envoieWithM($messageBody, $_SESSION['email']);
}
?>