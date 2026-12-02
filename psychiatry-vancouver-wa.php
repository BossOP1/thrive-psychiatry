<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'psychiatry-vancouver-wa',
    'type'        => 'location',
    'title'       => 'Psychiatry in Vancouver, WA & Southwest Washington | Thrive',
    'description' => 'Psychiatric care in Southwest Washington with Jennifer Anderson, PMHNP, in person and by telehealth across WA. Call or text (480) 849-9201 to arrange.',
    'h1'          => 'Psychiatry in Vancouver, WA and Southwest Washington',
    'eyebrow'     => 'Washington',
    'intro'       => 'Jennifer Anderson, PMHNP, continues to see patients in Southwest Washington through in-person and telehealth visits.',
    'related'     => ['telehealth-psychiatry', 'psychiatric-evaluation', 'medication-management', 'about-jennifer-anderson', 'psychiatry-mesa-az'],
    'faqs'        => [
        ['Do you see patients in Vancouver, WA?', 'Yes. Jennifer continues to see patients in Southwest Washington through in-person and telehealth visits. Call or text (480) 849-9201 to arrange a visit.'],
        ['What is the Vancouver office address?', 'We do not publish an address for Washington visits. Call or text us and we will arrange where and when to meet if you need an in-person visit.'],
        ['Can I be seen by telehealth anywhere in Washington?', 'Yes, if you are in Washington at the time of your visit. Many visits can be done by secure video, and follow-ups can usually be done by video.'],
        ['Is TMS available in Washington?', 'No. ExoMind TMS is available only at our Mesa, AZ office, where treatment is delivered in person.'],
        ['Do you take my insurance?', 'We accept Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum. Text us your plan and we will check. See our <a href="/insurance">insurance page</a>.'],
    ],
];

ob_start(); ?>
<h2>Care in Southwest Washington</h2>
<p>Thrive Psychiatry &amp; Wellness is based in Mesa, Arizona, and our founder, Jennifer Anderson, PMHNP, a psychiatric nurse practitioner, continues to see patients in Southwest Washington through in-person and telehealth visits.</p>
<p>If you are in or near Vancouver, WA, you do not need to travel to Arizona to start. Call or text <?= e($practice['phone']) ?> and tell us you are in Washington. We will talk through what you need and set up the right kind of visit.</p>

<h2>How to arrange a visit</h2>
<p>We do not publish an address for Washington appointments. Instead, we arrange in-person visits directly with you. Call or text <?= e($practice['phone']) ?> and we will work out the details together. Many people find that video is the easiest way to begin.</p>
<ol>
    <li>Call or text us and let us know you are in Washington.</li>
    <li>Tell us what you are hoping to get help with. A few words is enough.</li>
    <li>We will check your insurance and talk through whether an in-person or video visit fits best.</li>
    <li>We will book a time. Your first visit is 90 minutes, and follow-ups are 30 minutes.</li>
</ol>

<h2>What can be done by telehealth from Washington</h2>
<p>We see people by secure video anywhere in Washington, as long as you are in the state at the time of the visit. Telehealth can include:</p>
<ul>
    <li>A <a href="/psychiatric-evaluation">psychiatric evaluation</a>, a full 90-minute first visit</li>
    <li><a href="/medication-management">Medication management</a> and 30-minute follow-ups</li>
    <li>Care for <a href="/depression-treatment">depression</a>, <a href="/anxiety-treatment">anxiety</a>, <a href="/bipolar-disorder">bipolar disorder</a>, <a href="/insomnia">insomnia</a> and other mood and thinking concerns</li>
    <li>Follow-up visits after an in-person evaluation</li>
</ul>
<p>You can also text the office at <?= e($practice['phone']) ?> between visits with questions, refills and scheduling. Learn more about <a href="/telehealth-psychiatry">how telehealth psychiatry works</a>.</p>

<h2>What needs to be in person</h2>
<p>ADHD evaluations and substance use evaluations must be done in person. If you are in Washington and need one of these, call or text us and we will talk about how to arrange it. Read about <a href="/adhd-testing">ADHD testing</a> and <a href="/substance-use-disorder">substance use treatment</a>.</p>
<p>ExoMind TMS is available only at our Mesa, AZ office. If treatment-resistant depression is your concern and you are interested in TMS, you would need to travel to Mesa for sessions. We offer a free, no-obligation consultation to talk through your history and whether it is a fit. See <a href="/tms-therapy">TMS therapy</a> and the <a href="/psychiatry-mesa-az">Mesa office</a>.</p>

<h2>How Jennifer works</h2>
<p>Jennifer spent 22 years as a junior high and high school teacher, in general and special education, before becoming a nurse practitioner. She has a deep passion for working with children and adolescents, and she sees adults as well. Her view is that people deserve more than a quick appointment and a prescription. We take the time to understand you, we answer when you reach out, and we make decisions with you, not for you. Read more <a href="/about-jennifer-anderson">about Jennifer</a>.</p>

<h2>Why we offer care in two states</h2>
<p>Jennifer built Thrive in Arizona, and she did not want to leave her Washington patients without care. By continuing to see patients in Southwest Washington through in-person and telehealth visits, she can offer the same unhurried care in both places. The first visit is a full 90 minutes, and follow-ups are 30 minutes, whether you are in Mesa or Washington.</p>
<p>That also means you can have continuity if your life takes you between the two states. Talk to us about how to plan visits if you spend time in both.</p>

<h2>Common reasons people reach out from Washington</h2>
<p>People get in touch about <a href="/depression-treatment">depression</a>, <a href="/anxiety-treatment">anxiety</a>, trouble focusing, sleep problems, mood swings and a general sense that something is wrong. Many are looking for a provider who has time to listen, or for a second look at a medication that is not working the way they hoped. Others are parents who want help for a child or teen. You do not need a diagnosis to call. If you are not sure whether we can help, ask us.</p>

<h2>Insurance</h2>
<p>We accept Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum. If you are not sure whether your plan works for care in Washington, text us and we will check. See our <a href="/insurance">insurance page</a>.</p>

<h2>Questions to bring when you call</h2>
<p>You do not need to have it all figured out. It helps to know what part of Washington you are in, whether you prefer video or an in-person visit, what insurance you have, and what you would like help with. If you are not sure about any of these, call anyway and we will sort it out together.</p>

<h2>If you need help right now</h2>
<p>Thrive is not a crisis service. If you are in immediate danger, call 911. For emotional distress or thoughts of suicide, call or text 988. In Southwest Washington you can also call the Southwest Washington Crisis Line at 1-800-626-8137. More resources are on our <a href="/crisis">crisis resources</a> page.</p>

<h2>Start with a call or text</h2>
<p>Call or text <?= e($practice['phone']) ?> to arrange a visit in Southwest Washington. Texting is for scheduling, questions and refills, never for emergencies.</p>
<?php
$page['body'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
