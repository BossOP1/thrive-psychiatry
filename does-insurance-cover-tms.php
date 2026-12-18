<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'does-insurance-cover-tms',
    'type'        => 'article',
    'date'        => '2026-12-03',
    'title'       => 'Does Insurance Cover TMS Therapy? | Thrive Psychiatry',
    'description' => 'How insurance coverage and prior authorization for TMS usually work, and how we check your benefits in Mesa, AZ. Text (480) 849-9201 for help.',
    'h1'          => 'Does Insurance Cover TMS Therapy?',
    'eyebrow'     => 'TMS and insurance',
    'intro'       => 'Often, yes, but it depends on your plan. Here is how TMS coverage and prior authorization usually work, and how we help you find out.',
    'about'       => ['@type' => 'MedicalTherapy', 'name' => 'Transcranial magnetic stimulation', 'alternateName' => 'TMS'],
    'quiz'        => true,
    'related'     => ['transcranial-magnetic-stimulation', 'faq', 'what-is-tms-therapy-like', 'anxiety-and-depression', 'psychiatric-evaluations'],
    'faqs'        => [
        ['Does insurance cover TMS?', 'Many plans cover TMS for depression when certain criteria are met, but coverage varies by insurer and by plan. We can\'t tell you in advance what yours will do, so we check your benefits for you.'],
        ['What is prior authorization?', 'It is your insurer\'s approval before treatment begins. The plan reviews your diagnosis and treatment history, and then decides whether to approve TMS.'],
        ['Which insurance plans does Thrive accept?', 'Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum. Whether a given plan covers TMS is a separate question, and we\'ll check it for you.'],
        ['How do I find out if my plan covers TMS?', 'Text us your plan details at (480) 849-9201 and we\'ll look into it. You can also call the member number on your insurance card and ask about TMS for depression.'],
        ['What if my insurer says no?', 'A denial is not always the end. Coverage decisions sometimes turn on missing paperwork or documentation. We\'ll talk through your options with you, including whether to appeal.'],
        ['Do I have to pay for the consultation?', 'No. Our TMS consultation is free and without obligation.'],
    ],
];

ob_start(); ?>
<h2>The short answer</h2>
<p>Many insurance plans cover TMS for depression, but not every plan does, and not for everyone. Coverage depends on your insurer, your specific plan and your history. Anyone who tells you "yes, it's covered" before checking your plan is guessing.</p>
<p>What we can tell you is how the process usually works, so you know what questions to ask. For the treatment itself, see our page on <a href="/transcranial-magnetic-stimulation">TMS therapy in Mesa</a>.</p>

<h2>Prior authorization, explained</h2>
<p>Most insurers want to approve TMS before it begins. This is called prior authorization. In plain terms, your insurer reviews your records and decides whether the treatment meets its requirements. Treatment usually isn't scheduled until the approval comes through.</p>
<p>The details differ from plan to plan, but insurers often look at things like these:</p>
<ul>
    <li><strong>A diagnosis of major depressive disorder.</strong> TMS is FDA-cleared for major depressive disorder in adults.</li>
    <li><strong>Treatment history.</strong> Plans often want to see that you've tried antidepressant medication, sometimes more than one, without enough relief or with side effects you couldn't tolerate.</li>
    <li><strong>Documentation.</strong> Notes from your providers, dates, medication names and how you responded.</li>
    <li><strong>A rating of your symptoms.</strong> Some plans ask for a standard measure of how severe your depression is.</li>
    <li><strong>Medical safety.</strong> Your history is reviewed to check that TMS is appropriate for you.</li>
</ul>
<p>These are common patterns, not a rulebook. Your plan may ask for more, less or something different, and criteria change. That's why checking your actual plan is the only reliable way to know.</p>

<h2>Plans we accept</h2>
<p>Thrive Psychiatry &amp; Wellness accepts these insurers for care at our practice:</p>
<ul>
<?php foreach ($insurers as $insurer): ?>
    <li><?= e($insurer) ?></li>
