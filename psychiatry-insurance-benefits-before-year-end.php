<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'psychiatry-insurance-benefits-before-year-end',
    'type'        => 'article',
    'date'        => '2026-12-17',
    'title'       => 'Use Psychiatry Insurance Benefits Before Year-End',
    'description' => 'Plan years often reset on January 1. Learn how to check your psychiatry benefits, what to ask your insurer, and how Thrive in Mesa can check for you.',
    'h1'          => 'Using Your Psychiatry Insurance Benefits Before the Year Resets',
    'eyebrow'     => 'Insurance',
    'intro'       => 'If your plan runs on the calendar year, your deductible starts over on January 1. A few minutes of checking now can change what a visit costs you.',
    'image'       => ['hero-family-1280.webp', 'Smiling mother and two daughters sitting together', 1280, 1024],
    'related'     => ['insurance', 'psychiatric-evaluation', 'medication-management', 'faq'],
    'faqs'        => [
        ['Do all deductibles reset on January 1?', 'No. Many plans follow the calendar year, but some run on a different plan year, such as July to June. Your insurance card, member portal or the number on the back of the card will tell you.'],
        ['Which insurance plans does Thrive accept?', 'We accept Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum. Because plans differ, send us the plan name on your card and we will check your benefits.'],
        ['Does my plan cover TMS?', 'Coverage depends on the plan. Most plans that cover TMS for depression ask for prior authorization first. We cannot promise coverage before we check, and your TMS consultation is free. See <a href="/does-insurance-cover-tms">does insurance cover TMS therapy?</a>'],
        ['Are telehealth visits covered the same as office visits?', 'Not always. That is one of the things we look at when we check your benefits, so you know before you book.'],
        ['What if I do not have insurance?', 'Call or text us at (480) 849-9201 and tell us your situation. We will talk through what is possible before you book.'],
    ],
];

ob_start(); ?>
<h2>Why December matters for psychiatric care</h2>
<p>Many health plans track your deductible and out-of-pocket costs by calendar year. On January 1 those totals go back to zero. If you have already paid a good share of your deductible this year, a visit in December can cost you less than the same visit in January. If you have barely touched it, waiting may change little. Either way, it helps to know where you stand before you decide.</p>
<p>This is general information, not a promise about your plan. Every plan has its own rules, and two plans from the same company can work very differently.</p>

<h2>Five things to look up on your plan</h2>
<ol>
    <li><strong>Your plan year.</strong> Calendar year, or something else? This tells you when the reset happens.</li>
    <li><strong>Your deductible and how much of it you have met.</strong> Your insurer's member portal usually shows this.</li>
    <li><strong>Your copay or coinsurance for mental health visits.</strong> Some plans list this as "behavioral health" or "outpatient mental health".</li>
    <li><strong>Whether telehealth is covered the same way as an office visit.</strong></li>
    <li><strong>Whether you need a referral or prior authorization.</strong> Some plans ask for one, and treatments like TMS often do.</li>
</ol>

<h2>What to ask when you call your insurer</h2>
<p>If you would rather talk to a person, call the number on the back of your card. A few plain questions get you most of the way:</p>
<ul>
    <li>What is my copay or coinsurance for an outpatient psychiatric visit?</li>
    <li>Have I met my deductible, and when does it reset?</li>
    <li>Is a telehealth psychiatry visit covered at the same level?</li>
    <li>Do I need a referral or prior authorization for any of this?</li>
    <li>Is there a limit on the number of visits in a year?</li>
</ul>
<p>Write down the date of the call and the name of the person you spoke with. It saves time if there is a question about a bill later.</p>

<h2>Plans Thrive works with</h2>
<p>Thrive Psychiatry &amp; Wellness accepts Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum. Medicare Advantage plans and supplements can have their own rules, so tell us the exact plan name. Military families with Tricare can text us the plan details and we will check what applies.</p>
<p>You do not have to work through the fine print alone. Text your plan name to <?= e($practice['phone']) ?>, or mention it when you <a href="/contact#get-started">request an appointment</a>, and we will look at your benefits for you. That usually covers whether we accept your specific plan, your copay or coinsurance, any deductible still to meet, telehealth coverage, and whether a referral or prior authorization is needed. If something looks unclear, we will tell you before you book.</p>

<h2>What a visit includes</h2>
<p>Knowing what you are paying for makes the cost easier to weigh. A first visit at Thrive is a full 90 minutes with Jennifer Anderson, PMHNP, so we hear your whole story before recommending anything. Follow-ups are 30 minutes, and many can be done by <a href="/telehealth-psychiatry">secure video</a>. Between visits you can text the office for scheduling, questions and refills. Read more about the <a href="/psychiatric-evaluation">psychiatric evaluation</a>.</p>

<h2>A note on TMS</h2>
<p>TMS with ExoMind is handled differently from office visits. Most plans that cover TMS for depression ask for prior authorization, and they often look at your diagnosis and the antidepressants you have already tried. A prior authorization takes time, so if you are thinking about TMS, it is worth starting the conversation sooner rather than later. The consultation itself is free and carries no obligation. Our article on <a href="/does-insurance-cover-tms">TMS and insurance</a> explains the process.</p>

<h2>Should you wait for January?</h2>
<p>It depends on your plan and, more importantly, on how you are doing. If a symptom is affecting your sleep, work, school or relationships, the cost of waiting is not only financial. A short delay for a planned follow-up is one thing. Putting off care for something that is getting worse is another. If you are not sure, ask us. We would rather help you work out the timing than have you skip care over a billing worry.</p>
<p>If you are ever in crisis, do not wait for an appointment or a benefits check. Call or text 988, or call 911.</p>

<h2>Words on an explanation of benefits, decoded</h2>
<p>Insurance paperwork has its own vocabulary, and it is easy to get tripped up. A few terms come up most often when you look at psychiatric visits:</p>
<ul>
    <li><strong>Deductible.</strong> What you pay before the plan starts paying its share.</li>
    <li><strong>Copay.</strong> A flat amount for a visit, such as a set dollar figure at the time of service.</li>
    <li><strong>Coinsurance.</strong> A percentage of the cost that you pay after the deductible is met.</li>
    <li><strong>Out-of-pocket maximum.</strong> The most you pay in a plan year for covered care.</li>
    <li><strong>Prior authorization.</strong> Approval from the plan before a treatment starts.</li>
    <li><strong>Behavioral health.</strong> The label many plans use for mental health and substance use care.</li>
</ul>
<p>If you see a bill and the numbers do not match what you expected, call the office. Existing patients can also use the patient portal, and questions about a bill are always welcome by call or text.</p>

<h2>Two mistakes people make</h2>
<p>The first is assuming that "accepting" a plan means the same thing for every plan from that company. It does not. The plan name on your card matters, which is why we check the specific one. The second is waiting to find out. A quick text before you book is far easier than sorting out a surprise later.</p>
<p>If cost is the thing holding you back, tell us. We would rather hear it up front. There may be a better way to schedule visits, such as using video follow-ups to keep time and travel costs down.</p>

<h2>Next step</h2>
<p>Text or call <?= e($practice['phone']) ?> with your plan name and what you would like help with. We will check your benefits and tell you what to expect before you book a visit in Mesa or by video.</p>
<?php
$page['body'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
