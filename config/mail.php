<?php
/**
 * Contact / inquiry email settings.
 * On live hosting, ensure info@affinityvilla.com exists on the same domain
 * (or configure SMTP below) so messages are delivered reliably.
 */

return [
    // Where inquiries are delivered
    'to_email'   => 'murshidmunzeer@gmail.com',
    'to_name'    => 'Affinity Villa',

    // Shown as the From address on inquiry emails
    'from_email' => 'info@affinityvilla.com',
    'from_name'  => 'Affinity Villa Website',

    // Optional SMTP (recommended for XAMPP / Gmail delivery).
    // Leave host empty to use PHP mail() — works on most cPanel hosts.
    'smtp' => [
        'host'       => '',       // e.g. smtp.gmail.com or mail.affinityvilla.com
        'port'       => 587,
        'encryption' => 'tls',    // tls | ssl | ''
        'username'   => '',
        'password'   => '',
    ],
];
