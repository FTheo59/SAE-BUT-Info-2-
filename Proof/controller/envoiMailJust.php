<?php
require_once '../../modele/AccountM.php';
require_once '../PHPMailer-master/src/Exception.php';
require_once '../PHPMailer-master/src/PHPMailer.php';
require_once '../PHPMailer-master/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class AccountC
{

    public function handleForgotPassword()
    {
        $this->sendResetEmail($_SESSION['email']);
    }

private
function generateRandomPassword()
{
    return mt_rand(100000, 999999);
}

private
function sendResetEmail($email)
{
    $mail = new PHPMailer(true);

    try {
        // Configure PHPMailer
        $mail->isSMTP();
        $mail->SMTPAuth = true;
        $mail->Host = 'smtp.gmail.com';
        $mail->Username = 'ndontsendanything@gmail.com';
        $mail->Password = 'mxolqonpixsfvhkg';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;

        // Set email content
        $mail->setFrom($email, 'Sae301');
        $mail->addAddress($email, 'Sae301');
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Subject = "Envoie de justificatif";
        $mail->Body = $this->getEmailBody();

        return $mail->send();
    } catch (Exception $e) {
        return false;
    }
}

private
function getEmailBody()
{
    // Email body HTML content
    return "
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
    <p>Bonjour, votre justificatif a été envoyé avec succès!<br>Date d'envoie : " . now() . "</p>

    <p>Cordialement,</p>
    <p>Stage UPHF</p>
</body>
";
}

private
function setMessage($message, $type)
{
    setcookie("popupmsg", $message, time() + 3, "/");
    setcookie("popuptype", $type, time() + 3, "/");
}
}

// Usage
$controller = new AccountC();
$controller->handleForgotPassword();