<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'brain-fog',
    'type'        => 'condition',
    'title'       => 'Brain Fog Treatment in Mesa, AZ | Thrive Psychiatry',
    'description' => 'Foggy, forgetful or unable to focus? We look for the cause, from mood and sleep to ADHD and medications. Mesa, AZ or telehealth. Call (480) 849-9201.',
    'h1'          => 'Brain Fog Treatment in Mesa, AZ',
    'eyebrow'     => 'Brain fog',
    'intro'       => 'Brain fog is a description, not a diagnosis. We take the time to find out what is behind it, then treat the cause.',
    'about'       => ['@type' => 'MedicalCondition', 'name' => 'Brain fog', 'alternateName' => 'Mental fog'],
    'related'     => ['depression-treatment', 'anxiety-treatment', 'adhd-testing', 'insomnia', 'cognitive-decline'],
    'faqs'        => [
        ['Is brain fog a real medical condition?', 'Brain fog is a common way people describe slowed thinking, poor focus, forgetfulness and mental fatigue. It is not a diagnosis by itself. It is a symptom, and it has many possible causes, which is why the first step is finding out what is behind it.'],
        ['Can depression or anxiety cause brain fog?', 'Yes. Both can make it hard to concentrate, remember things and make decisions, and many people describe the effect as fog. Treating the mood or anxiety side often clears it. See <a href="/depression-treatment">depression treatment</a> and <a href="/anxiety-treatment">anxiety treatment</a>.'],
        ['Could my medication be causing it?', 'It is possible. Some prescription and over-the-counter medicines can cause drowsiness or dull thinking. Bring a full list of what you take. Never stop a medication on your own; call or text us and we will review it with you. See <a href="/medication-management">medication management</a>.'],
        ['Is brain fog a sign of dementia?', 'Usually not, especially in younger and middle-aged adults, where mood, stress, sleep and attention are far more common causes. If memory loss is getting worse or others have noticed it, see our page on <a href="/cognitive-decline">memory problems and cognitive decline</a>.'],
        ['Should I see my primary care doctor too?', 'Often, yes. Thyroid problems, low vitamin B12, anemia, diabetes, infections and other medical issues can all cause fog, and they need checking through your primary care provider. We can tell you what is worth asking about.'],
    ],
];

ob_start(); ?>
<h2>What brain fog feels like</h2>
<p>You walk into a room and forget why. You read the same paragraph three times. Words that used to come easily are stuck on the tip of your tongue. Your thinking feels slow, like you're working through cotton. People describe it in different ways, but it usually comes down to the same few things:</p>
<ul>
    <li>Trouble concentrating or staying on one task</li>
    <li>Forgetfulness, losing things, missing appointments</li>
    <li>Slowed thinking or difficulty finding words</li>
    <li>Mental fatigue after small amounts of effort</li>
    <li>Feeling spaced out, detached or "not quite there"</li>
    <li>Difficulty making decisions that used to be easy</li>
</ul>
<p>If this sounds like you, it can be frightening and frustrating, especially when it affects your work, school or relationships. The good news is that brain fog usually has a cause that can be found.</p>

<h2>Common causes we look for</h2>
<p>Because brain fog isn't one condition, we don't treat it as one. In a psychiatric practice, these are the causes we see most often.</p>
<h3>Depression</h3>
<p>Low mood is not always sadness. For many people, depression shows up as a heavy, slow mind, poor concentration, and trouble remembering things. Treating <a href="/depression-treatment">depression</a> often brings clarity back.</p>
<h3>Anxiety and chronic stress</h3>
<p>When your mind is busy with worry, there's less room left for everything else. Constant tension also drains energy and attention. See <a href="/anxiety-treatment">anxiety treatment</a>.</p>
<h3>ADHD</h3>
<p>Adults with undiagnosed ADHD often describe fog, disorganization and forgetfulness, especially when life gets more demanding. See <a href="/adhd-testing">ADHD testing and treatment</a>.</p>
<h3>Poor sleep</h3>
<p>Even a few weeks of short or broken sleep can dull attention and memory. If sleep is part of your story, see <a href="/insomnia">insomnia</a>.</p>
<h3>Medication side effects</h3>
<p>Some medicines, including certain sleep aids, allergy medicines, pain medicines and some psychiatric medicines, can slow thinking in some people. Dose and timing can matter, and often something can be adjusted.</p>
<h3>Alcohol, cannabis and other substances</h3>
<p>These can affect memory and focus, during use and sometimes for a while afterward. We ask without judgment. See <a href="/substance-use-disorder">substance use care</a>.</p>
<h3>Medical causes</h3>
<p>Thyroid problems, low vitamin B12 or vitamin D, anemia, diabetes, infections, hormonal changes, long-term illness and other medical conditions can all cause fog. These are checked through your primary care provider, and we'll tell you what to ask them about if we think it's relevant.</p>
<h3>Recovery from illness</h3>
<p>Some people notice lingering fog after a viral illness or a period of serious stress. We'll listen to your history and help you look at the pieces we can treat, and point you to the right medical follow-up for the rest.</p>

