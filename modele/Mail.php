<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer classes
require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';

/**
 * Classe Mail pour l'envoi d'emails via PHPMailer
 */
class Mail
{
    private $smtpHost = 'mail.spacemail.com';
    private $smtpUsername = 'contact@nrght.eu';
    private $smtpPassword = 'FusionOffi59570!UPHF2025';
    private $smtpPort = 465;
    private $fromEmail = 'contact@nrght.eu';
    private $fromName = 'GAE - UPHF';

    /**
     * Envoie un email avec un message personnalisé
     *
     * @param string $message Le contenu HTML du message
     * @param string $destinataire L'adresse email du destinataire
     * @param string $sujet Le sujet de l'email
     * @return bool True si l'envoi a réussi, False sinon
     */
    private function envoyerMail($message, $destinataire, $sujet)
    {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = $this->smtpHost;
            $mail->SMTPAuth = true;
            $mail->Username = $this->smtpUsername;
            $mail->Password = $this->smtpPassword;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = $this->smtpPort;

            $mail->setFrom($this->fromEmail, $this->fromName);
            $mail->addAddress($destinataire);
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = $sujet;
            $mail->Body = $message;

            $mail->send();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Envoie un email de confirmation de dépôt de justificatif
     *
     * @param string $email L'adresse email de l'étudiant
     * @return bool True si l'envoi a réussi, False sinon
     */
    public function envoyerConfirmationDepot($email)
    {

        $message = '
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

        return $this->envoyerMail($message, $email, 'Confirmation de dépôt de justificatif');
    }

    /**
     * Envoie un email informant de la mise à jour du statut des absences
     *
     * @param string $email L'adresse email de l'étudiant
     * @return bool True si l'envoi a réussi, False sinon
     */
    public function envoyerMiseAJourStatut($email)
    {

        $message = '
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #333; line-height: 1.6;">
            <div style="background-color: #f8f9fa; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
                <h2 style="color: #0056b3; margin-top: 0;">Mise à jour de votre assiduité</h2>
                
                <p>Bonjour,</p>
                
                <p>Nous vous informons que <strong>le statut de vos absences a été mis à jour</strong>.</p>
                
                <p>Une ou plusieurs de vos justifications ont été traitées et prises en compte. Nous vous invitons à consulter votre espace personnel pour vérifier les détails.</p>
                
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

        return $this->envoyerMail($message, $email, 'Mise à jour de votre assiduité');
    }
}

