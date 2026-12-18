<?php
/**
 * Site-wide header: utility bar, main nav (Services + Conditions menus), mobile menu and
 * mobile action bar. Used by every page, after <body>. Requires inc/site.php.
 *
 * Its variables are prefixed nav_ because includes share the page's scope (don't clobber $s etc).
 *
 * Highlights the current section from $service_url / $condition_url / $page_slug when set.
 */

require __DIR__ . '/services.php';
require __DIR__ . '/conditions.php';

$here = $page_slug ?? $condition_url ?? $service_url ?? '';
$in_services = in_array($here, array_column($services, 'url'), true);
$in_conditions = in_array($here, array_column($conditions, 'url'), true);
$nav_cls = 'nav-link rounded-full px-4 py-2.5 font-medium text-ink/80 transition hover:text-grape-700';
$nav_tms = $services[0];
?>
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2">Skip to content</a>

<!-- Utility bar -->
<div class="bg-grape-900 text-[13px] text-grape-100">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2 sm:px-6">
        <p class="flex items-center gap-2">
            <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60 motion-reduce:hidden"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span></span>
            <span><span class="font-medium text-white">Accepting new patients</span><span class="hidden lg:inline"> · Arizona &amp; Washington · In-Person &amp; Telehealth</span></span>
        </p>
        <div class="flex items-center gap-4">
            <a href="/#locations" class="hidden items-center gap-1.5 hover:text-white xl:inline-flex"><?= icon('pin', 'h-3.5 w-3.5 text-sun-300') ?>Mesa, AZ</a>
            <a href="/#locations" class="hidden items-center gap-1.5 hover:text-white xl:inline-flex"><?= icon('pin', 'h-3.5 w-3.5 text-sun-300') ?>Vancouver, WA</a>
            <span class="hidden h-3.5 w-px bg-white/20 xl:block"></span>
            <a href="/crisis" class="inline-flex items-center gap-1.5 font-bold text-sun-300 hover:text-white"><?= icon('heart', 'h-3.5 w-3.5') ?><span class="sm:hidden">Crisis? 988</span><span class="hidden sm:inline">In crisis? Call or text 988</span></a>
            <span class="h-3.5 w-px bg-white/20"></span>
            <a href="<?= e($practice['portal']) ?>" class="font-medium hover:text-white" target="_blank" rel="noopener">Patient Portal</a>
        </div>
    </div>
</div>

