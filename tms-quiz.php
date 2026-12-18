<?php
/**
 * TMS quiz. Served at /tms-quiz. Nine questions, one at a time, then contact details; everything posts
 * to Formester in one submission. Set the Formester form's success redirect to /thank-you.
 * Without JavaScript the whole form shows as one page and still submits.
 */

require __DIR__ . '/inc/site.php';
require __DIR__ . '/inc/services.php';

const TMS_QUIZ_ENDPOINT = 'https://app.formester.com/forms/02HE7fUPK/submissions';

$page_slug = 'tms-quiz';
$page_title = 'TMS Quiz: Is ExoMind Right for You? | Thrive Psychiatry';
$page_description = 'Take our 2-minute TMS quiz to see whether ExoMind TMS therapy in Mesa, AZ may be worth exploring for your depression. Free consultation, no obligation.';

// name => [question, options]. The name is the column Formester shows.
$quiz = [
    'reason_for_tms' => ['What is your primary reason for exploring TMS therapy?', [
        'Depression',
        'Persistent low mood or loss of interest',
        "Depression symptoms that haven't improved with treatment",
        'Exploring alternatives to my current treatment',
        'Other',
    ]],
    'symptom_duration' => ['How long have you been experiencing depression symptoms?', [
        'Less than 3 months', '3–6 months', '6–12 months', 'More than a year', "I'm not sure",
    ]],
    'depression_diagnosis' => ['Have you previously been diagnosed with depression?', [
        'Yes, Major Depressive Disorder (MDD)',
        'Yes, another type of depression',
        'No formal diagnosis',
        "I'm currently being evaluated",
        'Not sure',
    ]],
    'medication_history' => ['Have you tried medication to manage your depression?', [
        'Yes, currently taking medication',
        'Yes, tried medication in the past',
        'Tried multiple medications',
        "No, I haven't tried medication",
        'Prefer not to say',
    ]],
    'treatment_experience' => ['How would you describe your experience with previous depression treatments?', [
        "I've experienced significant improvement",
        "I've experienced some improvement, but still have symptoms",
        "My symptoms haven't improved much",
        "I've experienced unwanted side effects",
        "I haven't tried any treatment yet",
    ]],
    'current_provider' => ['Are you currently working with a mental health professional?', [
        'Yes, a psychiatrist',
        'Yes, a therapist or psychologist',
        'Yes, both',
        "No, but I'm looking for support",
        'Prefer not to say',
    ]],
    'exomind_interest' => ['What interests you most about ExoMind TMS?', [
        'A non-invasive treatment option',
        'A medication-free treatment option',
        "Exploring alternatives when medication hasn't helped enough",
        'Learning about newer depression treatment options',
        "I'm still exploring my options",
    ]],
    'previous_tms' => ['Have you ever received TMS treatment before?', [
        'Yes, and I experienced improvement',
        "Yes, but I didn't experience much improvement",
        'Yes, but I discontinued treatment',
        'No, this would be my first time',
        'Not sure',
    ]],
    'insurance' => ['What type of health insurance do you currently have?', [
        'Medicare', 'Medicaid', 'Aetna', 'Blue Cross Blue Shield', 'Cigna', 'UnitedHealthcare',
        'Other insurance provider', 'Self-pay / No insurance', 'Not sure',
    ]],
];
$steps = count($quiz) + 1;

$field = 'mt-1 w-full border-0 border-b border-grape-200 bg-transparent px-0 py-2.5 text-lg text-ink placeholder:text-ink/30 focus:border-grape-600 focus:outline-none focus:ring-0';
$label = 'text-xs font-bold uppercase tracking-widest text-ink/45';
$btn_back = 'inline-flex items-center gap-2 rounded-full px-5 py-3 font-bold text-grape-700 ring-2 ring-grape-200 transition hover:ring-grape-500';

require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/page-header.php';
?>

