<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'depression-treatment',
    'type'        => 'condition',
    'title'       => 'Depression Treatment in Mesa, AZ | Thrive Psychiatry',
    'description' => 'Depression treatment in Mesa, AZ with a full 90-minute first visit, medication management and TMS when medication isn\'t enough. Call (480) 849-9201.',
    'h1'          => 'Depression Treatment in Mesa, AZ',
    'eyebrow'     => 'Depression',
    'intro'       => 'Depression is common, treatable and not a character flaw. We take the time to understand what is going on, then build a plan with you.',
    'about'       => ['@type' => 'MedicalCondition', 'name' => 'Major depressive disorder', 'alternateName' => 'Depression'],
    'review'      => 'arianna',
    'related'     => ['tms-therapy', 'medication-management', 'psychiatric-evaluation', 'anxiety-treatment', 'signs-your-antidepressant-is-not-working'],
    'faqs'        => [
        ['How do I know if it is depression or just a rough patch?', 'A bad stretch usually has a cause and eases with time. Depression tends to last two weeks or more, show up in most areas of life, and make ordinary things feel heavy. A full evaluation can sort out which one you\'re dealing with, and whether something else, like anxiety or poor sleep, is part of it.'],
        ['What does the first visit involve?', 'Your first visit is 90 minutes. We go through your history, symptoms, sleep, stress, health and what you want to be different. You leave with a plan you helped build.'],
        ['Do I have to take medication?', 'No. Medication helps many people, but it is your decision. We explain the options, including their benefits and side effects, and make the choice together. See <a href="/medication-management">medication management</a>.'],
        ['What if medication hasn\'t worked?', 'That is common, and it doesn\'t mean you are out of options. We can adjust the plan, or look at <a href="/tms-therapy">TMS therapy with ExoMind</a>, which is FDA-cleared for adults whose depression hasn\'t lifted enough with antidepressants.'],
        ['Can I see you by telehealth for depression?', 'Often, yes. Many visits can be done by secure video anywhere in Arizona and Washington. TMS sessions are in person in Mesa.'],
        ['What should I do in a crisis?', 'Call or text 988, or call 911. Thrive is not a crisis service. You can find more numbers on our <a href="/crisis">crisis page</a>.'],
    ],
];

ob_start(); ?>
<h2>What depression can look like</h2>
<p>Depression isn't always sadness. For many people it looks like going through the motions: tired all the time, short with the people you love, unable to enjoy things that used to be easy. Some people feel numb rather than sad. Others can't stop crying and don't know why.</p>
<p>Common signs include:</p>
<ul>
    <li>Low mood, emptiness or irritability most of the day, most days</li>
    <li>Losing interest in things you normally enjoy</li>
    <li>Sleeping far too much or too little</li>
    <li>Changes in appetite or weight</li>
    <li>Low energy, or feeling slowed down</li>
    <li>Trouble concentrating, remembering or making decisions</li>
    <li>Feeling worthless, guilty or like a burden</li>
    <li>Pulling away from friends and family</li>
</ul>
<p>If several of these have been around for two weeks or more, it's worth getting checked. Depression is a medical condition. It is not weakness, and you can't just snap out of it.</p>

<h2>Teens, adults and everyone between</h2>
<p>Depression in teenagers often looks like anger, withdrawal, slipping grades or a loss of interest in friends. In adults it can hide behind work stress, headaches, poor sleep or constant fatigue. Jennifer Anderson, PMHNP, spent 22 years as a teacher before becoming a nurse practitioner, and she has a deep passion for working with children and adolescents. She knows how much of a young person's life happens at school, and how quickly it shows when something is wrong.</p>