<!-- Header -->
<header id="site-header" class="sticky top-0 z-50 border-b border-transparent bg-white/95 backdrop-blur-md transition-shadow duration-300">
    <div class="hdr-inner mx-auto flex max-w-7xl items-center justify-between gap-6 px-4 py-3 sm:px-6">
        <a href="/" class="flex shrink-0 items-center" aria-label="Thrive Psychiatry & Wellness home">
            <img src="assets/img/logo-tight.webp" alt="Thrive Psychiatry & Wellness" class="hdr-logo h-14 w-auto sm:h-[60px]" width="478" height="392">
        </a>

        <nav class="relative hidden items-center gap-1 lg:flex" aria-label="Main">
            <!-- Services menu -->
            <div class="group" data-mega>
                <button type="button" class="<?= $nav_cls ?> inline-flex items-center gap-1" aria-expanded="false" aria-haspopup="true" data-mega-btn data-spy="services" <?= $in_services ? 'aria-current="true"' : '' ?>>
                    Services <?= icon('chevron', 'h-4 w-4 transition-transform duration-200 group-hover:rotate-180') ?>
                </button>
                <div class="mega-panel invisible absolute left-0 top-full w-[760px] translate-y-2 pt-3 opacity-0 transition duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">
                    <div class="grid grid-cols-5 gap-2 overflow-hidden rounded-3xl bg-white p-3 shadow-lift ring-1 ring-grape-100">
                        <a href="/<?= e($nav_tms['url']) ?>" class="group/tms relative col-span-2 flex flex-col overflow-hidden rounded-2xl bg-grape-700 p-5 text-white">
                            <div class="sunburst pointer-events-none absolute -right-24 -top-16 h-28 w-60 opacity-20"></div>
                            <span class="relative w-fit rounded-full bg-sun-300 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-grape-900"><?= e($nav_tms['tag']) ?></span>
                            <span class="relative mt-3 font-display text-xl font-semibold"><?= e($nav_tms['title']) ?></span>
                            <span class="relative mt-1 text-sm text-grape-100"><?= e($nav_tms['short']) ?></span>
                            <img src="assets/img/exomind-patient.webp" alt="Patient relaxing during an ExoMind treatment" class="relative mt-4 h-28 w-full rounded-xl bg-white object-cover object-[70%_center]">
                            <span class="relative mt-4 inline-flex items-center gap-1.5 text-sm font-bold text-sun-300">Explore TMS <?= icon('arrow', 'h-4 w-4 transition group-hover/tms:translate-x-1') ?></span>
                        </a>
                        <div class="col-span-3 grid gap-1">
                            <?php foreach (array_slice($services, 1) as $nav_s): ?>
                                <a href="/<?= e($nav_s['url']) ?>" class="group/item flex items-start gap-3 rounded-2xl p-3 transition hover:bg-grape-50">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sunrise-100 text-sunrise-600 transition group-hover/item:bg-sunrise-500 group-hover/item:text-white"><?= icon($nav_s['icon'], 'h-5 w-5') ?></span>
                                    <span>
                                        <span class="block font-bold text-grape-900"><?= e($nav_s['title']) ?></span>
                                        <span class="block text-sm text-ink/60"><?= e($nav_s['short']) ?></span>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Conditions menu -->
            <div class="group" data-mega>
                <button type="button" class="<?= $nav_cls ?> inline-flex items-center gap-1" aria-expanded="false" aria-haspopup="true" data-mega-btn <?= $in_conditions ? 'aria-current="true"' : '' ?>>
                    Conditions <?= icon('chevron', 'h-4 w-4 transition-transform duration-200 group-hover:rotate-180') ?>
                </button>
                <div class="mega-panel invisible absolute left-0 top-full w-[620px] translate-y-2 pt-3 opacity-0 transition duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">
                    <div class="overflow-hidden rounded-3xl bg-white p-3 shadow-lift ring-1 ring-grape-100">
                        <div class="grid grid-cols-2 gap-1">
                            <?php foreach ($conditions as $nav_c): ?>
                                <a href="/<?= e($nav_c['url']) ?>" class="group/item flex items-start gap-3 rounded-2xl p-3 transition hover:bg-grape-50">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-grape-50 text-grape-600 transition group-hover/item:bg-grape-600 group-hover/item:text-white"><?= icon($nav_c['icon'], 'h-5 w-5') ?></span>
                                    <span>
                                        <span class="block font-bold text-grape-900"><?= e($nav_c['title']) ?></span>
                                        <span class="block text-sm text-ink/60"><?= e($nav_c['short']) ?></span>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                        <a href="/anxiety-and-depression" class="mt-1 flex items-center justify-between rounded-2xl bg-cream px-4 py-3 text-sm font-medium text-ink/70 transition hover:text-grape-700">
                            <span>Looking for depression or anxiety care?</span>
                            <span class="inline-flex items-center gap-1 font-bold text-grape-600">Depression, Anxiety &amp; Mood Disorders <?= icon('arrow', 'h-4 w-4') ?></span>
                        </a>
                    </div>
                </div>
            </div>

            <a href="/about" class="<?= $nav_cls ?>" <?= $here === 'about' ? 'aria-current="true"' : '' ?>>About</a>
            <a href="/#locations" class="<?= $nav_cls ?>" data-spy="locations">Locations</a>
            <a href="/faq" class="<?= $nav_cls ?>" data-spy="faq" <?= $here === 'faq' ? 'aria-current="true"' : '' ?>>FAQ</a>
            <a href="/contact" class="<?= $nav_cls ?>" <?= $here === 'contact' ? 'aria-current="true"' : '' ?>>Contact</a>
        </nav>

        <div class="flex items-center gap-2 sm:gap-3">
            <a href="sms:<?= $practice['phone_raw'] ?>" class="group hidden items-center gap-2.5 rounded-full py-1.5 pl-1.5 pr-4 ring-1 ring-grape-100 transition hover:bg-grape-50 hover:ring-grape-200 xl:inline-flex">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-grape-600 text-white"><?= icon('message', 'h-4 w-4') ?></span>
                <span class="leading-tight">
                    <span class="block text-[11px] font-medium uppercase tracking-wider text-ink/50" data-desktop="Call or text">Text us</span>
                    <span class="block text-sm font-bold text-grape-900"><?= e($practice['phone']) ?></span>
                </span>
            </a>
            <a href="/#get-started" class="group hidden items-center gap-2 rounded-full bg-sunrise-500 px-6 py-3 font-bold text-white shadow-soft transition hover:-translate-y-0.5 hover:bg-sunrise-600 sm:inline-flex">
                Get Started <?= icon('arrow', 'h-4 w-4 transition group-hover:translate-x-0.5') ?>
            </a>
            <button id="menu-btn" type="button" class="flex h-11 w-11 items-center justify-center rounded-full bg-grape-50 text-grape-800 transition hover:bg-grape-100 lg:hidden" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu">
                <span data-open><?= icon('menu', 'h-6 w-6') ?></span>
                <span data-close class="hidden"><?= icon('x', 'h-6 w-6') ?></span>
            </button>
        </div>
    </div>

    <!-- Mobile menu -->
    <nav id="mobile-menu" class="hidden max-h-[calc(100vh-7rem)] overflow-y-auto border-t border-grape-100 bg-white lg:hidden" aria-label="Mobile">
        <div class="mx-auto max-w-7xl px-4 pb-6 pt-4 sm:px-6">
            <p class="px-1 text-xs font-bold uppercase tracking-widest text-sunrise-600">Services</p>
            <div class="mt-2 grid gap-1 sm:grid-cols-2">
                <?php foreach ($services as $nav_i => $nav_s): ?>
                    <a href="/<?= e($nav_s['url']) ?>" class="flex items-center gap-3 rounded-2xl p-2.5 transition hover:bg-grape-50 <?= $nav_i === 0 ? 'bg-grape-50' : '' ?>">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl <?= $nav_i === 0 ? 'bg-grape-600 text-sun-300' : 'bg-sunrise-100 text-sunrise-600' ?>"><?= icon($nav_s['icon'], 'h-5 w-5') ?></span>
                        <span class="leading-tight">
                            <span class="block font-bold text-grape-900"><?= e($nav_s['title']) ?></span>
                            <span class="block text-sm text-ink/60"><?= e($nav_s['short']) ?></span>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>

            <p class="mt-5 border-t border-grape-50 px-1 pt-4 text-xs font-bold uppercase tracking-widest text-sunrise-600">Conditions</p>
            <div class="mt-2 grid grid-cols-2 gap-x-4">
                <?php foreach ($conditions as $nav_c): ?>
                    <a href="/<?= e($nav_c['url']) ?>" class="px-1 py-2 font-medium text-grape-900"><?= e($nav_c['title']) ?></a>
                <?php endforeach; ?>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-x-4 border-t border-grape-50 pt-4 text-lg font-medium">
                <a href="/about" class="py-2.5">About</a>
                <a href="/#locations" class="py-2.5">Locations</a>
                <a href="/faq" class="py-2.5">FAQ</a>
                <a href="/contact" class="py-2.5">Contact</a>
                <a href="/crisis" class="py-2.5">Crisis Resources</a>
                <a href="<?= e($practice['portal']) ?>" target="_blank" rel="noopener" class="py-2.5">Patient Portal</a>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-3">
                <a href="sms:<?= $practice['phone_raw'] ?>" class="flex items-center justify-center gap-2 rounded-full py-3 font-bold text-grape-700 ring-1 ring-grape-200"><?= icon('message', 'h-5 w-5') ?><span data-desktop="Call or text">Text us</span></a>
                <a href="tel:<?= $practice['phone_raw'] ?>" class="flex items-center justify-center gap-2 rounded-full py-3 font-bold text-grape-700 ring-1 ring-grape-200"><?= icon('phone', 'h-5 w-5') ?><span data-desktop="<?= e($practice['phone']) ?>">Call</span></a>
            </div>
            <a href="/#get-started" class="mt-3 flex items-center justify-center gap-2 rounded-full bg-sunrise-500 py-3.5 font-bold text-white">Get Started <?= icon('arrow', 'h-5 w-5') ?></a>
        </div>
    </nav>
