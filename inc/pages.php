<?php
/**
 * Every content page on the site, by group. Nav, hubs, footer, related links and
 * breadcrumbs read from here, so a new page only needs a line in this list plus its file.
 * slug => [label, one-line summary, icon]. Also add new pages to sitemap.xml.
 */

$site_pages = [
    'services' => [
        'tms-therapy'            => ['TMS Therapy (ExoMind)', 'Medication-free treatment for depression that hasn\'t lifted with medication alone. Free consultation.', 'zap'],
        'adhd-testing'           => ['ADHD Testing & Treatment', 'In-person ADHD evaluations for kids, teens and adults, then a plan that fits school, work and home.', 'target'],
        'medication-management'  => ['Medication Management', 'Thoughtful prescribing, 30-minute follow-ups and texting between visits.', 'pill'],
        'psychiatric-evaluation' => ['Psychiatric Evaluation', 'A full 90-minute first visit so we understand your whole story before we recommend anything.', 'clipboard'],
        'telehealth-psychiatry'  => ['Telehealth Psychiatry', 'Secure video visits anywhere in Arizona and Washington.', 'video'],
    ],
    'conditions' => [
        'depression-treatment'   => ['Depression', 'Medication, TMS with ExoMind, or both, with time to talk about what is really going on.', 'sun'],
        'anxiety-treatment'      => ['Anxiety', 'Care for constant worry, panic and the physical toll anxiety takes.', 'heart'],
        'bipolar-disorder'       => ['Bipolar Disorder', 'Careful diagnosis and steady medication management for bipolar and other mood disorders.', 'sun'],
        'adhd-testing'           => ['ADHD', 'Evaluations and treatment for children, teens and adults.', 'target'],
        'insomnia'               => ['Insomnia', 'Help for sleep that won\'t come or won\'t last, and the mood problems that travel with it.', 'moon'],
        'brain-fog'              => ['Brain Fog', 'Sorting out why focus and memory feel cloudy, and what helps.', 'zap'],
        'cognitive-decline'      => ['Cognitive Decline', 'A careful look at memory and thinking changes, and a plan for what comes next.', 'clipboard'],
        'anger-management'       => ['Anger & Irritability', 'Getting to the root of a short fuse, from mood and anxiety to ADHD.', 'heart'],
        'schizophrenia'          => ['Schizophrenia', 'Ongoing psychiatric care and medication management for schizophrenia.', 'users'],
        'substance-use-disorder' => ['Substance Use', 'In-person evaluation and treatment for substance use and the conditions that often come with it.', 'heart'],
    ],
    'locations' => [
        'psychiatry-mesa-az'      => ['Mesa, AZ', 'Our office on East Southern Avenue, home of ExoMind TMS.', 'pin'],
        'psychiatry-vancouver-wa' => ['Vancouver, WA', 'In-person and telehealth care for Southwest Washington.', 'pin'],
    ],
    'practice' => [
        'about-jennifer-anderson' => ['About Jennifer Anderson, PMHNP', 'Founder and psychiatric nurse practitioner.', 'users'],
        'insurance'               => ['Insurance', 'The plans we accept and how to check your benefits.', 'clipboard'],
        'faq'                     => ['FAQ', 'Answers about visits, telehealth, TMS, insurance and texting.', 'message'],
        'blog'                    => ['Blog', 'Plain answers to common questions about psychiatric care.', 'message'],
        'contact'                 => ['Contact & Appointments', 'Call, text or send a quick form.', 'phone'],
    ],
    // Hub pages (linked from nav and footer directly, so not listed in menus)
    'hubs' => [
        'services'   => ['All Services', 'Every treatment and service we offer, in one place.', 'clipboard'],
        'conditions' => ['Conditions We Treat', 'Depression, anxiety, ADHD, bipolar, sleep and more.', 'heart'],
    ],
    'blog' => [
        // BLOG-SCHEDULER:CARDS
'psychiatry-insurance-benefits-before-year-end' => ['Using psychiatry benefits before the year resets', 'What to check on your plan, and what to ask, before the new year.', 'clipboard'], // data-post-slug="psychiatry-insurance-benefits-before-year-end"
'holiday-blues-vs-depression' => ['Holiday blues or depression?', 'How to tell a rough December from depression, and when to get help.', 'sun'], // data-post-slug="holiday-blues-vs-depression"
        'what-is-tms-therapy-like'                      => ['What is a TMS session actually like?', 'What happens in the chair, how it feels and how a course of TMS fits into your week.', 'zap'],
        'signs-your-antidepressant-is-not-working'      => ['Signs your antidepressant isn\'t working', 'How to tell when it\'s time to revisit your medication, and what your options are.', 'pill'],
        'psychiatric-nurse-practitioner-vs-psychiatrist' => ['Psychiatric nurse practitioner vs. psychiatrist', 'What a PMHNP does, how training differs and what that means for your care.', 'users'],
        'does-insurance-cover-tms'                      => ['Does insurance cover TMS therapy?', 'How TMS coverage and prior authorization usually work, and how we help.', 'clipboard'],
    ],
];

$GLOBALS['site_pages'] = $site_pages;

if (!function_exists('page_info')) {
function page_info(string $slug): ?array
{
    foreach ($GLOBALS['site_pages'] as $group => $list) {
        if (isset($list[$slug])) {
            [$label, $summary, $icon] = $list[$slug];
            return ['slug' => $slug, 'group' => $group, 'label' => $label, 'summary' => $summary, 'icon' => $icon];
        }
    }
    return null;
}
}
