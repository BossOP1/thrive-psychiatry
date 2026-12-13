<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'psychiatric-evaluation',
    'type'        => 'service',
    'title'       => 'Psychiatric Evaluation in Mesa, AZ: 90 Minutes | Thrive',
    'description' => 'Get a full 90-minute psychiatric evaluation in Mesa, AZ, in person or by telehealth, with time to tell your story. Call or text (480) 849-9201 to book.',
    'h1'          => 'Psychiatric Evaluation in Mesa, AZ',
    'eyebrow'     => 'Psychiatric evaluations',
    'intro'       => 'Your first visit is a full 90 minutes, so we can understand your whole story before we recommend anything.',
    'about'       => ['@type' => 'MedicalProcedure', 'name' => 'Psychiatric evaluation'],
    'review'      => 'arianna',
    'related'     => ['medication-management', 'telehealth-psychiatry', 'adhd-testing', 'depression-treatment', 'anxiety-treatment'],
    'faqs'        => [
        ['How long is the first psychiatric evaluation?', 'Ninety minutes. Most practices give you about 15. We use the extra time so you can explain what is going on in your own words and we can ask good questions without rushing.'],
        ['Can I have my evaluation by telehealth?', 'Often, yes. Many first visits can be done by secure video anywhere in Arizona or Washington. ADHD evaluations and substance use evaluations must be in person at our Mesa office. See <a href="/telehealth-psychiatry">telehealth psychiatry</a>.'],
        ['Will I leave with a diagnosis and medication?', 'You will leave with our honest thinking about what is going on and a plan you have helped shape. Sometimes that includes medication, sometimes it does not. Nothing is started unless you are comfortable with it.'],
        ['What should I bring?', 'A list of current medications and supplements, any past evaluations or records you have, your insurance card, and a few notes about what you want to change. If you are not sure what to bring, text us and we will tell you.'],
        ['Do you take insurance?', 'We accept Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum. Text us your plan and we will check for you. See our <a href="/insurance">insurance page</a>.'],
        ['How soon can I be seen?', 'Call or text (480) 849-9201 and we will find a time. We are open Monday through Friday, with select Saturdays.'],
    ],
];

ob_start(); ?>
<h2>A first visit with room to talk</h2>
<p>A psychiatric evaluation is the first step in getting the right help. It is a conversation, not a test you can fail. The goal is simple: understand what you are dealing with, what is making it better or worse, and what you want your life to look like.</p>
<p>Most psychiatric appointments are short. You describe your symptoms, someone writes a prescription, and the visit is over. We think that leaves too much out. At Thrive, your first appointment is a full 90 minutes with Jennifer Anderson, PMHNP, a psychiatric nurse practitioner. Follow-up visits are 30 minutes.</p>
<p>People come to us for many reasons: low mood that will not lift, constant worry, trouble focusing, sleep that has fallen apart, mood swings, or a sense that something is off and no one has taken the time to figure out what. You do not need a diagnosis to book. You only need to know that something needs attention.</p>

<h2>What we talk about</h2>
<p>Every person is different, so the visit follows your story. In general, we will cover:</p>
<ul>
    <li><strong>What brought you in.</strong> What you have noticed, when it started, and how it is affecting home, work or school.</li>
    <li><strong>Your history.</strong> Past mental health care, medications you have tried and how they worked, and what has helped before.</li>
    <li><strong>Your health.</strong> Medical conditions, sleep, energy, appetite and anything else that can affect mood and thinking.</li>
    <li><strong>Your life.</strong> Family, relationships, work, school, stress and the support you have.</li>
    <li><strong>Substance use.</strong> Alcohol, caffeine, nicotine and other substances. We ask this of everyone, without judgment, because it can change how treatment works.</li>
    <li><strong>Safety.</strong> We will ask about thoughts of harming yourself or others. This is routine and we ask it with care.</li>
    <li><strong>Your goals.</strong> The part many visits skip. What would better look like to you?</li>
</ul>
<p>Jennifer spent 22 years as a junior high and high school teacher before becoming a nurse practitioner, and she has a deep passion for working with children and adolescents. She is used to listening to families and to sorting out what is really behind a problem. You can read more on her <a href="/about-jennifer-anderson">about page</a>.</p>

