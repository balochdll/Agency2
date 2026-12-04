<?php
/**
 * Sends the form details by email, using the PHPMailer library in includes/vendor/phpmailer.
 * Settings come from includes/config.php.
 */

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

require_once __DIR__ . '/vendor/phpmailer/Exception.php';
require_once __DIR__ . '/vendor/phpmailer/PHPMailer.php';
require_once __DIR__ . '/vendor/phpmailer/SMTP.php';

/** The text of the email. */
function keach_lead_text(array $lead): string
{
    $when = new DateTime('now', new DateTimeZone('America/Chicago'));
    $rows = [
        'Name'          => $lead['name'],
        'Business'      => $lead['business'],
        'Email'         => $lead['email'],
        'Phone'         => $lead['phone'],
        'Website'       => $lead['website'] !== '' ? $lead['website'] : '(not given)',
        'Wants more of' => $lead['goal'],
    ];
    $text = "New lead from the Keach website\n\n";
    foreach ($rows as $label => $value) {
        $text .= str_pad($label . ':', 16) . $value . "\n";
    }
    if (($lead['message'] ?? '') !== '') {
        $text .= "\nMessage:\n" . $lead['message'] . "\n";
    }
    $text .= "\n";
    $text .= str_pad('Sent from:', 16) . $lead['page'] . "\n";
    $text .= str_pad('Time:', 16) . $when->format('D, M j, Y, g:i A') . " Central\n\n";
    $text .= "The visitor was shown the booking calendar next.\n";
    $text .= "If they chose a time, Calendly sends its own notification.\n";
    $text .= "Reply to this email to answer them directly.\n";
    return $text;
}

/** Returns true when the email was handed to the mail server. */
function keach_send_lead(array $lead): bool
{
    $mail = new PHPMailer(true);
    try {
        $mail->CharSet = PHPMailer::CHARSET_UTF8;
        $mail->XMailer = ' ';   // do not advertise the software in the email
        $mail->Hostname = substr((string) strrchr(KEACH_FROM_EMAIL, '@'), 1);   // used in the message id
        if (KEACH_SMTP_HOST !== '') {
            $mail->isSMTP();
            $mail->Host       = KEACH_SMTP_HOST;
            $mail->Port       = KEACH_SMTP_PORT;
            $mail->SMTPAuth   = KEACH_SMTP_USER !== '';
            $mail->Username   = KEACH_SMTP_USER;
            $mail->Password   = KEACH_SMTP_PASS;
            $mail->SMTPSecure = KEACH_SMTP_SECURE === 'tls' ? PHPMailer::ENCRYPTION_STARTTLS
                : (KEACH_SMTP_SECURE === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : '');
            $mail->SMTPAutoTLS = KEACH_SMTP_SECURE !== '';
            $mail->Timeout    = 12;
        } else {
            $mail->isMail();
        }
        $mail->setFrom(KEACH_FROM_EMAIL, KEACH_FROM_NAME);
        $mail->addAddress(KEACH_LEAD_EMAIL);
        foreach (KEACH_LEAD_CC as $copy) {
            $mail->addCC($copy);
        }
        // Replying to the email answers the visitor, not the website.
        $mail->addReplyTo($lead['email'], $lead['name']);
        $mail->Subject = 'New website lead: ' . $lead['name'] . ', ' . $lead['business'];
        $mail->Body    = keach_lead_text($lead);
        $mail->isHTML(false);
        return $mail->send();
    } catch (MailException $e) {
        error_log('Keach form email failed: ' . $mail->ErrorInfo);
        return false;
    } catch (Throwable $e) {
        error_log('Keach form email failed: ' . $e->getMessage());
        return false;
    }
}

/** Safety net: when an email cannot be sent, the details go into a private file on the server. */
function keach_store_unsent(array $lead): void
{
    $dir = KEACH_ROOT . '/storage';
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }
    $line = json_encode(['time' => gmdate('c')] + $lead, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    @file_put_contents($dir . '/unsent-leads.log', $line . "\n", FILE_APPEND | LOCK_EX);
}
