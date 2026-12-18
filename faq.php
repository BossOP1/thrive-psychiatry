<?php
/**
 * All FAQs in one place, served at /faq (old /faq-s redirects here).
 * Pulls from inc/faqs.php (general), inc/services.php and inc/conditions.php, so editing a page's
 * FAQs updates this page too.
 */

require __DIR__ . '/inc/site.php';
require __DIR__ . '/inc/faqs.php';
require __DIR__ . '/inc/services.php';
require __DIR__ . '/inc/conditions.php';

$page_slug = 'faq';
$page_title = 'FAQ | Thrive Psychiatry & Wellness in Mesa, AZ & Vancouver, WA';
$page_description = 'Answers to common questions about Thrive Psychiatry & Wellness: insurance, telehealth, first visits, ExoMind TMS, ADHD testing, medication management and the conditions we treat.';

// Groups: [id, label, icon, link|null, [[q, a], ...]]
$groups = [['general', 'General questions', 'message', null, array_map(fn ($f) => [$f['q'], $f['a']], $faqs)]];
foreach ($services as $s) {
    $groups[] = ['faq-' . $s['url'], $s['title'], $s['icon'], $s['url'], $s['faqs']];
}
foreach ($conditions as $c) {
    $groups[] = ['faq-' . $c['url'], $c['title'], $c['icon'], $c['url'], $c['faqs']];
}
$sections = [
    'General' => array_slice($groups, 0, 1),
    'Services' => array_slice($groups, 1, count($services)),
    'Conditions' => array_slice($groups, 1 + count($services)),
];

// FAQPage structured data (each question once)
$seen = [];
$schema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
foreach ($groups as [, , , , $items]) {
    foreach ($items as [$q, $a]) {
        if (isset($seen[$q])) continue;
        $seen[$q] = true;
        $schema['mainEntity'][] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]];
    }
}
$total = array_sum(array_map(fn ($g) => count($g[4]), $groups));

require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/page-header.php';
?>
<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>

