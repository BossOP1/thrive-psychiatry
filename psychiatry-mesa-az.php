<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'psychiatry-mesa-az',
    'type'        => 'location',
    'title'       => 'Psychiatry in Mesa, AZ: Thrive Psychiatry & Wellness',
    'description' => 'Psychiatric care in Mesa, AZ: 90-minute first visits, medication management, ADHD evaluations and ExoMind TMS. Call or text (480) 849-9201 to book.',
    'h1'          => 'Psychiatry in Mesa, AZ',
    'eyebrow'     => 'Mesa office',
    'intro'       => 'Psychiatric care on East Southern Avenue in Mesa, with longer visits, real follow-up and ExoMind TMS in the same office.',
    'review'      => 'scott',
    'related'     => ['psychiatric-evaluation', 'tms-therapy', 'adhd-testing', 'medication-management', 'telehealth-psychiatry'],
    'faqs'        => [
        ['Where is the Mesa office?', 'Thrive Psychiatry & Wellness is at 3707 East Southern Ave. #1096, Mesa, AZ 85206.'],
        ['What are your hours?', 'Monday, Tuesday and Thursday 9am to 8pm. Wednesday and Friday 9am to 5pm. Select Saturdays. Closed Sunday.'],
        ['Do you see people from Gilbert, Chandler, Queen Creek or Apache Junction?', 'Yes. Our Mesa office serves the East Valley, and many visits can be done by secure video if you would rather not drive. Call or text (480) 849-9201 to book.'],
        ['Is TMS available at the Mesa office?', 'Yes. ExoMind TMS is available in person at our Mesa office. Start with a free, no-obligation <a href="/tms-therapy">TMS consultation</a>.'],
        ['Can I be seen if I do not live in Mesa?', 'If you live in Arizona or Washington, you may be able to be seen by video. ADHD evaluations, substance use evaluations and TMS must be in person at the Mesa office. See <a href="/telehealth-psychiatry">telehealth psychiatry</a>.'],
        ['Do you take my insurance?', 'We accept Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum. Not sure about your plan? Text us and we will check for you.'],
    ],
];

ob_start(); ?>
<h2>Psychiatric care in Mesa with more time</h2>
<p>Thrive Psychiatry &amp; Wellness is a psychiatric practice in Mesa, Arizona, led by Jennifer Anderson, PMHNP, a psychiatric nurse practitioner. We built it around a simple belief: people deserve more than a quick appointment and a prescription.</p>
<p>Your first visit is 90 minutes, while most practices give you about 15. Follow-ups are 30 minutes. We take the time to understand you, we answer when you reach out, and we make decisions with you, not for you.</p>

<h2>Find us</h2>
<p><strong>Thrive Psychiatry &amp; Wellness</strong><br>3707 East Southern Ave. #1096<br>Mesa, AZ 85206<br>Phone and text: <?= e($practice['phone']) ?></p>
<p>Our office is on East Southern Avenue in Mesa. People in the East Valley, including Gilbert, Chandler, Queen Creek and Apache Junction, are within reach of the Mesa office. Use the map below for directions from where you are. If you have trouble finding the suite, call or text and we will help.</p>

<h2>Office hours</h2>
<ul>
    <li>Monday, Tuesday, Thursday: 9am to 8pm</li>
    <li>Wednesday, Friday: 9am to 5pm</li>
    <li>Saturday: select Saturdays</li>
    <li>Sunday: closed</li>
</ul>
<p>Evening hours until 8pm on three weekdays make it easier to come after work or school. Call or text to find a time. Text is also the best way to ask a quick question, request a refill or schedule between visits. Please never text in an emergency.</p>

<h2>What we offer in Mesa</h2>
<ul>
    <li><strong><a href="/psychiatric-evaluation">Psychiatric evaluations.</a></strong> A full 90-minute first visit to understand your whole story.</li>
    <li><strong><a href="/medication-management">Medication management.</a></strong> Thoughtful prescribing, 30-minute follow-ups and texting between visits.</li>
    <li><strong><a href="/tms-therapy">TMS with ExoMind.</a></strong> Medication-free treatment for depression that has not lifted with medication alone. It is non-invasive, and you can drive yourself home and return to your day after each session. We offer a free, no-obligation consultation.</li>
    <li><strong><a href="/adhd-testing">ADHD evaluations and treatment</a></strong> for children, teens and adults, done in person.</li>
    <li><strong>Depression, anxiety and mood disorders,</strong> including <a href="/depression-treatment">depression</a>, <a href="/anxiety-treatment">anxiety</a> and <a href="/bipolar-disorder">bipolar disorder</a>.</li>
    <li><strong>Other concerns,</strong> including <a href="/insomnia">insomnia</a>, <a href="/brain-fog">brain fog</a>, <a href="/cognitive-decline">cognitive decline</a>, <a href="/anger-management">anger and irritability</a>, <a href="/schizophrenia">schizophrenia</a> and <a href="/substance-use-disorder">substance use</a>.</li>
