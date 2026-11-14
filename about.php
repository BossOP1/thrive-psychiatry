<?php
/**
 * About / Meet the team. Served at /about (old /meet-us redirects here).
 * Bios are the providers' own words from the previous site's "Meet Us" page.
 */

require __DIR__ . '/inc/site.php';
$page_slug = 'about';

$page_title = 'About Us | Thrive Psychiatry & Wellness in Mesa, AZ';
$page_description = 'Meet the team at Thrive Psychiatry & Wellness: psychiatric nurse practitioners Jennifer Anderson and Weston Hilland, and medical assistant Kacie Neilson. Personal psychiatric care in Mesa, AZ and Vancouver, WA.';

$pillars = [
    ['heart', 'Physical health', 'Sleep, nutrition, movement and medical conditions all shape how you feel.'],
    ['users', 'Social health', 'The people around you, from family and friends to coworkers, matter.'],
    ['target', 'Functional health', 'Getting through work, school and daily life with less struggle.'],
    ['sun', 'Mental health', 'Your mood, thoughts and emotions, and the tools to manage them.'],
];

$team = [
    [
        'name'  => 'Jennifer Anderson',
        'cred'  => 'PMHNP-BC',
        'role'  => 'Psychiatric Nurse Practitioner · Founder',
        'img'   => 'jennifer.webp',
        'w'     => 2269, 'h' => 3000,
        'tags'  => ['Children & teens', 'Adults', 'ADHD', 'Anxiety & mood', 'TMS / ExoMind'],
        'quote' => 'I don\'t believe in just prescribing medication.',
        'bio'   => [
            'My path to becoming a Psychiatric Nurse Practitioner was not the usual one. I was a junior high and high school teacher for 22 years. Eight of those years were spent teaching adolescents with emotional and behavioral disabilities. For five years, I was a reading specialist. The remaining years, I taught general education in all the core subject areas. I do truly love working with teens.',
            'Though I loved teaching, there came a time for change. I went to the University of Arizona for my Master\'s in Nursing. As a registered nurse, I worked in local hospitals as a medical-surgical nurse, a travel nurse, and finally a drug and alcohol detox nurse.',
            'Aside from my professional experience in teaching and nursing, I also have a lot of family experience with ADHD, anxiety, and mood disorders. I have been on the inside and understand the impact mental health issues have on both the individual and the family.',
            'Becoming a Psychiatric Nurse Practitioner involved pulling together all of this experience in a way that I believe will help people the most. I don\'t believe in just prescribing medication. Medication helps when appropriate, but therapy, learning strategies, and changing negative self-talk are just as important. I will partner with your therapist. Psychiatry blends together teaching, problem-solving, and listening in a way that I am able to help people become their best selves. I love helping others to thrive.',
            'When not working, I can be found enjoying the water or listening to live music with my friends and family. I love spending time with my adult children and adorable grandbabies.',
        ],
    ],
    [
        'name'  => 'Weston Hilland',
        'cred'  => 'PMHNP-BC',
        'role'  => 'Board-Certified Psychiatric Mental Health Nurse Practitioner · U.S. Marine Corps Veteran',
        'img'   => 'weston.webp',
        'w'     => 400, 'h' => 400,
        'tags'  => ['All ages', 'ADHD evaluations', 'Trauma', 'Veterans & first responders', 'Insomnia'],
        'quote' => 'Mental health care should always be a partnership built on trust, compassion, and hope.',
        'bio'   => [
            'Welcome, I\'m glad you\'re here. As a U.S. Marine Corps veteran and board-certified Psychiatric Mental Health Nurse Practitioner, I understand how life\'s challenges, stress, and past experiences can affect our emotional health. My goal is to provide compassionate, evidence-based care that helps you feel understood, supported, and empowered in your journey toward balance and well-being.',
            'My time in the Marine Corps gave me a deep respect for the strength and resilience people carry, but also for the unseen struggles that can come with high expectations, trauma, or constant pressure. That experience continues to shape my approach to mental health care today: grounded in empathy, collaboration, and respect for each person\'s unique story.',
            'I work with individuals of all ages and specialize in ADHD evaluations and treatment, as well as care for anxiety, depression, trauma, bipolar disorder, insomnia, and behavioral challenges. Whether you\'re seeking help for yourself or your child, my goal is to create a safe, nonjudgmental space where you can talk openly and take meaningful steps toward feeling better.',
            'I also have a special interest in working with veterans, first responders, and individuals living with ADHD, who often face unique stressors and carry invisible burdens. Together, we\'ll focus not just on managing symptoms, but on building tools and strategies to support long-term emotional health and resilience.',
            'Collaboration is central to how I practice. I work closely with primary care providers, therapists, and families to ensure that care is comprehensive and connected. I believe that when patients feel truly heard and supported by a team, they are better equipped to heal and thrive.',
            'Ultimately, I strive to make every patient feel comfortable, respected, and understood, because mental health care should always be a partnership built on trust, compassion, and hope.',
        ],
    ],
    [
        'name'  => 'Kacie Neilson',
        'cred'  => 'NCMA',
        'role'  => 'Nationally Certified Medical Assistant',
        'img'   => 'kacie.webp',
        'w'     => 277, 'h' => 366,
        'tags'  => ['14+ years in patient care', 'Device-based treatments', 'Patient education'],
        'quote' => null,
        'bio'   => [
            'I have over 14 years of experience in patient care and clinical support across a variety of medical settings. My background includes hands-on assistance with providers in clinical and procedural environments, as well as experience supporting patient care in both medical and behavioral health settings.',
            'My experience includes working directly with device-based treatments and assisting with in-office procedures and patient preparation. I also support day-to-day clinical operations to help maintain smooth and coordinated patient flow.',
            'I value patient education and clear communication, with a focus on helping patients feel informed and comfortable throughout their care experience.',
        ],
    ],
];

