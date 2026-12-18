<?php
/**
 * Shared layout for service, condition, location, practice and blog pages.
 * A page file sets $page and requires this. Keys:
 *   slug, title (50–60 chars), description (140–160), h1, eyebrow, intro, body (HTML: h2/h3/p/ul),
 *   faqs [[q, a], ...], related [slug, ...], about (schema.org node for the page topic, optional),
 *   type ('condition' | 'therapy' | 'service' | 'location' | 'article' | 'page'),
 *   image [file, alt, width, height] (optional), review (key of $reviews, optional),
 *   cards (group name from $site_pages to list as a hub, optional), extra (HTML after the FAQ, optional),
 *   date ('Y-m-d', articles only), quiz (true: show the TMS quiz card in the sidebar, optional).
 */

$info = page_info($page['slug']);
$crumbs = [['Home', '/']];
if ($info && in_array($info['group'], ['services', 'conditions', 'blog'], true) && $page['slug'] !== $info['group']) {
    $crumbs[] = [ucfirst($info['group']), '/' . $info['group']];
}
if ($page['slug'] === 'adhd-testing') {
    $crumbs[1] = ['Services', '/services'];
}
$crumbs[] = [$info['label'] ?? $page['h1'], '/' . $page['slug']];

$page_title = $page['title'];
$page_description = $page['description'];
$page_path = '/' . $page['slug'];
$url = SITE_URL . $page_path;
$is_article = ($page['type'] ?? '') === 'article';
if (!empty($page['image'])) {
    $page_og_image = $page['image'][0];
}
$page_og_type = $is_article ? 'article' : 'website';

$webpage = [
    '@type' => $is_article ? 'BlogPosting' : (in_array($page['type'] ?? 'page', ['page', 'location'], true) ? 'WebPage' : 'MedicalWebPage'),
    '@id' => $url . '#webpage',
    'url' => $url,
    'name' => $page['h1'],
    'description' => $page['description'],
    'inLanguage' => 'en-US',
    'isPartOf' => ['@type' => 'WebSite', '@id' => SITE_URL . '/#website', 'url' => SITE_URL . '/', 'name' => $practice['name']],
    'publisher' => ['@id' => SITE_URL . '/#clinic'],
    'breadcrumb' => ['@id' => $url . '#breadcrumb'],
];
if (!empty($page['about'])) {
    $webpage['about'] = $page['about'];
}
if (($page['type'] ?? '') === 'location') {
    $webpage['about'] = ['@id' => SITE_URL . '/#clinic'];
}
if ($is_article) {
    $webpage += [
        'headline' => $page['h1'],
        'datePublished' => $page['date'],
        'dateModified' => $page['date'],
        'author' => ['@id' => SITE_URL . '/#clinic'],
        'image' => SITE_URL . '/assets/img/' . ($page['image'][0] ?? 'logo.webp'),
        'mainEntityOfPage' => $url,
    ];
}
$page_schema = [$webpage, [
    '@type' => 'BreadcrumbList',
    '@id' => $url . '#breadcrumb',
    'itemListElement' => array_map(fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => SITE_URL . $c[1]], $crumbs, array_keys($crumbs)),
]];
if (!empty($page['faqs'])) {
    $page_schema[] = [
        '@type' => 'FAQPage',
        '@id' => $url . '#faq',
        'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($f[1])]], $page['faqs']),
    ];
}

$btn_primary = 'group inline-flex items-center justify-center gap-2 rounded-full bg-sunrise-500 px-7 py-4 text-lg font-bold text-white shadow-lift transition hover:-translate-y-0.5 hover:bg-sunrise-600';
$btn_ghost = 'inline-flex items-center justify-center gap-2 rounded-full border-2 border-white/60 px-7 py-4 text-lg font-bold text-white transition hover:border-white hover:bg-white hover:text-grape-900';
$prose = 'text-lg leading-relaxed text-ink/75 [&_a]:font-bold [&_a]:text-grape-700 [&_a]:underline [&_a]:decoration-sunrise-400 [&_a]:underline-offset-2 hover:[&_a]:text-grape-900 [&_h2]:mt-12 [&_h2]:font-display [&_h2]:text-3xl [&_h2]:font-semibold [&_h2]:tracking-tight [&_h2]:text-grape-900 first:[&_h2]:mt-0 [&_h3]:mt-8 [&_h3]:font-display [&_h3]:text-xl [&_h3]:font-semibold [&_h3]:text-grape-900 [&_li]:mt-2 [&_ol]:mt-4 [&_ol]:list-decimal [&_ol]:pl-6 [&_p]:mt-4 [&_strong]:text-grape-900 [&_ul]:mt-4 [&_ul]:list-disc [&_ul]:pl-6';

