<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Sends transactional email through PHP mail() or a small SMTP client.
 */
final class Mailer
{
    /** @return bool true when handed off successfully */
    public static function send(string $to, string $subject, string $htmlBody, ?string $replyTo = null): bool
    {
        $fromEmail = (string) config('mail.from', 'no-reply@localhost');
        $fromName = (string) config('mail.from_name', (string) config('app.name'));
        $text = trim(strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>'], "\n", $htmlBody)));

        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . self::encodeHeader($fromName) . ' <' . $fromEmail . '>',
        ];
        if ($replyTo) {
            $headers[] = 'Reply-To: ' . $replyTo;
        }

        if (config('mail.transport') === 'smtp') {
            return self::smtpSend($to, $subject, $htmlBody);
        }

        $ok = @mail(
            $to,
            '=?UTF-8?B?' . base64_encode($subject) . '?=',
            $htmlBody,
            implode("\r\n", $headers)
        );
        return $ok;
    }

    /** Send a notification email about a new website enquiry. */
    public static function notifyEnquiry(array $enquiry): void
    {
        $to = (string) config('mail.notify_to', (string) config('business.email'));
        $subject = 'New website enquiry: ' . $enquiry['subject'];
        $rows = '';
        foreach (['name' => 'Name', 'email' => 'Email', 'phone' => 'Phone', 'service' => 'Service', 'subject' => 'Subject', 'message' => 'Message'] as $key => $label) {
            if (!empty($enquiry[$key])) {
                $rows .= '<tr><td style="padding:8px 12px;font-weight:600;color:#0A2540;border-bottom:1px solid #eee">' . e($label)
                       . '</td><td style="padding:8px 12px;border-bottom:1px solid #eee">' . nl2br(e((string) $enquiry[$key])) . '</td></tr>';
            }
        }
        $body = '<div style="font-family:system-ui,sans-serif;color:#22313f">'
              . '<h2 style="color:#0A2540;font-size:18px">New enquiry from bmmulay.com</h2>'
              . '<table style="border-collapse:collapse;font-size:14px">' . $rows . '</table>'
              . '<p style="color:#78889a;font-size:12px;margin-top:18px">Received ' . date('d M Y, H:i') . '</p></div>';
        self::send($to, $subject, $body, (string) ($enquiry['email'] ?? null));
    }

    private static function encodeHeader(string $value): string
    {
        return '=?UTF-8?B?' . base64_encode($value) . '?=';
    }

    /** Minimal SMTP client (AUTH LOGIN, STARTTLS/SSL). */
    private static function smtpSend(string $to, string $subject, string $html): bool
    {
        $cfg = config('mail.smtp');
        $host = (string) $cfg['host'];
        $port = (int) $cfg['port'];
        $encryption = (string) $cfg['encryption'];
        $from = (string) config('mail.from');

        $remote = ($encryption === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
        $socket = @stream_socket_client($remote, $errno, $errstr, 15);
        if (!$socket) {
            return false;
        }
        stream_set_timeout($socket, 15);

        $expect = static function ($socket, array $codes): bool {
            $line = '';
            while ($chunk = fgets($socket, 515)) {
                $line .= $chunk;
                if (isset($chunk[3]) && $chunk[3] === ' ') {
                    break;
                }
            }
            return in_array((int) substr($line, 0, 3), $codes, true);
        };
        $write = static function ($socket, string $command): void {
            fwrite($socket, $command . "\r\n");
        };

        if (!$expect($socket, [220])) {
            fclose($socket);
            return false;
        }
        $write($socket, 'EHLO ' . ($_SERVER['SERVER_NAME'] ?? 'localhost'));
        $expect($socket, [250]);

        if ($encryption === 'tls') {
            $write($socket, 'STARTTLS');
            if (!$expect($socket, [220]) || !stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                fclose($socket);
                return false;
            }
            $write($socket, 'EHLO ' . ($_SERVER['SERVER_NAME'] ?? 'localhost'));
            $expect($socket, [250]);
        }

        if (!empty($cfg['user'])) {
            $write($socket, 'AUTH LOGIN');
            $expect($socket, [334]);
            $write($socket, base64_encode((string) $cfg['user']));
            $expect($socket, [334]);
            $write($socket, base64_encode((string) $cfg['pass']));
            if (!$expect($socket, [235])) {
                fclose($socket);
                return false;
            }
        }

        $write($socket, 'MAIL FROM:<' . $from . '>');
        $expect($socket, [250]);
        $write($socket, 'RCPT TO:<' . $to . '>');
        $expect($socket, [250, 251]);
        $write($socket, 'DATA');
        $expect($socket, [354]);

        $headers = [
            'From: ' . self::encodeHeader((string) config('mail.from_name')) . ' <' . $from . '>',
            'To: <' . $to . '>',
            'Subject: =?UTF-8?B?' . base64_encode($subject) . '?=',
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'Date: ' . date('r'),
        ];
        $body = implode("\r\n", $headers) . "\r\n\r\n" . $html . "\r\n.";
        $write($socket, $body);
        $sent = $expect($socket, [250]);
        $write($socket, 'QUIT');
        fclose($socket);
        return $sent;
    }
}
