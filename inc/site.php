<?php
/**
 * Shared practice details for every page.
 */

defined('SITE_URL') || define('SITE_URL', 'https://www.wethrivepsychiatry.com');

$practice = [
    'name'       => 'Thrive Psychiatry & Wellness',
    'url'        => 'https://www.wethrivepsychiatry.com',
    'legal_name' => 'Thrive Psychiatry & Wellness LLC',
    'phone'      => '(480) 849-9201',
    'phone_raw'  => '4808499201',
    'portal'     => 'https://portal.kareo.com/',
    'mesa_addr'  => '3707 East Southern Ave. #1096',
    'mesa_city'  => 'Mesa, AZ 85206',
    'maps'       => 'https://www.google.com/maps?cid=9503414293474939742',
    'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3331.1812325155165!2d-111.75606961491685!3d33.39243570485875!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x86d63c865a9df195%3A0x83e2e8f2dbf1935e!2sThrive%20Psychiatry%20LLC!5e0!3m2!1sen!2sus!4v1793338814686!5m2!1sen!2sus',
    'hours'      => [
        'Mon' => '9am – 8pm',
        'Tue' => '9am – 8pm',
        'Wed' => '9am – 5pm',
        'Thu' => '9am – 8pm',
        'Fri' => '9am – 5pm',
        'Sat' => 'Select Saturdays',
        'Sun' => 'Closed',
    ],
];
// build.php renders pages inside a function, so publish this globally for helpers such as phone_links().
$GLOBALS['practice'] = $practice;

$insurers = ['Aetna', 'Blue Cross Blue Shield', 'Carelon', 'Cigna', 'Curative', 'Humana', 'Medicare', 'Moda', 'Oscar', 'Oxford', 'Providence', 'TRICARE', 'UnitedHealthcare'];

require_once __DIR__ . '/helpers.php';
require __DIR__ . '/pages.php'; // not _once: build.php renders every page in one process, each in its own scope
