<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'contact',
    'type'        => 'page',
    'title'       => 'Contact & Book a Psychiatry Visit in Mesa, AZ | Thrive',
    'description' => 'Call or text (480) 849-9201 or send a quick form to book with Thrive Psychiatry & Wellness in Mesa, AZ. Telehealth across Arizona and Washington.',
    'h1'          => 'Contact Thrive Psychiatry & Wellness',
    'eyebrow'     => 'Contact & appointments',
    'intro'       => 'Text, call or send a quick form. It takes about a minute, and we\'ll get back to you the way you prefer.',
    'related'     => ['insurance', 'psychiatric-evaluation', 'psychiatry-mesa-az', 'faq'],
];

ob_start(); ?>
<h2>Reach us your way</h2>
<p><strong>Call or text:</strong> <a href="tel:<?= $practice['phone_raw'] ?>"><?= e($practice['phone']) ?></a>. Texting works for scheduling, questions, refills and quick follow-ups. Please don't text in an emergency.</p>
<p><strong>Send a form:</strong> use the <a href="#get-started">appointment request form</a> below. Leave a few details and we'll reach out by text, call or email, whichever you choose. Please don't share medical details in the form.</p>
<p><strong>Existing patients:</strong> log in to the <a href="<?= e($practice['portal']) ?>" target="_blank" rel="noopener">patient portal</a>.</p>

<h2>Mesa, Arizona office</h2>
<p><?= e($practice['mesa_addr']) ?><br><?= e($practice['mesa_city']) ?><br><a href="<?= e($practice['maps']) ?>" target="_blank" rel="noopener">Get directions on Google Maps</a></p>
<h3>Office hours</h3>
<ul>
<?php foreach ($practice['hours'] as $d => $h): ?>
    <li><strong><?= e($d) ?>:</strong> <?= e($h) ?></li>
<?php endforeach; ?>
</ul>
<p>ExoMind TMS sessions take place at the Mesa office. <a href="/psychiatry-mesa-az">More about our Mesa location</a>.</p>

<h2>Vancouver, Washington</h2>
<p>Jennifer continues to see patients in Southwest Washington through in-person and telehealth visits. Call or text to arrange a Vancouver appointment. <a href="/psychiatry-vancouver-wa">More about care in Vancouver, WA</a>.</p>

<h2>Telehealth</h2>
<p>Many visits can be done by secure video anywhere in Arizona or Washington. ADHD and substance use evaluations need to be in person. <a href="/telehealth-psychiatry">How telehealth works</a>.</p>

<h2>What happens after you reach out</h2>
<ol>
    <li><strong>We reach out.</strong> We'll text, call or email you, whichever you chose, to answer questions and check your insurance.</li>
    <li><strong>We book your first visit.</strong> In person in Mesa or by telehealth anywhere in Arizona or Washington.</li>
    <li><strong>Your 90-minute visit.</strong> We take the time to understand your story and goals, then build a plan together.</li>
</ol>

<h2>In a crisis?</h2>
<p>Our office is not an emergency service. If you're in immediate danger, call 911. For a mental health crisis, call or text 988 any time, or see our <a href="/crisis">crisis resources</a>.</p>
<?php
$page['body'] = ob_get_clean();

ob_start();
require __DIR__ . '/inc/contact-form.php'; ?>
<section class="py-14 lg:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <h2 class="font-display text-3xl font-semibold tracking-tight text-grape-900 sm:text-4xl">Find our Mesa office</h2>
        <div class="mt-8">
            <div data-consent-placeholder class="flex h-80 flex-col items-center justify-center gap-3 rounded-[2rem] bg-white px-6 text-center text-ink/70 ring-1 ring-grape-100">
                <p class="text-sm">The map is provided by Google and may set cookies.</p>
                <button type="button" data-cookie-choice="accepted" class="rounded-full bg-grape-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-grape-700">Accept cookies &amp; show map</button>
            </div>
            <iframe data-consent-src="<?= e($practice['maps_embed']) ?>" hidden title="Map of Thrive Psychiatry & Wellness in Mesa, AZ" class="h-80 w-full rounded-[2rem] border-0" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
    </div>
</section>
<?php
$page['extra'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
