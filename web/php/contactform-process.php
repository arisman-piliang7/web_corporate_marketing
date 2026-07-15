<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once $_SERVER['DOCUMENT_ROOT'] . '/vendor/autoload.php';

$name = $_POST["name"];
$email = $_POST["email"];
$message = $_POST["message"];
$terms = $_POST["terms"];

$mail = new PHPMailer(true);
$mail->SMTPDebug = 0;
$mail->Debugoutput = 'html';

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'pbbioenergy@gmail.com'; // email pengirim
    $mail->Password = 'mcnt mift tgos gbzj'; // app password Gmail
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Set pengirim dan reply-to
    $mail->setFrom('pbbioenergy@gmail.com', 'Primata Besi Bioenergy');
    $mail->addReplyTo($email, $name);

    // Tambahkan penerima
   // $mail->addAddress('primatabesibali@gmail.com');
    $mail->addAddress('arisman.pili8@gmail.com');
    $mail->addAddress('pbbioenergy@primatabesibioenergy.com');

    $mail->isHTML(true);
    $mail->Subject = 'Pesan Baru Dari Pelanggan Primata Besi Bioenergy';

    $mail->Body = '
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Pesan Baru</title>
        <style>
            body {
                font-family: "Segoe UI", Roboto, Arial, sans-serif;
                background: linear-gradient(to right, #e6f0ff, #ffffff);
                padding: 0;
                margin: 0;
            }
            .email-container {
                max-width: 700px;
                margin: 30px auto;
                background: rgba(255, 255, 255, 0.95);
                border: 1px solid #cce0ff;
                border-radius: 12px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.1);
                overflow: hidden;
            }
            .email-header {
                background-color: #003366;
                color: white;
                padding: 25px;
                text-align: center;
                font-size: 24px;
                font-weight: 600;
                letter-spacing: 1px;
            }
            .email-body {
                padding: 30px;
            }
            .email-body p {
                font-size: 16px;
                line-height: 1.8;
                margin-bottom: 16px;
            }
            .label {
                font-weight: bold;
                color: #003366;
            }
            .cta-button {
                display: inline-block;
                background-color: #28a745;
                color: white;
                padding: 12px 20px;
                border-radius: 6px;
                text-decoration: none;
                font-weight: bold;
                transition: background 0.3s ease;
                margin-top: 20px;
            }
            .cta-button:hover {
                background-color: #218838;
            }
            .email-footer {
                background-color: #f5f5f5;
                text-align: center;
                padding: 15px;
                font-size: 13px;
                color: #555;
            }
            .website-link {
                display: block;
                margin-top: 10px;
                font-size: 14px;
                color: #145DA0;
                text-decoration: underline;
            }
            blockquote {
                margin-top: 20px;
                padding-left: 15px;
                border-left: 3px solid #ccc;
                color: #555;
            }
        </style>
    </head>
    <body>
        <div class="email-container">
            <div class="email-header">
                📬 Pesan Baru dari Pelanggan
            </div>
            <div class="email-body">
                <p><span class="label">Nama:</span> ' . htmlspecialchars($name) . '</p>
                <p><span class="label">Email:</span> ' . htmlspecialchars($email) . '</p>
                <p><span class="label">Pesan:</span><br>' . nl2br(htmlspecialchars($message)) . '</p>
                <p><span class="label">Persetujuan:</span> ' . htmlspecialchars($terms) . '</p>
                <a href="mailto:' . htmlspecialchars($email) . '?subject=Re:%20Pesan%20Anda%20ke%20Primata%20Besi%20Bioenergy" class="cta-button">Balas Pesan Ini</a>
                <span class="website-link">🌐 <a href="https://www.primatabesibioenergy.space" target="_blank">www.primatabesibioenergy.space</a></span>
                <hr style="margin-top:40px; border: 1px dashed #ccc;">
                <p style="font-size: 14px; color: #666;"><em>--- Pesan asli dari pelanggan ---</em></p>
                <blockquote>
                    <p><strong>Dari:</strong> ' . htmlspecialchars($name) . ' (' . htmlspecialchars($email) . ')</p>
                    <p><strong>Pesan:</strong><br>' . nl2br(htmlspecialchars($message)) . '</p>
                </blockquote>
            </div>
            <div class="email-footer">
                Email ini dikirim otomatis dari formulir kontak <strong>Primata Besi Bioenergy</strong>.<br>
                Abaikan jika Anda tidak merasa mengirimkan pesan ini.
            </div>
        </div>
    </body>
    </html>';

    $mail->send();
    echo 'success';
} catch (Exception $e) {
    echo "Email gagal dikirim. Kesalahan Mailer: {$mail->ErrorInfo}";
}
