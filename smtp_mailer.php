<?php
/**
 * Lightweight Pure-PHP ESMTP Mailer (supports STARTTLS/587, SSL/465, AUTH LOGIN).
 * Zero external Composer dependencies required.
 */

function portfolio_smtp_read_response($socket): array
{
    $response = '';
    $code = 0;
    while (($line = fgets($socket, 2048)) !== false) {
        $response .= $line;
        if (strlen($line) >= 4 && $line[3] === ' ') {
            $code = (int) substr($line, 0, 3);
            break;
        }
    }
    return [$code, trim($response)];
}

function portfolio_smtp_command($socket, string $command, array $expectedCodes): string
{
    fwrite($socket, $command . "\r\n");
    [$code, $resp] = portfolio_smtp_read_response($socket);
    if (!in_array($code, $expectedCodes, true)) {
        throw new RuntimeException("SMTP error after command: expected " . implode('/', $expectedCodes) . ", got {$code} ({$resp})");
    }
    return $resp;
}

function portfolio_sanitize_header(string $value): string
{
    return trim(str_replace(["\r", "\n", "\0"], ' ', $value));
}

function portfolio_build_mime_email(
    string $fromEmail,
    string $fromName,
    string $toEmail,
    string $toName,
    string $replyEmail,
    string $replyName,
    string $subject,
    string $plainBody,
    string $htmlBody
): string {
    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $boundary = '=_Portfolio_' . bin2hex(random_bytes(8));

    $headers = [
        'Date: ' . date('r'),
        "From: \"{$fromName}\" <{$fromEmail}>",
        "To: \"{$toName}\" <{$toEmail}>",
        "Reply-To: \"{$replyName}\" <{$replyEmail}>",
        "Subject: {$encodedSubject}",
        'MIME-Version: 1.0',
        "Content-Type: multipart/alternative; boundary=\"{$boundary}\"",
    ];

    $mimeBody = "--{$boundary}\r\n"
        . "Content-Type: text/plain; charset=UTF-8\r\n"
        . "Content-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($plainBody), 76, "\r\n") . "\r\n"
        . "--{$boundary}\r\n"
        . "Content-Type: text/html; charset=UTF-8\r\n"
        . "Content-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($htmlBody), 76, "\r\n") . "\r\n"
        . "--{$boundary}--\r\n";

    $rawEmail = implode("\r\n", $headers) . "\r\n\r\n" . $mimeBody;
    return preg_replace('/^\./m', '..', $rawEmail);
}

function portfolio_smtp_deliver_envelope($socket, string $fromEmail, string $rcptEmail, string $rawEmail): void
{
    portfolio_smtp_command($socket, "MAIL FROM:<{$fromEmail}>", [250]);
    portfolio_smtp_command($socket, "RCPT TO:<{$rcptEmail}>", [250, 251]);
    portfolio_smtp_command($socket, 'DATA', [354]);

    fwrite($socket, $rawEmail . "\r\n.\r\n");
    [$dataCode, $dataResp] = portfolio_smtp_read_response($socket);
    if ($dataCode !== 250) {
        throw new RuntimeException("SMTP DATA rejected: {$dataCode} ({$dataResp})");
    }
}

