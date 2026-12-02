<?php
/**
 * Opening <body> and site header for inner pages. Requires head.php first.
 * Menus are built from $site_pages (inc/pages.php).
 */
$menus = [
    'Services'   => ['services', 'All services'],
    'Conditions' => ['conditions', 'All conditions'],
];
$nav_link = 'nav-link rounded-full px-3 py-2.5 font-medium text-ink/80 transition hover:text-grape-700 xl:px-4';
?>
<body class="bg-cream font-sans text-ink antialiased pb-20 lg:pb-0">

<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2">Skip to content</a>

<header id="site-header" class="sticky top-0 z-50 border-b border-grape-100 bg-white/95 backdrop-blur-md">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
        <a href="/" class="flex shrink-0 items-center" aria-label="Thrive Psychiatry & Wellness home">
            <img src="/assets/img/logo-tight.webp" alt="Thrive Psychiatry & Wellness logo" class="h-14 w-auto sm:h-[60px]" width="478" height="392">
        </a>

        <nav class="hidden items-center lg:flex" aria-label="Main">
            <?php foreach ($menus as $name => [$group, $all]): ?>
                <div class="group relative">
                    <a href="/<?= $group ?>" class="<?= $nav_link ?> inline-flex items-center gap-1" aria-haspopup="true"><?= $name ?> <?= icon('chevron', 'h-4 w-4 transition-transform duration-200 group-hover:rotate-180') ?></a>
                    <div class="invisible absolute left-0 top-full w-80 translate-y-2 pt-3 opacity-0 transition duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">
                        <div class="grid gap-0.5 rounded-3xl bg-white p-2.5 shadow-lift ring-1 ring-grape-100">
                            <?php foreach ($site_pages[$group] as $slug => [$label, , $ic]): ?>
                                <a href="/<?= $slug ?>" class="flex items-center gap-3 rounded-2xl px-3 py-2 font-medium text-grape-900 transition hover:bg-grape-50"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-sunrise-100 text-sunrise-600"><?= icon($ic, 'h-4 w-4') ?></span><?= e($label) ?></a>
                            <?php endforeach; ?>
                            <a href="/<?= $group ?>" class="mt-1 flex items-center justify-between rounded-2xl bg-cream px-4 py-2.5 text-sm font-bold text-grape-600"><?= $all ?> <?= icon('arrow', 'h-4 w-4') ?></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <a href="/about-jennifer-anderson" class="<?= $nav_link ?>">About</a>
            <a href="/insurance" class="<?= $nav_link ?>">Insurance</a>
            <a href="/blog" class="<?= $nav_link ?>">Blog</a>
            <a href="/contact" class="<?= $nav_link ?>">Contact</a>
        </nav>

        <div class="flex items-center gap-2 sm:gap-3">
            <a href="tel:<?= $practice['phone_raw'] ?>" class="group hidden items-center gap-2.5 rounded-full py-1.5 pl-1.5 pr-4 ring-1 ring-grape-100 transition hover:bg-grape-50 hover:ring-grape-200 xl:inline-flex">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-grape-600 text-white"><?= icon('phone', 'h-4 w-4') ?></span>
                <span class="leading-tight">
                    <span class="block text-[11px] font-medium uppercase tracking-wider text-ink/50">Call or text</span>
                    <span class="block text-sm font-bold text-grape-900"><?= e($practice['phone']) ?></span>
                </span>
            </a>
            <a href="/contact#get-started" class="group hidden items-center gap-2 rounded-full bg-sunrise-500 px-6 py-3 font-bold text-white shadow-soft transition hover:-translate-y-0.5 hover:bg-sunrise-600 sm:inline-flex">
                Get Started <?= icon('arrow', 'h-4 w-4 transition group-hover:translate-x-0.5') ?>
            </a>
            <button id="menu-btn" type="button" class="flex h-11 w-11 items-center justify-center rounded-full bg-grape-50 text-grape-800 transition hover:bg-grape-100 lg:hidden" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu">
                <span data-open><?= icon('menu', 'h-6 w-6') ?></span>
                <span data-close class="hidden"><?= icon('x', 'h-6 w-6') ?></span>
            </button>
        </div>
    </div>

    <nav id="mobile-menu" class="hidden max-h-[calc(100vh-5.5rem)] overflow-y-auto border-t border-grape-100 bg-white lg:hidden" aria-label="Mobile">
        <div class="mx-auto max-w-7xl px-4 pb-6 pt-4 sm:px-6">
            <?php foreach ($menus as $name => [$group, $all]): ?>
                <p class="mt-2 px-1 text-xs font-bold uppercase tracking-widest text-sunrise-600"><?= $name ?></p>
                <div class="mt-1 grid gap-x-4 sm:grid-cols-2">
                    <?php foreach ($site_pages[$group] as $slug => [$label]): ?>
                        <a href="/<?= $slug ?>" class="rounded-xl px-1 py-2 font-medium text-grape-900"><?= e($label) ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
            <div class="mt-4 grid grid-cols-2 gap-x-4 border-t border-grape-50 pt-4 text-lg font-medium">
                <a href="/about-jennifer-anderson" class="py-2">About</a>
                <a href="/psychiatry-mesa-az" class="py-2">Locations</a>
                <a href="/insurance" class="py-2">Insurance</a>
                <a href="/faq" class="py-2">FAQ</a>
                <a href="/blog" class="py-2">Blog</a>
                <a href="/contact" class="py-2">Contact</a>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-3">
                <a href="sms:<?= $practice['phone_raw'] ?>" class="flex items-center justify-center gap-2 rounded-full py-3 font-bold text-grape-700 ring-1 ring-grape-200"><?= icon('message', 'h-5 w-5') ?><span data-desktop="Call or text">Text us</span></a>
                <a href="tel:<?= $practice['phone_raw'] ?>" class="flex items-center justify-center gap-2 rounded-full py-3 font-bold text-grape-700 ring-1 ring-grape-200"><?= icon('phone', 'h-5 w-5') ?><span data-desktop="<?= e($practice['phone']) ?>">Call</span></a>
            </div>
            <a href="/contact#get-started" class="mt-3 flex items-center justify-center gap-2 rounded-full bg-sunrise-500 py-3.5 font-bold text-white">Get Started <?= icon('arrow', 'h-5 w-5') ?></a>
        </div>
    </nav>
</header>
