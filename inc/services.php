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
        'blurb' => 'A modern, non-invasive treatment option for depression that has not improved with medication alone. Sit back, relax, and return to your daily routine after treatment.',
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
            ['A full course of 36 sessions', 'Sessions are scheduled over several weeks in our Mesa office, and you stay awake and comfortable throughout each one.'],
            ['Progress reviews', 'We check in on how you\'re doing as treatment goes on, and plan the right next steps together when your course is complete.'],
        ],

        'faqs' => [
            ['Does ExoMind hurt?', 'ExoMind is non-invasive and most people describe it as comfortable. Your provider checks in with you throughout each session.'],
            ['Is it safe?', 'TMS doesn\'t involve surgery, anesthesia or sedation. Before starting, your provider reviews your medical history to make sure ExoMind is appropriate for you.'],
            ['How many sessions will I need?', 'A full course of ExoMind treatment is 36 sessions, scheduled over several weeks. Your provider will walk you through the recommended schedule at your free consultation.'],
            ['How much does it cost?', 'Your cost depends on whether you qualify for insurance coverage and on your plan\'s copays. If you\'re paying privately, financing options are available. We\'ll go over all of this at your free consultation, so you know the full cost before you decide.'],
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
        'hero'  => ['adhd-family-consult.webp', 'Provider talking with a boy and his grandfather', 'aspect-video'],

        'meta_title' => 'ADHD Testing & Treatment in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'In-person ADHD evaluations for children, teens and adults in Mesa, AZ, including TOVA computerized testing, then a treatment plan built around your life.',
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
            'Difficulty sustaining attention or following instructions',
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
                    'There\'s no blood test for ADHD. A diagnosis comes from a thorough, in-person evaluation of your background, school history, and relationships. This also includes rating scales from you or, for a child, from parents and teachers.',
                    'We also use the TOVA (Test of Variables of Attention), a computerized assessment that measures attention and impulse control. The results are considered alongside clinical evaluations, medical history, and other relevant information to support an accurate diagnosis.',
                    'We may use it at three points in your care:',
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
                    'Medication can be an important part of ADHD treatment for many individuals. Depending on individual needs, treatment may also include behavioral strategies, structured routines, and practical tools to support daily functioning at school, work, and home. Parents and partners may also benefit from guidance on how to provide support.',
                    'Jennifer spent 22 years as a special and general education teacher, so she brings a practical understanding of how ADHD shows up at school, at work, and at home.',
                ],
            ],
        ],

        'steps_title' => 'How it works',
        'steps' => [
            ['Intake forms', 'You\'ll complete forms in the patient portal before we schedule your evaluation. For kids, we may ask for input from teachers too.'],
            ['In-person evaluation', 'A thorough visit in our Mesa office, including TOVA testing.'],
            ['Your plan', 'We build a plan together: medication if it\'s right for you, plus strategies for school, work and home.'],
            ['Follow-up', 'Follow-ups can usually be done by telehealth, with re-testing to fine-tune treatment.'],
        ],

        'faqs' => [
            ['What ages do you evaluate?', 'We evaluate children, teens and adults. TOVA testing can be used from age 4 and up.'],
            ['Can the evaluation be done by telehealth?', 'ADHD evaluations need to be done in-person. Follow-up visits can usually be done by secure video.'],
            ['Do I have to take medication?', 'No. Medication is one option, and we\'ll talk through the pros and cons together. Every plan also includes practical strategies and routines.'],
        ],
    ],

    // ------------------------------------------------------------------ Medication management
    [
        'url'   => 'medication-management',
        'title' => 'Medication Management',
        'blurb' => 'Thoughtful prescribing and real follow-up. We adjust together, and you can text us between visits.',
        'short' => 'Thoughtful prescribing and ongoing follow-up care',
        'icon'  => 'pill',
        'image' => 'service-medication.webp',
        'pos'   => 'object-[center_30%]',
        'hero'  => ['medication-consult.webp', 'Provider discussing medication with a patient', 'aspect-video'],

        'meta_title' => 'Psychiatric Medication Management in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'Psychiatric medication management for children, teens and adults in Mesa, AZ and Vancouver, WA. Careful prescribing, telehealth visits and texting.',
        'h1'         => 'Personalized medication management for your mental health.',
        'lede'       => 'Thoughtful prescribing, personalized treatment plans, and ongoing support. We work with you to monitor your progress, address concerns, and make adjustments as needed.',
        'cta'        => 'Request an Appointment',

        'signs_title' => 'This may be a good fit if',
        'signs' => [
            'You\'re considering medication as part of your treatment',
            'Your current medication isn\'t providing adequate symptom relief',
            'You\'re experiencing medication-related side effects',
            'You\'re looking for more comprehensive medication management',
            'You would like a review of your current medications',
            'You\'re looking for coordinated mental health care',
        ],

        'sections' => [
            [
                'h' => 'A comprehensive approach to medication management',
                'image' => ['therapist-listens.webp', 'Provider listening to a patient during a session', 'object-center'],
                'p' => [
                    'Medication can play an important role in mental health treatment. At Thrive, we take a comprehensive approach that considers your symptoms, medical history, lifestyle, and overall treatment goals. When appropriate, we also coordinate care with your therapist and other healthcare providers.',
                ],
                'cards' => [
                    ['pill', 'The right medication', 'Chosen carefully, at the right dose, for your symptoms and goals.'],
                    ['users', 'Therapy', 'We recommend therapists and coordinate with the one you already see.'],
                    ['target', 'Strategies & skills', 'Practical tools, routines and changing negative self-talk.'],
                    ['moon', 'Everyday health', 'Sleep, physical activity, and stress management can support your overall mental health and treatment goals.'],
                ],
            ],
            [
                'h' => 'Conditions we support through medication management',
                'style' => 'list',
                'p' => [
                    'We manage psychiatric medication for children, teens and adults across a wide range of conditions.',
                ],
                'cards' => [
                    ['sun', 'Depression & anxiety', 'Including depressive disorders, generalized anxiety, social anxiety, and panic disorder.'],
                    ['target', 'ADHD', 'Personalized medication options following a comprehensive in-person evaluation.'],
                    ['trend', 'Bipolar & mood disorders', 'Including bipolar I, bipolar II and cyclothymia.'],
                    ['moon', 'Insomnia & sleep problems', 'Trouble falling asleep, staying asleep or waking too early.'],
                    ['heart', 'PTSD & trauma', 'Support for nightmares, anxiety and mood after trauma.'],
                    ['clipboard', 'Schizophrenia', 'Ongoing care with careful monitoring.'],
                    ['shield', 'Substance use', 'Substance use disorder treatment and medication management, when clinically appropriate.'],
                    ['users', 'Kids\' behavioral challenges', 'Behavioral and emotional concerns in children and adolescents.'],
                ],
            ],
            [
                'h' => 'How we prescribe',
                'p' => [
                    'Finding the right medication and dose can take some fine-tuning. Here\'s how we approach it.',
                ],
                'cards' => [
                    ['book', 'Comprehensive evaluation', 'We review your history, past medications, other prescriptions, supplements and health conditions before recommending anything.'],
                    ['trend', 'Personalized medication adjustments', 'We start thoughtfully and adjust based on how you actually respond, not on a one-size-fits-all schedule.'],
                    ['check', 'Thoughtful prescribing', 'We aim for the simplest plan that works, and regularly review whether each medication is still helping.'],
                    ['message', 'Patient education', 'You\'ll know why we chose a medication, what to expect, how long it may take and which side effects to watch for.'],
                    ['link', 'Coordinated care', 'With your permission, we coordinate with your primary care provider, therapist and family.'],
                    ['users', 'Shared decision-making', 'You\'re part of every decision. If something doesn\'t feel right, we change course together.'],
                ],
            ],
            [
                'h' => 'What happens at a follow-up',
                'image' => ['telehealth-laptop.webp', 'Provider meeting with a patient by video call', 'object-center'],
                'panel' => true,
                'p' => [
                    'Follow-up appointments are designed to monitor your progress, review medication effectiveness, address side effects, and make treatment adjustments when needed. Many follow-up visits are available through secure telehealth in Arizona and Washington, when clinically appropriate.',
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
                'p' => ['Our team is available to assist with routine questions, medication refill requests, and appointment-related concerns between scheduled visits.'],
                'cards' => [
                    ['message', 'Text the office', 'Contact our office at ' . $practice['phone'] . ' for routine questions, refill requests, or appointment changes.'],
                    ['shield', 'Insurance help', 'If your insurance needs a prior authorization for a medication, we work with them for you.'],
                    ['calendar', 'Patient portal', 'Forms, appointment details and secure messages in one place.'],
                ],
            ],
            [
                'h' => 'Taking your medication safely',
                'style' => 'rows',
                'cards' => [
                    ['check', 'Take medication as prescribed', 'Follow your provider\'s instructions regarding medication dosage, timing, and frequency.'],
                    ['x', 'Consult your provider before making changes', 'Speak with your provider before stopping, adjusting, or changing your medication.'],
                    ['clipboard', 'Keep your provider informed', 'Share information about other prescriptions, over-the-counter medications, supplements, alcohol, and other substance use.'],
                    ['phone', 'Know when to seek immediate help', 'For a mental health crisis, call or text 988. For a medical emergency or immediate danger, call 911.'],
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
            ['How long until my medication starts working?', 'The time it takes for medication to become effective varies depending on the medication, condition, and individual response. Your provider will explain what to expect and monitor your progress.'],
            ['Will I have to take medication forever?', 'Not necessarily. The duration of treatment depends on your condition, symptoms, and individual needs. Your provider will regularly review your treatment plan and discuss any appropriate adjustments.'],
            ['Can you take over medication another provider prescribed?', 'We begin with a comprehensive evaluation and review of your current medications to determine whether continuing, adjusting, or changing your treatment is appropriate.'],
            ['Do you prescribe for children and teens?', 'Yes. We provide age-appropriate psychiatric care for children, adolescents, and adults, involving parents or guardians as appropriate.'],
            ['Do you prescribe ADHD medication?', 'Medication may be recommended following a comprehensive in-person ADHD evaluation, when clinically appropriate. Follow-up appointments may be available through telehealth.'],
            ['Are follow-ups done by telehealth?', 'Many follow-up appointments are available through secure telehealth for patients in Arizona and Washington, depending on individual treatment needs and applicable prescribing requirements.'],
            ['What if I have a question between appointments?', 'You may contact our office for routine questions or medication refill requests. For a mental health crisis, call or text 988. For a medical emergency or immediate danger, call 911.'],
        ],
    ],

    // ------------------------------------------------------------------ Mood
    [
        'url'   => 'anxiety-and-depression',
        'title' => 'Depression, Anxiety & Mood Disorders',
        'blurb' => 'Care for depression, anxiety, bipolar and other mood disorders, centered on getting you back to the life you want.',
        'short' => 'Depression, anxiety, bipolar disorder, and more',
        'icon'  => 'sun',
        'image' => 'service-mood.webp',
        'pos'   => 'object-[center_25%]',
        'hero'  => ['supportive-conversation.webp', 'Woman in a supportive conversation on a sofa', 'aspect-[3/2]'],

        'meta_title' => 'Depression, Anxiety & Bipolar Treatment in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'Psychiatric care for depression, anxiety, bipolar and other mood disorders for children, teens and adults in Mesa, AZ and Vancouver, WA. Telehealth available.',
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
                    'Anxiety and depression often occur together and can share symptoms such as difficulty sleeping, fatigue, and trouble concentrating. Understanding how these conditions affect you helps us develop a personalized treatment plan that addresses your individual needs.',
                ],
            ],
            [
                'h' => 'Anxiety and related conditions',
                'style' => 'list',
                'p' => [
                    'Anxiety is a normal emotion that keeps us alert to danger. It becomes a problem when it\'s persistent and gets in the way of daily life.',
                ],
                'cards' => [
                    [null, 'Generalized anxiety', 'Ongoing worry that touches many parts of life.'],
                    [null, 'Social anxiety', 'Intense stress around other people.'],
                    [null, 'Panic attacks', 'A racing heart, sweating, flushing and the urge to escape.'],
                    [null, 'Separation anxiety', 'Often seen in children leaving a caregiver.'],
                    [null, 'OCD', 'Recurring, unwanted thoughts and repetitive behaviors or mental rituals that can interfere with daily life.'],
                ],
            ],
            [
                'h' => 'Depression',
                'image' => ['calm-by-the-sea.webp', 'Woman sitting quietly by the sea at sunrise', 'object-right'],
                'p' => [
                    'Depression is a mental health condition that can affect your mood, energy, motivation, sleep, and daily functioning. It can affect children, teens, and adults.',
                    'For eligible adults whose depression has not adequately improved with medication, we also offer ExoMind TMS, a non-invasive treatment option.',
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
            ['What if medication hasn\'t helped my depression?', 'We can review your treatment history and explore alternative treatment options. ExoMind TMS may be an option for eligible adults whose depression has not adequately improved with medication. We offer free TMS consultations to help determine whether this treatment is appropriate for you.'],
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
        'hero'  => ['evaluation-session.webp', 'Provider taking notes while a patient talks', 'aspect-video'],

        'meta_title' => 'Psychiatric Evaluations in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'Comprehensive 90-minute psychiatric evaluations for children, teens and adults in Mesa, AZ and Vancouver, WA. In-person or by telehealth.',
        'h1'         => 'Comprehensive psychiatric evaluations centered on you.',
        'lede'       => 'Our comprehensive 90-minute initial evaluation allows us to better understand your symptoms, medical history, personal experiences, and treatment goals before developing a personalized care plan.',
        'cta'        => 'Request an Evaluation',

        'signs_title' => 'An evaluation can help if',
        'signs' => [
            'You\'re experiencing changes in your mood, thoughts, or behavior',
            'You\'re seeking diagnostic clarity and personalized treatment recommendations',
            'You\'re concerned about your child\'s emotional or behavioral health',
            'You\'re seeking a second opinion on an existing diagnosis or treatment plan',
        ],

        'sections' => [
            [
                'h' => 'Why 90 minutes?',
                'panel' => true,
                'p' => [
                    'Our 90-minute initial evaluation provides dedicated time to discuss your concerns, review your medical and mental health history, understand your daily challenges, and explore appropriate treatment options. This allows us to develop a care plan tailored to your individual needs.',
                ],
            ],
            [
                'h' => 'A whole-person approach to mental health',
                'image' => ['hero-family-1280.webp', 'Smiling mother and two daughters sitting together outdoors', 'object-[center_30%]'],
                'p' => [
                    'Our psychiatric evaluations consider the different aspects of your life that may influence your mental health and overall well-being.',
                ],
                'cards' => [
                    ['heart', 'Physical', 'Sleep, nutrition, physical activity, and medical history.'],
                    ['users', 'Social', 'Relationships, family dynamics, social environment, and support systems.'],
                    ['target', 'Functional', 'Daily responsibilities, work, school, and overall functioning.'],
                    ['sun', 'Mental', 'Emotional well-being, mood, thoughts, behaviors, and mental health history.'],
                ],
            ],
            [
                'h' => 'A personalized treatment plan built together',
                'image' => ['stock-3.webp', 'Couple smiling and sharing coffee at home', 'object-center'],
                'p' => [
                    'Following your evaluation, we discuss our findings and work with you to develop a personalized treatment plan. Recommendations may include medication management, therapy referrals, lifestyle strategies, or advanced treatment options such as ExoMind TMS, when clinically appropriate. We encourage your active involvement throughout the decision-making process.',
                ],
            ],
        ],

        'steps_title' => 'What to expect',
        'steps' => [
            ['Complete intake forms', 'Reach out online, by phone or by text, and we\'ll send a link to set up your patient portal. Your intake forms need to be completed before we can schedule your visit.'],
            ['Schedule your visit', 'Once your forms are in, we\'ll review your information and be in touch to book your appointment.'],
            ['Your 90-minute visit', 'In-person in Mesa or by secure telehealth. For telehealth, log in to the portal a few minutes early.'],
            ['Your plan', 'We finish by building a plan together and scheduling follow-up.'],
        ],

        'faqs' => [
            ['Can my evaluation be done by telehealth?', 'Many psychiatric evaluations are available through secure telehealth for patients in Arizona and Washington. ADHD and substance use disorder evaluations are conducted in-person.'],
            ['Do you see children?', 'Yes. We provide comprehensive psychiatric evaluations for children, adolescents, and adults, with care tailored to each individual\'s age and mental health needs.'],
            ['What insurance do you accept?', 'We accept a range of insurance plans, including Aetna, Blue Cross Blue Shield, Cigna, Curative, Humana, Medicare, Moda, Providence, TRICARE, and UnitedHealthcare/Optum, plus Oscar, Carelon, and Oxford through Headway. Coverage may vary depending on your individual plan and services. Please contact our office to verify your coverage.'],
        ],
    ],
];
