<?php
/**
 * Shared template for service and condition pages.
 * A top-level page sets $service_url (inc/services.php) or $condition_url (inc/conditions.php) and requires this.
 */

require __DIR__ . '/site.php';
require __DIR__ . '/services.php';
require __DIR__ . '/conditions.php';

$is_condition = isset($condition_url);
$page_url = $is_condition ? $condition_url : $service_url;
$s = null;
foreach ($is_condition ? $conditions : $services as $item) {
    if ($item['url'] === $page_url) {
        $s = $item;
        break;
    }
}
if (!$s) {
    throw new RuntimeException("Unknown page: {$page_url}");
}

$services_by_url = array_column($services, null, 'url');
$is_tms = in_array('transcranial-magnetic-stimulation', [$s['url'], ...($s['related'] ?? [])], true);

// Cards at the bottom: related services for a condition, the other services for a service
$more = $is_condition
    ? array_map(fn ($u) => $services_by_url[$u], $s['related'])
    : array_values(array_filter($services, fn ($o) => $o['url'] !== $s['url']));
$more_title = 'Related Services';
$other_conditions = array_filter($conditions, fn ($c) => $c['url'] !== $s['url']);

// Prefill the homepage form: the service itself, or a condition's main related service
$book_service = $is_condition ? $services_by_url[$s['related'][0]]['title'] : $s['title'];
$book = '/?service=' . rawurlencode($book_service) . '#get-started';

$steps = $s['steps'] ?? [
    ['Reach out', 'Request an appointment online, call or text our office. We\'ll be in touch to confirm your appointment.'],
    ['Comprehensive evaluation', 'A comprehensive 90-minute initial evaluation, available in-person or through telehealth, to help us understand your needs and concerns.'],
    ['Your personalized plan', 'Together, we\'ll develop a treatment plan that may include medication management, therapy recommendations, and other supportive strategies based on your needs.'],
    ['Ongoing care', 'Regular 30-minute follow-ups to monitor your progress, address concerns, and adjust your treatment plan as needed, with text communication between visits.'],
];

$page_title = $s['meta_title'];
$page_description = $s['meta_desc'];

require __DIR__ . '/head.php';
require __DIR__ . '/page-header.php';
?>

