<?php
/**
 * Core services: shared by the homepage (cards, menus, form) and the service pages.
 * Order follows Jennifer's service priority; TMS is the featured card on the homepage.
 *
 * Page URLs reuse the old site's slugs where one existed, so their search history carries over.
 * Copy is adapted from the old site's service pages. Keep claims modest: "may help", never "cures".
 *
 * Page content blocks (rendered by inc/service-page.php):
 *   signs     checklist band under the hero
 *   sections  each: h, optional p (short paragraphs), optional cards [[icon|null, title, copy]],
 *             optional 'style' => 'rows' (numbered lines) or 'list' (compact checklist); default is a card grid,
 *             optional 'panel' => true to render as a dark feature panel,
 *             optional 'image' => [file, alt, object-position class] for a photo beside the text
 *             (stock photos are placeholders: swap for real Thrive photography)
 *   steps     numbered "how it works" row
 *   faqs      [question, answer]
 *
 * Section photos are free Unsplash photos (unsplash.com/license), saved under their subject name
 * in assets/img. Swap for real Thrive photography when available.
 *
 * Card photos are Unsplash placeholders: ADHD by Compare Fibre, Medication by Alef Morais,
 * Mood by Brooke Cagle, Evaluations by Christina @ wocintechchat.com.
 */