<h2>How we sort it out</h2>
<p>Your first visit is a full 90 minutes, which is the time it takes to sort through a problem with this many possible causes. Most practices give you about 15. We'll go through:</p>
<ul>
    <li>When the fog started and whether it came on suddenly or slowly</li>
    <li>What makes it better or worse, such as time of day, sleep, stress or certain foods or drinks</li>
    <li>Your mood, worry, attention and energy</li>
    <li>Sleep patterns and daytime tiredness</li>
    <li>Every prescription, over-the-counter medicine and supplement you take</li>
    <li>Alcohol, caffeine, nicotine and other substance use</li>
    <li>Your medical history and what your primary care provider has already checked</li>
    <li>How it affects your work, home life and relationships</li>
</ul>
<p>It helps to bring a list of medications and any recent lab results. If someone close to you has noticed changes, they are welcome to join the visit or share what they've seen. Learn more about our <a href="/psychiatric-evaluation">psychiatric evaluation</a>.</p>

<h2>What happens next</h2>
<p>If we find a mood, anxiety, attention or sleep condition, we'll build a treatment plan with you. That can include medication if you want it, habit changes, and referrals when another kind of help would add something. If your medications may be involved, we'll review them together and adjust what we can. If we suspect a medical cause, we'll recommend you follow up with your primary care provider and, if needed, a specialist, and we'll coordinate with them when you want us to.</p>
<p>We don't guarantee a result, because causes differ and so do people. What we do commit to is looking carefully, explaining what we find in plain language, and checking in until you're feeling more like yourself. Follow-up visits are 30 minutes, and between visits you can text <?= e($practice['phone']) ?> with questions or updates.</p>

<h2>What you can try in the meantime</h2>
<p>While you're waiting for a visit, a few basics are worth a try. They won't fix every cause, but they take pressure off a tired brain:</p>
<ul>
    <li>Keep a steady sleep and wake time, and protect your sleep as much as you can</li>
    <li>Write things down instead of trusting memory: lists, phone reminders, one calendar</li>
    <li>Do the hardest task of the day when your head is clearest</li>
    <li>Cut back on alcohol and late-day caffeine for a couple of weeks and see whether the fog shifts</li>
    <li>Eat regular meals, drink water and get outside for a walk, since both hunger and long hours indoors can dull thinking</li>
    <li>Keep a short note each day on how clear you felt, what you took, and how you slept. Patterns in that note can help us a lot</li>
</ul>
<p>If the fog has lasted more than a few weeks, is getting worse, or is getting in the way of work, school or driving, don't wait it out. Book a visit.</p>

<h2>When to get medical help sooner</h2>
<p>Sudden confusion, trouble speaking, weakness on one side, a severe headache, or a sudden change in thinking after a head injury needs emergency care. Call 911 or go to the nearest emergency room. If fog comes with thoughts of ending your life, call or text 988. Thrive isn't a crisis service; see our <a href="/crisis">crisis page</a> for more.</p>
<p>If your concern is mostly about memory that is steadily getting worse, read about <a href="/cognitive-decline">memory problems and cognitive decline</a>.</p>

<h2>Care in Mesa and by telehealth</h2>
<p>Our office is at 3707 East Southern Avenue in Mesa, near Gilbert, Chandler, Queen Creek and Apache Junction, with hours until 8pm on Mondays, Tuesdays and Thursdays and select Saturdays. Many follow-ups can be done by <a href="/telehealth-psychiatry">secure video</a> anywhere in Arizona or Washington. Not sure about coverage? Text us your plan and we'll check; see our <a href="/insurance">insurance page</a>.</p>
<?php
$page['body'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