function portfolio_send_smtp_mail(array $config, array $payload): array
{
    $name    = portfolio_sanitize_header($payload['name'] ?? '');
    $company = portfolio_sanitize_header($payload['company'] ?? '');
    $email   = portfolio_sanitize_header($payload['email'] ?? '');
    $phone   = portfolio_sanitize_header($payload['phone'] ?? '');
    $message = str_replace(["\r\n", "\r"], "\n", trim($payload['message'] ?? ''));

    $toEmail   = portfolio_sanitize_header($config['to_email'] ?? 'suryatiwary55@gmail.com');
    $toName    = portfolio_sanitize_header($config['to_name'] ?? 'Surya Kant Tiwari');
    $fromEmail = portfolio_sanitize_header($config['from_email'] ?? ($config['smtp_username'] ?: $toEmail));
    $fromName  = portfolio_sanitize_header($config['from_name'] ?? 'Surya Portfolio Enquiry');

    $safeName    = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $safeCompany = htmlspecialchars($company, ENT_QUOTES, 'UTF-8');
    $safeEmail   = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $safePhone   = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
    $safeMsgHtml = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));

    // 1) Email to Surya Kant Tiwari
    $adminSubject = "New Portfolio Enquiry from {$name} ({$company})";
    $adminPlain = implode("\n", [
        "New Performance Marketing / Role Enquiry",
        str_repeat('-', 44),
        "Name:         {$name}",
        "Company:      {$company}",
        "Email:        {$email}",
        "Phone:        {$phone}",
        "",
        "Message / Requirement:",
        $message,
        "",
        str_repeat('-', 44),
        "Sent via Surya Kant Tiwari Portfolio",
    ]);
    $adminHtml = '<div style="font-family:Arial,Helvetica,sans-serif;max-width:600px;margin:0 auto;border:1px solid #EEDDBB;border-radius:10px;overflow:hidden;">'
        . '<div style="background:#0F4C4A;color:#ffffff;padding:20px 24px;border-bottom:3px solid #F7B538;">'
        . '<h2 style="margin:0;font-size:20px;">New Portfolio Enquiry</h2>'
        . '<p style="margin:4px 0 0;font-size:13px;color:#FCEFD4;">Received from Surya Kant Tiwari Portfolio</p>'
        . '</div>'
        . '<div style="padding:24px;background:#FFFDF8;color:#0A3634;font-size:14px;line-height:1.6;">'
        . '<p style="margin:0 0 8px;"><strong>Name:</strong> ' . $safeName . '</p>'
        . '<p style="margin:0 0 8px;"><strong>Company:</strong> ' . $safeCompany . '</p>'
        . '<p style="margin:0 0 8px;"><strong>Email:</strong> ' . $safeEmail . '</p>'
        . '<p style="margin:0 0 16px;"><strong>Phone:</strong> ' . $safePhone . '</p>'
        . '<div style="background:#FCEFD4;border-left:3px solid #0F4C4A;padding:14px 16px;border-radius:4px;">'
        . '<strong style="display:block;margin-bottom:6px;">Message / Requirement:</strong>'
        . $safeMsgHtml
        . '</div></div></div>';

    $rawAdminEmail = portfolio_build_mime_email(
        $fromEmail,
        $fromName,
        $toEmail,
        $toName,
        $email,
        $name,
        $adminSubject,
        $adminPlain,
        $adminHtml
    );

    // 2) Auto-reply confirmation email to the sender (HR / recruiter / client)
    $replySubject = "Thank you for contacting {$toName} — Message Received";
    $replyPlain = implode("\n", [
        "Hi {$name},",
        "",
        "Thank you for reaching out! This email confirms that your message has been successfully received by Surya Kant Tiwari ({$toEmail}).",
        "I will review your details and get back to you shortly.",
        "",
        "Summary of your enquiry:",
        str_repeat('-', 44),
        "Company: {$company}",
        "Phone:   {$phone}",
        "Message: {$message}",
        str_repeat('-', 44),
        "",
        "Direct Contact:",
        "Phone / WhatsApp: +91 76349 60383",
        "Email: {$toEmail}",
        "LinkedIn: https://www.linkedin.com/in/surya-kant-tiwari-a42b17239",
        "",
        "Best regards,",
        "Surya Kant Tiwari",
        "Digital Marketing Manager · Performance Marketing & SEO",
    ]);
    $replyHtml = '<div style="font-family:Arial,Helvetica,sans-serif;max-width:600px;margin:0 auto;border:1px solid #EEDDBB;border-radius:10px;overflow:hidden;">'
        . '<div style="background:#0F4C4A;color:#ffffff;padding:20px 24px;border-bottom:3px solid #F7B538;">'
        . '<h2 style="margin:0;font-size:20px;">Message Received — Thank You!</h2>'
        . '<p style="margin:4px 0 0;font-size:13px;color:#FCEFD4;">Surya Kant Tiwari · Performance Marketing &amp; SEO</p>'
        . '</div>'
        . '<div style="padding:24px;background:#FFFDF8;color:#0A3634;font-size:14px;line-height:1.65;">'
        . '<p style="margin:0 0 12px;">Hi <strong>' . $safeName . '</strong>,</p>'
        . '<p style="margin:0 0 14px;">Thank you for reaching out! This is an automatic confirmation that <strong>Surya Kant Tiwari</strong> has received your message and will respond to you shortly.</p>'
        . '<div style="background:#FCEFD4;border-left:3px solid #F7B538;padding:14px 16px;border-radius:4px;margin-bottom:16px;">'
        . '<strong style="display:block;margin-bottom:6px;color:#0F4C4A;">Your Submitted Details:</strong>'
        . '<p style="margin:0 0 4px;"><strong>Company:</strong> ' . $safeCompany . '</p>'
        . '<p style="margin:0 0 8px;"><strong>Phone:</strong> ' . $safePhone . '</p>'
        . '<p style="margin:0;"><strong>Message:</strong><br>' . $safeMsgHtml . '</p>'
        . '</div>'
        . '<p style="margin:0 0 6px;font-size:13px;color:#3E5452;"><strong>Direct Phone / WhatsApp:</strong> +91 76349 60383</p>'
        . '<p style="margin:0;font-size:13px;color:#3E5452;"><strong>LinkedIn:</strong> https://www.linkedin.com/in/surya-kant-tiwari-a42b17239</p>'
        . '</div></div>';

    $rawReplyEmail = portfolio_build_mime_email(
        $fromEmail,
        $toName,
        $email,
        $name,
        $toEmail,
        $toName,
        $replySubject,
        $replyPlain,
        $replyHtml
    );

    $smtpEnabled = !empty($config['smtp_enabled']);
    $host        = trim((string) ($config['smtp_host'] ?? ''));
    $port        = (int) ($config['smtp_port'] ?? 587);
    $enc         = strtolower(trim((string) ($config['smtp_encryption'] ?? 'tls')));
    $user        = (string) ($config['smtp_username'] ?? '');
    $pass        = (string) ($config['smtp_password'] ?? '');
    $timeout     = (int) ($config['timeout'] ?? 15);

    // When no SMTP password is set (e.g. "without app password"), try native PHP mail()/sendmail if a local MTA is available
    $sendmailPath = trim((string) ini_get('sendmail_path'));
    if (!$smtpEnabled || $host === '' || trim($pass) === '') {
        $hasLocalMta = ($sendmailPath !== '');
        if (!$hasLocalMta) {
            $mtaHost = trim((string) ini_get('SMTP')) ?: '127.0.0.1';
            $mtaPort = (int) (ini_get('smtp_port') ?: 25);
            $probe = @fsockopen($mtaHost, $mtaPort, $pe, $ps, 0.4);
            if ($probe) {
                fclose($probe);
                $hasLocalMta = true;
            }
        }

        if ($hasLocalMta) {
            $boundary = '=_PortfolioMail_' . bin2hex(random_bytes(8));
            $sendNative = static function (string $rcpt, string $subj, string $replyTo, string $plain, string $html) use ($fromEmail, $fromName, $boundary): bool {
                $encSubj = '=?UTF-8?B?' . base64_encode($subj) . '?=';
                $hdr = implode("\r\n", [
                    "From: \"{$fromName}\" <{$fromEmail}>",
                    "Reply-To: {$replyTo}",
                    'MIME-Version: 1.0',
                    "Content-Type: multipart/alternative; boundary=\"{$boundary}\"",
                ]);
                $body = "--{$boundary}\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
                    . chunk_split(base64_encode($plain), 76, "\r\n") . "\r\n"
                    . "--{$boundary}\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
                    . chunk_split(base64_encode($html), 76, "\r\n") . "\r\n--{$boundary}--";
                return @mail($rcpt, $encSubj, $body, $hdr);
            };

            if ($sendNative($toEmail, $adminSubject, "\"{$name}\" <{$email}>", $adminPlain, $adminHtml)) {
                $autoSent = false;
                if ($email !== '' && strcasecmp($email, $toEmail) !== 0) {
                    $autoSent = $sendNative($email, $replySubject, "\"{$toName}\" <{$toEmail}>", $replyPlain, $replyHtml);
                }
                return ['ok' => true, 'auto_reply_sent' => $autoSent, 'error' => ''];
            }
        }

        return [
            'ok' => false,
            'auto_reply_sent' => false,
            'error' => 'This Windows localhost PC has no mail server on port 25 and Gmail blocks SMTP without authentication. To send emails without a Gmail App Password, either host this site on a live PHP server (cPanel/Hostinger) or add a free SMTP relay key (e.g. Brevo) in smtp_config.php.',
        ];
    }

    $remote = ($enc === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
    $ctx = stream_context_create([
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
            'allow_self_signed' => false,
        ],
    ]);

    $errno = 0;
    $errstr = '';
    $socket = @stream_socket_client($remote, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $ctx);
    if (!$socket) {
        return [
            'ok' => false,
            'auto_reply_sent' => false,
            'error' => "Could not connect to SMTP server {$host}:{$port} ({$errstr}).",
        ];
    }

    stream_set_timeout($socket, $timeout);

    try {
        [$code, $greeting] = portfolio_smtp_read_response($socket);
        if ($code !== 220) {
            throw new RuntimeException("Unexpected SMTP greeting: {$code} ({$greeting})");
        }

        $ehloHost = $_SERVER['SERVER_NAME'] ?? 'localhost';
        portfolio_smtp_command($socket, "EHLO {$ehloHost}", [250]);

        if ($enc === 'tls') {
            portfolio_smtp_command($socket, 'STARTTLS', [220]);
            $cryptoOk = @stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT);
            if (!$cryptoOk) {
                throw new RuntimeException('Unable to negotiate STARTTLS encryption.');
            }
            portfolio_smtp_command($socket, "EHLO {$ehloHost}", [250]);
        }

        if ($user !== '' && $pass !== '') {
            portfolio_smtp_command($socket, 'AUTH LOGIN', [334]);
            portfolio_smtp_command($socket, base64_encode($user), [334]);
            portfolio_smtp_command($socket, base64_encode($pass), [235]);
        }

        // Send 1st email to Surya Kant Tiwari
        portfolio_smtp_deliver_envelope($socket, $fromEmail, $toEmail, $rawAdminEmail);

        // Send 2nd email (confirmation receipt) back to sender/HR on the same SMTP session
        $autoReplySent = false;
        if ($email !== '' && strcasecmp($email, $toEmail) !== 0) {
            try {
                portfolio_smtp_command($socket, 'RSET', [250]);
                portfolio_smtp_deliver_envelope($socket, $fromEmail, $email, $rawReplyEmail);
                $autoReplySent = true;
            } catch (Throwable $ignored) {
                $autoReplySent = false;
            }
        }

        fwrite($socket, "QUIT\r\n");
        fclose($socket);

        return ['ok' => true, 'auto_reply_sent' => $autoReplySent, 'error' => ''];
    } catch (Throwable $e) {
        if (is_resource($socket)) {
            @fclose($socket);
        }
        return [
            'ok' => false,
            'auto_reply_sent' => false,
            'error' => $e->getMessage(),
        ];
    }
}