<main id="main">
    <section class="relative overflow-hidden bg-grape-900 pb-20 pt-14 lg:pb-28 lg:pt-20">
        <div class="sunburst pointer-events-none absolute -bottom-10 left-1/2 h-72 w-[56rem] -translate-x-1/2 opacity-[0.12]"></div>
        <div class="relative mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:gap-16">

            <div class="text-white lg:col-span-4">
                <nav aria-label="Breadcrumb" class="text-sm text-white/60">
                    <a href="/" class="hover:text-white">Home</a> <span class="mx-1.5">/</span>
                    <a href="/transcranial-magnetic-stimulation" class="hover:text-white">TMS with ExoMind</a> <span class="mx-1.5">/</span>
                    <span class="text-white/90">TMS Quiz</span>
                </nav>
                <p class="mt-6 inline-flex items-center gap-2 rounded-full bg-sun-300 px-4 py-1.5 text-sm font-bold uppercase tracking-wider text-grape-900">2-minute quiz</p>
                <h1 class="mt-5 font-display text-4xl font-semibold leading-[1.05] tracking-tight sm:text-5xl">Could ExoMind TMS be <span class="text-sun-300">right for you?</span></h1>
                <p class="mt-6 text-lg leading-relaxed text-white/75">Answer <?= count($quiz) ?> quick questions about your depression and past treatment. Our team will look over your answers and reach out about a free, no-obligation TMS consultation.</p>

                <ol class="mt-10 hidden space-y-5 lg:block">
                    <?php foreach ([
                        ['clipboard', 'Answer the questions', 'Tap the answer that fits best. There are no wrong answers.'],
                        ['message', 'We review and reach out', 'Our team looks over your answers and contacts you the way you prefer.'],
                        ['zap', 'Free TMS consultation', 'Meet with Jennifer Anderson, PMHNP, at our Mesa office to see if ExoMind fits.'],
                    ] as $i => [$ic, $t, $d]): ?>
                        <li class="flex items-start gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-sun-300"><?= icon($ic, 'h-5 w-5') ?></span>
                            <span><span class="block font-bold"><?= $i + 1 ?>. <?= e($t) ?></span><span class="mt-0.5 block text-white/65"><?= e($d) ?></span></span>
                        </li>
                    <?php endforeach; ?>
                </ol>

                <p class="mt-6 text-sm text-white/60 lg:mt-10">Prefer to talk? Call or text <a href="tel:<?= $practice['phone_raw'] ?>" class="whitespace-nowrap font-bold text-sun-300 underline underline-offset-2"><?= e($practice['phone']) ?></a>.</p>
            </div>

            <div class="lg:col-span-8">
                <form id="tms-quiz" action="<?= TMS_QUIZ_ENDPOINT ?>" method="post" accept-charset="UTF-8" class="scroll-mt-28 rounded-[2rem] bg-white p-6 text-ink shadow-lift sm:p-10">
                    <input type="hidden" name="source" value="TMS quiz (wethrivepsychiatry.com/tms-quiz)">
                    <!-- Spam trap: real visitors never see or fill this -->
                    <div class="hidden" aria-hidden="true"><label>Leave blank <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

                    <div data-js-only class="hidden">
                        <div class="flex items-center justify-between gap-4 text-sm font-bold">
                            <span class="uppercase tracking-widest text-sunrise-600">TMS Quiz</span>
                            <span class="text-ink/55">Step <span data-step-num>1</span> of <?= $steps ?></span>
                        </div>
                        <div class="mt-3 h-2 rounded-full bg-grape-50" role="progressbar" aria-label="Quiz progress" aria-valuemin="1" aria-valuemax="<?= $steps ?>" aria-valuenow="1" data-progress-wrap>
                            <div data-progress class="h-2 rounded-full bg-sunrise-500 transition-all duration-500" style="width: <?= round(100 / $steps) ?>%"></div>
                        </div>
                    </div>

                    <?php $n = 0; foreach ($quiz as $name => [$question, $options]): $n++; ?>
                        <fieldset data-step class="mt-8">
                            <legend class="font-display text-2xl font-semibold leading-snug text-grape-900 sm:text-3xl"><span class="sr-only">Question <?= $n ?>: </span><?= e($question) ?></legend>
                            <div class="mt-6 grid gap-3 <?= count($options) > 5 ? 'sm:grid-cols-2' : '' ?>">
                                <?php foreach ($options as $opt): ?>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="<?= $name ?>" value="<?= e($opt) ?>" required class="peer sr-only">
                                        <span class="flex items-center gap-3 rounded-2xl px-5 py-4 text-lg font-medium text-ink/80 ring-1 ring-grape-200 transition hover:bg-grape-50 hover:ring-grape-400 peer-checked:bg-grape-50 peer-checked:font-bold peer-checked:text-grape-900 peer-checked:ring-2 peer-checked:ring-grape-600 peer-focus-visible:ring-2 peer-focus-visible:ring-sunrise-500">
                                            <span class="h-5 w-5 shrink-0 rounded-full border-2 border-grape-300 bg-white" aria-hidden="true"></span>
                                            <?= e($opt) ?>
                                        </span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <p data-error class="mt-4 hidden text-sm font-bold text-sunrise-600">Please choose an answer to continue.</p>
                            <div data-js-only class="mt-8 hidden items-center justify-between gap-3">
                                <?php if ($n > 1): ?>
                                    <button type="button" data-back class="<?= $btn_back ?>"><span aria-hidden="true">&larr;</span> Back</button>
                                <?php else: ?><span></span><?php endif; ?>
                                <button type="button" data-next class="inline-flex items-center gap-2 rounded-full bg-grape-600 px-7 py-3 font-bold text-white transition hover:bg-grape-700">Next <?= icon('arrow', 'h-5 w-5') ?></button>
                            </div>
                        </fieldset>
                    <?php endforeach; ?>

                    <fieldset data-step class="mt-8">
                        <legend class="font-display text-2xl font-semibold leading-snug text-grape-900 sm:text-3xl">Last step: where can we reach you?</legend>
                        <p class="mt-2 text-ink/65">We'll review your answers and contact you about a free TMS consultation.</p>
                        <div class="mt-8 grid gap-x-8 gap-y-7 sm:grid-cols-2">
                            <label class="block">
                                <span class="<?= $label ?>">First name</span>
                                <input required name="first_name" autocomplete="given-name" class="<?= $field ?>">
                            </label>
                            <label class="block">
                                <span class="<?= $label ?>">Last name</span>
                                <input required name="last_name" autocomplete="family-name" class="<?= $field ?>">
                            </label>
                            <label class="block">
                                <span class="<?= $label ?>">Mobile phone</span>
                                <input required name="phone" type="tel" autocomplete="tel" inputmode="tel" placeholder="(480) 000-0000" class="<?= $field ?>">
                            </label>
                            <label class="block">
                                <span class="<?= $label ?>">Email</span>
                                <input required name="email" type="email" autocomplete="email" placeholder="you@email.com" class="<?= $field ?>">
                            </label>
                            <fieldset class="sm:col-span-2">
                                <legend class="<?= $label ?>">Preferred contact method</legend>
                                <div class="mt-3 flex gap-2">
                                    <?php foreach (['Text', 'Call', 'Email'] as $k => $m): ?>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="contact_pref" value="<?= $m ?>" class="peer sr-only" <?= $k === 0 ? 'checked' : '' ?>>
                                            <span class="inline-block rounded-full px-4 py-1.5 text-sm font-bold text-ink/60 ring-1 ring-grape-200 transition peer-checked:bg-grape-900 peer-checked:text-white peer-checked:ring-grape-900 peer-focus-visible:ring-2 peer-focus-visible:ring-grape-500"><?= $m ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </fieldset>
                        </div>

                        <label class="mt-8 flex items-start gap-3 text-sm text-ink/60">
                            <input required type="checkbox" name="consent" value="yes" class="mt-0.5 h-4 w-4 shrink-0 rounded border-grape-300 text-grape-600 focus:ring-grape-500">
                            <span>I agree that Thrive Psychiatry &amp; Wellness may use my quiz answers to follow up with me, and may contact me by text, call or email. Msg &amp; data rates may apply; reply STOP to opt out. Consent isn't a condition of care. <a href="/privacy" target="_blank" rel="noopener" class="font-bold text-grape-700 underline underline-offset-2">Privacy Policy</a></span>
                        </label>
                        <p data-error class="mt-4 hidden text-sm font-bold text-sunrise-600">Please fill in each field and tick the box to continue.</p>

                        <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <button type="button" data-back data-js-only class="<?= $btn_back ?> hidden justify-center"><span aria-hidden="true">&larr;</span> Back</button>
                            <button type="submit" class="group inline-flex items-center justify-center gap-2 rounded-full bg-sunrise-500 px-8 py-4 text-lg font-bold text-white shadow-soft transition hover:-translate-y-0.5 hover:bg-sunrise-600 disabled:opacity-60">
                                See my next steps <?= icon('arrow', 'h-5 w-5 transition group-hover:translate-x-1') ?>
                            </button>
                        </div>
                    </fieldset>

                    <p class="mt-10 border-t border-grape-100 pt-6 text-xs leading-relaxed text-ink/50">This quiz is for information only and isn't a diagnosis or medical advice. Whether TMS is right for you is decided with a clinician at your consultation. If you're in crisis, call or text 988, or call 911.</p>
                </form>
            </div>
        </div>
    </section>