</ul>

<h2>Who we see</h2>
<p>We see children, teens and adults. Jennifer spent 22 years as a junior high and high school teacher, in general and special education, before becoming a nurse practitioner, and she has a deep passion for working with children and adolescents. For younger patients, a parent or guardian comes to the visit.</p>
<p>You do not need a diagnosis or a referral story to call. If something has changed in your mood, focus, sleep or worry, that is enough reason to ask. Learn more <a href="/about-jennifer-anderson">about Jennifer</a>.</p>

<h2>In person or by video</h2>
<p>If the drive is the obstacle, you do not have to give up on care. Many visits can be done by secure video anywhere in Arizona and Washington, including from your home in the East Valley. Follow-ups after your first visit can usually be done by video.</p>
<p>Some care must happen at the Mesa office: ADHD evaluations, substance use evaluations and TMS. If one of those is what you need, your first step is to come in. See <a href="/telehealth-psychiatry">telehealth psychiatry</a> for details.</p>

<h2>What to expect at your first visit</h2>
<p>Your first appointment is 90 minutes. We will ask about what brought you in, your history, your health, your sleep, your family and your goals, and we will leave time for your questions. Jennifer will share what she thinks is going on and what your options are. You will leave with a plan you helped shape. Read more about the <a href="/psychiatric-evaluation">psychiatric evaluation</a>.</p>
<p>Bring your insurance card, a list of current medications and supplements, and any past evaluations or records. For children and teens, a parent or guardian comes to the visit.</p>

<h2>Serving the East Valley</h2>
<p>Mesa sits in the middle of the East Valley, and our office is open to anyone in the area, including people in Gilbert, Chandler, Queen Creek and Apache Junction. We also see people from other parts of Arizona by telehealth. If you are not sure whether to come in or use video, call or text and we will help you decide.</p>

<h2>Insurance</h2>
<p>We accept Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum. If you are not sure about your plan, text us and we will check for you. Coverage for any given service depends on your plan. See our <a href="/insurance">insurance page</a>.</p>

<h2>Care that continues after the first visit</h2>
<p>Starting care is only part of it. At Thrive, follow-up visits are 30 minutes, so there is room to talk about how things are going, what is helping and what is not. If something changes between visits, text us. We answer when you reach out, and we adjust your plan together. Medication, if it is part of your care, is reviewed with you each step of the way, and you can ask to slow down, change course or stop at any time.</p>
<p>If depression has not lifted with medication alone, we can also talk about ExoMind TMS, which is a different kind of treatment offered here in the same office. TMS can have side effects, most commonly scalp discomfort or a headache, and it is not right for everyone. A free consultation is the place to find out more.</p>

<h2>If you are in crisis</h2>
<p>Thrive is not a crisis service. If you are in immediate danger, call 911. For emotional distress or thoughts of suicide, call or text 988. In Arizona you can also reach the Statewide Crisis Line at 1-844-534-HOPE (4673). More information is on our <a href="/crisis">crisis resources</a> page.</p>

<h2>Book a visit in Mesa</h2>
<p>Call or text <?= e($practice['phone']) ?> and we will find a time. Our patient portal is also available. If you are in Southwest Washington, see <a href="/psychiatry-vancouver-wa">care in Vancouver, WA</a>.</p>
<?php
$page['body'] = ob_get_clean();

ob_start(); ?>
<section class="py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <h2 class="font-display text-3xl font-semibold tracking-tight text-grape-900">Map and directions</h2>
        <div class="mt-6">
            <div data-consent-placeholder class="flex h-80 flex-col items-center justify-center gap-3 rounded-[2rem] bg-white px-6 text-center text-ink/70 ring-1 ring-grape-100">
                <p class="text-sm">The map is provided by Google and may set cookies.</p>
                <button type="button" data-cookie-choice="accepted" class="rounded-full bg-grape-700 px-4 py-2 text-sm font-bold text-white transition hover:bg-grape-900">Accept cookies &amp; show map</button>
            </div>
            <iframe data-consent-src="<?= e($practice['maps_embed']) ?>" hidden title="Map of Thrive Psychiatry & Wellness in Mesa, AZ" class="h-80 w-full rounded-[2rem] border-0" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
    </div>
</section>
<?php
$page['extra'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
