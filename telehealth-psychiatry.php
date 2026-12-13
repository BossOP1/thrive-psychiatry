<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'telehealth-psychiatry',
    'type'        => 'service',
    'title'       => 'Telehealth Psychiatry in Arizona & Washington | Thrive',
    'description' => 'Online psychiatric care by secure video anywhere in Arizona and Washington, with a nurse practitioner who answers your texts. Call (480) 849-9201.',
    'h1'          => 'Telehealth Psychiatry in Arizona & Washington',
    'eyebrow'     => 'Telehealth',
    'intro'       => 'Online psychiatric care by secure video, anywhere in Arizona or Washington, with the same time and attention you would get in the office.',
    'about'       => ['@type' => 'MedicalTherapy', 'name' => 'Telepsychiatry'],
    'related'     => ['psychiatric-evaluation', 'medication-management', 'adhd-testing', 'psychiatry-vancouver-wa', 'psychiatry-mesa-az'],
    'faqs'        => [
        ['Who can have a telehealth visit?', 'If you are located in Arizona or Washington at the time of the visit, you may be able to be seen by video. Text us at (480) 849-9201 and we will confirm what works for you.'],
        ['Is the video platform private?', 'Yes. Visits are done by secure video, and we will tell you how to join before your appointment. Find a quiet, private spot where you can talk freely.'],
        ['Can I get an ADHD or substance use evaluation by telehealth?', 'No. Both of these evaluations must be done in person at our Mesa office. After the evaluation, follow-up visits can usually be done by video.'],
        ['Is TMS available by telehealth?', 'No. TMS with ExoMind is delivered in person at our Mesa office. You can talk with us about whether it is a fit at a free, no-obligation <a href="/tms-therapy">TMS consultation</a>.'],
        ['Does insurance cover telehealth visits?', 'We accept Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum. Coverage for video visits depends on your plan, so text us your plan and we will check. See our <a href="/insurance">insurance page</a>.'],
        ['Can I text between visits?', 'Yes. Text (480) 849-9201 for scheduling, questions, refills and quick follow-ups. Texting is never for emergencies.'],
    ],
];

ob_start(); ?>
<h2>Psychiatric care from your own home</h2>
<p>Getting to an appointment is hard when you are already struggling. Traffic, a work schedule, a sick child or a long drive can be enough to push care off for another month. Telepsychiatry takes that obstacle away. You meet with Jennifer Anderson, PMHNP, a psychiatric nurse practitioner, by secure video from wherever you are in Arizona or Washington.</p>
<p>The visit is the same kind of visit you would have in the office. Your first appointment is 90 minutes, follow-ups are 30 minutes, and every decision is made with you. The only difference is where you are sitting.</p>

<h2>Who can be seen by video</h2>
<p>We see people by telehealth anywhere in Arizona and Washington. That includes the East Valley around our Mesa office, such as Gilbert, Chandler, Queen Creek and Apache Junction, as well as people farther away in Arizona. It also includes Southwest Washington, where Jennifer continues to see patients. You need to be physically in Arizona or Washington at the time of your visit.</p>
<p>Telehealth works well for:</p>
<ul>
    <li><strong>New patients</strong> who want a <a href="/psychiatric-evaluation">psychiatric evaluation</a> without an office visit, for conditions where a video evaluation is appropriate</li>
    <li><strong>Follow-up visits</strong> after you have started a treatment plan, including <a href="/medication-management">medication management</a></li>
    <li><strong>Parents and caregivers</strong> who do not want to pull a child out of school or arrange childcare</li>
    <li><strong>People with demanding jobs</strong> who can step away for 30 minutes but not for half a day</li>
    <li><strong>Anyone who feels more comfortable</strong> talking from home</li>
</ul>

