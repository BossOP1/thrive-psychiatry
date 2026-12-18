<?php
/**
 * Template helpers shared by every page. Loaded once per build, since build.php
 * renders all pages in a single PHP process.
 */

function icon(string $name, string $class = 'h-6 w-6'): string
{
    $paths = [
        'zap'       => '<path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/>',
        'target'    => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
        'pill'      => '<path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/>',
        'sun'       => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>',
        'clipboard' => '<rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>',
        'clock'     => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        'message'   => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        'moon'      => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
        'calendar'  => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'users'     => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        'heart'     => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
        'arrow'     => '<path d="M5 12h14M12 5l7 7-7 7"/>',
        'phone'     => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'pin'       => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
        'play'      => '<polygon points="6 3 20 12 6 21 6 3"/>',
        'check'     => '<path d="M20 6 9 17l-5-5"/>',
        'plus'      => '<path d="M12 5v14M5 12h14"/>',
        'menu'      => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'x'         => '<path d="M18 6 6 18M6 6l12 12"/>',
        'chevron'   => '<path d="m6 9 6 6 6-6"/>',
        'video'     => '<path d="m22 8-6 4 6 4V8Z"/><rect x="2" y="6" width="14" height="12" rx="2"/>',
        'shield'    => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>',
        'refresh'   => '<path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/>',
        'trend'     => '<path d="M22 7 13.5 15.5 8.5 10.5 2 17"/><path d="M16 7h6v6"/>',
        'book'      => '<path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>',
        'link'      => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
    ];
    return '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
}

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

if (!function_exists('practice_schema')) {
// JSON-LD for the practice, built only from $practice so it always matches what the page shows.
function practice_schema(array $p): array
{
    $days = ['Mon' => 'Monday', 'Tue' => 'Tuesday', 'Wed' => 'Wednesday', 'Thu' => 'Thursday', 'Fri' => 'Friday', 'Sat' => 'Saturday', 'Sun' => 'Sunday'];
    $hours = [];
    foreach ($p['hours'] as $d => $h) {
        if (preg_match('/^(\d{1,2})am\s*–\s*(\d{1,2})pm$/u', $h, $m)) {
            $hours[] = ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $days[$d], 'opens' => sprintf('%02d:00', $m[1]), 'closes' => sprintf('%02d:00', $m[2] + 12)];
        }
    }
    [$city, $rest] = array_map('trim', explode(',', $p['mesa_city'], 2));
    [$region, $zip] = explode(' ', $rest, 2);
    return [
        [
            '@context' => 'https://schema.org',
            '@type' => 'MedicalClinic',
            '@id' => $p['url'] . '/#clinic',
            'name' => $p['name'],
            'url' => $p['url'] . '/',
            'logo' => $p['url'] . '/assets/img/logo.webp',
            'image' => $p['url'] . '/assets/img/hero-family-1280.webp',
            'telephone' => '+1-' . substr($p['phone_raw'], 0, 3) . '-' . substr($p['phone_raw'], 3, 3) . '-' . substr($p['phone_raw'], 6),
            'medicalSpecialty' => 'Psychiatric',
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => $p['mesa_addr'], 'addressLocality' => $city, 'addressRegion' => $region, 'postalCode' => $zip, 'addressCountry' => 'US'],
            'hasMap' => $p['maps'],
            'openingHoursSpecification' => $hours,
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $p['url'] . '/#website',
            'name' => $p['name'],
            'url' => $p['url'] . '/',
            'publisher' => ['@id' => $p['url'] . '/#clinic'],
        ],
    ];
}
}

if (!function_exists('phone_links')) {
// Makes every plain-text practice phone number in $html a tap-to-call link. Text already inside a link,
// and tag attributes, are left alone, so it is safe on escaped text and on whole HTML blocks.
function phone_links(string $html): string
{
    $p = $GLOBALS['practice'];
    $num = e($p['phone']);
    return preg_replace_callback(
        '~<a\b.*?</a>|<[^>]*>|' . preg_quote($num, '~') . '~is',
        fn ($m) => $m[0] === $num
            ? '<a href="tel:' . $p['phone_raw'] . '" class="whitespace-nowrap font-bold underline decoration-sunrise-400 decoration-2 underline-offset-2">' . $num . '</a>'
            : $m[0],
        $html
    );
}
}
