<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'faq',
    'type'        => 'page',
    'title'       => 'Psychiatry FAQ: Visits, TMS, Insurance | Thrive, Mesa AZ',
    'description' => 'Answers about first visits, telehealth, ExoMind TMS, insurance, texting and evening hours at Thrive Psychiatry & Wellness in Mesa, AZ. Call (480) 849-9201.',
    'h1'          => 'Frequently Asked Questions',
    'eyebrow'     => 'FAQ',
    'intro'       => 'Quick answers about appointments, telehealth, TMS, insurance and what to expect. Don\'t see your question? Text us, we\'re quick.',
    'related'     => ['psychiatric-evaluation', 'insurance', 'telehealth-psychiatry', 'tms-therapy', 'contact'],
    'faqs'        => [
        ['Are you accepting new patients?', 'Yes. We\'re accepting new patients in Arizona and Washington, in person and by telehealth. Call or text (480) 849-9201 or <a href="/contact">send a quick form</a>.'],
        ['Do you take my insurance?', 'We accept Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum. Not sure about your plan? Text us and we\'ll check for you. More on our <a href="/insurance">insurance page</a>.'],
        ['Why is the first appointment 90 minutes?', 'Because you deserve to be heard. A longer first visit lets us understand your history, your goals and what\'s getting in your way, so your plan is actually built around you. Learn more about our <a href="/psychiatric-evaluation">psychiatric evaluation</a>.'],
        ['How long are follow-up visits?', 'Follow-ups are 30 minutes, so every visit leaves room for real conversation.'],
        ['Can I be seen by telehealth?', 'Many visits can be done by secure video in Arizona and Washington. ADHD and substance use evaluations need to be in person, and follow-ups can usually be done by telehealth. See <a href="/telehealth-psychiatry">telehealth</a>.'],
        ['Is the TMS consultation really free?', 'Yes. Your TMS consultation is free, with no obligation. We\'ll talk through your history, explain how ExoMind works, and help you decide if it\'s a good fit. Read about <a href="/tms-therapy">TMS with ExoMind</a>.'],
        ['Who is TMS for?', 'TMS is a non-invasive, medication-free treatment for depression that hasn\'t lifted with medication alone. Not sure if that\'s you? Book a free consultation and we\'ll talk it through.'],
        ['Do you see children and teens?', 'Yes. We see kids, teens and adults, including in-person <a href="/adhd-testing">ADHD evaluations</a> for children.'],
        ['Can I really text you?', 'Yes. Text (480) 849-9201 for scheduling, questions and quick follow-ups. Please don\'t text in an emergency. Call or text 988 instead.'],
        ['Do you have evening or weekend appointments?', 'Yes. We\'re open until 8pm on Mondays, Tuesdays and Thursdays, and offer select Saturday appointments, so care fits around work, school and family.'],
        ['Where is your office?', 'Our office is at 3707 East Southern Ave. #1096, Mesa, AZ 85206. See <a href="/psychiatry-mesa-az">our Mesa location</a> for hours and directions. Jennifer also sees patients in <a href="/psychiatry-vancouver-wa">Southwest Washington</a>.'],
        ['Is Jennifer a psychiatrist?', 'Jennifer Anderson is a psychiatric nurse practitioner (PMHNP). She evaluates, diagnoses and treats mental health conditions, including prescribing medication. Read <a href="/about-jennifer-anderson">about Jennifer</a> or our article on <a href="/psychiatric-nurse-practitioner-vs-psychiatrist">nurse practitioners vs. psychiatrists</a>.'],
        ['What should I do in a mental health crisis?', 'If you or someone else is in immediate danger, call 911 or go to the nearest emergency room. For a mental health crisis, call or text 988 any time. In Arizona you can also call 1-844-534-HOPE (4673), and in Southwest Washington call 1-800-626-8137. Our office can\'t respond to emergencies. See our <a href="/crisis">crisis resources</a>.'],
    ],
];

ob_start(); ?>
<h2>Getting started at Thrive</h2>
<p>Getting started takes about a minute. Text or call us at <?= e($practice['phone']) ?>, or <a href="/contact">send a quick form</a>. No phone tag: we'll get back to you the way you prefer, answer your questions and check your insurance.</p>
<p>Next, we book your first visit, either in person at our Mesa office or by video anywhere in Arizona or Washington. That first visit is a full 90 minutes. We get to know you, your history and what you want from life, without watching the clock.</p>
<p>Then we build a plan with you. That might be <a href="/medication-management">medication management</a>, <a href="/tms-therapy">ExoMind TMS</a> or both, with 30-minute follow-ups and texting in between visits.</p>
<h2>Before your first visit</h2>
<ul>
    <li>Have your insurance card and a photo ID handy.</li>
    <li>Make a list of the medications and supplements you take, including doses if you know them.</li>
    <li>Think about what you'd most like to be different. There are no wrong answers.</li>
    <li>For a child or teen, a parent or guardian should come along.</li>
</ul>
<p>Have a question that isn't answered here? Text us. We reply fast.</p>
<?php
$page['body'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
