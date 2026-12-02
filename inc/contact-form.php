<?php
/**
 * The site's contact / appointment request form (posts to Formester, which redirects to /thank-you).
 * Used on the homepage and /contact. Keep field names and the action unchanged.
 */
defined('FORM_ENDPOINT') || define('FORM_ENDPOINT', 'https://app.formester.com/forms/wOwLXI7iE/submissions');
?>
    <!-- ============ GET STARTED (FORM) ============ -->
    <?php
    $field = 'mt-1 w-full border-0 border-b border-grape-200 bg-transparent px-0 py-2.5 text-lg text-ink placeholder:text-ink/30 focus:border-grape-600 focus:outline-none focus:ring-0';
    $label = 'text-xs font-bold uppercase tracking-widest text-ink/45';
    ?>
    <section id="get-started" class="scroll-mt-24 bg-grape-900 py-16 lg:py-24">
        <div class="mx-auto grid max-w-7xl gap-14 px-4 sm:px-6 lg:grid-cols-12 lg:gap-20">
            <div class="reveal text-white lg:col-span-5">
                <p class="font-bold uppercase tracking-widest text-sun-300">Get started</p>
                <h2 class="mt-4 font-display text-4xl font-semibold leading-[1.05] tracking-tight sm:text-5xl lg:text-6xl">Ready to start <span class="text-sun-300">thriving?</span></h2>
                <p class="mt-6 max-w-md text-lg leading-relaxed text-white/70">Leave a few details and we'll reach out the way you prefer. It takes about a minute.</p>
                <a href="sms:<?= $practice['phone_raw'] ?>" class="group mt-10 inline-flex items-center gap-2 text-lg font-bold">
                    <span class="text-white/60" data-desktop="or call or text">or text us</span>
                    <span class="border-b-2 border-sunrise-400 pb-0.5 transition group-hover:border-sun-300"><?= e($practice['phone']) ?></span>
                </a>
            </div>

            <form id="contact-form" action="<?= FORM_ENDPOINT ?>" method="post" accept-charset="UTF-8" class="reveal rounded-[2rem] bg-white p-7 sm:p-10 lg:col-span-7">
                <div class="grid gap-x-8 gap-y-7 sm:grid-cols-2">
                    <label class="block">
                        <span class="<?= $label ?>">Name</span>
                        <input required name="name" autocomplete="name" placeholder="First & last" class="<?= $field ?>">
                    </label>
                    <label class="block">
                        <span class="<?= $label ?>">Mobile phone</span>
                        <input required name="phone" type="tel" autocomplete="tel" placeholder="(480) 000-0000" class="<?= $field ?>">
                    </label>
                    <label class="block">
                        <span class="<?= $label ?>">Interested in</span>
                        <select id="f-service" name="service" class="<?= $field ?> cursor-pointer">
                            <?php foreach (['TMS with ExoMind', 'ADHD Evaluations & Treatment', 'Medication Management', 'Depression, Anxiety & Mood', 'Comprehensive Psychiatric Evaluations'] as $opt): ?><option><?= e($opt) ?></option><?php endforeach; ?>
                            <option>Not sure yet</option>
                        </select>
                    </label>
                    <label class="block">
                        <span class="<?= $label ?>">Location</span>
                        <select id="f-location" name="location" class="<?= $field ?> cursor-pointer">
                            <option>Mesa, AZ</option>
                            <option>Vancouver, WA</option>
                            <option>Telehealth (AZ or WA)</option>
                        </select>
                    </label>
                    <label class="block">
                        <span class="<?= $label ?>">Email</span>
                        <input required name="email" type="email" autocomplete="email" placeholder="you@email.com" class="<?= $field ?>">
                    </label>
                    <fieldset>
                        <legend class="<?= $label ?>">Reach me by</legend>
                        <div class="mt-3 flex gap-2">
                            <?php foreach (['Text', 'Call', 'Email'] as $k => $m): ?>
                                <label class="cursor-pointer">
                                    <input type="radio" name="contact_pref" value="<?= $m ?>" class="peer sr-only" <?= $k === 0 ? 'checked' : '' ?>>
                                    <span class="inline-block rounded-full px-4 py-1.5 text-sm font-bold text-ink/60 ring-1 ring-grape-200 transition peer-checked:bg-grape-900 peer-checked:text-white peer-checked:ring-grape-900 peer-focus-visible:ring-2 peer-focus-visible:ring-grape-500"><?= $m ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>
                    <label class="block sm:col-span-2">
                        <span class="<?= $label ?>">Message <span class="normal-case tracking-normal font-normal">(optional)</span></span>
                        <textarea name="message" rows="3" placeholder="Anything you'd like us to know, like the best time to reach you" class="<?= $field ?> resize-y"></textarea>
                    </label>
                </div>

                <div class="mt-10 flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                    <label class="flex max-w-xs items-start gap-3 text-sm text-ink/55">
                        <input required type="checkbox" name="consent" class="mt-0.5 h-4 w-4 shrink-0 rounded border-grape-300 text-grape-600 focus:ring-grape-500">
                        <span>OK to contact me by text, call or email. Msg &amp; data rates may apply; reply STOP to opt out. Please don't share medical details here. <a href="/privacy" class="font-bold text-grape-700 underline underline-offset-2">Privacy Policy</a></span>
                    </label>
                    <button type="submit" class="group inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-sunrise-500 px-8 py-4 font-bold text-white transition hover:-translate-y-0.5 hover:bg-sunrise-600">
                        Request a Consultation <?= icon('arrow', 'h-5 w-5 transition group-hover:translate-x-1') ?>
                    </button>
                </div>
            </form>
        </div>
    </section>