<h2>What is done in person only</h2>
<p>Some care cannot be done through a screen. At Thrive, three things are in person at our Mesa office:</p>
<ul>
    <li><strong>ADHD evaluations</strong> for children, teens and adults. See <a href="/adhd-testing">ADHD testing</a>.</li>
    <li><strong>Substance use evaluations.</strong> See <a href="/substance-use-disorder">substance use treatment</a>.</li>
    <li><strong>TMS with ExoMind.</strong> The treatment is delivered in the office. See <a href="/tms-therapy">TMS therapy</a>.</li>
</ul>
<p>After an in-person evaluation, follow-up visits can usually move to video, which saves you the trip.</p>

<h2>How a video visit works</h2>
<ol>
    <li><strong>Call or text to book.</strong> Reach us at <?= e($practice['phone']) ?>. Tell us you would like a telehealth visit and we will find a time.</li>
    <li><strong>Confirm your location and plan.</strong> We will check that you will be in Arizona or Washington for the visit and look into your insurance.</li>
    <li><strong>Get your link.</strong> Before the appointment you will receive instructions to join by secure video from a phone, tablet or computer.</li>
    <li><strong>Find a private spot.</strong> A quiet room with a good connection is all you need. If you cannot talk freely at home, tell us and we will work out a better plan.</li>
    <li><strong>Meet with Jennifer.</strong> You will have the same conversation you would have in person, with time to ask questions and decide together what comes next.</li>
    <li><strong>Follow up by text.</strong> Between visits, text us with questions, refills or scheduling.</li>
</ol>

<h2>What to expect from your technology</h2>
<p>You do not need special equipment. A smartphone, tablet or computer with a camera, a microphone and a steady internet connection is enough. Try to join a few minutes early, in a place where you will not be interrupted. Headphones can make it easier to hear and add a little privacy.</p>
<p>If the connection drops, do not worry. Call or text <?= e($practice["phone"]) ?> and we will help you get back on. Tell us ahead of time if you are nervous about the technology, and we will walk you through it.</p>

<h2>Prescriptions and follow-up after a video visit</h2>
<p>Telehealth visits are real visits. If medication is part of your plan, we will talk through the choices, the benefits and the side effects, and you decide together with Jennifer what to try. Prescriptions are sent to your pharmacy. Some medications have extra rules about how they can be prescribed, and we will explain anything that applies to you.</p>
<p>After a visit, the conversation does not stop. If you have a question about how a medication is working, or you are having trouble with a side effect, text us. We answer when you reach out, and we adjust the plan together. Learn more about <a href="/medication-management">medication management</a>.</p>

<h2>Telehealth across Arizona</h2>
<p>Arizona is a big state, and not everyone lives near Mesa. If you are in Gilbert, Chandler, Queen Creek or Apache Junction, you can come to our office or choose video. If you live farther away, telehealth can save hours of driving. The same is true if you travel for work or are away at school but still in Arizona.</p>

<h2>Telehealth for children and teens</h2>
<p>Jennifer spent 22 years teaching junior high and high school, in general and special education, and she has a deep passion for working with children and adolescents. For younger patients, a parent or guardian takes part in the visit. Many families like video follow-ups because they fit around school and activities. Remember that ADHD evaluations for kids and teens are in person, so the first step is usually a visit to the Mesa office.</p>

<h2>Is telehealth right for you?</h2>
<p>For most people, video works well once care is under way. There are times when an in-person visit is a better choice, such as when you need an evaluation that must be done in the office or when a video connection makes it hard to talk. If we think an office visit would serve you better, we will say so and help you set it up. Read about our <a href="/psychiatry-mesa-az">Mesa office</a> or our <a href="/psychiatry-vancouver-wa">Southwest Washington care</a>.</p>

<h2>If you need help right now</h2>
<p>Telehealth is not a crisis service. If you are thinking about harming yourself or someone else, call or text 988, call 911, or go to the nearest emergency room. Our <a href="/crisis">crisis resources</a> page lists statewide lines for Arizona and Southwest Washington.</p>
<p>Ready to start? Call or text <?= e($practice['phone']) ?> and ask for a telehealth visit.</p>
<?php
$page['body'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