</header>

<!-- Mobile action bar -->
<div class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-3 border-t border-grape-100 bg-white/95 text-sm font-bold backdrop-blur lg:hidden">
    <a href="sms:<?= $practice['phone_raw'] ?>" class="flex flex-col items-center gap-1 py-3 text-grape-700"><?= icon('message', 'h-5 w-5') ?><span data-desktop="Call or text">Text</span></a>
    <a href="tel:<?= $practice['phone_raw'] ?>" class="flex flex-col items-center gap-1 py-3 text-grape-700"><?= icon('phone', 'h-5 w-5') ?><span data-desktop="<?= e($practice['phone']) ?>">Call</span></a>
    <a href="/#get-started" class="flex flex-col items-center justify-center gap-1 bg-sunrise-500 py-3 text-white"><?= icon('calendar', 'h-5 w-5') ?>Get Started</a>
</div>

<script>
(() => {
    // Mobile menu
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');
    const toggleMenu = (open) => {
        menu.classList.toggle('hidden', !open);
        btn.setAttribute('aria-expanded', open);
        btn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        btn.querySelector('[data-open]').classList.toggle('hidden', open);
        btn.querySelector('[data-close]').classList.toggle('hidden', !open);
    };
    btn.addEventListener('click', () => toggleMenu(menu.classList.contains('hidden')));
    menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => toggleMenu(false)));

    // Header: compact + shadow once scrolled
    const header = document.getElementById('site-header');
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 40);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // Dropdown menus: hover/focus opens via CSS; hide after a choice until the pointer leaves
    document.querySelectorAll('[data-mega]').forEach((mega) => {
        const megaBtn = mega.querySelector('[data-mega-btn]');
        mega.addEventListener('mouseenter', () => megaBtn.setAttribute('aria-expanded', 'true'));
        mega.addEventListener('mouseleave', () => { mega.classList.remove('is-dismissed'); megaBtn.setAttribute('aria-expanded', 'false'); });
        mega.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
            mega.classList.add('is-dismissed');
            document.activeElement.blur();
        }));
        megaBtn.addEventListener('click', () => {
            mega.classList.remove('is-dismissed');
            megaBtn.setAttribute('aria-expanded', 'true');
        });
    });
    document.addEventListener('keydown', (ev) => {
        if (ev.key !== 'Escape') return;
        const open = document.activeElement && document.activeElement.closest('[data-mega]');
        if (open) { document.activeElement.blur(); open.querySelector('[data-mega-btn]').setAttribute('aria-expanded', 'false'); }
        if (!menu.classList.contains('hidden')) toggleMenu(false);
    });
})();
</script>
