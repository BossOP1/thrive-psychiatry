<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?></title>
    <meta name="description" content="<?= e($page_description) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($practice['name']) ?>">
    <meta property="og:title" content="<?= e($page_title) ?>">
    <meta property="og:description" content="<?= e($page_description) ?>">
    <meta property="og:image" content="<?= e($practice['url']) ?>/assets/img/hero-family-1280.webp">
    <meta name="twitter:card" content="summary_large_image">
<?php foreach ($page_schema ?? [] as $block): ?>
    <script type="application/ld+json"><?= json_encode($block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
<?php if (!empty($page_noindex)): ?>
    <meta name="robots" content="noindex">
<?php endif; ?>
<?php
$page_path = $page_path ?? '/';
$canonical = SITE_URL . $page_path;
$og_image = SITE_URL . '/assets/img/' . ($page_og_image ?? 'logo.webp');
$hours_spec = [];
foreach (['Mon' => 'Monday', 'Tue' => 'Tuesday', 'Wed' => 'Wednesday', 'Thu' => 'Thursday', 'Fri' => 'Friday'] as $d => $day) {
    [$open, $close] = array_map(fn ($t) => sprintf('%02d:00', (int) $t + (str_contains($t, 'pm') && (int) $t < 12 ? 12 : 0)), explode(' – ', $practice['hours'][$d]));
    $hours_spec[] = ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $day, 'opens' => $open, 'closes' => $close];
}
$clinic = [
    '@type' => ['MedicalClinic', 'MedicalBusiness'],
    '@id' => SITE_URL . '/#clinic',
    'name' => $practice['name'],
    'legalName' => $practice['legal_name'],
    'url' => SITE_URL . '/',
    'logo' => SITE_URL . '/assets/img/logo.webp',
    'image' => SITE_URL . '/assets/img/logo.webp',
    'telephone' => '+1-480-849-9201',
    'address' => ['@type' => 'PostalAddress', 'streetAddress' => '3707 E Southern Ave #1096', 'addressLocality' => 'Mesa', 'addressRegion' => 'AZ', 'postalCode' => '85206', 'addressCountry' => 'US'],
    'geo' => ['@type' => 'GeoCoordinates', 'latitude' => $practice['lat'], 'longitude' => $practice['lng']],
    'hasMap' => $practice['maps'],
    'openingHoursSpecification' => $hours_spec,
    'medicalSpecialty' => 'Psychiatric',
    'areaServed' => [['@type' => 'State', 'name' => 'Arizona'], ['@type' => 'State', 'name' => 'Washington']],
    'founder' => ['@id' => SITE_URL . '/about-jennifer-anderson#jennifer'],
];
$jennifer = [
    '@type' => 'Person',
    '@id' => SITE_URL . '/about-jennifer-anderson#jennifer',
    'name' => 'Jennifer Anderson',
    'honorificSuffix' => 'PMHNP',
    'jobTitle' => 'Psychiatric Mental Health Nurse Practitioner',
    'image' => SITE_URL . '/assets/img/jennifer.webp',
    'url' => SITE_URL . '/about-jennifer-anderson',
    'worksFor' => ['@id' => SITE_URL . '/#clinic'],
];
$schema = ['@context' => 'https://schema.org', '@graph' => array_merge([$clinic, $jennifer], $page_schema ?? [])];
?>
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta property="og:type" content="<?= e($page_og_type ?? 'website') ?>">
    <meta property="og:site_name" content="<?= e($practice['name']) ?>">
    <meta property="og:title" content="<?= e($page_title) ?>">
    <meta property="og:description" content="<?= e($page_description) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($og_image) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($page_title) ?>">
    <meta name="twitter:description" content="<?= e($page_description) ?>">
    <meta name="twitter:image" content="<?= e($og_image) ?>">
    <link rel="icon" href="/assets/img/logo.webp">
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght,SOFT@9..144,500..800,50&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/assets/css/site.css?v=20261203">
    <style>
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.is-visible { opacity: 1; transform: none; }
        @media (prefers-reduced-motion: reduce) {
            .reveal { opacity: 1; transform: none; transition: none; }
            html { scroll-behavior: auto; }
        }
        details > summary::-webkit-details-marker { display: none; }
        details[open] .faq-icon { transform: rotate(45deg); }
        .nav-link { position: relative; }
        .nav-link::after { content: ''; position: absolute; left: 1rem; right: 1rem; bottom: .35rem; height: 2px; border-radius: 2px; background: #F28A1C; transform: scaleX(0); transform-origin: left; transition: transform .25s ease; }
        .nav-link:hover::after, .nav-link[aria-current="true"]::after { transform: scaleX(1); }
        .nav-link[aria-current="true"] { color: #5A16A0; }
        #site-header.is-scrolled { box-shadow: 0 8px 30px -12px rgba(42, 10, 77, .25); border-color: #EBDDFB; }
        .hdr-inner, .hdr-logo { transition: padding .3s ease, height .3s ease; }
        #site-header.is-scrolled .hdr-inner { padding-top: .5rem; padding-bottom: .5rem; }
        #site-header.is-scrolled .hdr-logo { height: 3rem; }
        [data-mega].is-dismissed .mega-panel { visibility: hidden !important; opacity: 0 !important; }
        .sunburst { background: radial-gradient(circle at 50% 100%, #FFC61A 0 22%, transparent 22.5%), repeating-conic-gradient(from -90deg at 50% 100%, #F99E38 0 6deg, transparent 6deg 18deg); }
    </style>
    <script>
        // Computers can't place calls or texts, so tel:/sms: links only open an app picker there.
        // With a mouse, show them as plain text: swap in [data-desktop] labels, drop [data-desktop-hide] bits.
        document.addEventListener('DOMContentLoaded', () => {
            if (!matchMedia('(hover: hover) and (pointer: fine)').matches) return;
            const linkish = (c) => c === 'group' || c.includes('hover:') || /^(underline|decoration-|border-b-2$|border-sunrise-400$)/.test(c);
            document.querySelectorAll('a[href^="tel:"], a[href^="sms:"]').forEach((a) => {
                if (a.hasAttribute('data-desktop-hide')) return a.remove();
                a.querySelectorAll('[data-desktop]').forEach((el) => { el.textContent = el.dataset.desktop; });
                a.querySelectorAll('[data-desktop-hide]').forEach((el) => el.remove());
                [a, ...a.querySelectorAll('[class]')].forEach((el) => {
                    el.setAttribute('class', (el.getAttribute('class') || '').split(/\s+/).filter((c) => !linkish(c)).join(' '));
                });
                const span = document.createElement('span');
                span.className = a.className;
                span.append(...a.childNodes);
                a.replaceWith(span);
            });
        });
    </script>
</head>