<h2>Why a full evaluation comes first</h2>
<p>Depression rarely travels alone. It often overlaps with <a href="/anxiety-treatment">anxiety</a>, <a href="/insomnia">poor sleep</a>, <a href="/adhd-testing">ADHD</a> and sometimes <a href="/bipolar-disorder">bipolar disorder</a>, which needs different treatment. Getting the diagnosis right matters, because the wrong treatment can leave you worse off or feeling like nothing works.</p>
<p>That's why your first visit with us is 90 minutes. Most practices give you about 15. We use the time to understand your story, your goals and what's in the way. Learn more about our <a href="/psychiatric-evaluation">psychiatric evaluation</a>.</p>

<h2>Medication management</h2>
<p>For many people, antidepressant medication is a good part of the plan. Starting one is only the beginning. It can take a few tries to find the right medication and dose, and each change deserves a real conversation about how you feel, what you're noticing and what you'd like to be different.</p>
<p>Our follow-ups are 30 minutes, and you can text us between visits. We never treat the first prescription as the final answer. Read more about <a href="/medication-management">how we do medication management</a>, or see <a href="/signs-your-antidepressant-is-not-working">signs your antidepressant isn't working</a> if you're wondering whether it's time for a change.</p>

<h2>TMS when medication isn't enough</h2>
<p>Some people try one medication after another and never get all the way back to themselves. TMS, or transcranial magnetic stimulation, is a medication-free option for exactly that situation. It's FDA-cleared for major depressive disorder in adults who haven't had enough relief from antidepressant medication.</p>
<p>At our Mesa office we offer TMS with ExoMind, which uses gentle magnetic pulses to stimulate areas of the brain involved in mood. It's non-invasive, needs no anesthesia, and you can get back to your day right after a session. You can learn more on our <a href="/tms-therapy">TMS therapy page</a>, and you can start with a free, no-obligation consultation.</p>

<h2>What recovery means to us</h2>
<p>The goal isn't to feel less bad. It's to get back to living: time with family and friends, work, school, and feeling like yourself. We measure progress against what matters to you, not against a checklist.</p>
<p>Healing often includes more than treatment. We may talk with you about sleep, stress, routines, alcohol or other substances, and the people around you. Some of that can happen in our visits, and some may be help we point you toward.</p>

<h2>Talk therapy and other support</h2>
<p>Many people with depression do best with more than one kind of help. Thrive focuses on psychiatric care: evaluation, diagnosis, medication and TMS. If talk therapy would help you too, we're glad to talk about that, and what you do between visits matters just as much. Regular sleep, movement, time outdoors and people you trust all play a part. None of that replaces treatment, but it can make treatment work better.</p>
<p>If someone close to you is struggling, you can ask us about them too. Family members often see changes first, and a parent's description is a valuable part of an evaluation for a child or teen.</p>

<h2>When to reach out sooner</h2>
<p>Don't wait for things to get worse. If your mood is affecting your sleep, your work, your school or your relationships, that's reason enough to book. If you've been treated before and feel stuck, that's a reason too. A conversation costs you very little, and it can change the direction of the whole plan.</p>

<h2>How to get started</h2>
<ol>
    <li>Call or text <?= e($practice['phone']) ?> to book. Texting works for scheduling and questions.</li>
    <li>Come in for your 90-minute first visit at our Mesa office, or ask about telehealth when it fits.</li>
    <li>Leave with a plan you helped shape, and a clear next step.</li>
</ol>
<p>We accept Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum. If you're unsure about your plan, text us and we'll check for you. Our office at 3707 East Southern Avenue in Mesa is an easy drive from Gilbert, Chandler, Queen Creek and Apache Junction, and we offer <a href="/telehealth-psychiatry">telehealth</a> across Arizona and Washington.</p>

<h2>If you need help right now</h2>
<p>If you're thinking about ending your life or hurting yourself, don't wait for an appointment. Call or text 988, or call 911. Arizona's statewide crisis line is 1-844-534-HOPE (4673), and the Southwest Washington crisis line is 1-800-626-8137. Thrive isn't a crisis service, and texting our office isn't a way to reach emergency help.</p>
<?php
$page['body'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