<h2>What to bring</h2>
<ul>
    <li>Your insurance card</li>
    <li>A list of current medications and supplements, with doses if you know them</li>
    <li>Any past evaluations, testing or records you have, including school reports for children and teens</li>
    <li>A few notes about your symptoms, what makes them better or worse, and questions you want answered</li>
</ul>
<p>If you are bringing a child or teen, a parent or guardian comes to the visit. What you see at home is a big part of the picture. For adults, you are welcome to bring someone you trust if that helps you feel comfortable.</p>

<h2>What you leave with</h2>
<p>By the end of the 90 minutes you should know three things: what we think is going on, what your options are, and what happens next.</p>
<p>That might be a diagnosis, or it might be a working picture while we gather more information. It might include <a href="/medication-management">medication</a>, a different approach to the medication you are already taking, a referral for therapy or another kind of care, or a plan to start with sleep and daily routine. For depression that has not lifted with medication alone, we can talk about <a href="/tms-therapy">TMS with ExoMind</a>, which we offer in Mesa.</p>
<p>We make decisions with you, not for you. If you want time to think, take it. If something does not feel right, tell us. Between visits you can text us at <?= e($practice['phone']) ?> with questions, refills or scheduling.</p>

<h2>In person or by telehealth</h2>
<p>You can have your evaluation in person at our office in Mesa, or in many cases by secure video from home anywhere in Arizona or Washington. Telehealth works well for busy parents, people with long drives, and anyone who is more comfortable talking from their own space.</p>
<p>Two evaluations are the exception. <a href="/adhd-testing">ADHD evaluations</a> and <a href="/substance-use-disorder">substance use evaluations</a> must be done in person. Once your plan is in place, follow-ups can usually be done by video. Read more about <a href="/telehealth-psychiatry">how telehealth psychiatry works</a>.</p>

<h2>How to get ready</h2>
<p>You do not need to prepare perfectly. Many people find it helpful to spend a few minutes before the visit thinking about the last few weeks. When is your mood at its lowest? When does your focus or worry get worse? What does a bad day look like, and what does a good one look like? Specific examples are more useful than general descriptions.</p>
<p>It also helps to think about what you hope for. Maybe you want to sleep through the night, stop snapping at your kids, finish a degree, or simply feel like yourself again. Those goals guide what we recommend. If you have questions about medication, such as side effects or whether you will need it for life, bring those too. We would rather answer them in the room than have you leave with them unspoken.</p>

<h2>Conditions we evaluate</h2>
<p>A psychiatric evaluation can help sort out <a href="/depression-treatment">depression</a>, <a href="/anxiety-treatment">anxiety</a>, <a href="/bipolar-disorder">bipolar disorder</a>, ADHD, <a href="/insomnia">insomnia</a>, <a href="/brain-fog">brain fog</a>, <a href="/cognitive-decline">memory and thinking changes</a>, <a href="/anger-management">anger and irritability</a>, <a href="/schizophrenia">schizophrenia</a> and <a href="/substance-use-disorder">substance use</a>. Many people have more than one of these at once, and symptoms often overlap. Anxiety can look like ADHD. Poor sleep can look like depression. A careful, unhurried look is the best way to tell them apart.</p>

<h2>Book your evaluation in Mesa</h2>
<p>We are at 3707 East Southern Ave. #1096, Mesa, AZ 85206, and we see people from across the East Valley, including Gilbert, Chandler, Queen Creek and Apache Junction. Hours are Monday, Tuesday and Thursday 9am to 8pm, Wednesday and Friday 9am to 5pm, and select Saturdays. Call or text <?= e($practice['phone']) ?> and we will find a time that works. See your <a href="/insurance">insurance options</a> or learn more about our <a href="/psychiatry-mesa-az">Mesa office</a>.</p>
<p>If you are in crisis, do not wait for an appointment. Call or text 988, or call 911. Our <a href="/crisis">crisis resources</a> page lists more help.</p>
<?php
$page['body'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
