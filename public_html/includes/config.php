<?php
/**
 * Keach Digital Agency: site settings.
 *
 * This is the one file to edit when an email address, a link or a tracking ID changes.
 * Every page reads it through includes/header.php.
 */

if (defined('KEACH_CONFIG')) {
    return;
}
define('KEACH_CONFIG', true);

// ---- Form emails ---------------------------------------------------------

// Where every form submission is sent.
const KEACH_LEAD_EMAIL = 'info@keachagency.com';

// Extra people who get a copy. Leave the list empty for none.
// Example: ['second.person@keachagency.com']
const KEACH_LEAD_CC = [];

// The address the emails come FROM. It must be a mailbox on this domain,
// otherwise mail servers treat the message as spam.
const KEACH_FROM_EMAIL = 'no-reply@keachagency.com';
const KEACH_FROM_NAME  = 'Keach website';

// How the emails are sent.
//  - Leave KEACH_SMTP_HOST empty to use the hosting server's built-in mail.
//  - For more reliable delivery, create the mailbox above in the hosting panel
//    and fill in the five lines below. Type the password here on the server only;
//    never send it by email or chat.
const KEACH_SMTP_HOST   = '';      // for example smtp.hostinger.com
const KEACH_SMTP_PORT   = 465;     // 465 with 'ssl', or 587 with 'tls'
const KEACH_SMTP_SECURE = 'ssl';   // 'ssl' or 'tls'
const KEACH_SMTP_USER   = '';      // usually the full email address
const KEACH_SMTP_PASS   = '';

// ---- Booking calendar ----------------------------------------------------

// Shown in place of the form once the details have been sent.
const KEACH_CALENDLY = 'https://calendly.com/kawish-keachagency/30min';

// Where the visitor lands after booking a time.
const KEACH_THANKS_PATH = '/thank-you/';

// ---- Tracking ------------------------------------------------------------

// Google Tag Manager container. Set to '' to switch it off.
const KEACH_GTM_ID = 'GTM-WKCCMV2L';

// ---- Site ----------------------------------------------------------------

// The site's own address, without a slash at the end.
const KEACH_SITE_URL = 'https://www.keachagency.com';

// Folder locations. These do not need changing.
const KEACH_INC  = __DIR__;
define('KEACH_ROOT', dirname(__DIR__));
