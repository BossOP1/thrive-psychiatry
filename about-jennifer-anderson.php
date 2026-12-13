<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'about-jennifer-anderson',
    'type'        => 'page',
    'title'       => 'Jennifer Anderson, PMHNP in Mesa, AZ | Thrive Psychiatry',
    'description' => 'Meet Jennifer Anderson, PMHNP, a former teacher turned psychiatric nurse practitioner in Mesa, AZ. Longer visits, real follow-up. Call (480) 849-9201.',
    'h1'          => 'Jennifer Anderson, PMHNP: Psychiatric Care in Mesa, AZ',
    'eyebrow'     => 'About your provider',
    'intro'       => 'Jennifer Anderson is a psychiatric nurse practitioner and the founder of Thrive Psychiatry & Wellness. She came to nursing after 22 years in the classroom.',
    'review'      => 'arianna',
    'image'       => ['jennifer.webp', 'Jennifer Anderson, PMHNP, founder of Thrive Psychiatry & Wellness', 1000, 1322],
    'related'     => ['psychiatric-evaluation', 'medication-management', 'adhd-testing', 'telehealth-psychiatry', 'psychiatry-mesa-az'],
    'faqs'        => [
        ['What is Jennifer Anderson\'s title?', 'Jennifer is a PMHNP, a psychiatric nurse practitioner. She is the founder of Thrive Psychiatry & Wellness. She is not a physician. For how the roles compare, see <a href="/psychiatric-nurse-practitioner-vs-psychiatrist">psychiatric nurse practitioner vs. psychiatrist</a>.'],
        ['Does Jennifer see children and teens?', 'Yes. Working with children and adolescents is a deep passion for her. A parent or guardian comes to visits with younger patients.'],
        ['Where does Jennifer see patients?', 'In person at our Mesa, AZ office, and by telehealth across Arizona and Washington. She continues to see patients in Southwest Washington through in-person and telehealth visits.'],
        ['How long are visits?', 'The first visit is 90 minutes. Follow-ups are 30 minutes. You can also text the office between visits.'],
        ['How do I book?', 'Call or text (480) 849-9201. Text us your insurance plan and we will check it for you.'],
    ],
];

ob_start(); ?>
<h2>From the classroom to psychiatric care</h2>
<p>Before she was a nurse practitioner, Jennifer Anderson was a teacher. For 22 years she taught junior high and high school, in both general and special education. She spent her days with students who were anxious, restless, shut down or struggling in ways that a report card did not explain.</p>
<p>That work shaped how she practices. She learned to notice what a child is not saying, to ask the parent what they see at home, and to be patient while a picture comes together. She also saw how often a young person's struggles went unnoticed, or were met with a quick fix and not a real conversation.</p>
<p>She has a deep passion for working with children and adolescents, and that is still true. Adults are part of her practice too.</p>

<h2>Why she started Thrive</h2>
<p>Jennifer founded Thrive Psychiatry &amp; Wellness because she believes people deserve more than a quick appointment and a prescription. In many practices a first visit lasts about 15 minutes. That is not enough time to hear a person's story, let alone to understand it.</p>
<p>At Thrive, the first visit is 90 minutes. Follow-ups are 30. The aim is to understand your story, your goals and what is in the way. The aim is not to help you feel "less bad". It is to help you get back to living: time with family and friends, work, school, and feeling like yourself again.</p>

<h2>How visits work</h2>
<p>Her approach is easy to describe. We take the time to understand you, we answer when you reach out, and we make decisions with you, not for you.</p>
<ul>
    <li><strong>Time.</strong> A full 90-minute <a href="/psychiatric-evaluation">psychiatric evaluation</a> to start, then 30-minute follow-ups.</li>
    <li><strong>Shared decisions.</strong> Treatment is built around your goals. When medication makes sense, you will hear the benefits, the side effects and the alternatives, and you decide. See <a href="/medication-management">medication management</a>.</li>
    <li><strong>Real follow-up.</strong> Treatment is adjusted together, and you can text the office at <?= e($practice['phone']) ?> with questions, refills and quick check-ins between visits.</li>
    <li><strong>Options.</strong> Depending on what is going on, that can include medication, a closer look at sleep and daily life, or <a href="/tms-therapy">TMS with ExoMind</a> for depression that has not lifted with medication alone.</li>
</ul>

<h2>Children, teens and families</h2>
<p>Jennifer evaluates and treats children and teens, and she involves parents or guardians in the visit. Kids often cannot say what is wrong, and the adults around them see pieces of the picture. Putting those pieces together takes time.</p>
<p>For ADHD, children, teens and adults are evaluated in person at the Mesa office. See <a href="/adhd-testing">ADHD testing</a>. For worry, mood, sleep, anger and focus, a first visit is a place to sort out what is going on before anyone recommends anything. Her years in schools mean she understands what is asked of a student all day, and how that can feel to a child who is struggling.</p>

<h2>What she believes about care</h2>
<p>Good psychiatric care starts with listening. Jennifer wants to know what is happening in your life, what you have already tried, and what matters to you, before she makes recommendations. Sometimes the most useful thing in a visit is simply being asked a good question and given time to answer it.</p>
<p>She also believes you should understand your own treatment. If a medication is on the table, you should know why it is being suggested, what to watch for, and what the other choices are. If you would rather start with something other than medication, that is a conversation worth having. Treatment is never a one-time decision. Plans change as you do, and we adjust them together.</p>

<h2>Arizona and Washington</h2>
<p>Jennifer sees patients in person at our office in Mesa, Arizona, at 3707 East Southern Ave. #1096, Mesa, AZ 85206. Many visits can be done by secure video anywhere in Arizona and Washington, so distance does not have to keep you from care. She also continues to see patients in Southwest Washington through in-person and telehealth visits.</p>
<p>Learn more about our <a href="/psychiatry-mesa-az">Mesa office</a>, <a href="/psychiatry-vancouver-wa">care in Southwest Washington</a> and <a href="/telehealth-psychiatry">telehealth psychiatry</a>.</p>

<h2>What her title means</h2>
<p>Jennifer is a PMHNP, a psychiatric nurse practitioner. She is not a psychiatrist or physician, and we do not describe her as one. Psychiatric nurse practitioners evaluate, diagnose and treat mental health conditions, including prescribing medication. If you would like to understand how the two roles compare, read our article on <a href="/psychiatric-nurse-practitioner-vs-psychiatrist">psychiatric nurse practitioner vs. psychiatrist</a>. If your needs ever call for a different kind of specialist, we will tell you and help you find one.</p>

<h2>Meet Jennifer</h2>
<p>The best way to find out whether Thrive is a good fit is to talk to us. Call or text <?= e($practice['phone']) ?>. We are open Monday, Tuesday and Thursday 9am to 8pm, Wednesday and Friday 9am to 5pm, and select Saturdays. We accept Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum, and if you are unsure about your plan, text us and we will check. See the <a href="/insurance">insurance page</a>.</p>
<?php
$page['body'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
