<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'medication-management',
    'type'        => 'service',
    'title'       => 'Psychiatric Medication Management in Mesa, AZ | Thrive',
    'description' => 'Psychiatric medication management in Mesa, AZ: 30-minute follow-ups, texting between visits and adjustments made with you. Call (480) 849-9201.',
    'h1'          => 'Psychiatric Medication Management in Mesa, AZ',
    'eyebrow'     => 'Medication management',
    'intro'       => 'Thoughtful prescribing, real follow-up and decisions made with you. Not a quick prescription and a goodbye.',
    'about'       => ['@type' => 'MedicalTherapy', 'name' => 'Psychiatric medication management'],
    'review'      => 'jennifer',
    'related'     => ['psychiatric-evaluation', 'depression-treatment', 'telehealth-psychiatry', 'tms-therapy', 'anxiety-treatment'],
    'faqs'        => [
        ['How long are medication follow-up visits?', 'Follow-ups are 30 minutes, long enough to talk through how you are feeling, what side effects you\'ve noticed and whether the plan still fits your goals.'],
        ['Can I text you between visits?', 'Yes. You can text ' . $practice['phone'] . ' for scheduling, questions, refills and quick follow-ups. Texting is never for emergencies.'],
        ['Can follow-ups be done by telehealth?', 'Usually, yes. Most follow-up visits can be done by secure video anywhere in Arizona and Washington. See <a href="/telehealth-psychiatry">telehealth psychiatry</a>.'],
        ['What if my medication isn\'t working or I have side effects?', 'Tell us. Changes to the dose, timing or medication are made together, and we explain the options and what to expect. Please don\'t stop a medication suddenly on your own, because some are unsafe to stop abruptly.'],
        ['Do I need an evaluation first?', 'If you are new to Thrive, yes. Your first visit is a 90-minute <a href="/psychiatric-evaluation">psychiatric evaluation</a>, so we understand your whole picture before we prescribe anything.'],
        ['Do you take insurance?', 'We accept Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum. Text us your plan and we\'ll check. See our <a href="/insurance">insurance page</a>.'],
    ],
];

ob_start(); ?>
<h2>What medication management means here</h2>
<p>Medication management is the ongoing care around a psychiatric medication: choosing it, starting it, checking how it's working and changing it when needed. Done well, it's a conversation that continues over time. Done badly, it's a 10-minute visit every few months where nobody asks how you actually feel.</p>
<p>We aim for the first kind. Jennifer Anderson, PMHNP, started Thrive because she believes people deserve more than a quick appointment and a prescription. We take time to understand your story, your goals and what's in the way, and then we make decisions with you, not for you.</p>

<h2>Thoughtful prescribing</h2>
<p>Medication is a tool, not the whole plan. Before we recommend one, we want to know:</p>
<ul>
    <li>What you're struggling with, and what you want to be different</li>
    <li>What you've tried before, and what happened</li>
    <li>Your health history, other medications and supplements</li>
    <li>Your sleep, stress, routines and what's going on in your life</li>
    <li>How you feel about taking medication at all</li>
</ul>
<p>Some people are glad to start one. Others are nervous, and that's reasonable. We explain what a medication is for, how long it may take to work, what side effects to watch for and what the alternatives are. You decide what you're comfortable with. Sometimes the best plan includes a medication, sometimes it doesn't, and sometimes it starts with an <a href="/psychiatric-evaluation">evaluation</a> to figure out what's really going on.</p>
<p>One of our patients wrote that Jennifer's ability to figure out which medications will make a positive difference is worth seeing her for. We're careful with that kind of praise, because every person is different and no one can promise how a medication will work for you. What we can promise is that we'll pay attention.</p>

