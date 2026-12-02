<?php
require __DIR__ . '/inc/site.php';

$page = [
    'slug'        => 'conditions',
    'type'        => 'page',
    'title'       => 'Conditions We Treat in Mesa, AZ | Thrive Psychiatry',
    'description' => 'Care for depression, anxiety, bipolar, ADHD, insomnia, brain fog, schizophrenia, substance use and more in Mesa, AZ and by telehealth. Call (480) 849-9201.',
    'h1'          => 'Conditions We Treat',
    'eyebrow'     => 'What we help with',
    'intro'       => 'From depression and anxiety to ADHD, sleep and mood disorders, we take the time to understand what is going on and build a plan with you.',
    'cards'       => 'conditions',
    'related'     => ['services', 'psychiatric-evaluation', 'medication-management', 'tms-therapy'],
    'faqs'        => [
        ['What if I have more than one of these?', 'That\'s common. Anxiety and depression often travel together, and ADHD, sleep problems and mood can all affect each other. Your 90-minute first visit gives us time to look at the whole picture.'],
        ['Do you treat children and teens?', 'Yes. We see kids, teens and adults. Jennifer spent 22 years as a junior high and high school teacher before becoming a nurse practitioner, and working with young people is a real passion of hers.'],
        ['Do I need a diagnosis before I come in?', 'No. Many people come in simply knowing that something isn\'t right. Figuring out what\'s going on is part of a <a href="/psychiatric-evaluation">psychiatric evaluation</a>.'],
        ['What should I do in a mental health crisis?', 'Call or text 988 any time, call the Arizona Statewide Crisis Line at 1-844-534-4673 or the Southwest Washington Crisis Line at 1-800-626-8137, or call 911. Our office can\'t respond to emergencies. See our <a href="/crisis">crisis resources</a>.'],
    ],
];

ob_start(); ?>
<h2>Care that starts with your story</h2>
<p>A label only helps if it's the right one. Many of the people we see have struggled for years, sometimes with treatment that never quite fit. That's why every new patient at Thrive gets a full 90-minute first visit. We look at mood, sleep, focus, stress, health and history together, because these things rarely show up one at a time.</p>
<p>Once we understand what's going on, we decide on a plan with you. That might include <a href="/medication-management">medication management</a>, <a href="/tms-therapy">TMS with ExoMind</a> for depression that hasn't lifted with medication, practical changes, or a referral when someone else is better placed to help.</p>
<h2>Mood and anxiety</h2>
<p>We treat <a href="/depression-treatment">depression</a>, <a href="/anxiety-treatment">anxiety</a>, <a href="/bipolar-disorder">bipolar disorder</a> and other mood disorders, with the goal of getting you back to the life you want, not just feeling "less bad."</p>
<h2>Focus, thinking and sleep</h2>
<p>We offer in-person <a href="/adhd-testing">ADHD evaluations</a> for kids, teens and adults, and help with <a href="/insomnia">insomnia</a>, <a href="/brain-fog">brain fog</a> and <a href="/cognitive-decline">changes in memory and thinking</a>.</p>
<h2>Other conditions</h2>
<p>We also help with <a href="/anger-management">anger and irritability</a>, <a href="/schizophrenia">schizophrenia</a> and <a href="/substance-use-disorder">substance use</a>. If you don't see your concern listed, call or text <?= e($practice['phone']) ?> and ask. We'll tell you honestly whether we're the right fit.</p>
<?php
$page['body'] = ob_get_clean();

require __DIR__ . '/inc/content-page.php';