<main id="main">

    <!-- Hero -->
    <section class="relative overflow-hidden bg-grape-900 py-14 text-white lg:py-20">
        <div class="sunburst pointer-events-none absolute -bottom-10 left-1/2 h-72 w-[56rem] -translate-x-1/2 opacity-[0.12]"></div>
        <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:gap-16">
            <div>
                <nav aria-label="Breadcrumb" class="text-sm text-white/60">
                    <a href="/" class="hover:text-white">Home</a> <span class="mx-1.5">/</span>
                    <a href="/#services" class="hover:text-white"><?= $is_condition ? 'Conditions' : 'Services' ?></a> <span class="mx-1.5">/</span>
                    <span class="text-white/90"><?= e($s['title']) ?></span>
                </nav>
                <p class="mt-6 inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-sm font-bold uppercase tracking-wider text-sun-300 ring-1 ring-white/15">
                    <?= icon($s['icon'], 'h-4 w-4') ?> <?= e($is_condition ? 'Conditions we treat' : $s['title']) ?>
                </p>
                <h1 class="mt-5 font-display text-4xl font-semibold leading-[1.05] tracking-tight sm:text-5xl lg:text-6xl"><?= e($s['h1']) ?></h1>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-white/80 sm:text-xl"><?= e($s['lede']) ?></p>
                <div class="mt-9 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                    <a href="<?= e($book) ?>" class="inline-flex items-center justify-center gap-2 rounded-full bg-sunrise-500 whitespace-nowrap px-7 py-4 text-base font-bold text-white shadow-lift transition hover:-translate-y-0.5 hover:bg-sunrise-600"><?= e($s['cta']) ?> <?= icon('arrow', 'h-5 w-5') ?></a>
                    <a href="sms:<?= $practice['phone_raw'] ?>" class="inline-flex items-center justify-center gap-2 rounded-full border-2 border-white/40 whitespace-nowrap px-7 py-4 text-base font-bold transition hover:border-white hover:bg-white hover:text-grape-900"><?= icon('message', 'h-5 w-5') ?> <span data-desktop="<?= e($practice['phone']) ?>">Text us</span></a>
                    <?php if (in_array($s['url'], ['transcranial-magnetic-stimulation', 'anxiety-and-depression'], true)): ?>
                        <a href="/tms-quiz" class="inline-flex items-center justify-center gap-2 rounded-full bg-white whitespace-nowrap px-7 py-4 text-base font-bold text-grape-800 transition hover:-translate-y-0.5 hover:bg-sun-200"><?= icon('clipboard', 'h-5 w-5') ?> Take the TMS quiz</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="relative">
                <div class="absolute -right-3 -top-3 h-full w-full rounded-[2rem] bg-sunrise-500 sm:-right-4 sm:-top-4"></div>
                <?php [$hero_img, $hero_alt, $hero_cls] = $s['hero'] ?? [$s['image'], $s['alt'] ?? $s['title'], 'aspect-[4/3] ' . $s['pos']]; ?>
                <img src="assets/img/<?= e($hero_img) ?>" alt="<?= e($hero_alt) ?>" class="relative w-full rounded-[2rem] bg-white object-cover <?= $hero_cls ?> shadow-lift">
                <?php if ($is_tms): ?>
                    <div class="absolute -bottom-6 -left-2 w-2/5 overflow-hidden rounded-2xl border-4 border-grape-900 shadow-lift sm:-left-6">
                        <img src="assets/img/exomind-applicator.webp" alt="Close-up of the ExoMind applicator" class="w-full object-cover">
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Signs -->
    <section class="bg-white py-14 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="rounded-[2rem] bg-grape-50 p-7 sm:p-10 lg:p-12">
                <div class="flex flex-col gap-6 border-b border-grape-100 pb-8 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="font-bold uppercase tracking-widest text-sunrise-600">Is this for you?</p>
                        <h2 class="mt-2 font-display text-3xl font-semibold tracking-tight text-grape-900 sm:text-4xl"><?= e($s['signs_title']) ?></h2>
                    </div>
                    <a href="<?= e($book) ?>" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-grape-600 px-6 py-3.5 font-bold text-white transition hover:-translate-y-0.5 hover:bg-grape-700"><?= e($s['cta']) ?> <?= icon('arrow', 'h-5 w-5') ?></a>
                </div>
                <ul class="mt-8 grid gap-x-10 gap-y-5 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($s['signs'] as $sign): ?>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-sunrise-500 text-white"><?= icon('check', 'h-4 w-4') ?></span>
                            <span class="text-lg text-ink/80"><?= e($sign) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </section>

    <!-- Content blocks -->
    <section class="py-16 lg:py-24">
        <div class="mx-auto max-w-7xl space-y-16 px-4 sm:px-6 lg:space-y-24">
            <?php $img_n = 0; foreach ($s['sections'] as $sec):
                $cards = $sec['cards'] ?? [];
                $cols = count($cards) === 2 ? '' : (count($cards) % 4 === 0 ? 'lg:grid-cols-4' : 'lg:grid-cols-3');
                $img = $sec['image'] ?? null; // [file, alt, object-position class]
                $flip = $img && $img_n++ % 2 === 1;
                $style = $sec['style'] ?? 'cards'; // cards | rows | list (photo sections list points beside the photo)
            ?>
                <?php if (!empty($sec['panel'])): ?>
                    <div class="relative overflow-hidden rounded-[2rem] bg-grape-900 p-8 text-white sm:p-12 lg:p-14">
                        <div class="sunburst pointer-events-none absolute -bottom-10 -right-24 h-56 w-[36rem] opacity-[0.12]"></div>
                        <?php if ($img): ?>
                            <div class="relative grid items-center gap-10 lg:grid-cols-12 lg:gap-14">
                                <div class="lg:col-span-7">
                                    <h2 class="font-display text-3xl font-semibold tracking-tight sm:text-4xl"><?= e($sec['h']) ?></h2>
                                    <div class="mt-5 space-y-4 text-lg leading-relaxed text-grape-100">
                                        <?php foreach ($sec['p'] ?? [] as $para): ?><p><?= e($para) ?></p><?php endforeach; ?>
                                    </div>
                                </div>
                                <img src="assets/img/<?= e($img[0]) ?>" alt="<?= e($img[1]) ?>" loading="lazy" class="aspect-[4/3] w-full rounded-[1.5rem] object-cover <?= $img[2] ?? '' ?> lg:col-span-5">
                            </div>
                        <?php else: ?>
                            <div class="relative grid gap-6 lg:grid-cols-12 lg:gap-14">
                                <h2 class="font-display text-3xl font-semibold tracking-tight sm:text-4xl lg:col-span-5"><?= e($sec['h']) ?></h2>
                                <div class="space-y-4 text-lg leading-relaxed text-grape-100 lg:col-span-7">
                                    <?php foreach ($sec['p'] ?? [] as $para): ?><p><?= e($para) ?></p><?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if ($cards): ?>
                            <div class="relative mt-10 grid gap-4 sm:grid-cols-2 <?= $cols ?>">
                                <?php foreach ($cards as $n => [$ic, $title, $copy]): ?>
                                    <div class="rounded-2xl bg-white/10 p-6 ring-1 ring-white/15">
                                        <span class="font-display text-3xl font-semibold text-sun-300"><?= sprintf('%02d', $n + 1) ?></span>
                                        <h3 class="mt-3 text-lg font-bold"><?= e($title) ?></h3>
                                        <p class="mt-1 text-grape-100"><?= phone_links(e($copy)) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div>
                        <?php if ($img): ?>
                            <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
                                <div class="relative <?= $flip ? 'lg:order-2' : '' ?>">
                                    <div class="absolute -top-4 h-full w-full rounded-[2rem] <?= $flip ? '-right-4 bg-sunrise-300' : '-left-4 bg-sun-300' ?>"></div>
                                    <img src="assets/img/<?= e($img[0]) ?>" alt="<?= e($img[1]) ?>" loading="lazy" class="relative aspect-[4/3] w-full rounded-[2rem] object-cover shadow-lift <?= $img[2] ?? '' ?>">
                                </div>
                                <div>
                                    <h2 class="font-display text-3xl font-semibold tracking-tight text-grape-900 sm:text-4xl"><?= e($sec['h']) ?></h2>
                                    <div class="mt-5 space-y-4 text-lg leading-relaxed text-ink/70">
                                        <?php foreach ($sec['p'] ?? [] as $para): ?><p><?= e($para) ?></p><?php endforeach; ?>
                                    </div>
                                    <?php if ($cards): ?>
                                        <ul class="mt-8 space-y-5">
                                            <?php foreach ($cards as [$ic, $title, $copy]): ?>
                                                <li class="flex gap-4">
                                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-sunrise-100 text-sunrise-600"><?= icon($ic ?: 'check', 'h-5 w-5') ?></span>
                                                    <span><span class="block font-bold text-grape-900"><?= e($title) ?></span><span class="mt-0.5 block text-ink/65"><?= phone_links(e($copy)) ?></span></span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php
                            // Text only: a white panel, heading left / text right.
                            // Long intro above cards: stack it so there's no dead space beside the heading.
                            $text_only = !$cards;
                            $long = !$text_only && strlen(implode(' ', $sec['p'] ?? [])) > 240;
                            $wrap = $text_only ? 'grid gap-5 rounded-[2rem] bg-white p-7 ring-1 ring-grape-100 sm:p-10 lg:grid-cols-12 lg:gap-14 lg:p-12'
                                : ($long ? 'max-w-4xl' : 'grid gap-5 lg:grid-cols-12 lg:items-end lg:gap-14');
                            ?>
                            <div class="<?= $wrap ?>">
                                <h2 class="font-display text-3xl font-semibold tracking-tight text-grape-900 sm:text-4xl <?= $long ? '' : 'lg:col-span-5' ?>"><?= e($sec['h']) ?></h2>
                                <?php if (!empty($sec['p'])): ?>
                                    <div class="space-y-4 text-lg leading-relaxed text-ink/70 <?= $long ? 'mt-5' : 'lg:col-span-7' ?>">
                                        <?php foreach ($sec['p'] as $para): ?><p><?= e($para) ?></p><?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($cards && !$img && $style === 'rows'): ?>
                            <dl class="mt-10 border-t border-grape-100">
                                <?php foreach ($cards as $n => [$ic, $title, $copy]): ?>
                                    <div class="group grid gap-1 border-b border-grape-100 py-6 sm:grid-cols-[4rem_16rem_1fr] sm:items-baseline sm:gap-6">
                                        <span class="font-display text-2xl font-semibold text-sunrise-500"><?= sprintf('%02d', $n + 1) ?></span>
                                        <dt class="font-display text-2xl font-semibold text-grape-900 transition-colors group-hover:text-sunrise-600"><?= e($title) ?></dt>
                                        <dd class="text-lg text-ink/65"><?= phone_links(e($copy)) ?></dd>
                                    </div>
                                <?php endforeach; ?>
                            </dl>
                        <?php elseif ($cards && !$img && $style === 'list'): ?>
                            <ul class="mt-10 grid gap-x-10 gap-y-6 rounded-[2rem] bg-white p-7 ring-1 ring-grape-100 sm:grid-cols-2 sm:p-10 <?= count($cards) > 6 ? 'lg:grid-cols-4' : (count($cards) === 4 ? '' : 'lg:grid-cols-3') ?>">
                                <?php foreach ($cards as [$ic, $title, $copy]): ?>
                                    <li class="flex gap-3">
                                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-sunrise-500 text-white"><?= icon('check', 'h-4 w-4') ?></span>
                                        <span><span class="block font-bold text-grape-900"><?= e($title) ?></span><span class="mt-0.5 block text-sm text-ink/60"><?= phone_links(e($copy)) ?></span></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php elseif ($cards && !$img): ?>
                            <div class="mt-10 grid gap-4 sm:grid-cols-2 <?= $cols ?>">
                                <?php foreach ($cards as [$ic, $title, $copy]): ?>
                                    <div class="group rounded-[1.75rem] bg-white p-6 shadow-soft ring-1 ring-grape-100 transition hover:-translate-y-1 hover:shadow-lift">
                                        <?php if ($ic): ?>
                                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sunrise-100 text-sunrise-600 transition group-hover:bg-sunrise-500 group-hover:text-white"><?= icon($ic, 'h-6 w-6') ?></span>
                                        <?php else: ?>
                                            <span class="block h-1.5 w-10 rounded-full bg-sunrise-400"></span>
                                        <?php endif; ?>
                                        <h3 class="mt-5 font-display text-xl font-semibold text-grape-900"><?= e($title) ?></h3>
                                        <p class="mt-2 text-ink/65"><?= phone_links(e($copy)) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Steps -->
    <section class="bg-white py-16 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <p class="font-bold uppercase tracking-widest text-sunrise-600">Getting started</p>
            <h2 class="mt-3 font-display text-4xl font-semibold tracking-tight text-grape-900 sm:text-5xl"><?= e($s['steps_title'] ?? 'How it works') ?></h2>
            <ol class="mt-12 grid gap-5 sm:grid-cols-2 <?= count($steps) === 3 ? 'lg:grid-cols-3' : 'lg:grid-cols-4' ?>">
                <?php foreach ($steps as $i => [$title, $copy]): ?>
                    <li class="relative rounded-[2rem] bg-cream p-7">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-sunrise-500 font-display text-xl font-semibold text-white"><?= $i + 1 ?></span>
                        <h3 class="mt-5 font-display text-2xl font-semibold text-grape-900"><?= e($title) ?></h3>
                        <p class="mt-2 text-ink/70"><?= phone_links(e($copy)) ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <!-- Providers -->
    <section class="py-16 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-col justify-between gap-6 rounded-[2rem] bg-grape-50 p-7 sm:p-10 lg:flex-row lg:items-center">
                <div class="flex items-center gap-5">
                    <div class="flex -space-x-4">
                        <img src="assets/img/jennifer.webp" alt="Jennifer Anderson" loading="lazy" class="h-20 w-20 rounded-full object-cover object-top ring-4 ring-grape-50">
                        <img src="assets/img/weston.webp" alt="Weston Hilland" loading="lazy" class="h-20 w-20 rounded-full object-cover ring-4 ring-grape-50">
                        <?php if ($is_tms): ?>
                            <img src="assets/img/kacie.webp" alt="Kacie Neilson" loading="lazy" class="h-20 w-20 rounded-full object-cover object-top ring-4 ring-grape-50">
                        <?php endif; ?>
                    </div>
                    <div>
                        <p class="font-display text-2xl font-semibold text-grape-900">Care from people who listen.</p>
                        <p class="mt-1 text-ink/70">Jennifer Anderson, PMHNP-BC &amp; Weston Hilland, PMHNP-BC<?= $is_tms ? ', with Kacie Neilson, NCMA' : '' ?></p>
                    </div>
                </div>
                <a href="/about#team" class="inline-flex shrink-0 items-center gap-2 font-bold text-grape-700 hover:text-grape-900">Meet the Team <?= icon('arrow', 'h-5 w-5') ?></a>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="bg-white py-16 lg:py-24">
        <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-3">
            <div>
                <p class="font-bold uppercase tracking-widest text-sunrise-600">FAQ</p>
                <h2 class="mt-3 font-display text-4xl font-semibold tracking-tight text-grape-900 sm:text-5xl">Common questions</h2>
                <p class="mt-4 text-lg text-ink/70">Have another question? <a href="sms:<?= $practice['phone_raw'] ?>" class="font-bold text-grape-600 underline decoration-sunrise-400 decoration-2 underline-offset-4">Text us at <?= e($practice['phone']) ?></a>, and we'll be happy to help.</p>
            </div>
            <div class="space-y-3 lg:col-span-2">
                <?php foreach ($s['faqs'] as [$q, $a]): ?>
                    <details class="group rounded-2xl bg-cream p-6">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-xl font-semibold text-grape-900">
                            <?= e($q) ?>
                            <span class="faq-icon flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white text-grape-600 transition-transform"><?= icon('plus', 'h-5 w-5') ?></span>
                        </summary>
                        <p class="mt-4 text-lg leading-relaxed text-ink/75"><?= phone_links(e($a)) ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Related services + conditions -->
    <section class="py-16 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <h2 class="font-display text-3xl font-semibold tracking-tight text-grape-900 sm:text-4xl"><?= e($more_title) ?></h2>
            <div class="mt-8 grid gap-4 sm:grid-cols-2 <?= count($more) === 3 ? 'lg:grid-cols-3' : 'lg:grid-cols-4' ?>">
                <?php foreach ($more as $o): ?>
                    <a href="/<?= e($o['url']) ?>" class="group flex flex-col rounded-[2rem] bg-white p-6 shadow-soft ring-1 ring-grape-100 transition hover:-translate-y-1 hover:shadow-lift">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sunrise-100 text-sunrise-600 transition group-hover:bg-sunrise-500 group-hover:text-white"><?= icon($o['icon'], 'h-6 w-6') ?></span>
                        <span class="mt-4 font-display text-xl font-semibold text-grape-900"><?= e($o['title']) ?></span>
                        <span class="mt-1 text-sm text-ink/60"><?= e($o['short']) ?></span>
                        <span class="mt-auto inline-flex items-center gap-1.5 pt-4 text-sm font-bold text-grape-600">Learn More <?= icon('arrow', 'h-4 w-4 transition group-hover:translate-x-1') ?></span>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="mt-12 flex flex-wrap items-center gap-2">
                <span class="mr-2 font-medium text-ink/60"><?= $is_condition ? 'Other conditions we treat:' : 'Conditions we treat:' ?></span>
                <?php foreach ($other_conditions as $c): ?>
                    <a href="/<?= e($c['url']) ?>" class="rounded-full bg-white px-4 py-1.5 text-sm font-medium text-grape-800 ring-1 ring-grape-100 transition hover:bg-grape-50 hover:ring-grape-300"><?= e($c['title']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="bg-grape-900 py-16 text-white lg:py-20">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-8 px-4 sm:px-6 lg:flex-row lg:items-center">
            <div>
                <h2 class="font-display text-4xl font-semibold tracking-tight sm:text-5xl">Ready to start <span class="text-sun-300">thriving?</span></h2>
                <p class="mt-3 text-lg text-white/75">Request a time and we'll be in touch. We accept most major insurance plans.</p>
            </div>
            <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:flex-wrap">
                <a href="<?= e($book) ?>" class="inline-flex items-center justify-center gap-2 rounded-full bg-sunrise-500 whitespace-nowrap px-7 py-4 text-base font-bold sm:text-lg text-white shadow-lift transition hover:-translate-y-0.5 hover:bg-sunrise-600"><?= e($s['cta']) ?> <?= icon('arrow', 'h-5 w-5') ?></a>
                <a href="tel:<?= $practice['phone_raw'] ?>" class="inline-flex items-center justify-center gap-2 rounded-full whitespace-nowrap px-7 py-4 text-base font-bold sm:text-lg ring-1 ring-white/30 transition hover:bg-white hover:text-grape-900"><?= icon('phone', 'h-5 w-5') ?> <span data-desktop="<?= e($practice['phone']) ?>">Call <?= e($practice['phone']) ?></span></a>
            </div>
        </div>
    </section>

</main>

<?php require __DIR__ . '/page-footer.php'; ?>
