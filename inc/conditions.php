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
        'meta_desc'  => 'Psychiatric help for anger that feels out of control, in Mesa, AZ and by telehealth in Arizona and Washington. Find the causes, learn your triggers and build better tools.',
        'h1'         => 'When anger starts running your life.',
        'lede'       => 'Everyone gets angry. But when it flares fast, pushes people away or damages relationships, it\'s worth getting help. We\'ll look at what\'s behind it and build tools that work.',
        'cta'        => 'Request an Appointment',

        'signs_title' => 'Signs anger may be a problem',
        'signs' => [
            'Going from calm to furious in seconds',
            'Lashing out verbally or physically over small things',
            'Pushing people away when they try to get close',
            'Drinking or using substances to cope, or getting angrier when you do',
            'Regret afterward, or loved ones walking on eggshells',
            'Physical signs like a racing heart or high blood pressure',
        ],

        'sections' => [
            [
                'h' => 'Anger is often a signal',
                'p' => [
                    'Uncontrolled anger can build over time from a hard relationship or situation, and it can also be rooted in past trauma. It often travels with other conditions like ADHD, depression, anxiety, bipolar disorder or substance use. Finding the cause is the first step to getting it under control.',
                ],
            ],
            [
                'h' => 'How we help',
                'style' => 'rows',
                'cards' => [
                    [null, 'Find the cause', 'A thorough evaluation of what\'s driving the anger, including any underlying conditions.'],
                    [null, 'Know your triggers', 'Learn to spot the people, places and situations that set you off, and how to handle them.'],
                    [null, 'Calm-down tools', 'Breathing practices and other strategies to stop an outburst before it starts.'],
                    [null, 'Therapy', 'Cognitive behavioral therapy (CBT) to change the thought patterns that fuel anger.'],
                    [null, 'Medication', 'When appropriate, medication to take the edge off and treat any underlying condition.'],
                ],
            ],
            [
                'h' => 'Private, one-on-one care',
                'panel' => true,
                'image' => ['telehealth-online.webp', 'Provider meeting with a patient by video call', 'object-center'],
                'p' => [
                    'Group classes help some people, but many prefer one-on-one care. Anger management visits can be done by secure telehealth, from the privacy of home, anywhere in Arizona or Washington.',
                ],
            ],
        ],

        'related' => ['psychiatric-evaluations', 'medication-management', 'adhd-testing'],

        'faqs' => [
            ['Can anger management be done by telehealth?', 'Yes. Visits can be done by secure video anywhere in Arizona or Washington.'],
            ['Is medication part of anger management?', 'Sometimes. Many people do well with therapy and strategies alone. If an underlying condition is involved, medication may help, and we\'ll decide together.'],
            ['Do you see teens for anger?', 'Yes. We see children, teens and adults. For kids, see our page on behavioral disorders too.'],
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

        'meta_title' => 'Child & Teen Behavioral Disorders in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'Evaluation and treatment for behavioral disorders in children and teens in Mesa, AZ, including ODD, ADHD, anxiety and depression. Care led by a former special education teacher.',
        'h1'         => 'Behavior problems aren\'t just a phase.',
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
                    'Being a child or teen today is hard, and most young people find their way through. Some struggle more. Behaviors like arguing, fighting, lying and bullying need attention early, because without help they can grow into more serious problems that hurt the child or others.',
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
                    [null, 'Emotional behavioral disorder', 'Emotional reactions that get in the way of school and home.'],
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
        'meta_desc'  => 'Diagnosis and treatment for bipolar I, bipolar II and cyclothymia in Mesa, AZ and by telehealth in Arizona and Washington. Personalized plans and ongoing medication management.',
        'h1'         => 'Steadier ground for big highs and lows.',
        'lede'       => 'Bipolar and other mood disorders swing between low, depressive periods and high, manic ones. With the right diagnosis and plan, many people find much more stability.',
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
                    'A mood disorder combines low moods and high moods. Low periods look like depression: losing interest in activities, sleep problems, fatigue, weight changes, trouble concentrating and feeling worthless.',
                    'What sets it apart from depression is mania. Milder mania may last a few days while someone still keeps up with work and life. More severe mania is more intense, gets in the way of functioning, and can sometimes require hospitalization.',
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
                    [null, 'Bipolar II', 'Depressive episodes along with milder highs, called hypomania.'],
                    [null, 'Cyclothymia', 'Ongoing ups and downs that are milder but long-lasting.'],
                ],
            ],
        ],

        'related' => ['anxiety-and-depression', 'medication-management', 'psychiatric-evaluations'],

        'faqs' => [
            ['How is bipolar disorder diagnosed?', 'Through a thorough evaluation of your history, including past highs and lows. Family members\' observations can help too.'],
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
                    ['clock', 'Acute insomnia', 'Lasts from one night to a couple of weeks. It\'s often brought on by stress, emotional issues, illness or certain medications.'],
                    ['calendar', 'Chronic insomnia', 'Happens at least three nights a week for several months. It\'s often linked to long-term stress, pain or mood conditions like depression.'],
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
                    [null, 'Behavioral therapy', 'Techniques like relaxation exercises that build healthier sleep behaviors.'],
                    [null, 'Medication', 'When insomnia is making it hard to get through the day, we may discuss a prescription sleep aid.'],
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
        'lede'       => 'Brain fog can make it hard to concentrate, remember things and stay organized. We\'ll look at what\'s behind it, and offer ExoMind TMS as a cognitive tune-up.',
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
                    'ExoMind uses gentle magnetic pulses to activate areas of the brain involved in thinking and mental performance. There\'s no surgery, no medication and no anesthesia. You stay awake and can go right back to your day.',
                    'We start by evaluating your concerns and goals to see if a cognitive tune-up is right for you.',
                ],
                'image' => ['exomind-patient.webp', 'Woman relaxing in the ExoMind treatment chair', 'object-[70%_center]'],
            ],
        ],

        'related' => ['transcranial-magnetic-stimulation', 'psychiatric-evaluations', 'adhd-testing'],

        'faqs' => [
            ['When should I get help for brain fog?', 'Occasional fogginess during stressful times is common. If it lasts or gets in the way of work, conversations or daily life, it\'s worth an evaluation.'],
            ['Is ExoMind right for everyone with brain fog?', 'Not always. Brain fog has many causes, so we evaluate yours first and recommend what fits.'],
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
                    [null, 'Next steps', 'Whether treatment, further evaluation or ExoMind TMS makes sense for you.'],
                ],
            ],
            [
                'h' => 'ExoMind TMS as a cognitive tune-up',
                'panel' => true,
                'p' => [
                    'We offer ExoMind TMS for people who want to support cognitive function. It uses magnetic pulses to stimulate targeted areas of the brain, with no surgery, anesthesia or sedation, and you can return to your normal activities right after.',
                    'Because cognitive changes have many causes, ExoMind isn\'t right for everyone. We\'ll evaluate your needs first and explain what to expect before you decide.',
                ],
            ],
        ],

        'related' => ['transcranial-magnetic-stimulation', 'psychiatric-evaluations', 'medication-management'],

        'faqs' => [
            ['Can a family member come to the appointment?', 'Yes. Family members often notice changes first, and their input can be very helpful.'],
            ['Is ExoMind right for me?', 'It depends on what\'s behind your symptoms. We evaluate your concerns first and help you decide.'],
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

        'meta_title' => 'Schizophrenia Treatment in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'Personalized psychiatric care for schizophrenia in Mesa, AZ and by telehealth in Arizona and Washington. Early treatment, medication management and support for families.',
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
                    'Schizophrenia usually emerges in late adolescence or early adulthood. Its causes aren\'t fully understood, but genetics, environment and brain chemistry likely all play a role. It often runs in families, and stressful life events or drug use can trigger its onset.',
                    'It exists on a spectrum, based on how long symptoms last and how severe they are.',
                ],
            ],
            [
                'h' => 'Common symptoms',
                'cards' => [
                    ['sun', 'Delusions', 'Believing something that isn\'t true, like having special powers or that others are out to get you.'],
                    ['message', 'Hallucinations', 'Hearing, seeing, smelling or feeling things others don\'t. Hearing voices is most common.'],
                    ['book', 'Disorganized speech', 'Jumbled speech, unusual word choices or made-up words that are hard for others to follow.'],
                    ['moon', 'Negative symptoms', 'Flat emotion, avoiding people, losing interest and difficulty holding a conversation.'],
                ],
            ],
            [
                'h' => 'Early treatment makes a difference',
                'p' => [
                    'For many people, symptoms can be managed with medication and support, and symptoms are usually better controlled when treatment starts soon after they begin. We provide personalized care and ongoing medication management, and we work with families and other providers to keep care connected.',
                ],
                'image' => ['hands-stack.webp', 'Group of people stacking their hands together in support', 'object-center'],
            ],
        ],

        'related' => ['medication-management', 'psychiatric-evaluations', 'anxiety-and-depression'],

        'faqs' => [
            ['Can family members be involved?', 'Yes, with the patient\'s permission. Family support can make a big difference.'],
            ['Is schizophrenia treatable?', 'Many people manage their symptoms well with medication and support, especially when treatment starts early.'],
            ['Can visits be done by telehealth?', 'Many follow-ups can be done by secure video in Arizona and Washington.'],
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

        'meta_title' => 'Substance Use Disorder Treatment in Mesa, AZ | Thrive Psychiatry & Wellness',
        'meta_desc'  => 'Alcohol and opioid detox planning and medication-assisted treatment (MAT) in Mesa, AZ, including Suboxone and naltrexone, plus care for underlying mental health conditions.',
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
                    'A substance use disorder (SUD) is when someone keeps using a substance that impairs their daily life, even when it\'s causing harm. Physical dependence builds, so more is needed to get the same feeling. Many people have tried to stop on their own and couldn\'t.',
                ],
                'image' => ['two-men-talking.webp', 'Two men talking openly across a table', 'object-center'],
            ],
            [
                'h' => 'Detox, planned safely',
                'style' => 'rows',
                'cards' => [
                    [null, 'Alcohol', 'Detox often needs a medical setting because of risks like seizures. Light use may be managed at home with medications for withdrawal symptoms. Being honest about how much you drink helps us plan safely.'],
                    [null, 'Opioids', 'Detox can happen in a facility or at home, ideally with a support person to help with medications. Today most opioid use involves fentanyl, which is dangerous and often mixed with other drugs.'],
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
                    [null, 'Suboxone', 'Prescribed outpatient for opioid use, without the high of other opioids.'],
                ],
            ],
            [
                'h' => 'What we offer at Thrive',
                'style' => 'list',
                'p' => [
                    'Recovery is a big change, and therapy is strongly recommended alongside medication. We\'ll also look for underlying conditions, like depression, anxiety or ADHD, that may be fueling substance use.',
                ],
                'cards' => [
                    [null, 'Alcohol light-use detox', 'Planned and monitored with you.'],
                    [null, 'Alcohol maintenance', 'Naltrexone, disulfiram or acamprosate.'],
                    [null, 'Opioid Suboxone detox', 'A safe, structured taper.'],
                    [null, 'Opioid maintenance', 'Suboxone or naltrexone.'],
                ],
            ],
        ],

        'related' => ['psychiatric-evaluations', 'medication-management', 'anxiety-and-depression'],

        'faqs' => [
            ['Is the evaluation done in person?', 'Yes. Substance use evaluations are done in person in our Mesa office. Follow-ups can usually be done by telehealth.'],
            ['Can I detox at home?', 'Sometimes, depending on the substance and how much you use. Alcohol detox often needs a medical setting. We\'ll make a safe plan together.'],
            ['Is what I share kept private?', 'Yes. Your care is confidential. Being honest about your use helps us keep you safe.'],
        ],
    ],
];
