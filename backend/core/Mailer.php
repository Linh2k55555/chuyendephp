<?php
namespace Core;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

class Mailer
{
    private static function baseMailer()
    {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'nguoila21121982@gmail.com';
        $mail->Password   = 'ayfx rvmb kcjj aoes'; // App password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('nguoila21121982@gmail.com', 'Coffee House');
        $mail->CharSet = 'UTF-8';

        return $mail;
    }

    /* ================= OTP ================= */
    public static function sendOtp($email, $otp)
    {
        try {
            $mail = self::baseMailer();
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Mã OTP xác thực';
            $mail->Body    = "<h2>Mã OTP của bạn là: <b>$otp</b></h2>";

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    /* ================= TEXT / HTML MAIL ================= */
    public static function sendTextMail($email, $subject, $content, $isHtml = false)
    {
        try {
            $mail = self::baseMailer();
            $mail->addAddress($email);
            $mail->isHTML($isHtml);
            $mail->Subject = $subject;
            $mail->Body    = $content;

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log($e->getMessage());
            return false;
        }
    }
}
