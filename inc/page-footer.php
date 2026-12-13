<?php
/**
 * Footer, mobile action bar and shared scripts for inner pages.
 */
$flink = 'text-white/60 transition hover:text-white';
?>
<footer class="bg-ink text-white/60">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-3">
                <img src="/assets/img/logo-light.webp" alt="Thrive Psychiatry & Wellness logo" class="h-16 w-auto" width="478" height="392" loading="lazy">
                <p class="mt-5 max-w-xs leading-relaxed">Personal psychiatric care that takes its time, so you can get back to living.</p>
                <p class="mt-5 leading-relaxed"><?= e($practice['mesa_addr']) ?><br><?= e($practice['mesa_city']) ?></p>
                <p class="mt-2"><a href="tel:<?= $practice['phone_raw'] ?>" class="font-bold text-sun-300 hover:text-white"><?= e($practice['phone']) ?></a></p>
                <p class="mt-6 text-xs font-bold uppercase tracking-widest text-white/40">Hours</p>
                <dl class="mt-3 grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 text-sm">
                    <?php
                    $hour_groups = [];
                    foreach ($practice['hours'] as $d => $h) {
                        $hour_groups[$h][] = $d;
                    }
                    foreach ($hour_groups as $h => $days): ?>
                        <dt class="font-bold text-white"><?= e(implode(', ', $days)) ?></dt><dd><?= e($h) ?></dd>
                    <?php endforeach; ?>
                </dl>
            </div>
            <div class="lg:col-span-3">
                <p class="text-xs font-bold uppercase tracking-widest text-white/40">Services</p>
                <ul class="mt-4 space-y-2.5">
                    <?php foreach ($site_pages['services'] as $slug => [$label]): ?>
                        <li><a href="/<?= $slug ?>" class="<?= $flink ?>"><?= e($label) ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="/services" class="font-bold text-sun-300 hover:text-white">All services</a></li>
                </ul>
            </div>
            <div class="lg:col-span-3">
                <p class="text-xs font-bold uppercase tracking-widest text-white/40">Conditions</p>
                <ul class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2.5 lg:grid-cols-1">
                    <?php foreach ($site_pages['conditions'] as $slug => [$label]): ?>
                        <li><a href="/<?= $slug ?>" class="<?= $flink ?>"><?= e($label) ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="/conditions" class="font-bold text-sun-300 hover:text-white">All conditions</a></li>
                </ul>
            </div>
            <div class="lg:col-span-3">
                <p class="text-xs font-bold uppercase tracking-widest text-white/40">Practice</p>
                <ul class="mt-4 space-y-2.5">
                    <?php foreach ($site_pages['practice'] as $slug => [$label]): ?>
                        <li><a href="/<?= $slug ?>" class="<?= $flink ?>"><?= e($label) ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="<?= e($practice['portal']) ?>" target="_blank" rel="noopener" class="<?= $flink ?>">Patient Portal</a></li>
                </ul>
                <p class="mt-8 text-xs font-bold uppercase tracking-widest text-white/40">Locations</p>
                <ul class="mt-4 space-y-2.5">
                    <?php foreach ($site_pages['locations'] as $slug => [$label]): ?>
                        <li><a href="/<?= $slug ?>" class="<?= $flink ?>">Psychiatry in <?= e($label) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

<?php require __DIR__ . '/crisis-note.php'; ?>

        <div class="flex flex-col justify-between gap-3 py-8 text-sm text-white/40 sm:flex-row">
            <p>&copy; <?= date('Y') ?> <?= e($practice['legal_name']) ?></p>
            <p class="flex flex-wrap gap-x-6 gap-y-2"><a href="/" class="hover:text-white">Home</a><a href="/crisis" class="hover:text-white">Crisis Resources</a><a href="/privacy" class="hover:text-white">Privacy Policy</a><a href="/terms" class="hover:text-white">Terms</a><button type="button" data-cookie-settings class="hover:text-white">Cookie settings</button></p>
        </div>
    </div>
</footer>

<!-- Mobile action bar -->
<div class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-3 border-t border-grape-100 bg-white/95 text-sm font-bold backdrop-blur lg:hidden">
    <a href="sms:<?= $practice['phone_raw'] ?>" class="flex flex-col items-center gap-1 py-3 text-grape-700"><?= icon('message', 'h-5 w-5') ?><span data-desktop="Call or text">Text</span></a>
    <a href="tel:<?= $practice['phone_raw'] ?>" class="flex flex-col items-center gap-1 py-3 text-grape-700"><?= icon('phone', 'h-5 w-5') ?><span data-desktop="<?= e($practice['phone']) ?>">Call</span></a>
    <a href="/contact#get-started" class="flex flex-col items-center justify-center gap-1 bg-sunrise-500 py-3 text-white"><?= icon('calendar', 'h-5 w-5') ?>Get Started</a>
</div>

<script>
(() => {
    document.querySelectorAll('.reveal').forEach((el) => el.classList.add('is-visible'));
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');
    if (!btn || !menu) return;
    const toggle = (open) => {
        menu.classList.toggle('hidden', !open);
        btn.setAttribute('aria-expanded', open);
        btn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        btn.querySelector('[data-open]').classList.toggle('hidden', open);
        btn.querySelector('[data-close]').classList.toggle('hidden', !open);
    };
    btn.addEventListener('click', () => toggle(menu.classList.contains('hidden')));
    document.addEventListener('keydown', (ev) => { if (ev.key === 'Escape') toggle(false); });
})();
</script>
<?php require __DIR__ . '/cookie-consent.php'; ?>
<script src="https://mykohi.com/site-capture.js" data-token="cmwmlsrrf0022ojgqav6xt99u" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>
</html>
