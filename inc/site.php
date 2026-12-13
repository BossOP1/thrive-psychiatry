<?php
/**
 * Shared practice details for every page.
 */

defined('SITE_URL') || define('SITE_URL', 'https://www.wethrivepsychiatry.com');

$practice = [
    'name'       => 'Thrive Psychiatry & Wellness',
    'url'        => 'https://wethrivepsychiatry.com',
    'legal_name' => 'Thrive Psychiatry & Wellness LLC',
    'phone'      => '(480) 849-9201',
    'phone_raw'  => '4808499201',
    'portal'     => 'https://portal.kareo.com/',
    'mesa_addr'  => '3707 East Southern Ave. #1096',
    'mesa_city'  => 'Mesa, AZ 85206',
    'maps'       => 'https://maps.app.goo.gl/eEGhsWL7sk8kQdPL7',
    'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3331.1812325155165!2d-111.75606961491685!3d33.39243570485875!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x86d63c865a9df195%3A0x83e2e8f2dbf1935e!2sThrive%20Psychiatry%20LLC!5e0!3m2!1sen!2sus!4v1793338814686!5m2!1sen!2sus',
    // From the site's own Google Map embed
    'lat'        => 33.3924357,
    'lng'        => -111.7560696,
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

// Google reviews (verbatim). Shown as first name + last initial.
$reviews = [
    'jennifer' => ['Jennifer E.', 'Jennifer\'s ability to figure out which meds will make a positive difference in your life is worth seeing her for. In addition, her PA, Watson, was a perfect fit for my bi-polar adult son. And when his insurance balked at approving his meds, Watson jumped in and got it fixed. I appreciate both of these people!'],
    'chris'    => ['Chris C.', 'Jennifer is incredible! I see a huuugggeee difference in my sons demeanor, and personality after one visit. I\'d highly, highly recommend her. She really takes the time to hear you out, and never makes you feel judged, or looked down on. If you, or your child is struggling, Give her a call! She can help!'],
    'arianna'  => ['Arianna C.', 'I have had a great experience with Jennifer! She has helped diagnose and treat me for a couple mental illnesses I had been struggling with for years. I am very happy now with the treatment she has given me. She listens to my concerns and works with me to get a working treatment plan'],
    'scott'    => ['Scott H.', 'Over all the experience has been wonderful. Jennifer is very knowledgable and provides great perspective on issues, offering up real solutions. Actively listens and is very helpful. Highly recommend Jennifer air you are in need of her services. She is one of the best, and I have seen a few in my day.'],
    'cheyann'  => ['Cheyann L.', 'Very attentive and friendly. Addresses concerns and gets back to you in a timely manner when needed.'],
];

$insurers = ['Aetna', 'Blue Cross Blue Shield', 'Carelon', 'Cigna', 'Curative', 'Humana', 'Medicare', 'Moda', 'Oscar', 'Oxford', 'Providence', 'Tricare', 'United Healthcare / Optum'];

require_once __DIR__ . '/helpers.php';
require __DIR__ . '/pages.php'; // not _once: build.php renders every page in one process, each in its own scope