</main>

<style>
    #tms-quiz input[type="radio"]:checked + span > span[aria-hidden] { border-color: #5A16A0; background: #5A16A0; box-shadow: inset 0 0 0 3px #fff; }
</style>

<script>
(() => {
    const form = document.getElementById('tms-quiz');
    const steps = [...form.querySelectorAll('[data-step]')];
    const bar = form.querySelector('[data-progress]');
    const barWrap = form.querySelector('[data-progress-wrap]');
    const num = form.querySelector('[data-step-num]');
    let cur = 0;
    form.noValidate = true; // the script checks each step itself

    form.querySelectorAll('[data-js-only]').forEach(el => { el.classList.remove('hidden'); if (el.matches('[data-step] > div')) el.classList.add('flex'); });

    const show = (i, focus = true) => {
        cur = i;
        steps.forEach((s, k) => { s.hidden = k !== i; s.querySelector('[data-error]').classList.add('hidden'); });
        num.textContent = i + 1;
        bar.style.width = `${((i + 1) / steps.length) * 100}%`;
        barWrap.setAttribute('aria-valuenow', i + 1);
        if (focus) {
            form.scrollIntoView({ behavior: 'smooth', block: 'start' });
            (steps[i].querySelector('input:checked') || steps[i].querySelector('input:not([type=hidden])'))?.focus({ preventScroll: true });
        }
    };

    const valid = (step) => [...step.querySelectorAll('input[required]')].every(el =>
        el.type === 'radio' ? step.querySelector(`input[name="${el.name}"]:checked`) : el.checkValidity());

    const next = () => {
        if (!valid(steps[cur])) { steps[cur].querySelector('[data-error]').classList.remove('hidden'); return; }
        if (cur < steps.length - 1) show(cur + 1);
    };

    form.addEventListener('click', (ev) => {
        if (ev.target.closest('[data-next]')) next();
        if (ev.target.closest('[data-back]') && cur > 0) show(cur - 1);
    });

    // Picking an answer moves on by itself after a short pause
    form.addEventListener('change', (ev) => {
        if (ev.target.type !== 'radio' || ev.target.name === 'contact_pref') return;
        const at = cur;
        setTimeout(() => { if (cur === at) next(); }, 280);
    });

    // Enter on a text field goes to submit only on the last step
    form.addEventListener('keydown', (ev) => {
        if (ev.key === 'Enter' && cur < steps.length - 1 && ev.target.tagName === 'INPUT') { ev.preventDefault(); next(); }
    });

    form.addEventListener('submit', (ev) => {
        const firstBad = steps.findIndex(s => !valid(s));
        if (firstBad !== -1) {
            ev.preventDefault();
            show(firstBad);
            steps[firstBad].querySelector('[data-error]').classList.remove('hidden');
            return;
        }
        const btn = form.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.firstChild.textContent = 'Sending… ';
    });

    show(0, false);
})();
</script>

<?php require __DIR__ . '/inc/page-footer.php'; ?>
