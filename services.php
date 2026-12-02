<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'services',
    'type'        => 'page',
    'title'       => 'Psychiatric Services in Mesa, AZ | Thrive Psychiatry',
    'description' => 'TMS with ExoMind, ADHD testing, medication management, psychiatric evaluations and telehealth in Mesa, AZ and across AZ & WA. Call (480) 849-9201.',
    'h1'          => 'Psychiatric Services in Mesa, AZ',
    'eyebrow'     => 'Our services',
    'intro'       => 'Personal psychiatric care that takes its time, in person at our Mesa office or by telehealth anywhere in Arizona and Washington.',
    'cards'       => 'services',
    'related'     => ['conditions', 'insurance', 'about-jennifer-anderson', 'faq'],
    'faqs'        => [
        ['Where do I start if I\'m not sure which service I need?', 'Start with a <a href="/psychiatric-evaluation">psychiatric evaluation</a>. Your first visit is a full 90 minutes, and we\'ll recommend next steps together. Or call or text (480) 849-9201 and we\'ll point you in the right direction.'],
        ['Which services are in person only?', 'ADHD evaluations, substance use evaluations and ExoMind TMS sessions happen in person at our Mesa office. Most other visits, including many follow-ups, can be done by <a href="/telehealth-psychiatry">telehealth</a> in Arizona or Washington.'],
        ['Is the TMS consultation free?', 'Yes. Your <a href="/tms-therapy">TMS consultation</a> is free, with no obligation.'],
        ['Do you accept insurance?', 'We accept Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum. See our <a href="/insurance">insurance page</a>.'],
    ],
];

ob_start(); ?>
<h2>How care at Thrive works</h2>
<p>Every service at Thrive starts the same way: by getting to know you. Your first visit is 90 minutes, not the 15 minutes many practices give you. We use that time to understand your history, your goals and what's been getting in your way, so the plan we build together fits your actual life.</p>
<p>After that, follow-ups are 30 minutes, with room for real conversation. Between visits you can text us at <?= e($practice['phone']) ?> for scheduling, questions and refills. We're open until 8pm on Mondays, Tuesdays and Thursdays, with select Saturday appointments.</p>
<h2>Treatments and services</h2>
<ul>
    <li><a href="/tms-therapy">TMS therapy with ExoMind</a>: a non-invasive, medication-free option for depression that hasn't lifted with medication alone. Consultations are free.</li>
    <li><a href="/adhd-testing">ADHD testing and treatment</a>: in-person evaluations for kids, teens and adults.</li>
    <li><a href="/medication-management">Medication management</a>: thoughtful prescribing and real follow-up.</li>
    <li><a href="/psychiatric-evaluation">Psychiatric evaluation</a>: a full 90-minute first visit.</li>
    <li><a href="/telehealth-psychiatry">Telehealth</a>: secure video visits anywhere in Arizona and Washington.</li>
</ul>
<p>Looking for help with a specific concern, like <a href="/depression-treatment">depression</a>, <a href="/anxiety-treatment">anxiety</a> or <a href="/bipolar-disorder">bipolar disorder</a>? See <a href="/conditions">all the conditions we treat</a>.</p>
<h2>Where we see patients</h2>
<p>Our office is at 3707 East Southern Avenue in <a href="/psychiatry-mesa-az">Mesa, Arizona</a>, and it's where ExoMind TMS happens. Jennifer also continues to see patients in <a href="/psychiatry-vancouver-wa">Southwest Washington</a> through in-person and telehealth visits.</p>
<?php
$page['body'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
