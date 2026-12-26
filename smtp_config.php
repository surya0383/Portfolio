<?php
/**
 * Email Delivery Configuration for Surya Kant Tiwari Portfolio Contact Forms.
 *
 * Works across 3 setups:
 * 1. Live Hosting (cPanel / Hostinger / VPS): Leave smtp_password empty — automatically uses PHP mail()/sendmail without an App Password.
 * 2. Localhost WITHOUT Gmail App Password: Use any free SMTP relay (e.g. Brevo smtp-relay.brevo.com:587) or local Mailpit/Mercury on port 25.
 * 3. Direct Gmail SMTP: Set smtp_host = 'smtp.gmail.com', port = 587, encryption = 'tls', and paste a 16-character Gmail App Password below.
 */
return [
    'smtp_enabled'    => true,
    'smtp_host'       => getenv('PORTFOLIO_SMTP_HOST') ?: 'smtp.gmail.com',
    'smtp_port'       => (int) (getenv('PORTFOLIO_SMTP_PORT') ?: 587),
    'smtp_encryption' => getenv('PORTFOLIO_SMTP_ENCRYPTION') ?: 'tls', // 'tls' (587), 'ssl' (465), or 'none'
    'smtp_username'   => getenv('PORTFOLIO_SMTP_USER') ?: 'suryatiwary55@gmail.com',
    'smtp_password'   => getenv('PORTFOLIO_SMTP_PASS') ?: '', // Leave empty on live server (uses mail()/sendmail) or enter SMTP key/password
    'from_email'      => getenv('PORTFOLIO_FROM_EMAIL') ?: 'suryatiwary55@gmail.com',
    'from_name'       => 'Surya Portfolio Enquiry',
    'to_email'        => getenv('PORTFOLIO_TO_EMAIL') ?: 'suryatiwary55@gmail.com',
    'to_name'         => 'Surya Kant Tiwari',
    'timeout'         => 15,
];
