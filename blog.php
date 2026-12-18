<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'blog',
    'type'        => 'page',
    'title'       => 'Mental Health Blog | Thrive Psychiatry & Wellness, Mesa',
    'description' => 'Plain answers to common questions about TMS, antidepressants, insurance and psychiatric care, from Thrive Psychiatry & Wellness in Mesa, Arizona.',
    'h1'          => 'The Thrive Blog',
    'eyebrow'     => 'Blog',
    'intro'       => 'Straight answers to the questions we hear most about psychiatric care, TMS and medication.',
    'cards'       => 'blog',
];

ob_start(); ?>
<h2>Questions we hear every week</h2>
<p>These articles answer the questions patients ask us most often, in plain language. They're general information, not medical advice for your situation. For that, the best next step is a conversation. Call or text <?= e($practice['phone']) ?>, or <a href="/contact">request an appointment</a>.</p>
<p>Looking for something specific? See our care for <a href="/anxiety-and-depression">anxiety and depression</a>, <a href="/transcranial-magnetic-stimulation">TMS therapy</a> and <a href="/medication-management">medication management</a>, or read our <a href="/faq">FAQ</a>.</p>
<?php
$page['body'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
