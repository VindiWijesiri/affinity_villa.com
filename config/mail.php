<?php
/**
 * Email Configuration
 *
 * Using hosting provider's SMTP server.
 * Sends inquiry emails from info@affinityvilla.com
 * to the villa inbox (see MAIL_TO_EMAIL).
 *
 * NOTE: When running on cPanel (production), use 'localhost' as MAIL_HOST
 * since the mail server is on the same server. This avoids DNS/SSL issues.
 * If sending from an external server, use 'affinityvilla.com' or 'mail.affinityvilla.com'.
 *
 * Create the mailbox info@affinityvilla.com in cPanel and set MAIL_PASSWORD
 * to that mailbox password.
 */

define('MAIL_HOST', 'localhost');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'info@affinityvilla.com');
define('MAIL_PASSWORD', ''); // ← set your cPanel mailbox password here
define('MAIL_FROM_EMAIL', 'info@affinityvilla.com');
define('MAIL_FROM_NAME', 'Affinity Villa Website');
define('MAIL_ENCRYPTION', ''); // Empty = auto-detect (SMTPAutoTLS will try TLS if available)

// Where contact-form inquiries AND new booking alerts are delivered
define('MAIL_TO_EMAIL', 'murshidmunzeer@gmail.com');
define('MAIL_TO_NAME', 'Affinity Villa');