<main id="main">

    <!-- Hero + search -->
    <section class="relative overflow-hidden bg-grape-900 py-14 text-white lg:py-20">
        <div class="sunburst pointer-events-none absolute -bottom-10 left-1/2 h-72 w-[56rem] -translate-x-1/2 opacity-[0.12]"></div>
        <div class="relative mx-auto max-w-3xl px-4 text-center sm:px-6">
            <p class="font-bold uppercase tracking-widest text-sun-300">FAQ</p>
            <h1 class="mt-3 font-display text-5xl font-semibold leading-[1.05] tracking-tight sm:text-6xl">Questions? <span class="text-sun-300">We've got you.</span></h1>
            <p class="mx-auto mt-5 max-w-xl text-lg text-white/80"><?= $total ?> answers about insurance, visits, treatments and the conditions we treat.</p>
            <label class="relative mx-auto mt-8 block max-w-xl">
                <span class="sr-only">Search questions</span>
                <svg class="pointer-events-none absolute left-5 top-1/2 h-5 w-5 -translate-y-1/2 text-ink/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input id="faq-search" type="search" placeholder="Search, e.g. insurance, telehealth, TMS" autocomplete="off" class="w-full rounded-full border-0 bg-white py-4 pl-14 pr-6 text-lg text-ink shadow-lift outline-none ring-2 ring-transparent placeholder:text-ink/40 focus:ring-sunrise-400">
            </label>
        </div>
    </section>

    <section class="py-14 lg:py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:gap-14">

            <!-- Topic nav -->
            <aside class="lg:col-span-3">
                <nav aria-label="FAQ topics" class="lg:sticky lg:top-28">
                    <?php foreach ($sections as $label => $gs): ?>
                        <p class="mb-2 mt-6 text-xs font-bold uppercase tracking-widest text-sunrise-600 first:mt-0"><?= e($label) ?></p>
                        <ul class="flex flex-wrap gap-2 lg:block lg:space-y-0.5">
                            <?php foreach ($gs as [$id, $name]): ?>
                                <li data-topic-link="<?= e($id) ?>"><a href="#<?= e($id) ?>" class="block rounded-full bg-white px-3.5 py-1.5 text-sm font-medium text-grape-800 ring-1 ring-grape-100 transition hover:bg-grape-50 lg:rounded-xl lg:bg-transparent lg:px-3 lg:py-2 lg:ring-0"><?= e($name) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endforeach; ?>
                </nav>
            </aside>

            <!-- Questions -->
            <div class="space-y-12 lg:col-span-9">
                <?php foreach ($groups as [$id, $name, $ic, $link, $items]): ?>
                    <div id="<?= e($id) ?>" data-topic class="scroll-mt-28">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-grape-900 sm:text-3xl">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-sunrise-100 text-sunrise-600"><?= icon($ic, 'h-5 w-5') ?></span>
                                <?= e($name) ?>
                            </h2>
                            <?php if ($link): ?>
                                <a href="/<?= e($link) ?>" class="inline-flex items-center gap-1.5 text-sm font-bold text-grape-600 hover:text-grape-800">Learn More <?= icon('arrow', 'h-4 w-4') ?></a>
                            <?php endif; ?>
                        </div>
                        <div class="mt-5 space-y-3">
                            <?php foreach ($items as [$q, $a]): ?>
                                <details data-faq class="group rounded-2xl bg-white shadow-soft ring-1 ring-grape-100 open:ring-grape-300">
                                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-6 font-display text-lg font-semibold text-grape-900">
                                        <?= e($q) ?>
                                        <span class="faq-icon flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-sunrise-100 text-sunrise-600 transition-transform"><?= icon('plus', 'h-5 w-5') ?></span>
                                    </summary>
                                    <p class="px-6 pb-6 text-ink/75"><?= phone_links(e($a)) ?></p>
                                </details>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div id="faq-empty" class="hidden rounded-[2rem] bg-white p-8 text-center ring-1 ring-grape-100">
                    <p class="font-display text-2xl font-semibold text-grape-900">No matching questions.</p>
                    <p class="mt-2 text-ink/70">Try another word, or ask us directly.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Still have questions -->
    <section class="bg-grape-900 py-16 text-white lg:py-20">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-8 px-4 sm:px-6 lg:flex-row lg:items-center">
            <div>
                <h2 class="font-display text-4xl font-semibold tracking-tight sm:text-5xl">Still have a question?</h2>
                <p class="mt-3 text-lg text-white/75">Text or call the office. We're quick to reply.</p>
            </div>
            <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:flex-wrap">
                <a href="sms:<?= $practice['phone_raw'] ?>" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-full bg-sunrise-500 px-7 py-4 font-bold text-white shadow-lift transition hover:-translate-y-0.5 hover:bg-sunrise-600"><?= icon('message', 'h-5 w-5') ?> <span data-desktop="Call or Text <?= e($practice['phone']) ?>">Text <?= e($practice['phone']) ?></span></a>
                <a href="/#get-started" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-full px-7 py-4 font-bold ring-1 ring-white/30 transition hover:bg-white hover:text-grape-900">Request an Appointment <?= icon('arrow', 'h-5 w-5') ?></a>
            </div>
        </div>
    </section>

</main>

<script>
(() => {
    // Live search: filter questions, hide empty topics, open matches
    const input = document.getElementById('faq-search');
    const topics = [...document.querySelectorAll('[data-topic]')];
    const empty = document.getElementById('faq-empty');
    input.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        let shown = 0;
        topics.forEach((t) => {
            let n = 0;
            t.querySelectorAll('[data-faq]').forEach((d) => {
                const hit = !q || d.textContent.toLowerCase().includes(q) || t.querySelector('h2').textContent.toLowerCase().includes(q);
                d.hidden = !hit;
                d.open = !!q && hit && d.textContent.toLowerCase().includes(q);
                if (hit) n++;
            });
            t.hidden = n === 0;
            const link = document.querySelector(`[data-topic-link="${t.id}"]`);
            if (link) link.hidden = n === 0;
            shown += n;
        });
        empty.classList.toggle('hidden', shown > 0);
    });
})();
</script>

<?php require __DIR__ . '/inc/page-footer.php'; ?>