require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/page-header.php';
?>

<main id="main">

    <!-- Hero -->
    <section class="relative overflow-hidden bg-grape-900 py-16 text-white lg:py-24">
        <div class="sunburst pointer-events-none absolute -bottom-10 left-1/2 h-72 w-[56rem] -translate-x-1/2 opacity-[0.12]"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
            <p class="font-bold uppercase tracking-widest text-sun-300">About Thrive</p>
            <h1 class="mt-3 max-w-4xl font-display text-5xl font-semibold leading-[1.05] tracking-tight sm:text-6xl lg:text-7xl">At Thrive,<br class="hidden sm:block"> <span class="text-sun-300">you will be listened to.</span></h1>
            <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/80 sm:text-xl">We're a psychiatric practice in Mesa, Arizona and Vancouver, Washington caring for children, teens and adults. Every plan starts with a thorough evaluation, and you're part of building it.</p>
            <div class="mt-10 flex flex-col gap-3 sm:flex-row">
                <a href="#team" class="inline-flex items-center justify-center gap-2 rounded-full bg-sunrise-500 whitespace-nowrap px-8 py-4 text-lg font-bold text-white shadow-lift transition hover:-translate-y-0.5 hover:bg-sunrise-600">Meet the Team <?= icon('arrow', 'h-5 w-5') ?></a>
                <a href="/#get-started" class="inline-flex items-center justify-center gap-2 rounded-full border-2 border-white/40 whitespace-nowrap px-8 py-4 text-lg font-bold transition hover:border-white hover:bg-white hover:text-grape-900">Request an Appointment</a>
            </div>
        </div>
    </section>

    <!-- Approach: the four-legged chair -->
    <section class="py-16 lg:py-24">
        <div class="mx-auto grid max-w-7xl gap-14 px-4 sm:px-6 lg:grid-cols-12 lg:gap-20">
            <div class="lg:col-span-5">
                <p class="font-bold uppercase tracking-widest text-sunrise-600">Our approach</p>
                <h2 class="mt-3 font-display text-4xl font-semibold leading-[1.05] tracking-tight text-grape-900 sm:text-5xl">Think of your health as a four-legged chair.</h2>
                <p class="mt-6 text-lg leading-relaxed text-ink/70">If one leg is short, the whole chair wobbles. So we look at all four, not just your symptoms, and build a plan that steadies every one.</p>
                <p class="mt-4 text-lg leading-relaxed text-ink/70">Medication helps when it's appropriate. Therapy, learning new strategies and changing negative patterns of thought and behavior are just as important, and we're happy to partner with your therapist.</p>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:col-span-7">
                <?php foreach ($pillars as $i => [$ic, $title, $copy]): ?>
                    <div class="rounded-[2rem] bg-white p-7 shadow-soft ring-1 ring-grape-100">
                        <div class="flex items-center justify-between">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sunrise-100 text-sunrise-600"><?= icon($ic, 'h-6 w-6') ?></span>
                            <span class="font-display text-4xl font-semibold text-grape-100"><?= $i + 1 ?></span>
                        </div>
                        <h3 class="mt-5 font-display text-2xl font-semibold text-grape-900"><?= e($title) ?></h3>
                        <p class="mt-2 text-ink/65"><?= e($copy) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Team -->
    <section id="team" class="scroll-mt-8 bg-white py-16 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-2xl">
                <p class="font-bold uppercase tracking-widest text-sunrise-600">Meet the team</p>
                <h2 class="mt-3 font-display text-4xl font-semibold tracking-tight text-grape-900 sm:text-5xl">The people behind your care.</h2>
            </div>

            <div class="mt-14 space-y-20 lg:space-y-28">
                <?php foreach ($team as $i => $p): $flip = $i % 2 === 1; ?>
                    <article class="grid items-start gap-10 lg:grid-cols-12 lg:gap-16">
                        <div class="relative mx-auto w-full max-w-sm lg:col-span-4 lg:max-w-none lg:sticky lg:top-8 <?= $flip ? 'lg:order-2' : '' ?>">
                            <div class="absolute -top-4 h-full w-full rounded-[2rem] <?= $flip ? '-right-4 bg-sunrise-300' : '-left-4 bg-sun-300' ?>"></div>
                            <img src="assets/img/<?= e($p['img']) ?>" alt="<?= e($p['name'] . ', ' . $p['cred']) ?>" width="<?= $p['w'] ?>" height="<?= $p['h'] ?>" loading="<?= $i ? 'lazy' : 'eager' ?>" class="relative aspect-[4/5] w-full rounded-[2rem] object-cover object-top shadow-lift">
                        </div>
                        <div class="lg:col-span-8 <?= $flip ? 'lg:order-1' : '' ?>">
                            <h3 class="font-display text-4xl font-semibold tracking-tight text-grape-900 sm:text-5xl"><?= e($p['name']) ?><span class="text-grape-400">, <?= e($p['cred']) ?></span></h3>
                            <p class="mt-2 font-medium text-grape-600"><?= e($p['role']) ?></p>
                            <ul class="mt-5 flex flex-wrap gap-2">
                                <?php foreach ($p['tags'] as $t): ?>
                                    <li class="rounded-full bg-grape-50 px-3.5 py-1.5 text-sm font-medium text-grape-800"><?= e($t) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <?php if ($p['quote']): ?>
                                <blockquote class="mt-8 border-l-4 border-sunrise-400 pl-5 font-display text-2xl font-medium italic leading-snug text-grape-900">&ldquo;<?= e($p['quote']) ?>&rdquo;</blockquote>
                            <?php endif; ?>
                            <div class="mt-8 space-y-4 text-lg leading-relaxed text-ink/75">
                                <?php foreach ($p['bio'] as $para): ?>
                                    <p><?= e($para) ?></p>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- How visits work -->
    <section class="py-16 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-2xl">
                <p class="font-bold uppercase tracking-widest text-sunrise-600">How visits work</p>
                <h2 class="mt-3 font-display text-4xl font-semibold tracking-tight text-grape-900 sm:text-5xl">In person or from home.</h2>
            </div>
            <div class="mt-10 grid gap-5 md:grid-cols-3">
                <?php foreach ([
                    ['video', 'Telehealth for most visits', 'Most appointments can be done by secure video, anywhere in Arizona or Washington.'],
                    ['pin', 'Some evaluations in person', 'ADHD and substance use evaluations are done in the office. Follow-ups can usually be telehealth.'],
                    ['users', 'Children, teens & adults', 'We see the whole family, and we work alongside your therapist, primary care provider and loved ones.'],
                ] as [$ic, $title, $copy]): ?>
                    <div class="rounded-[2rem] bg-grape-50 p-7">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-grape-600"><?= icon($ic, 'h-6 w-6') ?></span>
                        <h3 class="mt-5 font-display text-2xl font-semibold text-grape-900"><?= e($title) ?></h3>
                        <p class="mt-2 text-ink/70"><?= e($copy) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-6 grid gap-6 lg:grid-cols-2">
                <div class="rounded-[2rem] p-7 ring-1 ring-grape-100 sm:p-8">
                    <h3 class="font-display text-2xl font-semibold text-grape-900">Mesa, Arizona</h3>
                    <p class="mt-4 flex gap-3"><span class="text-grape-600"><?= icon('pin') ?></span><span><?= e($practice['mesa_addr']) ?><br><?= e($practice['mesa_city']) ?></span></p>
                    <dl class="mt-5 grid grid-cols-[auto_1fr] gap-x-4 gap-y-1.5 text-sm">
                        <?php foreach ($practice['hours'] as $d => $h): ?>
                            <dt class="font-bold text-grape-900"><?= $d ?></dt><dd class="text-ink/70"><?= e($h) ?></dd>
                        <?php endforeach; ?>
                    </dl>
                    <a href="<?= e($practice['maps']) ?>" target="_blank" rel="noopener" class="mt-5 inline-flex items-center gap-2 font-bold text-grape-600 hover:text-grape-800">Get Directions <?= icon('arrow', 'h-5 w-5') ?></a>
                </div>
                <div class="rounded-[2rem] p-7 ring-1 ring-grape-100 sm:p-8">
                    <h3 class="font-display text-2xl font-semibold text-grape-900">Vancouver, Washington</h3>
                    <p class="mt-4 flex gap-3"><span class="text-grape-600"><?= icon('pin') ?></span><span>701 NE 136th Ave<br>Vancouver, WA 98684</span></p>
                    <p class="mt-4 flex gap-3"><span class="text-grape-600"><?= icon('video') ?></span>In-person and telehealth visits</p>
                    <p class="mt-4 flex gap-3"><span class="text-grape-600"><?= icon('phone') ?></span><a href="tel:<?= $practice['phone_raw'] ?>" class="font-medium hover:text-grape-600"><?= e($practice['phone']) ?></a></p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="bg-grape-900 py-16 text-white lg:py-20">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-8 px-4 sm:px-6 lg:flex-row lg:items-center">
            <div>
                <h2 class="font-display text-4xl font-semibold tracking-tight sm:text-5xl">Ready to start <span class="text-sun-300">thriving?</span></h2>
                <p class="mt-3 text-lg text-white/75">Request a time and we'll be in touch. You can also call or text the office.</p>
            </div>
            <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                <a href="/#get-started" class="inline-flex items-center justify-center gap-2 rounded-full bg-sunrise-500 whitespace-nowrap px-8 py-4 text-lg font-bold text-white shadow-lift transition hover:-translate-y-0.5 hover:bg-sunrise-600">Get Started <?= icon('arrow', 'h-5 w-5') ?></a>
                <a href="sms:<?= $practice['phone_raw'] ?>" class="inline-flex items-center justify-center gap-2 rounded-full whitespace-nowrap px-8 py-4 text-lg font-bold ring-1 ring-white/30 transition hover:bg-white hover:text-grape-900"><?= icon('message', 'h-5 w-5') ?> <span data-desktop="Call or Text <?= e($practice['phone']) ?>">Text <?= e($practice['phone']) ?></span></a>
            </div>
        </div>
    </section>

</main>

<?php require __DIR__ . '/inc/page-footer.php'; ?>