<?php endforeach; ?>
</ul>
<p>Being in-network for visits is not the same as a plan approving TMS. Each plan sets its own rules for TMS, and some set different rules for different plan types. We aren't claiming that any of these insurers covers TMS. We're saying we'll find out for you. Learn more on our <a href="/faq">FAQ</a>.</p>

<h2>How we check your benefits</h2>
<p>You don't need to figure this out alone. Here's how it usually goes:</p>
<ol>
    <li><strong>Text us.</strong> Send your insurance details to <?= e($practice['phone']) ?>. If you're not sure about your plan, text us and we'll check for you.</li>
    <li><strong>Come to your free consultation.</strong> We go over your history and decide together whether TMS is a good fit. It's free and there's no obligation.</li>
    <li><strong>We look into your coverage.</strong> If TMS makes sense, we'll tell you what we find out about your plan's requirements and what happens next.</li>
    <li><strong>You decide.</strong> You'll know where things stand before you commit to anything.</li>
</ol>
<p>It also helps to bring or gather what you can: a list of the antidepressants you've tried, roughly when, and how each went. A good record can make the paperwork smoother.</p>

<h2>Questions worth asking your insurer</h2>
<p>If you'd like to call your plan yourself, the number is on the back of your insurance card. Ask:</p>
<ul>
    <li>Is TMS for depression a covered benefit under my plan?</li>
    <li>Is prior authorization required, and what does it involve?</li>
    <li>What treatment history do you require before approving TMS?</li>
    <li>Will I owe a copay, coinsurance or deductible for sessions?</li>
    <li>Does the practice need to be in a certain network?</li>
</ul>
<p>Write down the date, the name of the person you spoke to and what they said. If something gets confusing, text it to us and we'll help you make sense of it.</p>

<h2>Why a good evaluation helps with insurance</h2>
<p>A clear diagnosis and a well-kept record of your past treatment are the backbone of any prior authorization request. That's one reason we start with a careful conversation about your history. If you're new to us, our 90-minute <a href="/psychiatric-evaluations">psychiatric evaluation</a> gives us the time to document it properly, and to make sure TMS is the right thing to ask your insurer for in the first place.</p>

<h2>If approval takes time or is denied</h2>
<p>Prior authorization can be slow, and the first answer isn't always the final one. Reviews sometimes stall because a record is missing, a medication history is incomplete or a form wasn't filled in the way the plan wanted. When that happens, the next step is usually to supply what's missing or to ask for a review.</p>
<p>If your plan says no, we'll talk it through with you. Sometimes an appeal makes sense, sometimes another treatment makes more sense, and sometimes the right answer is to look at your options again. We'd rather tell you honestly where you stand than leave you guessing.</p>
<p>Keep copies of anything your insurer sends you, including letters that explain a decision. They often say exactly what the plan wanted to see.</p>

<h2>What if you don't have coverage?</h2>
<p>Not having coverage for TMS doesn't mean you have no options. Depression can be treated in several ways, including medication management and a full evaluation to make sure we're treating the right thing. Come to the free consultation, tell us your situation and we'll go through what makes sense. We won't quote you a price we haven't confirmed, and we'll be upfront about costs before you commit to anything.</p>

<h2>Is TMS the right next step for you?</h2>
<p>Insurance is one part of the decision. The first part is whether TMS fits you. If antidepressants haven't been enough, see <a href="/signs-your-antidepressant-is-not-working">signs your antidepressant isn't working</a>, read about <a href="/anxiety-and-depression">anxiety and depression treatment</a> at Thrive, or find out <a href="/what-is-tms-therapy-like">what a TMS session is actually like</a>.</p>
<p>We're at 3707 East Southern Avenue #1096 in Mesa, close to Gilbert, Chandler, Queen Creek and Apache Junction. Call or text <?= e($practice['phone']) ?> to book your free TMS consultation or to ask about your benefits.</p>
<?php
$page['body'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