<h2>30-minute follow-ups</h2>
<p>A medication rarely works perfectly on the first try. That's normal, and it's why follow-up matters. Our follow-up visits are 30 minutes, which leaves room to ask:</p>
<ul>
    <li>Is it helping? What has changed, even a little?</li>
    <li>Are there side effects, and are they getting better or worse?</li>
    <li>Is the dose right, or does it need adjusting?</li>
    <li>Is it time to try something different, add something, or stop?</li>
    <li>Is there something else, like sleep, anxiety or ADHD, that needs attention?</li>
</ul>
<p>Most follow-ups can be done by <a href="/telehealth-psychiatry">telehealth</a>, so you can be seen from home anywhere in Arizona or Washington without taking half a day off.</p>

<h2>Text us between visits</h2>
<p>Questions don't wait for your next appointment. If a side effect worries you, a refill is running low or you need to move a visit, text us at <?= e($practice['phone']) ?>. We use texting for scheduling, questions, refills and quick follow-ups, and we answer when you reach out. Please don't text in an emergency. For that, call 988 or 911, or see our <a href="/crisis">crisis page</a>.</p>

<h2>Adjusting together</h2>
<p>If something isn't working, we change the plan. That might mean a different dose, a different medication, adding another treatment or taking one away. We talk through each choice and the reasons for it.</p>
<p>Please don't stop a medication suddenly on your own. Some medications can cause withdrawal symptoms or bring symptoms back if stopped abruptly, and the safe way down is a plan you make with your prescriber.</p>
<p>If you've tried several antidepressants and still don't feel like yourself, there may be other options. <a href="/tms-therapy">TMS therapy with ExoMind</a> is a medication-free treatment that is FDA-cleared for depression in adults who haven't had enough relief from antidepressants. Our article on <a href="/signs-your-antidepressant-is-not-working">signs your antidepressant isn't working</a> can help you decide whether it's time to talk about a change.</p>

<h2>Questions we hear about medication</h2>
<p>Starting a psychiatric medication brings up real questions, and you should get real answers. People often ask us how long a medication takes to work, whether they'll feel different or numb, what happens if they miss a dose and how long they'll be on it. The honest answer to most of these is "it depends on you and the medication," and we'll go through your specific situation.</p>
<p>Some medications need blood work or check-ins on things like weight and blood pressure. We'll tell you what monitoring is recommended for yours. Pregnancy, breastfeeding, other health conditions and other prescriptions all affect which choices are safest, so tell us about those up front.</p>

<h2>What we help with</h2>
<p>Medication management at Thrive covers many conditions, including <a href="/depression-treatment">depression</a>, <a href="/anxiety-treatment">anxiety</a>, <a href="/bipolar-disorder">bipolar disorder</a>, <a href="/adhd-testing">ADHD</a>, <a href="/insomnia">insomnia</a> and <a href="/schizophrenia">schizophrenia</a>. If you're already taking medication from another prescriber and want a fresh set of eyes, you're welcome to ask about transferring care.</p>

<h2>Who it's for</h2>
<p>Medication management is for new patients starting treatment, for people who want a second look at the medication they're on and for patients who are doing well and need steady, reliable follow-up. Children, teens and adults are all welcome, and Jennifer has a deep passion for working with kids and teens and their families.</p>

<h2>What to bring to your visit</h2>
<ul>
    <li>A list of every medication and supplement you take, with doses if you have them</li>
    <li>Names of medications you've tried before, and what happened with each</li>
    <li>Notes on side effects, sleep, appetite and mood since your last visit</li>
    <li>Your questions, written down so you don't forget them</li>
    <li>Your insurance card, or just text us your plan ahead of time</li>
</ul>

<h2>Getting started in Mesa</h2>
<p>New patients begin with a 90-minute first visit at our Mesa office, 3707 East Southern Avenue #1096, within reach of Gilbert, Chandler, Queen Creek and Apache Junction. After that, most follow-ups can be done by video or in person, whichever suits you. We accept Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum, and if you're unsure about your plan we'll check it for you.</p>
<p>Call or text <?= e($practice['phone']) ?> to book.</p>
<?php
$page['body'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
