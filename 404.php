<?php
require __DIR__ . '/inc/site.php';
http_response_code(404);
$page_noindex = true;

$page = [
    'slug'        => '404',
    'type'        => 'page',
    'title'       => 'Page Not Found | Thrive Psychiatry & Wellness',
    'description' => 'That page is not here. Find psychiatric care in Mesa, AZ, or call or text (480) 849-9201.',
    'h1'          => 'We could not find that page',
    'eyebrow'     => 'Page not found',
    'intro'       => 'The link may be old or mistyped. These pages should get you where you meant to go.',
];

ob_start(); ?>
<h2>Try one of these</h2>
<ul>
    <li><a href="/">Our services</a>, including <a href="/transcranial-magnetic-stimulation">TMS therapy</a>, <a href="/adhd-testing">ADHD testing</a> and <a href="/medication-management">medication management</a></li>
    <li>Conditions we treat, such as <a href="/anxiety-and-depression">anxiety and depression</a> and <a href="/mood-disorders">mood disorders</a></li>
    <li><a href="/blog">The Thrive blog</a></li>
    <li><a href="/contact">Contact and appointments</a></li>
</ul>
<p>Or call or text <?= e($practice['phone']) ?> and we will help you find what you need.</p>
<?php
$page['body'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