$services = [

    // ------------------------------------------------------------------ TMS
    [
        'url'   => 'transcranial-magnetic-stimulation',
        'title' => 'TMS with ExoMind',
        'blurb' => 'A modern, medication-free treatment for depression that hasn\'t lifted with medication alone. Sit back, relax, and get on with your day.',
        'short' => 'Medication-free depression treatment',
        'icon'  => 'zap',
        'tag'   => 'Free consultation',
        'image' => 'exomind-patient.webp',
        'pos'   => 'object-[70%_center]',

        'meta_title' => 'ExoMind TMS Therapy in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'ExoMind Transcranial Magnetic Stimulation (TMS) in Mesa, AZ for depression that hasn\'t improved with medication. Non-invasive, no anesthesia. Free consultation.',
        'h1'         => 'When medication isn\'t enough, there\'s ExoMind.',
        'lede'       => 'ExoMind is a modern form of Transcranial Magnetic Stimulation (TMS). It uses gentle magnetic pulses to stimulate areas of the brain involved in mood and focus, with no surgery, no anesthesia and no medication.',
        'cta'        => 'Book a Free Consultation',

        'signs_title' => 'ExoMind may be worth exploring if',
        'signs' => [
            'Your depression hasn\'t improved enough with medication or therapy',
            'You\'ve had trouble tolerating medication side effects',
            'You\'d prefer a medication-free option',
            'You want to support focus, memory and mental sharpness',
        ],

        'sections' => [
            [
                'h' => 'What is TMS?',
                'p' => [
                    'Transcranial Magnetic Stimulation (TMS) uses magnetic pulses to stimulate targeted areas of the brain. ExoMind is the device we use to deliver it. It targets the dorsolateral prefrontal cortex, an area involved in mood regulation, decision-making and impulse control.',
                ],
                'cards' => [
                    ['shield', 'Non-invasive', 'No surgery, no anesthesia and no sedation.'],
                    ['pill', 'Medication-free', 'An option that doesn\'t add another prescription.'],
                    ['clock', 'No downtime', 'Drive yourself home and get back to your day.'],
                    ['heart', 'Comfortable', 'You stay awake and relaxed in the treatment chair.'],
                ],
            ],
            [
                'h' => 'Who it may help',
                'image' => ['couch-talk-man.webp', 'Woman talking with her provider on a sofa', 'object-center'],
                'p' => [
                    'Not everyone is a good fit. Your free consultation includes a review of your health history so we can tell you honestly whether ExoMind makes sense for you.',
                ],
                'cards' => [
                    ['sun', 'Treatment-resistant depression', 'For adults whose depression hasn\'t improved enough after medication or other treatments.'],
                    ['pill', 'Medication-averse patients', 'For people who\'d rather avoid medication or have struggled with side effects.'],
                    ['target', 'Cognitive tune-up', 'For people who want to support mental performance, including concerns about cognitive decline.'],
                ],
            ],
            [
                'h' => 'What a session feels like',
                'image' => ['exomind-applicator.webp', 'Close-up of the ExoMind applicator', 'object-center'],
                'panel' => true,
                'p' => [
                    'You check in, get comfortable in the treatment chair, and your provider positions the ExoMind device. Magnetic pulses are delivered while you relax, and your provider checks on your comfort throughout. When you\'re done, you can head straight back to work, school or home.',
                ],
            ],
        ],

        'steps_title' => 'Your ExoMind journey',
        'steps' => [
            ['Free consultation', 'We review your symptoms, past treatments, health history and goals, and answer your questions.'],
            ['Six treatment sessions', 'Each session is delivered in our Mesa office while you stay awake and comfortable.'],
            ['Progress review', 'After your sixth session we review how you\'re doing and plan the right next steps together.'],
        ],

        'faqs' => [
            ['Does ExoMind hurt?', 'ExoMind is non-invasive and most people describe it as comfortable. Your provider checks in with you throughout each session.'],
            ['Is it safe?', 'TMS doesn\'t involve surgery, anesthesia or sedation. Before starting, your provider reviews your medical history to make sure ExoMind is appropriate for you.'],
            ['How many sessions will I need?', 'The ExoMind journey is six sessions, followed by a progress review. Your provider will walk you through the recommended schedule.'],
            ['How much does it cost?', 'We\'ll go over current pricing and any financing options during your free consultation, so you know the full cost before you decide.'],
            ['What if it doesn\'t work for me?', 'People respond differently. We track your progress throughout and, if you don\'t see the improvement you hoped for, we\'ll talk through other options.'],
        ],
    ],

    // ------------------------------------------------------------------ ADHD
    [
        'url'   => 'adhd-testing',
        'title' => 'ADHD Evaluations & Treatment',
        'blurb' => 'Thorough, in-person evaluations for kids, teens and adults, followed by a treatment plan that fits your work, school and family life.',
        'short' => 'In-person evaluations for kids, teens & adults',
        'icon'  => 'target',
        'image' => 'service-adhd.webp',
        'pos'   => 'object-[30%_center]',

        'meta_title' => 'ADHD Testing & Treatment in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'In-person ADHD evaluations for children, teens and adults in Mesa, AZ, including TOVA computerized testing, followed by a treatment plan built around school, work and family.',
        'h1'         => 'ADHD testing and treatment for the whole family.',
        'lede'       => 'Thorough, in-person evaluations for kids, teens and adults, followed by a plan that fits your school, work and home life. Not just a prescription.',
        'cta'        => 'Request an ADHD Evaluation',

        'signs_title' => 'Common signs of ADHD',
        'signs' => [
            'Always on the go, or hard to sit still to finish a task',
            'Losing things like assignments, keys or phone',
            'Starting tasks and rarely finishing them',
            'Disorganization and poor time management',
            'Impulsive decisions, a quick temper or mood swings',
            'Easily frustrated, with few coping skills',
        ],

        'sections' => [
            [
                'h' => 'ADHD looks different at every age',
                'image' => ['therapist-girl.webp', 'Provider talking with a young girl on a sofa', 'object-center'],
                'p' => [
                    'ADHD affects attention and impulse control, and sometimes causes hyperactivity. It\'s present from early childhood but often goes unrecognized, especially without hyperactivity. It also runs in families: it\'s common for a parent and several siblings to all be living with it.',
                ],
                'cards' => [
                    ['users', 'Children', 'Struggles at school, trouble following directions, and friction with friends and family.'],
                    ['book', 'Teens', 'Missed assignments, disorganization, impulsive choices and big emotions.'],
                    ['clock', 'Adults', 'Working hard all day but getting little done, forgotten bills, job changes and unfinished projects.'],
                ],
            ],
            [
                'h' => 'How we test for ADHD',
                'style' => 'rows',
                'p' => [
                    'There\'s no blood test for ADHD. A diagnosis comes from a thorough, in-person evaluation of your background, school history and relationships, plus rating scales from you, or for a child, from parents and teachers.',
                    'We also use the TOVA (Test of Variables of Attention), a computerized test for ages 4 and up that measures attention, consistency, processing speed, distractibility and self-control. Language and learning disabilities don\'t affect the results. We use it three times:',
                ],
                'cards' => [
                    [null, 'Baseline', 'Before any treatment, so we know your starting point.'],
                    [null, 'On medication', 'To see how you compare with others your age and sex.'],
                    [null, 'Fine-tuning', 'After an adjustment, or when symptoms change. All three are covered by the initial testing fee.'],
                ],
            ],
            [
                'h' => 'Treatment that goes beyond medication',
                'image' => ['mother-boy.webp', 'Mother and young son smiling at each other', 'object-center'],
                'panel' => true,
                'p' => [
                    'For many people, medication makes a real difference. But it isn\'t enough on its own. Strategies, routines and recognizing your own patterns matter just as much, and parents and partners benefit from learning how to help and reduce conflict at home.',
                    'Jennifer spent 22 years as a special and general education teacher, and Weston specializes in ADHD for all ages. Together they bring a practical understanding of how ADHD shows up at school, at work and at home.',
                ],
            ],
        ],

        'steps_title' => 'How it works',
        'steps' => [
            ['Intake forms', 'Once you\'re booked, you\'ll complete forms in the patient portal. For kids, we may ask for input from teachers too.'],
            ['In-person evaluation', 'A thorough visit in our Mesa office, including TOVA testing.'],
            ['Your plan', 'We build a plan together: medication if it\'s right for you, plus strategies for school, work and home.'],
            ['Follow-up', 'Follow-ups can usually be done by telehealth, with re-testing to fine-tune treatment.'],
        ],

        'faqs' => [
            ['What ages do you evaluate?', 'We evaluate children, teens and adults. TOVA testing can be used from age 4 and up.'],
            ['Can the evaluation be done by telehealth?', 'ADHD evaluations need to be done in person. Follow-up visits can usually be done by secure video.'],
            ['Do I have to take medication?', 'No. Medication is one option, and we\'ll talk through the pros and cons together. Every plan also includes practical strategies and routines.'],
        ],
    ],

    // ------------------------------------------------------------------ Medication management
    [
        'url'   => 'medication-management',
        'title' => 'Medication Management',
        'blurb' => 'Thoughtful prescribing and real follow-up. We adjust together, and you can text us between visits.',
        'short' => 'Thoughtful prescribing, real follow-up',
        'icon'  => 'pill',
        'image' => 'service-medication.webp',
        'pos'   => 'object-[center_30%]',

        'meta_title' => 'Psychiatric Medication Management in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'Psychiatric medication management for children, teens and adults in Mesa, AZ and Vancouver, WA. Careful prescribing, 30-minute follow-ups, telehealth visits and texting between appointments.',
        'h1'         => 'Medication management that actually manages.',
        'lede'       => 'Thoughtful prescribing and real follow-up. We make decisions together, adjust as you go, and you can text us between visits.',
        'cta'        => 'Request an Appointment',

        'signs_title' => 'This may be a good fit if',
        'signs' => [
            'You\'re thinking about medication for the first time',
            'Your current medication isn\'t working the way you hoped',
            'You\'re dealing with side effects you don\'t like',
            'You feel rushed through short appointments elsewhere',
            'You\'re taking several medications and want a fresh review',
            'You want a provider who also works with your therapist',
        ],

        'sections' => [
            [
                'h' => 'Medication is a tool, not the whole plan',
                'image' => ['therapist-listens.webp', 'Provider listening to a patient during a session', 'object-center'],
                'p' => [
                    'Medication helps when it\'s appropriate. But at Thrive we don\'t believe in just prescribing medication. Your plan covers the whole picture, and we\'re happy to partner with your therapist.',
                ],
                'cards' => [
                    ['pill', 'The right medication', 'Chosen carefully, at the right dose, for your symptoms and goals.'],
                    ['users', 'Therapy', 'We recommend therapists and coordinate with the one you already see.'],
                    ['target', 'Strategies & skills', 'Practical tools, routines and changing negative self-talk.'],
                    ['moon', 'Everyday health', 'Sleep, movement and stress all affect how medication works.'],
                ],
            ],
            [
                'h' => 'What we prescribe for',
                'style' => 'list',
                'p' => [
                    'We manage psychiatric medication for children, teens and adults across a wide range of conditions.',
                ],
                'cards' => [
                    ['sun', 'Depression & anxiety', 'Including panic attacks, social anxiety and OCD.'],
                    ['target', 'ADHD', 'Stimulant and non-stimulant options after an in-person evaluation.'],
                    ['trend', 'Bipolar & mood disorders', 'Including bipolar I, bipolar II and cyclothymia.'],
                    ['moon', 'Insomnia & sleep problems', 'Trouble falling asleep, staying asleep or waking too early.'],
                    ['heart', 'PTSD & trauma', 'Support for nightmares, anxiety and mood after trauma.'],
                    ['clipboard', 'Schizophrenia', 'Ongoing care with careful monitoring.'],
                    ['shield', 'Substance use', 'Evaluations are done in person in our office.'],
                    ['users', 'Kids\' behavioral challenges', 'Including ODD and emotional behavioral disorders.'],
                ],
            ],
            [
                'h' => 'How we prescribe',
                'p' => [
                    'Finding the right medication and dose can take some fine-tuning. Here\'s how we approach it.',
                ],
                'cards' => [
                    ['book', 'Your full story first', 'We review your history, past medications, other prescriptions, supplements and health conditions before recommending anything.'],
                    ['trend', 'Careful adjustments', 'We start thoughtfully and adjust based on how you actually respond, not on a one-size-fits-all schedule.'],
                    ['check', 'Only what you need', 'We aim for the simplest plan that works, and regularly review whether each medication is still helping.'],
                    ['message', 'Nothing left unexplained', 'You\'ll know why we chose a medication, what to expect, how long it may take and which side effects to watch for.'],
                    ['link', 'Connected care', 'With your permission, we coordinate with your primary care provider, therapist and family.'],
                    ['users', 'Decisions made with you', 'You\'re part of every decision. If something doesn\'t feel right, we change course together.'],
                ],
            ],
            [
                'h' => 'What happens at a follow-up',
                'image' => ['telehealth-laptop.webp', 'Provider meeting with a patient by video call', 'object-center'],
                'panel' => true,
                'p' => [
                    'Follow-ups are 30 minutes, not a quick refill check, and most can be done by secure telehealth anywhere in Arizona or Washington. Each visit, we talk through:',
                ],
                'cards' => [
                    [null, 'How you\'ve been feeling', 'Mood, focus, anxiety and anything new since last time.'],
                    [null, 'Benefits & side effects', 'What\'s working and what isn\'t.'],
                    [null, 'Sleep, appetite & energy', 'The everyday signs of how medication is affecting you.'],
                    [null, 'Next steps', 'Continue, adjust, switch or, when it makes sense, safely taper.'],
                ],
            ],
            [
                'h' => 'Support between visits',
                'image' => ['hands-comfort.webp', 'Two people holding hands across a table in support', 'object-center'],
                'p' => ['You don\'t have to wait for your next appointment to get help. Between visits, we\'re a text away.'],
                'cards' => [
                    ['message', 'Text the office', 'Questions, refills or rescheduling. Text ' . $practice['phone'] . ' and we reply fast.'],
                    ['shield', 'Insurance help', 'If your insurance needs a prior authorization for a medication, we work with them for you.'],
                    ['calendar', 'Patient portal', 'Forms, appointment details and secure messages in one place.'],
                ],
            ],
            [
                'h' => 'Taking your medication safely',
                'style' => 'rows',
                'cards' => [
                    ['check', 'Take it as prescribed', 'Same time each day, at the dose we agreed on.'],
                    ['x', 'Don\'t stop suddenly', 'Some medications need to be tapered. Talk to us before you stop or change anything.'],
                    ['clipboard', 'Tell us everything', 'Let us know about other prescriptions, over-the-counter medicines, supplements, alcohol and other substances.'],
                    ['phone', 'Know who to call', 'In a crisis, call or text 988, or call 911. Our office can\'t respond to emergencies.'],
                ],
            ],
        ],

        'steps_title' => 'How it works',
        'steps' => [
            ['Full evaluation', 'Your first visit is a comprehensive 90-minute evaluation, so we understand your whole story first.'],
            ['A shared plan', 'If medication is right for you, we choose it together and explain what to expect.'],
            ['30-minute follow-ups', 'Regular check-ins, usually by telehealth, to see how it\'s working and adjust.'],
            ['Text between visits', 'Questions or refills? Text the office. We reply fast.'],
        ],

        'faqs' => [
            ['How long until my medication starts working?', 'It depends on the medication. Some work within days, while many antidepressants and anti-anxiety medications take a few weeks to reach their full effect. We\'ll tell you what to expect for yours.'],
            ['Will I have to take medication forever?', 'Not necessarily. Some people take medication for a period of time, others longer term. We review your plan regularly and, when it makes sense, can talk about tapering safely.'],
            ['Can you take over medication another provider prescribed?', 'Yes. We start with a full evaluation so we understand your history, then decide together whether to continue, adjust or change your current medication.'],
            ['Do you prescribe for children and teens?', 'Yes. We care for children, adolescents and adults, and we involve parents in every decision for younger patients.'],
            ['Do you prescribe ADHD medication?', 'Yes, after an in-person ADHD evaluation. Follow-ups can usually be done by telehealth.'],
            ['Are follow-ups done by telehealth?', 'Most follow-ups can be done by secure video in Arizona and Washington.'],
            ['What if I have a question between appointments?', 'Text us at the office number. Please don\'t text in an emergency. Call or text 988, or call 911.'],
        ],
    ],

    // ------------------------------------------------------------------ Mood
    [
        'url'   => 'anxiety-and-depression',
        'title' => 'Depression, Anxiety & Mood',
        'blurb' => 'Care for depression, anxiety, bipolar and other mood disorders, centered on getting you back to the life you want.',
        'short' => 'Depression, anxiety, bipolar & more',
        'icon'  => 'sun',
        'image' => 'service-mood.webp',
        'pos'   => 'object-[center_25%]',

        'meta_title' => 'Depression, Anxiety & Bipolar Treatment in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'Psychiatric care for depression, anxiety, bipolar disorder and other mood disorders for children, teens and adults in Mesa, AZ and Vancouver, WA. Telehealth available.',
        'h1'         => 'Feel more like yourself again.',
        'lede'       => 'Care for depression, anxiety, bipolar disorder and other mood disorders, for children, teens and adults. Centered on getting you back to the life you want.',
        'cta'        => 'Request an Appointment',

        'signs_title' => 'You might be noticing',
        'signs' => [
            'Losing interest in things you used to enjoy',
            'Trouble sleeping, or sleeping too much',
            'Constant worry, or a racing heart and the urge to escape',
            'Feeling worthless, guilty or exhausted',
            'Trouble concentrating at work or school',
            'Periods of unusually high energy, little sleep and risky choices',
        ],

        'sections' => [
            [
                'h' => 'Why anxiety and depression often go together',
                'image' => ['woman-laptop-stressed.webp', 'Woman looking tired and stressed at her laptop', 'object-center'],
                'panel' => true,
                'p' => [
                    'Picture a seesaw with anxiety on one end and depression on the other. Sometimes one side is a lot higher, and sometimes you\'re in the middle feeling balanced. The two often show up together, and many treatments help with both.',
                ],
            ],
            [
                'h' => 'Anxiety takes many forms',
                'style' => 'list',
                'p' => [
                    'Anxiety is a normal emotion that keeps us alert to danger. It becomes a problem when it\'s persistent and gets in the way of daily life.',
                ],
                'cards' => [
                    [null, 'Generalized anxiety', 'Ongoing worry that touches many parts of life.'],
                    [null, 'Social anxiety', 'Intense stress around other people.'],
                    [null, 'Panic attacks', 'A racing heart, sweating, flushing and the urge to escape.'],
                    [null, 'Separation anxiety', 'Often seen in children leaving a caregiver.'],
                    [null, 'OCD', 'A persistent need for order, perfection and control.'],
                ],
            ],
            [
                'h' => 'Depression',
                'image' => ['stock-2.webp', 'Woman smiling on a breezy beach', 'object-[center_30%]'],
                'p' => [
                    'Feeling down after a breakup, a loss or a hard stretch at work is normal. It becomes depression when it lasts and affects how you function day to day. It can affect children, teens and adults of any age.',
                    'When depression hasn\'t improved with medication, we also offer ExoMind TMS, a non-invasive, medication-free option.',
                ],
            ],
            [
                'h' => 'Bipolar and other mood disorders',
                'p' => [
                    'Mood disorders combine low, depressive periods with periods of mania. We diagnose and treat bipolar I, bipolar II and cyclothymia. Mania can look like:',
                ],
                'cards' => [
                    ['moon', 'Little sleep', 'Staying up most of the night without feeling tired.'],
                    ['zap', 'Huge new projects', 'Suddenly reorganizing every closet or starting a book.'],
                    ['message', 'Nonstop talking', 'Far more talkative than usual, hard to get a word in.'],
                    ['trend', 'Risky behavior', 'Overspending, reckless driving or other risky choices.'],
                ],
            ],
        ],

        'steps_title' => 'How it works',
        'steps' => [
            ['Full evaluation', 'A 90-minute first visit so we understand your history, your goals and what\'s getting in the way.'],
            ['Your plan', 'Therapy recommendations, strategies and medication if it\'s appropriate, decided together.'],
            ['Ongoing care', '30-minute follow-ups, usually by telehealth, plus texting between visits.'],
        ],

        'faqs' => [
            ['Do you treat children and teens?', 'Yes. We care for children, adolescents and adults.'],
            ['Can I be seen by telehealth?', 'Many visits can be done by secure video anywhere in Arizona or Washington.'],
            ['What if medication hasn\'t helped my depression?', 'Let\'s talk about it. We may adjust your plan, and ExoMind TMS may be an option. TMS consultations are free.'],
        ],
    ],

    // ------------------------------------------------------------------ Evaluations
    [
        'url'   => 'psychiatric-evaluations',
        'title' => 'Comprehensive Psychiatric Evaluations',
        'blurb' => 'A full 90-minute first visit, so we understand your whole story before we make any recommendations.',
        'short' => 'A full 90-minute first visit',
        'icon'  => 'clipboard',
        'image' => 'service-evaluations.webp',
        'pos'   => 'object-[center_35%]',

        'meta_title' => 'Psychiatric Evaluations in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'Comprehensive 90-minute psychiatric evaluations for children, teens and adults in Mesa, AZ and Vancouver, WA. In person or by telehealth.',
        'h1'         => 'A first visit that takes its time.',
        'lede'       => 'Most practices give you about 15 minutes. Your first visit at Thrive is a full 90, so we understand your whole story before we recommend anything.',
        'cta'        => 'Request an Evaluation',

        'signs_title' => 'An evaluation can help if',
        'signs' => [
            'Something feels off, but you\'re not sure what',
            'You\'d like a clear diagnosis and a plan',
            'You\'re worried about your child\'s mood or behavior',
            'You want a second opinion on a past diagnosis',
        ],

        'sections' => [
            [
                'h' => 'Why 90 minutes?',
                'panel' => true,
                'p' => [
                    'Because you deserve to be heard. A longer first visit lets us understand your history, your goals and what\'s been getting in your way, so your plan is built around you, not a checklist.',
                ],
            ],
            [
                'h' => 'We look at the whole person',
                'image' => ['hero-family-1280.webp', 'Smiling mother and two daughters sitting together outdoors', 'object-[center_30%]'],
                'p' => [
                    'Think of your health as a four-legged chair. If one leg is short, the whole chair wobbles, so we talk about all four.',
                ],
                'cards' => [
                    ['heart', 'Physical', 'Sleep, nutrition, movement and medical conditions.'],
                    ['users', 'Social', 'Family, friends, coworkers and support.'],
                    ['target', 'Functional', 'How work, school and daily life are going.'],
                    ['sun', 'Mental', 'Your mood, thoughts and emotions.'],
                ],
            ],
            [
                'h' => 'You help build the plan',
                'image' => ['stock-3.webp', 'Couple smiling and sharing coffee at home', 'object-center'],
                'p' => [
                    'At the end of your evaluation, we talk through what we found and create a plan together. That might include therapy recommendations, practical strategies, medication when it\'s appropriate, or ExoMind TMS. You\'re part of every decision.',
                ],
            ],
        ],

        'steps_title' => 'What to expect',
        'steps' => [
            ['Book', 'Request a time online or call or text the office. We\'ll be in touch to confirm.'],
            ['Complete intake forms', 'You\'ll get a link to set up your patient portal. Completing forms ahead of time lets us review your information before we meet.'],
            ['Your 90-minute visit', 'In person in Mesa or by secure telehealth. For telehealth, log in to the portal a few minutes early.'],
            ['Your plan', 'We finish by building a plan together and scheduling follow-up.'],
        ],

        'faqs' => [
            ['Can my evaluation be done by telehealth?', 'Most can. ADHD and substance use evaluations need to be done in person.'],
            ['Do you see children?', 'Yes. We evaluate children, adolescents and adults.'],
            ['What insurance do you accept?', 'We accept Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Tricare and United Healthcare/Optum. Not sure about your plan? Text us and we\'ll check.'],
        ],
    ],
];
