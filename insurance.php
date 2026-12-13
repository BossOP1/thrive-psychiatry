<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'insurance',
    'type'        => 'page',
    'title'       => 'Insurance for Psychiatry in Mesa, AZ | Thrive Psychiatry',
    'description' => 'We accept Aetna, BCBS, Cigna, Curative, Humana, Medicare, Moda, Tricare and UHC/Optum. Text (480) 849-9201 and we\'ll check your benefits first.',
    'h1'          => 'Insurance We Accept',
    'eyebrow'     => 'Insurance & benefits',
    'intro'       => 'We accept most major plans, and we\'re happy to check your benefits before your first visit. Just text us your plan.',
    'related'     => ['psychiatric-evaluation', 'tms-therapy', 'does-insurance-cover-tms', 'medication-management', 'faq'],
    'faqs'        => [
        ['Do you take my insurance?', 'We accept Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum. Not sure about your plan? Text us at (480) 849-9201 and we\'ll check for you.'],
        ['Is TMS covered by insurance?', 'Many plans cover TMS for depression when certain criteria are met, and most require prior authorization first. Coverage depends on your plan. We\'ll talk it through at your free consultation. Read more in <a href="/does-insurance-cover-tms">Does insurance cover TMS therapy?</a>'],
        ['Does insurance cover telehealth visits?', 'Many plans cover video visits the same way they cover office visits, but it depends on your plan. We\'ll check when we verify your benefits.'],
        ['What if my plan isn\'t on the list?', 'Text or call us anyway. We can tell you what your options are before you book anything.'],
        ['What should I bring to my first visit?', 'Your insurance card, a photo ID and a list of your current medications and supplements.'],
    ],
];

ob_start(); ?>
<h2>Plans we accept</h2>
<p>Thrive Psychiatry &amp; Wellness accepts these insurance plans:</p>
<ul>
<?php foreach ($insurers as $ins): ?>
    <li><?= e($ins) ?></li>
<?php endforeach; ?>
</ul>
<p>Insurance plans change often, and two plans from the same company can work very differently. The plan name on your card matters, so the easiest thing is to send it to us. Text your plan name to <?= e($practice['phone']) ?>, or tell us the plan name when you <a href="/contact">request an appointment</a>, and we'll check your benefits for you.</p>

<h2>How we check your benefits</h2>
<p>Before your first visit, we can look at what your plan covers for psychiatric care. That usually includes:</p>
<ul>
    <li>Whether we accept your specific plan</li>
    <li>Your copay or coinsurance for an evaluation and for follow-up visits</li>
    <li>Whether you have a deductible to meet first</li>
    <li>Whether telehealth visits are covered the same way as office visits</li>
    <li>Whether a referral or prior authorization is needed</li>
</ul>
<p>If anything looks unclear, we'll tell you before you book, so there are no surprises.</p>

<h2>Insurance and TMS therapy</h2>
<p><a href="/tms-therapy">TMS with ExoMind</a> is usually handled differently from office visits. Most plans that cover TMS for depression ask for prior authorization first. Plans often look at things like your diagnosis and the antidepressants you've already tried. Every plan sets its own rules, so we can't promise coverage before we check.</p>
<p>The good news is that your TMS consultation is free. We'll go over your history, explain how ExoMind works and talk through what your plan is likely to need. You can read more in our article <a href="/does-insurance-cover-tms">Does insurance cover TMS therapy?</a></p>

<h2>Medicare and Tricare</h2>
<p>We accept Medicare and Tricare. If you have a Medicare Advantage plan or a supplement, tell us the plan name, since those can have their own rules. Military families with Tricare can text us the plan details and we'll check what applies.</p>

<h2>What a visit includes</h2>
<p>Whatever your plan, the way we care for you is the same. Your first visit is a full 90 minutes, so we understand your whole story before we make any recommendations. Follow-ups are 30 minutes. Between visits you can text us for scheduling, questions and refills. See our <a href="/services">services</a> and the <a href="/conditions">conditions we treat</a>.</p>

<h2>Questions about a bill</h2>
<p>Existing patients can log in to our <a href="<?= e($practice['portal']) ?>" target="_blank" rel="noopener">patient portal</a>. If you have a question about a bill, call or text the office at <?= e($practice['phone']) ?>.</p>
<?php
$page['body'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
