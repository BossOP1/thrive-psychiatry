<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'adhd-testing',
    'type'        => 'service',
    'title'       => 'ADHD Testing in Mesa, AZ for Kids, Teens & Adults | Thrive',
    'description' => 'In-person ADHD evaluations in Mesa, AZ for children, teens and adults, then a treatment plan that fits school, work and home. Call or text (480) 849-9201.',
    'h1'          => 'ADHD Testing & Treatment in Mesa, AZ',
    'eyebrow'     => 'ADHD evaluations',
    'intro'       => 'Thorough, in-person ADHD evaluations for kids, teens and adults, followed by a treatment plan that fits your work, school and family life.',
    'about'       => ['@type' => 'MedicalCondition', 'name' => 'Attention deficit hyperactivity disorder', 'alternateName' => 'ADHD'],
    'review'      => 'chris',
    'related'     => ['medication-management', 'psychiatric-evaluation', 'anxiety-treatment', 'brain-fog', 'telehealth-psychiatry'],
    'faqs'        => [
        ['Can an ADHD evaluation be done by telehealth?', 'No. ADHD evaluations at Thrive are done in person at our Mesa office. Once your plan is in place, most follow-up visits can be done by secure video in Arizona or Washington.'],
        ['Do you test children, or only adults?', 'Both. We evaluate kids, teens and adults. For children and teens, a parent or guardian comes to the visit, because what you see at home is a big part of the picture.'],
        ['How long is the first ADHD appointment?', 'Your first visit is a full 90 minutes. That gives us time to go through your history, school or work life, sleep, mood and anything else that could be part of the picture.'],
        ['Will I be put on a stimulant right away?', 'Not automatically. If ADHD is the right diagnosis, we talk through the options together, including medication and non-medication steps, and you decide what feels right. Follow-ups are 30 minutes so we can adjust as needed.'],
        ['Do you take insurance for ADHD testing?', 'We accept Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum. Text us your plan and we\'ll check your benefits before you book. See our <a href="/insurance">insurance page</a>.'],
    ],
];

ob_start(); ?>
<h2>Is it ADHD, or something else?</h2>
<p>Trouble focusing, losing track of time, starting ten things and finishing none, feeling restless in meetings or in class. These are the reasons most people come to us asking about ADHD. Sometimes the answer is ADHD. Sometimes it's anxiety, depression, poor sleep, or more than one thing at once. A good evaluation sorts that out, so the treatment matches what's actually going on.</p>
<p>That's why we don't rush it. Your first visit at Thrive is a full 90 minutes, in person at our Mesa office. We want the whole story before we make any recommendations.</p>

<h2>ADHD evaluations for children and teens</h2>
<p>For kids, ADHD often shows up first at school: notes home from the teacher, homework battles, grades that don't match how bright the child is. At home it can look like meltdowns over small transitions, forgetting the same things every day, or a kid who just can't slow down.</p>
<p>Jennifer Anderson, our founder and psychiatric nurse practitioner, spent 22 years as a junior high and high school teacher in both general and special education before she became a nurse practitioner. She knows what classrooms ask of kids, and she has a real passion for working with children and teens and their families.</p>
<p>When you bring your child in, a parent or guardian is part of the visit. We'll talk about:</p>
<ul>
    <li>When you first noticed the focus or behavior concerns, and where they show up most (school, home, sports, friendships)</li>
    <li>Development, health history and sleep</li>
    <li>School reports, grades and any notes from teachers you'd like to share</li>
    <li>Mood, worry and other things that can look like ADHD or travel with it</li>
    <li>What you and your child want to be different</li>
</ul>

<h2>ADHD evaluations for adults</h2>
<p>Many adults first wonder about ADHD after their child is diagnosed, or after years of working twice as hard as everyone around them just to keep up. You might have coped well enough in school, then hit a wall with a demanding job, a new baby or college.</p>
<p>Adult ADHD can look like missed deadlines, piles of unopened mail, trouble listening in conversations, impulsive spending, or a constant feeling of being behind. It often sits alongside anxiety or low mood, and some adults have been treated for those for years without anyone asking about attention.</p>
<p>In your evaluation we'll go back to childhood as well as the present, because ADHD starts early even when it's noticed late. We'll also look at sleep, substance use, mood and stress, since each of these can affect focus on its own.</p>

<h2>What happens after the evaluation</h2>
<p>If ADHD fits, we build a plan with you, not for you. That can include:</p>
<ul>
    <li><strong>Medication</strong>, if you want it. There are stimulant and non-stimulant options, and we'll go over the benefits and side effects of each in plain language. Learn more about our <a href="/medication-management">medication management</a>.</li>
    <li><strong>Practical changes</strong> at home, school or work that make focus easier.</li>
    <li><strong>Treating what travels with ADHD</strong>, such as <a href="/anxiety-treatment">anxiety</a>, <a href="/depression-treatment">depression</a> or <a href="/insomnia">sleep problems</a>.</li>
</ul>
<p>Follow-up visits are 30 minutes, so there's room for a real conversation about how things are going. Many follow-ups can be done by <a href="/telehealth-psychiatry">telehealth</a>, which helps busy parents and working adults. And between visits you can text us at <?= e($practice['phone']) ?> with questions, refills or scheduling.</p>
<p>If ADHD isn't the answer, we'll tell you what we think is going on instead and help you take the next step.</p>

<h2>How to prepare for your visit</h2>
<ul>
    <li>Bring any past evaluations, report cards or teacher notes you have (for kids and teens).</li>
    <li>Make a list of current medications and supplements.</li>
    <li>Jot down examples of where focus or impulsivity gets in the way. Specific examples help more than general ones.</li>
    <li>For adults, if a parent or partner can share what you were like as a child, that's useful too.</li>
</ul>

<h2>Why families choose Thrive</h2>
<p>Most practices give you about 15 minutes. We give you 90 at the first visit and 30 at every follow-up. We're open until 8pm on Mondays, Tuesdays and Thursdays, with select Saturday appointments, so you don't have to pull your child out of school or miss work to be seen. We're at 3707 East Southern Avenue in Mesa, an easy drive from Gilbert, Chandler, Queen Creek and the rest of the East Valley.</p>
<?php
$page['body'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
