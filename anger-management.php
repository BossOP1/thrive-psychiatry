<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'anger-management',
    'type'        => 'condition',
    'title'       => 'Anger Management in Mesa, AZ | Thrive Psychiatry & Wellness',
    'description' => 'Short fuse, outbursts or constant irritability? Find the cause behind anger and get treatment in Mesa, AZ or by telehealth. Call or text (480) 849-9201.',
    'h1'          => 'Anger Management in Mesa, AZ',
    'eyebrow'     => 'Anger & irritability',
    'intro'       => 'Anger is often a symptom of something else. We look for what is driving it, whether that is depression, anxiety, ADHD, trauma or something more, and treat that.',
    'about'       => ['@type' => 'MedicalCondition', 'name' => 'Anger and irritability', 'alternateName' => 'Intermittent explosive symptoms'],
    'related'     => ['depression-treatment', 'anxiety-treatment', 'adhd-testing', 'bipolar-disorder', 'substance-use-disorder'],
    'faqs'        => [
        ['Can anger really be a symptom of a mental health condition?', 'Yes. Irritability is a common symptom of depression, anxiety, ADHD, bipolar disorder, trauma and substance use, in both adults and children. When the underlying condition is treated, the anger often eases.'],
        ['My child or teen has angry outbursts. Can you help?', 'Yes. Jennifer works with children, teens and adults. Outbursts in young people can be linked to ADHD, anxiety, depression, trauma or difficulty with big feelings. A parent or guardian takes part in the visit. See <a href="/adhd-testing">ADHD evaluations</a>.'],
        ['What if I am worried about hurting someone or myself?', 'Please get help right away. Call or text 988, call 911, or in Arizona call 1-844-534-HOPE (4673). Thrive is not a crisis service. See our <a href="/crisis">crisis page</a>.'],
    ],
];

ob_start(); ?>
<h2>When anger is running the show</h2>
<p>You snap at people you love, then feel awful about it. Little things set you off. Your jaw is tight and your chest is hot before you know what happened. Or the anger comes out as sulking, cold silence or sarcasm. Maybe your partner, boss or kids have told you something has to change, and you agree.</p>
<p>Anger itself isn't a disorder. It's a normal emotion. It becomes a problem when it feels out of your control, when it's out of proportion to what happened, or when it's hurting your relationships, your job or your health. If that's you, there's a good chance something underneath is driving it. And that something can often be treated.</p>

<h2>How we help</h2>
<p>Thrive Psychiatry &amp; Wellness is a psychiatric practice. What we do is evaluate the cause of anger and irritability and treat the mental health conditions behind it, with medication when it's appropriate and with practical plans for daily life. If a skills class or counseling would help, we can talk about what to look for.</p>

<h2>What can sit underneath anger</h2>
<p>Irritability and anger show up in many conditions. In our office we most often see them connected to:</p>
<h3>Depression</h3>
<p>Many people picture sadness, but depression often looks like irritability, a short fuse and feeling worn down, especially in men and in teenagers. See <a href="/depression-treatment">depression treatment</a>.</p>
<h3>Anxiety</h3>
<p>When your body is stuck on high alert, small problems feel like threats. Anxiety can show up as snapping, impatience and feeling overwhelmed. See <a href="/anxiety-treatment">anxiety treatment</a>.</p>
<h3>ADHD</h3>
<p>Trouble with impulse control and frustration tolerance can make anger flare fast and fade just as quickly, in kids and adults. See <a href="/adhd-testing">ADHD testing and treatment</a>.</p>
<h3>Bipolar disorder</h3>
<p>Irritable, intense stretches, often with little sleep and a lot of energy, can be part of a mood episode. See <a href="/bipolar-disorder">bipolar disorder</a>.</p>
<h3>Trauma</h3>
<p>Past experiences can leave your nervous system quick to react. Anger can be a way of protecting yourself when you feel unsafe.</p>
<h3>Alcohol, drugs and withdrawal</h3>
<p>Substance use can lower your threshold for anger, and the days after stopping can bring irritability too. See <a href="/substance-use-disorder">substance use care</a>.</p>
<h3>Poor sleep, pain and stress</h3>
<p>Running on little sleep or living with chronic pain makes everyone shorter-tempered. See <a href="/insomnia">insomnia</a>.</p>
<p>Often it's a mix of two or three. That's why a quick visit rarely gets to the answer.</p>

<h2>How we approach it</h2>
<p>Your first visit is 90 minutes. We'll talk about what the anger looks like: how often it happens, what sets it off, how intense it gets, what you do when it hits, and what it has cost you. We'll also ask about mood, worry, attention, sleep, substances, health, family history and any past trauma. You decide how much to share, and nothing you say will be met with judgment. Many people tell us they've been afraid to bring this up.</p>
<p>We'll also ask about safety. If anger has led to violence, or you're worried it could, tell us. It helps us plan, and we'll help you find the right support.</p>
<p>From there we agree on a plan together. That may include:</p>
<ul>
    <li><strong>Treating the underlying condition</strong>, whether that's depression, anxiety, ADHD, bipolar disorder or something else we find.</li>
    <li><strong>Medication</strong>, when it makes sense and you want it. Some medicines can reduce irritability, impulsivity or emotional intensity depending on the cause. We'll explain the benefits, side effects and what to expect. See <a href="/medication-management">medication management</a>.</li>
    <li><strong>Practical skills</strong> to use in the moment, such as noticing your early warning signs, taking a pause, and cooling down before you respond.</li>
    <li><strong>Sleep, alcohol and routine changes</strong> that lower your baseline stress.</li>
    <li><strong>Counseling or a skills group</strong> if it would add to your plan. We can help you think through the right fit.</li>
</ul>
<p>The goal isn't to make you feel nothing. It's to give you more room between the trigger and the reaction, so you can respond the way you'd want to. We can't promise a particular result, because people respond differently, but we will work with you and adjust as we go.</p>

<h2>Anger in children and teens</h2>
<p>Outbursts in kids are rarely just bad behavior. They can be a sign of ADHD, anxiety, depression, trauma, learning difficulties or a child who is struggling to put big feelings into words. Jennifer Anderson, our psychiatric nurse practitioner and founder, spent 22 years as a junior high and high school teacher in general and special education before becoming a nurse practitioner, and she has a deep passion for working with children and adolescents. A parent or guardian takes part in the visit, since what you see at home is a big part of the picture.</p>

<h2>For partners and family</h2>
<p>Living with someone who has a hard time managing anger is exhausting, and sometimes frightening. If you're worried about your safety or your children's, please reach out to a crisis resource or call 911. If you're coming in as a family member, we welcome your observations when the patient agrees, and we'll help you understand what treatment can and can't do.</p>

<h2>Follow-up and getting started</h2>
<p>Follow-ups are 30 minutes, with room to talk about how the week went, not only to adjust a dose. You can text us at <?= e($practice['phone']) ?> with questions, refills or scheduling. Many follow-ups can be done by <a href="/telehealth-psychiatry">secure video</a> anywhere in Arizona or Washington.</p>
<p>Our Mesa office is at 3707 East Southern Avenue, an easy drive from Gilbert, Chandler, Queen Creek and Apache Junction. We're open until 8pm on Mondays, Tuesdays and Thursdays, with select Saturdays. We accept most major plans; see our <a href="/insurance">insurance page</a>. If you're in crisis, call or text 988 or call 911; see our <a href="/crisis">crisis page</a>.</p>
<?php
$page['body'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
