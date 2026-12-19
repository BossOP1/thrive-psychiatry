<?php
/**
 * Conditions we treat. Rendered by inc/service-page.php (same blocks as inc/services.php),
 * listed on the homepage under "We also help with" and on every service/condition page.
 *
 * URLs reuse the old site's slugs (substance use moved from /what-is-a-substance-use-disorder).
 * Copy is adapted from the old site's condition pages. Keep claims modest: "may help", never "cures".
 * 'related' lists service URLs from inc/services.php shown as "How we can help".
 * Photos are free Unsplash photos (unsplash.com/license); swap for real Thrive photography when available.
 */

$conditions = [

    // ------------------------------------------------------------------ Anger
    [
        'url'   => 'anger-management',
        'title' => 'Anger Management',
        'short' => 'Tools and treatment for anger that feels out of control',
        'icon'  => 'zap',
        'image' => 'man-frustrated-desk.webp',
        'pos'   => 'object-center',
        'alt'   => 'Frustrated man holding his head at his desk',

        'meta_title' => 'Anger Management in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'Psychiatric help for anger that feels out of control, in Mesa, AZ and by telehealth in Arizona and Washington. Find the causes and learn your triggers.',
        'h1'         => 'When anger starts running your life.',
        'lede'       => 'Everyone experiences anger. But when it becomes difficult to manage, pushes people away, or damages relationships, it may be time to seek support. We\'ll work with you to understand what\'s behind your anger and develop healthier ways to manage it.',
        'cta'        => 'Request an Appointment',

        'signs_title' => 'Signs anger may be a problem',
        'signs' => [
            'Going from calm to furious in seconds',
            'Lashing out verbally or physically in response to minor frustrations',
            'Pushing people away when they try to get close',
            'Using alcohol or other substances to cope with anger, or experiencing increased anger after using them',
            'Feeling regret after angry outbursts or noticing loved ones walking on eggshells around you',
            'Physical reactions during anger, such as a racing heart or muscle tension',
        ],

        'sections' => [
            [
                'h' => 'Anger is often a signal',
                'p' => [
                    'Difficulty managing anger can develop over time due to challenging relationships, stressful situations, or past trauma. It may also be associated with conditions such as ADHD, depression, anxiety, bipolar disorder, or substance use disorders. Understanding the underlying causes is an important step toward managing anger effectively.',
                ],
            ],
            [
                'h' => 'How we help',
                'style' => 'rows',
                'cards' => [
                    [null, 'Find the cause', 'A thorough evaluation of what\'s driving the anger, including any underlying conditions.'],
                    [null, 'Know your triggers', 'Learn to recognize the people, places, and situations that trigger anger and develop healthier ways to respond.'],
                    [null, 'Coping strategies', 'Breathing exercises and other techniques to help manage anger before it escalates.'],
                    [null, 'Therapy referrals', 'We don\'t provide therapy ourselves, but we can refer you to therapists we work with, such as those offering cognitive behavioral therapy (CBT).'],
                    [null, 'Medication', 'When appropriate, medication management may help address underlying conditions that contribute to difficulties managing anger.'],
                ],
            ],
            [
                'h' => 'Medication management for anger',
                'panel' => true,
                'image' => ['telehealth-online.webp', 'Provider meeting with a patient by video call', 'object-right'],
                'p' => [
                    'Our focus is psychiatric evaluation and medication management. When anger is tied to an underlying condition such as ADHD, depression, anxiety or bipolar disorder, treating that condition can make anger easier to manage. Follow-up visits are also available through secure telehealth, so you can be seen from the privacy of your home anywhere in Arizona or Washington.',
                ],
            ],
        ],

        'related' => ['psychiatric-evaluations', 'medication-management', 'adhd-testing'],

        'faqs' => [
            ['Is anger management available through telehealth?', 'Yes. Visits can be done by secure video anywhere in Arizona or Washington.'],
            ['Is medication part of anger management?', 'Our care for anger is medication management. If an underlying condition is involved, medication may help, and we\'ll decide together. If therapy would help too, we can refer you to therapists we work with.'],
            ['Do you provide anger management care for teens?', 'Yes. We see children, teens and adults. For kids, see our page on behavioral disorders too.'],
        ],
    ],

    // ------------------------------------------------------------------ Behavioral
    [
        'url'   => 'behavioral-health',
        'title' => 'Behavioral Disorders in Kids & Teens',
        'short' => 'Help for defiance, outbursts and big behavior changes',
        'icon'  => 'users',
        'image' => 'doctor-boy-mother.webp',
        'pos'   => 'object-center',
        'alt'   => 'Provider talking with a young boy and his mother',
        'hero'  => ['child-family-session.webp', 'Child and parent talking with a provider at a small table', 'aspect-[3/2]'],

        'meta_title' => 'Child & Teen Behavioral Disorders in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'Evaluation and treatment for behavioral disorders in children and teens in Mesa, AZ, including ODD and ADHD. Care led by a former special education teacher.',
        'h1'         => 'When behavior becomes a bigger concern.',
        'lede'       => 'Arguing, fighting, lying and constant meltdowns are exhausting for the whole family. The earlier we understand what\'s behind them, the better the outcome.',
        'cta'        => 'Request an Evaluation',

        'signs_title' => 'Warning signs in kids & teens',
        'signs' => [
            'Refusing to follow rules or respect authority',
            'Frequent temper tantrums or outbursts',
            'Easily angered, moody or vindictive',
            'Blaming others for their own behavior',
            'Arguing, fighting, lying or bullying',
            'Quick to become nervous or upset',
        ],

        'sections' => [
            [
                'h' => 'Don\'t wait for it to pass',
                'p' => [
                    'Growing up comes with challenges, and some children and teens may need additional support. Persistent behavioral concerns, such as frequent arguing, aggression, lying, or bullying, may benefit from early evaluation and appropriate care.',
                ],
                'image' => ['woman-child-couch.webp', 'Mother and young child laughing together on a sofa', 'object-center'],
            ],
            [
                'h' => 'What we commonly see',
                'style' => 'list',
                'cards' => [
                    [null, 'ADHD', 'Trouble with focus, impulsivity and activity level.'],
                    [null, 'Oppositional defiant disorder', 'Ongoing anger, arguing and defiance toward adults.'],
                    [null, 'Anxiety', 'Worry that shows up as irritability or avoidance.'],
                    [null, 'Depression', 'Moodiness, withdrawal and loss of interest.'],
                    [null, 'OCD', 'Repetitive thoughts or behaviors that are hard to stop.'],
                    [null, 'Emotional and behavioral difficulties', 'Difficulty managing emotions and behaviors that interfere with daily life at school or home.'],
                ],
            ],
            [
                'h' => 'Care from someone who\'s been in the classroom',
                'panel' => true,
                'p' => [
                    'Jennifer spent 22 years as a junior high and high school teacher, including eight years teaching adolescents with emotional and behavioral disabilities. She knows how these struggles show up at school and at home.',
                    'We start with a comprehensive assessment and build a plan for your child that may include medication, healthy lifestyle changes, therapy recommendations and strategies for parents.',
                ],
            ],
        ],

        'related' => ['psychiatric-evaluations', 'adhd-testing', 'medication-management'],

        'faqs' => [
            ['What ages do you see?', 'We see children, adolescents and adults.'],
            ['Will you talk to my child\'s school?', 'We may ask for input from teachers as part of the evaluation, so we get the full picture.'],
            ['Does my child need medication?', 'Not always. Every plan is individual and may include strategies, therapy and lifestyle changes. If medication may help, we\'ll talk it through with you first.'],
        ],
    ],

    // ------------------------------------------------------------------ Bipolar
    [
        'url'   => 'mood-disorders',
        'title' => 'Bipolar & Mood Disorders',
        'short' => 'Diagnosis and steady, ongoing care for mood swings',
        'icon'  => 'trend',
        'image' => 'sitting-bed.webp',
        'pos'   => 'object-center',
        'alt'   => 'Woman sitting quietly on the edge of her bed by a window',

        'meta_title' => 'Bipolar Disorder Treatment in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'Diagnosis and treatment for bipolar I, bipolar II and cyclothymia in Mesa, AZ and by telehealth in Arizona and Washington. Ongoing medication management.',
        'h1'         => 'Steadier ground for big highs and lows.',
        'lede'       => 'Bipolar disorder can involve episodes of depression, mania, or hypomania that affect mood, energy, and daily functioning. With an accurate diagnosis and personalized treatment plan, many people can achieve greater mood stability.',
        'cta'        => 'Request an Appointment',

        'signs_title' => 'Signs of a manic episode',
        'signs' => [
            'Sleeping very little without feeling tired',
            'Suddenly taking on huge projects',
            'Talking far more than usual',
            'Inflated self-confidence or grand ideas',
            'Racing thoughts and starting things without finishing',
            'Risky spending, driving or other behavior',
        ],

        'sections' => [
            [
                'h' => 'What is a mood disorder?',
                'p' => [
                    'Mood disorders are mental health conditions that affect a person\'s emotional state, energy levels, and daily functioning. Depressive symptoms may include loss of interest in activities, sleep problems, fatigue, weight changes, difficulty concentrating, and feelings of worthlessness.',
                    'Bipolar disorder is distinguished from depressive disorders by the presence of manic or hypomanic episodes. Hypomania is less severe than mania, while manic episodes can significantly interfere with daily functioning and may require hospitalization.',
                ],
                'image' => ['hands-comfort.webp', 'Two people holding hands across a table in support', 'object-center'],
            ],
            [
                'h' => 'What mania can look like',
                'cards' => [
                    ['moon', 'Up all night', 'Someone who usually sleeps 11pm to 6am stays up most of the night and isn\'t tired the next day.'],
                    ['zap', 'Huge projects', 'Emptying every closet to reorganize, cleaning the garage at midnight, or suddenly writing a book.'],
                    ['message', 'Nonstop talking', 'Even a shy person talks to everyone about anything, and it\'s hard to get a word in.'],
                    ['trend', 'Risk-taking', 'Spending money they don\'t have, reckless driving or other risky choices.'],
                ],
            ],
            [
                'h' => 'Diagnoses we treat',
                'style' => 'rows',
                'cards' => [
                    [null, 'Bipolar I', 'Includes at least one full manic episode, often with depressive episodes too.'],
                    [null, 'Bipolar II', 'Characterized by major depressive episodes and hypomanic episodes, without a history of full manic episodes.'],
                    [null, 'Cyclothymia', 'Long-term fluctuations involving hypomanic and depressive symptoms that do not meet the full criteria for hypomanic or major depressive episodes.'],
                ],
            ],
        ],

        'related' => ['anxiety-and-depression', 'medication-management', 'psychiatric-evaluations'],

        'faqs' => [
            ['How is bipolar disorder diagnosed?', 'Through a comprehensive psychiatric evaluation that considers your medical history, symptoms, and history of depressive, manic, or hypomanic episodes. With your permission, observations from family members may also help inform the evaluation.'],
            ['Is medication needed for bipolar disorder?', 'Medication is often an important part of treatment, alongside therapy and routines. We\'ll explain your options and decide together.'],
            ['Can follow-ups be done by telehealth?', 'Yes. Most follow-ups can be done by secure video in Arizona and Washington.'],
        ],
    ],

    // ------------------------------------------------------------------ Insomnia
    [
        'url'   => 'insomnia',
        'title' => 'Insomnia & Sleep Problems',
        'short' => 'Help falling asleep, staying asleep and waking rested',
        'icon'  => 'moon',
        'image' => 'insomnia-pillow.webp',
        'pos'   => 'object-center',
        'alt'   => 'Person lying in bed covering their face with a pillow',
        'hero'  => ['awake-in-bed.webp', 'Woman lying awake in bed', 'aspect-[3/2]'],

        'meta_title' => 'Insomnia Treatment in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'Evaluation and treatment for insomnia in Mesa, AZ and by telehealth in Arizona and Washington. We look for the cause and build a plan for better sleep.',
        'h1'         => 'Better nights start with the right plan.',
        'lede'       => 'Trouble falling asleep, staying asleep or waking too early wears you down. We look for what\'s causing it and build a plan to help you sleep again.',
        'cta'        => 'Request an Appointment',

        'signs_title' => 'Common signs of insomnia',
        'signs' => [
            'Trouble falling asleep',
            'Waking during the night and not falling back asleep',
            'Waking up too early',
            'Feeling exhausted when you wake',
            'Irritability and fatigue during the day',
            'Trouble with memory or concentration',
        ],

        'sections' => [
            [
                'h' => 'Two kinds of insomnia',
                'cards' => [
                    ['clock', 'Acute insomnia', 'Short-term insomnia that lasts less than three months. It may be triggered by stress, emotional difficulties, illness, or certain medications.'],
                    ['calendar', 'Chronic insomnia', 'Difficulty sleeping that occurs at least three nights a week for three months or longer. It may be associated with stress, chronic pain, or mental health conditions such as depression and anxiety.'],
                ],
            ],
            [
                'h' => 'How we find the cause',
                'p' => [
                    'We start with a thorough evaluation of your symptoms, health, medications and routines. Some people keep a sleep diary for a couple of weeks so we can spot patterns in sleep and daytime symptoms. If needed, we may recommend a sleep study.',
                ],
                'image' => ['notebook.webp', 'Person writing in a notebook', 'object-center'],
            ],
            [
                'h' => 'How insomnia is treated',
                'style' => 'rows',
                'cards' => [
                    [null, 'Better sleep habits', 'Some short-term insomnia improves with changes to routines and sleep habits.'],
                    [null, 'Treat the root cause', 'For chronic insomnia, we treat what\'s driving it, such as anxiety, depression or stress.'],
                    [null, 'Behavioral therapy', 'Behavioral approaches, such as cognitive behavioral therapy for insomnia (CBT-I), can help improve sleep habits and address thoughts and behaviors that interfere with sleep.'],
                    [null, 'Medication', 'When clinically appropriate, medication may be considered based on your symptoms, medical history, and individual treatment needs.'],
                ],
            ],
        ],

        'related' => ['psychiatric-evaluations', 'medication-management', 'anxiety-and-depression'],

        'faqs' => [
            ['Will I need a sleep study?', 'Not always. We decide together after your evaluation whether a sleep study would help.'],
            ['Do you prescribe sleep medication?', 'Sometimes. We look at the cause first and may discuss a prescription if insomnia is making it hard to get through the day.'],
            ['Can I be seen by telehealth?', 'Yes. Visits can be done by secure video anywhere in Arizona or Washington.'],
        ],
    ],

    // ------------------------------------------------------------------ Brain fog
    [
        'url'   => 'brain-fog',
        'title' => 'Brain Fog',
        'short' => 'When it\'s hard to focus, remember and think clearly',
        'icon'  => 'sun',
        'image' => 'woman-head-hand.webp',
        'pos'   => 'object-center',
        'alt'   => 'Tired woman resting her head on her hand at her desk',

        'meta_title' => 'Brain Fog Treatment in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'Evaluation and care for brain fog in Mesa, AZ, including ExoMind TMS as a cognitive tune-up. Find what\'s affecting your focus, memory and mental clarity.',
        'h1'         => 'Clear the fog. Feel sharp again.',
        'lede'       => 'Brain fog can make it hard to concentrate, remember things, and stay organized. We\'ll work with you to identify potential underlying causes and explore treatment options based on your individual needs.',
        'cta'        => 'Request an Appointment',

        'signs_title' => 'Brain fog can feel like',
        'signs' => [
            'Trouble staying focused',
            'Forgetting things you just heard or read',
            'Feeling mentally tired or slow',
            'Losing track of conversations',
            'Struggling to find the right word',
            'Needing longer to organize your thoughts',
        ],

        'sections' => [
            [
                'h' => 'What is brain fog?',
                'p' => [
                    'Brain fog is a general term for feeling mentally cloudy, unfocused or slower than usual. It isn\'t a diagnosis on its own, and it looks different for everyone. It becomes frustrating when it gets in the way of work, conversations and everyday tasks.',
                ],
            ],
            [
                'h' => 'What can cause it',
                'style' => 'list',
                'cards' => [
                    [null, 'Stress', 'Ongoing pressure at work or home.'],
                    [null, 'Poor sleep', 'Too little sleep, or sleep that isn\'t restful.'],
                    [null, 'Mood changes', 'Depression, anxiety and other conditions.'],
                    [null, 'Medications', 'Some medications affect clarity and focus.'],
                    [null, 'ADHD', 'Long-standing trouble with focus and organization.'],
                    [null, 'Other health concerns', 'Physical conditions that affect the brain.'],
                ],
            ],
            [
                'h' => 'ExoMind TMS as a cognitive tune-up',
                'p' => [
                    'ExoMind is a non-invasive form of transcranial magnetic stimulation (TMS) that uses magnetic pulses to stimulate targeted areas of the brain. Treatment does not require anesthesia, and patients can typically return to their daily activities after each session.',
                    'We start by evaluating your symptoms, medical history, and treatment goals to determine whether ExoMind TMS may be an appropriate option for you.',
                ],
                'image' => ['exomind-device.webp', 'ExoMind TMS device', 'object-center'],
            ],
        ],

        'related' => ['transcranial-magnetic-stimulation', 'psychiatric-evaluations', 'adhd-testing'],

        'faqs' => [
            ['When should I get help for brain fog?', 'Occasional fogginess during stressful times is common. If it lasts or gets in the way of work, conversations or daily life, it\'s worth an evaluation.'],
            ['Could ExoMind TMS be an appropriate treatment option for me?', 'Brain fog can have many underlying causes. We begin with a comprehensive evaluation to identify potential contributing factors and recommend appropriate treatment options based on your individual needs.'],
            ['Are TMS consultations free?', 'Yes. Your ExoMind consultation is free, with no obligation.'],
        ],
    ],

    // ------------------------------------------------------------------ Cognitive decline
    [
        'url'   => 'cognitive-decline',
        'title' => 'Cognitive Decline',
        'short' => 'When memory and focus changes become a concern',
        'icon'  => 'target',
        'image' => 'senior-indoors.webp',
        'pos'   => 'object-center',
        'alt'   => 'Smiling older couple leaning their heads together',

        'meta_title' => 'Cognitive Decline Care in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'Evaluation and care for changes in memory, focus and thinking in Mesa, AZ, including ExoMind TMS as a cognitive tune-up option.',
        'h1'         => 'When memory changes start to worry you.',
        'lede'       => 'Occasional forgetfulness happens to everyone. Ongoing changes in memory, focus or sharpness deserve a closer look, and there are options to help.',
        'cta'        => 'Request an Appointment',

        'signs_title' => 'Changes to watch for',
        'signs' => [
            'More trouble remembering recent information',
            'Difficulty staying focused on a task',
            'Struggling to find the right words',
            'Losing track of appointments or bills',
            'Changes that family members notice first',
        ],

        'sections' => [
            [
                'h' => 'What is cognitive decline?',
                'p' => [
                    'Cognitive decline means changes in your ability to remember, concentrate, learn, solve problems or think clearly. Some changes come gradually with age. Others are connected to mental health, sleep, medications, stress or other factors.',
                    'New or worsening problems with memory or thinking shouldn\'t be written off as normal aging. They\'re worth talking about with a provider.',
                ],
                'image' => ['senior-walking.webp', 'Older couple walking arm in arm down a country road', 'object-center'],
            ],
            [
                'h' => 'How we evaluate it',
                'style' => 'rows',
                'cards' => [
                    [null, 'Your story', 'What you\'ve noticed, when it started and how it affects daily life.'],
                    [null, 'Your health', 'A review of your health history, medications, sleep and mood.'],
                    [null, 'Next steps', 'Determine appropriate treatment options, further evaluations, or specialist referrals based on your individual needs.'],
                ],
            ],
            [
                'h' => 'Exploring ExoMind TMS',
                'panel' => true,
                'p' => [
                    'ExoMind is a non-invasive form of transcranial magnetic stimulation (TMS) that uses magnetic pulses to stimulate targeted areas of the brain. Treatment does not require surgery, anesthesia, or sedation, and patients can typically return to their daily activities after each session.',
                    'Because cognitive changes can have many underlying causes, we take the time to understand your symptoms, medical history, and individual goals. Our team will discuss available treatment options, including whether ExoMind TMS may be appropriate for your overall care needs.',
                ],
            ],
        ],

        'related' => ['transcranial-magnetic-stimulation', 'psychiatric-evaluations', 'medication-management'],

        'faqs' => [
            ['Can a family member come to the appointment?', 'Yes, with your permission. Family members can provide valuable insights into changes in memory, thinking, and daily functioning.'],
            ['Is ExoMind right for me?', 'ExoMind may not be appropriate for everyone. We begin by evaluating your symptoms, medical history, and individual needs to determine suitable care options and discuss whether ExoMind may be appropriate for any coexisting conditions.'],
            ['Are TMS consultations free?', 'Yes. Your ExoMind consultation is free, with no obligation.'],
        ],
    ],

    // ------------------------------------------------------------------ Schizophrenia
    [
        'url'   => 'schizophrenia',
        'title' => 'Schizophrenia',
        'short' => 'Ongoing, personalized care and medication management',
        'icon'  => 'clipboard',
        'image' => 'young-men-walking.webp',
        'pos'   => 'object-center',
        'alt'   => 'Two young men walking together on a path outdoors',
        'hero'  => ['young-adult-session.webp', 'Young man talking with a provider', 'aspect-video'],

        'meta_title' => 'Schizophrenia Treatment in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'Psychiatric care for schizophrenia in Mesa, AZ and by telehealth in Arizona and Washington. Early treatment, medication management and support for families.',
        'h1'         => 'Regain control. Rebuild your life.',
        'lede'       => 'Schizophrenia affects how a person thinks, feels and behaves. With early treatment and the right support, many people manage their symptoms and work toward their goals.',
        'cta'        => 'Request an Appointment',

        'signs_title' => 'Possible signs of schizophrenia',
        'signs' => [
            'Hearing or seeing things others don\'t',
            'Strong beliefs that aren\'t true, like being watched or followed',
            'Jumbled speech or thinking that\'s hard to follow',
            'Pulling away from friends and family',
            'Flat emotions or loss of interest in activities',
            'Trouble with daily tasks or personal care',
        ],

        'sections' => [
            [
                'h' => 'Understanding schizophrenia',
                'p' => [
                    'Schizophrenia usually emerges in late adolescence or early adulthood. Its causes aren\'t fully understood, but genetics, environment and brain chemistry likely all play a role. A family history of schizophrenia, stressful life events, and certain substance use may increase the risk of developing the condition.',
                    'Symptoms can vary in severity, duration, and impact on daily functioning from person to person.',
                ],
            ],
            [
                'h' => 'Common symptoms',
                'cards' => [
                    ['sun', 'Delusions', 'Strongly held beliefs that persist despite evidence to the contrary, such as believing one has special powers or is being threatened by others.'],
                    ['message', 'Hallucinations', 'Hearing, seeing, smelling or feeling things others don\'t. Hearing voices is most common.'],
                    ['book', 'Disorganized speech', 'Jumbled speech, unusual word choices or made-up words that are hard for others to follow.'],
                    ['moon', 'Negative symptoms', 'Reduced emotional expression, social withdrawal, decreased motivation, and reduced speech.'],
                ],
            ],
            [
                'h' => 'Early treatment makes a difference',
                'p' => [
                    'For many people, symptoms can be managed with medication and support, and symptoms are usually better controlled when treatment starts soon after they begin. We provide personalized care and ongoing medication management, collaborating with families and other healthcare providers, with the patient\'s consent, to support continuity of care.',
                ],
                'image' => ['hands-stack.webp', 'Group of people stacking their hands together in support', 'object-center'],
            ],
        ],

        'related' => ['medication-management', 'psychiatric-evaluations', 'anxiety-and-depression'],

        'faqs' => [
            ['Can family members be involved?', 'Yes, with the patient\'s permission. Family support can make a big difference.'],
            ['Is schizophrenia treatable?', 'Many people manage their symptoms well with medication and support, especially when treatment starts early.'],
            ['Can visits be done by telehealth?', 'Yes. Follow-up appointments may be conducted through secure telehealth in Arizona and Washington when clinically appropriate.'],
        ],
    ],

    // ------------------------------------------------------------------ Substance use
    [
        'url'   => 'substance-use',
        'title' => 'Substance Use Disorder',
        'short' => 'Detox planning and medication-assisted treatment',
        'icon'  => 'shield',
        'image' => 'group-living-room.webp',
        'pos'   => 'object-center',
        'alt'   => 'Man meeting with a counselor in a comfortable office',
        'hero'  => ['one-on-one-consult.webp', 'Two women in a one-on-one conversation by a bright window', 'aspect-[3/2]'],

        'meta_title' => 'Substance Use Disorder Treatment in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'Alcohol and opioid detox planning and medication-assisted treatment in Mesa, AZ, including Suboxone and naltrexone, plus related mental health care.',
        'h1'         => 'A safer path to sobriety.',
        'lede'       => 'We help you plan a safe detox, support staying sober with medication-assisted treatment, and treat the mental health needs that can sit underneath substance use.',
        'cta'        => 'Request an Evaluation',

        'signs_title' => 'Signs of a substance use disorder',
        'signs' => [
            'Using even though it\'s causing harm',
            'Needing more to get the same effect',
            'Problems with relationships, work or school',
            'Taking risks to get the substance',
            'Trying to stop, but not being able to',
        ],

        'sections' => [
            [
                'h' => 'What is a substance use disorder?',
                'p' => [
                    'A substance use disorder (SUD) is a condition characterized by difficulty controlling the use of alcohol or other substances despite harmful consequences. It can affect a person\'s health, relationships, responsibilities, and daily functioning. With appropriate treatment and support, recovery is possible.',
                ],
                'image' => ['two-men-talking.webp', 'Two men talking openly across a table', 'object-center'],
            ],
            [
                'h' => 'Medically guided detox',
                'style' => 'rows',
                'cards' => [
                    [null, 'Alcohol', 'Alcohol withdrawal can involve serious health risks. A medical evaluation helps determine whether outpatient withdrawal management is appropriate or whether a higher level of care is needed.'],
                    [null, 'Opioids', 'Opioid withdrawal management should be guided by a healthcare professional. We assess your individual needs and recommend appropriate treatment options and ongoing recovery support.'],
                ],
            ],
            [
                'h' => 'Medication-assisted treatment (MAT)',
                'panel' => true,
                'p' => [
                    'Many people relapse soon after quitting or finishing detox. Medication-assisted treatment can make staying sober more achievable by reducing cravings or discouraging use.',
                ],
                'cards' => [
                    [null, 'Naltrexone', 'Helps reduce cravings for alcohol or opioids. Not an opioid. Also available as a monthly injection.'],
                    [null, 'Acamprosate', 'Helps reduce alcohol cravings.'],
                    [null, 'Disulfiram', 'Causes unpleasant effects if you drink, so it acts as a deterrent.'],
                    [null, 'Suboxone', 'Used to treat opioid use disorder by helping reduce withdrawal symptoms and cravings under medical supervision.'],
                ],
            ],
            [
                'h' => 'What we offer at Thrive',
                'style' => 'list',
                'p' => [
                    'Recovery is a big change, and therapy is strongly recommended alongside medication. We\'ll also look for underlying conditions, like depression, anxiety or ADHD, that may be fueling substance use.',
                ],
                'cards' => [
                    [null, 'Outpatient alcohol withdrawal management', 'Planned and monitored with you.'],
                    [null, 'Alcohol maintenance', 'Naltrexone, disulfiram or acamprosate.'],
                    [null, 'Opioid withdrawal management', 'Individualized, medically guided treatment.'],
                    [null, 'Opioid maintenance', 'Suboxone or naltrexone.'],
                ],
            ],
        ],

        'related' => ['psychiatric-evaluations', 'medication-management', 'anxiety-and-depression'],

        'faqs' => [
            ['Is the evaluation done in-person?', 'Yes. Substance use evaluations are done in-person in our Mesa office. Follow-ups can usually be done by telehealth.'],
            ['Can I detox at home?', 'Depending on the substance, your medical history, and withdrawal risks, outpatient detox may be an option. A medical evaluation is necessary to determine the most appropriate level of care before beginning detox.'],
            ['Is what I share kept private?', 'Yes. We respect your privacy and protect your personal health information in accordance with applicable confidentiality laws. Open and honest communication helps us provide appropriate, personalized care.'],
        ],
    ],
];
