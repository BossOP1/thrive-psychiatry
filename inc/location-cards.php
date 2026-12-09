<?php /* Location cards shared by the homepage and /about. Set $card_reveal = 'reveal' only where the scroll-reveal script runs. */ ?>
            <div class="mt-12 grid gap-6 lg:grid-cols-5">
                <article class="<?= $card_reveal ?? '' ?> rounded-[2rem] bg-grape-50 p-8 lg:col-span-3">
                    <div class="flex flex-wrap items-center gap-3">
                        <h3 class="font-display text-3xl font-semibold text-grape-900">Mesa, Arizona</h3>
                        <span class="rounded-full bg-sunrise-500 px-3 py-1 text-xs font-bold uppercase tracking-wider text-white">ExoMind TMS here</span>
                    </div>
                    <div class="mt-6 grid gap-8 sm:grid-cols-2">
                        <div class="space-y-4">
                            <p class="flex gap-3"><span class="text-grape-600"><?= icon('pin') ?></span><span><?= e($practice['mesa_addr']) ?><br><?= e($practice['mesa_city']) ?></span></p>
                            <p class="flex gap-3"><span class="text-grape-600"><?= icon('phone') ?></span><a href="tel:<?= $practice['phone_raw'] ?>" class="font-medium hover:text-grape-600"><?= e($practice['phone']) ?></a></p>
                            <a href="<?= e($practice['maps']) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 font-bold text-grape-600 hover:text-grape-800">Get Directions <?= icon('arrow', 'h-5 w-5') ?></a>
                        </div>
                        <dl class="grid grid-cols-[auto_1fr] gap-x-4 gap-y-1.5 text-sm">
                            <?php foreach ($practice['hours'] as $d => $h): ?>
                                <dt class="font-bold text-grape-900"><?= $d ?></dt><dd class="text-ink/70"><?= e($h) ?></dd>
                            <?php endforeach; ?>
                        </dl>
                    </div>
                </article>

                <article class="<?= $card_reveal ?? '' ?> flex flex-col rounded-[2rem] bg-sunrise-100/70 p-8 lg:col-span-2">
                    <h3 class="font-display text-3xl font-semibold text-grape-900">Vancouver, Washington</h3>
                    <p class="mt-4 text-ink/75">Jennifer continues to see patients in Southwest Washington through in-person and telehealth visits.</p>
                    <!-- TODO: add Vancouver address / visit schedule once confirmed -->
                    <p class="mt-4 flex gap-3"><span class="text-grape-600"><?= icon('video') ?></span>Telehealth available statewide</p>
                    <a href="/#get-started" data-location="Vancouver, WA" class="mt-auto inline-flex items-center gap-2 pt-6 font-bold text-grape-600 hover:text-grape-800">Request a Vancouver Appointment <?= icon('arrow', 'h-5 w-5') ?></a>
                </article>
            </div>