require __DIR__ . '/head.php';
require __DIR__ . '/page-header.php';
?>

<main id="main">

    <!-- Hero -->
    <section class="relative isolate overflow-hidden bg-grape-900 text-white">
        <div class="sunburst pointer-events-none absolute -bottom-10 right-0 -z-10 h-72 w-[48rem] opacity-[0.12]"></div>
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-12 lg:items-center lg:py-20">
            <div class="<?= empty($page['image']) ? 'lg:col-span-9' : 'lg:col-span-7' ?>">
                <nav aria-label="Breadcrumb" class="text-sm text-white/60">
                    <ol class="flex flex-wrap items-center gap-x-2">
                        <?php foreach ($crumbs as $i => [$name, $href]): ?>
                            <li class="flex items-center gap-x-2"><?php if ($i): ?><span aria-hidden="true">/</span><?php endif; ?><?php if ($i < count($crumbs) - 1): ?><a href="<?= $href ?>" class="hover:text-white"><?= e($name) ?></a><?php else: ?><span aria-current="page" class="text-white/85"><?= e($name) ?></span><?php endif; ?></li>
                        <?php endforeach; ?>
                    </ol>
                </nav>
                <p class="mt-6 font-bold uppercase tracking-widest text-sun-300"><?= e($page['eyebrow']) ?></p>
                <h1 class="mt-3 font-display text-4xl font-semibold leading-[1.05] tracking-tight sm:text-5xl lg:text-6xl"><?= e($page['h1']) ?></h1>
                <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/85 sm:text-xl"><?= $page['intro'] ?></p>
                <?php if ($is_article): ?>
                    <p class="mt-4 text-sm text-white/60">Published <?= date('F j, Y', strtotime($page['date'])) ?> · <?= e($practice['name']) ?>, Mesa, AZ</p>
                <?php endif; ?>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="tel:<?= $practice['phone_raw'] ?>" class="<?= $btn_primary ?>"><?= icon('phone', 'h-5 w-5') ?> Call <?= e($practice['phone']) ?></a>
                    <a href="/contact#get-started" class="<?= $btn_ghost ?>">Request an Appointment</a>
                </div>
                <ul class="mt-8 grid grid-cols-2 gap-x-6 gap-y-3 text-sm font-medium text-white/90 sm:flex sm:flex-wrap">
                    <li class="flex items-center gap-2"><span class="text-sun-300"><?= icon('clock', 'h-5 w-5') ?></span>90-minute first visits</li>
                    <li class="flex items-center gap-2"><span class="text-sun-300"><?= icon('message', 'h-5 w-5') ?></span>Text-friendly</li>
                    <li class="flex items-center gap-2"><span class="text-sun-300"><?= icon('moon', 'h-5 w-5') ?></span>Evenings &amp; select Saturdays</li>
                    <li class="flex items-center gap-2"><span class="text-sun-300"><?= icon('video', 'h-5 w-5') ?></span>In person or telehealth</li>
                </ul>
            </div>
            <?php if (!empty($page['image'])): [$img, $alt, $w, $h] = $page['image']; ?>
                <div class="lg:col-span-5">
                    <img src="/assets/img/<?= e($img) ?>" alt="<?= e($alt) ?>" width="<?= $w ?>" height="<?= $h ?>" class="w-full rounded-[2rem] bg-white object-cover shadow-lift" fetchpriority="high">
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php if (!empty($page['cards'])): ?>
        <!-- Hub list -->
        <section class="py-14 lg:py-20">
            <div class="mx-auto grid max-w-7xl gap-5 px-4 sm:px-6 md:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($site_pages[$page['cards']] as $slug => [$label, $summary, $ic]): ?>
                    <a href="/<?= $slug ?>" class="group flex flex-col rounded-[2rem] bg-white p-7 shadow-soft ring-1 ring-grape-100 transition hover:-translate-y-1 hover:shadow-lift">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sunrise-100 text-sunrise-600 transition group-hover:bg-sunrise-500 group-hover:text-white"><?= icon($ic, 'h-6 w-6') ?></span>
                        <h2 class="mt-5 font-display text-2xl font-semibold text-grape-900"><?= e($label) ?></h2>
                        <p class="mt-2 flex-1 text-ink/65"><?= e($summary) ?></p>
                        <span class="mt-5 inline-flex items-center gap-2 font-bold text-grape-600"><?= $page['cards'] === 'blog' ? 'Read the article' : 'Learn more' ?> <?= icon('arrow', 'h-5 w-5 transition group-hover:translate-x-1') ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($page['body'])): ?>
        <!-- Body -->
        <section class="<?= empty($page['cards']) ? 'py-14 lg:py-20' : 'pb-14 lg:pb-20' ?>">
            <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-12">
                <article class="rounded-[2rem] bg-white p-7 shadow-soft ring-1 ring-grape-100 sm:p-12 lg:col-span-8 <?= $prose ?>">
                    <?= phone_links($page['body']) ?>
                </article>

                <aside class="lg:col-span-4">
                    <div class="space-y-5 lg:sticky lg:top-28">
                        <?php if (!empty($page['quiz'])): ?>
                            <a href="/tms-quiz" class="group block rounded-[2rem] bg-sun-200 p-7 text-grape-900 ring-1 ring-sun-300 transition hover:-translate-y-0.5 hover:shadow-soft">
                                <span class="inline-flex rounded-full bg-white px-3 py-1 text-xs font-bold uppercase tracking-wider text-sunrise-600">2-minute quiz</span>
                                <span class="mt-3 block font-display text-2xl font-semibold leading-tight">Could ExoMind TMS be right for you?</span>
                                <span class="mt-2 block text-ink/70">Answer 9 quick questions and we'll follow up about a free TMS consultation.</span>
                                <span class="mt-5 inline-flex items-center gap-2 rounded-full bg-grape-700 px-6 py-3 font-bold text-white transition group-hover:bg-grape-900">Take the TMS quiz <?= icon('arrow', 'h-4 w-4 transition group-hover:translate-x-1') ?></span>
                            </a>
                        <?php endif; ?>
                        <div class="rounded-[2rem] bg-grape-700 p-7 text-white">
                            <p class="font-display text-2xl font-semibold">Talk to our team</p>
                            <p class="mt-2 text-grape-100">Questions, insurance checks or scheduling. Call or text, or send a quick form.</p>
                            <a href="tel:<?= $practice['phone_raw'] ?>" class="mt-5 flex items-center justify-center gap-2 rounded-full bg-sunrise-500 py-3.5 font-bold text-white transition hover:bg-sunrise-600"><?= icon('phone', 'h-5 w-5') ?> <?= e($practice['phone']) ?></a>
                            <a href="sms:<?= $practice['phone_raw'] ?>" data-desktop-hide class="mt-3 flex items-center justify-center gap-2 rounded-full py-3 font-bold text-white ring-1 ring-white/30 transition hover:bg-white hover:text-grape-900"><?= icon('message', 'h-5 w-5') ?> Text us</a>
                            <a href="/contact#get-started" class="mt-3 flex items-center justify-center gap-2 rounded-full bg-white py-3 font-bold text-grape-800 transition hover:bg-sun-200">Request an appointment <?= icon('arrow', 'h-4 w-4') ?></a>
                        </div>
                        <div class="rounded-[2rem] bg-white p-7 ring-1 ring-grape-100">
                            <p class="font-display text-lg font-semibold text-grape-900">Insurance we accept</p>
                            <p class="mt-2 text-sm leading-relaxed text-ink/65"><?= e(implode(', ', $insurers)) ?>.</p>
                            <a href="/#insurance" class="mt-3 inline-flex items-center gap-1.5 text-sm font-bold text-grape-600">Insurance details <?= icon('arrow', 'h-4 w-4') ?></a>
                        </div>
                        <?php if (!empty($page['related'])): ?>
                            <nav class="rounded-[2rem] bg-white p-7 ring-1 ring-grape-100" aria-label="Related pages">
                                <p class="font-display text-lg font-semibold text-grape-900">Related care</p>
                                <ul class="mt-3 space-y-2">
                                    <?php foreach ($page['related'] as $r): $ri = page_info($r); ?>
                                        <li><a href="/<?= $r ?>" class="font-medium text-grape-700 hover:text-grape-900"><?= e($ri['label']) ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </nav>
                        <?php endif; ?>
                    </div>
                </aside>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($page['review'])): [$who, $quote] = $reviews[$page['review']]; ?>
        <!-- Review -->
        <section class="pb-14 lg:pb-20">
            <figure class="mx-auto max-w-4xl rounded-[2rem] bg-sun-200/50 px-7 py-10 sm:px-12">
                <span class="block font-display text-6xl leading-[0.5] text-sunrise-500" aria-hidden="true">&ldquo;</span>
                <blockquote class="mt-4 font-display text-xl leading-relaxed text-grape-900 sm:text-2xl"><?= e($quote) ?></blockquote>
                <figcaption class="mt-6 font-bold text-grape-800"><?= e($who) ?> <span class="font-normal text-ink/55">· Google review</span></figcaption>
            </figure>
        </section>
    <?php endif; ?>

    <?php if (!empty($page['faqs'])): ?>
        <!-- FAQ -->
        <section id="faq" class="bg-white py-14 lg:py-20">
            <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-3">
                <div>
                    <p class="font-bold uppercase tracking-widest text-sunrise-600">FAQ</p>
                    <h2 class="mt-3 font-display text-4xl font-semibold tracking-tight text-grape-900">Common questions</h2>
                    <p class="mt-4 text-lg text-ink/70">Don't see yours? <a href="sms:<?= $practice['phone_raw'] ?>" class="font-bold text-grape-600 underline decoration-sunrise-400 decoration-2 underline-offset-4"><span data-desktop="Call or text <?= e($practice['phone']) ?>">Text us</span></a>, we're quick.</p>
                </div>
                <div class="space-y-3 lg:col-span-2">
                    <?php foreach ($page['faqs'] as [$q, $a]): ?>
                        <details class="group rounded-2xl bg-cream ring-1 ring-grape-100 open:ring-grape-300">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-6 font-display text-lg font-semibold text-grape-900">
                                <?= e($q) ?>
                                <span class="faq-icon flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-sunrise-100 text-sunrise-600 transition-transform"><?= icon('plus', 'h-5 w-5') ?></span>
                            </summary>
                            <p class="px-6 pb-6 text-ink/75 [&_a]:font-bold [&_a]:text-grape-700 [&_a]:underline"><?= phone_links($a) ?></p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?= $page['extra'] ?? '' ?>

    <?php if (!empty($page['related'])): ?>
        <!-- Related -->
        <section class="py-14 lg:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6">
                <h2 class="font-display text-3xl font-semibold tracking-tight text-grape-900 sm:text-4xl">Keep reading</h2>
                <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                    <?php foreach (array_slice($page['related'], 0, 4) as $r): $ri = page_info($r); ?>
                        <a href="/<?= $r ?>" class="group flex flex-col rounded-[2rem] bg-white p-6 shadow-soft ring-1 ring-grape-100 transition hover:-translate-y-1">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sunrise-100 text-sunrise-600"><?= icon($ri['icon'], 'h-5 w-5') ?></span>
                            <span class="mt-4 font-display text-xl font-semibold text-grape-900"><?= e($ri['label']) ?></span>
                            <span class="mt-2 flex-1 text-sm text-ink/65"><?= e($ri['summary']) ?></span>
                            <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-bold text-grape-600">Learn more <?= icon('arrow', 'h-4 w-4 transition group-hover:translate-x-1') ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Closing CTA -->
    <section class="bg-grape-900 py-14 text-white lg:py-20">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="font-display text-4xl font-semibold leading-[1.05] tracking-tight sm:text-5xl">Ready to start <span class="text-sun-300">thriving?</span></p>
                <p class="mt-4 max-w-xl text-lg text-white/75">In person at our Mesa office, or by telehealth anywhere in Arizona and Washington. Call or text <?= phone_links(e($practice['phone'])) ?>, or send a quick form and we'll reach out.</p>
            </div>
            <div class="flex shrink-0 flex-col gap-3 sm:flex-row">
                <a href="tel:<?= $practice['phone_raw'] ?>" class="<?= $btn_primary ?>"><?= icon('phone', 'h-5 w-5') ?> Call <?= e($practice['phone']) ?></a>
                <a href="/contact#get-started" class="<?= $btn_ghost ?>">Request an Appointment</a>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/page-footer.php'; ?>
