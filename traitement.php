<?php
// Importation des classes PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Vérification des données POST

if (isset($_POST["name"]) && isset($_POST["email"]) && isset($_POST["message"])) {
    // Nettoyage des données
    $name = htmlspecialchars(trim($_POST["name"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $message = htmlspecialchars(trim($_POST["message"]));
    $subject = "Nouveau message de $name provenant de la plateforme SOFTLAND";

    // Contenu de l'email
    $body = <<<HTML
        <p>
            <strong>Nom :</strong> {$name}<br>
            <strong>Email :</strong> {$email}<br>
            <strong>Message :</strong> {$message}<br>
        </p>
    HTML;

    // Message de confirmation pour l'utilisateur
    $message_à_afficher = <<<HTML
        <body style="font-family: Arial, sans-serif;background-color: #f4f4f4;margin: 0;padding: 0;display: flex;justify-content: center;align-items: center;height: 100vh; background:#A0D2DB">
            <div class="container" style="text-align: center;background: #ffffff;padding: 20px;border-radius: 8px;box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
                <div class="message">
                    <h1 style="color: #28a745;margin-bottom: 10px;">Message envoyé avec succès !</h1>
                    <p style="font-size: 18px;color: #333;margin-bottom: 20px;">$name, merci pour votre message. Nous vous répondrons dès que possible.</p>
                    <a href="plateformeSoftLand/index.php" class="button" style="display: inline-block;padding: 10px 20px;font-size: 16px;color: #ffffff;background-color: #007bff;text-decoration: none;border-radius: 4px;">Retour à l'accueil</a>
                </div>
            </div>
        </body>
    HTML;

    // Chargement de PHPMailer
    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';

    // Configuration de l'email
    $mail = new PHPMailer(true);

    try {
        // Paramètres du serveur SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'softland@gmail.com'; // Remplacez par votre adresse Gmail
        $mail->Password   = 'zijl dsyb qxyp lklk'; // Remplacez par votre mot de passe Gmail ou App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        // Destinataires
        $mail->setFrom('softland@gmail.com', 'SOFTLAND');
        $mail->addAddress('lioneltogbe3@gmail.com'); // Remplacez par l'email de réception

        // Contenu du mail
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = strip_tags($body);

        // Envoi du mail
        $mail->send();
        echo $message_à_afficher;
    } catch (Exception $e) {
        echo "Erreur lors de l'envoi du message : {$mail->ErrorInfo}";
    }
} else {
    echo '<script>alert("Vous devez renseigner tous les champs."); window.location.href = "contact.php";</script>';
}
?>
