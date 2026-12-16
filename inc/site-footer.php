<?php
/**
 * Site-wide footer (same on the homepage and every inner page): closing line, columns,
 * crisis note and legal links. Requires inc/site.php. Pages that render their own
 * scripts after it (the homepage) close </body> themselves; others use page-footer.php.
 */
if (!isset($services)) {
    require __DIR__ . '/services.php';
}
?>
<!-- ============ FOOTER ============ -->
<?php $flink = 'text-white/60 transition hover:text-white'; ?>
<footer class="bg-ink text-white/60">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <!-- Columns -->
        <div class="grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-3">
                <img src="/assets/img/logo-light.webp" alt="Thrive Psychiatry & Wellness" class="h-16 w-auto" width="478" height="392" loading="lazy">
                <p class="mt-5 max-w-xs leading-relaxed">Personal psychiatric care that takes its time, so you can get back to living.</p>
                <p class="mt-6 text-xs font-bold uppercase tracking-widest text-white/40">Hours</p>
                <dl class="mt-3 grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 text-sm">
                    <?php
                    // Group days that share hours, e.g. "Mon, Tue, Thu  9am – 8pm"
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
                    <?php foreach ($services as $s): ?>
                        <li><a href="/<?= e($s['url']) ?>" class="<?= $flink ?>"><?= e(str_replace(' with ExoMind', '', $s['title'])) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="lg:col-span-2">
                <p class="text-xs font-bold uppercase tracking-widest text-white/40">Practice</p>
                <ul class="mt-4 space-y-2.5">
                    <li><a href="/#why-thrive" class="<?= $flink ?>">Why Thrive</a></li>
                    <li><a href="/about" class="<?= $flink ?>">About Us</a></li>
                    <li><a href="/faq" class="<?= $flink ?>">FAQ</a></li>
                    <li><a href="/contact" class="<?= $flink ?>">Contact</a></li>
                    <li><a href="<?= e($practice['portal']) ?>" target="_blank" rel="noopener" class="<?= $flink ?>">Patient Portal</a></li>
                </ul>
            </div>
            <div class="sm:col-span-2 lg:col-span-4">
                <p class="text-xs font-bold uppercase tracking-widest text-white/40">Locations</p>
                <div class="mt-4 grid gap-6 sm:grid-cols-2">
                    <div>
                        <p class="font-bold text-white">Mesa, AZ</p>
                        <p class="mt-1 leading-relaxed"><?= e($practice['mesa_addr']) ?><br><?= e($practice['mesa_city']) ?></p>
                        <a href="<?= e($practice['maps']) ?>" target="_blank" rel="noopener" class="mt-2 inline-flex items-center gap-1.5 text-sm font-bold text-sun-300 hover:text-white">Directions <?= icon('arrow', 'h-4 w-4') ?></a>
                    </div>
                    <div>
                        <p class="font-bold text-white">Vancouver, WA</p>
                        <p class="mt-1 leading-relaxed">In-person &amp; telehealth</p>
                        <a href="tel:<?= $practice['phone_raw'] ?>" class="mt-2 inline-flex text-sm font-bold text-sun-300 hover:text-white"><?= e($practice['phone']) ?></a>
                    </div>
                </div>
                <div class="mt-6">
                    <div data-consent-placeholder class="flex h-48 flex-col items-center justify-center gap-3 rounded-2xl bg-white/5 px-6 text-center ring-1 ring-white/10">
                        <p class="text-sm">The map is provided by Google and may set cookies.</p>
                        <button type="button" data-cookie-choice="accepted" class="rounded-full bg-white/10 px-4 py-2 text-sm font-bold text-white ring-1 ring-white/20 transition hover:bg-white hover:text-ink">Accept Cookies &amp; Show Map</button>
                    </div>
                    <iframe data-consent-src="<?= e($practice['maps_embed']) ?>" hidden title="Map of Thrive Psychiatry & Wellness in Mesa, AZ" class="h-48 w-full rounded-2xl border-0" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
            </div>
        </div>

<?php require __DIR__ . '/crisis-note.php'; ?>

        <!-- Legal -->
        <div class="flex flex-col justify-between gap-3 py-8 text-sm text-white/40 sm:flex-row">
            <p>&copy; <?= date('Y') ?> Thrive Psychiatry &amp; Wellness LLC</p>
            <p class="flex flex-wrap gap-x-6 gap-y-2"><a href="/crisis" class="hover:text-white">Crisis Resources</a><a href="/privacy" class="hover:text-white">Privacy Policy</a><a href="/terms" class="hover:text-white">Terms</a><button type="button" data-cookie-settings class="hover:text-white">Cookie Settings</button><a href="#top" class="hover:text-white">Back to top ↑</a></p>
        </div>
    </div>
</footer>
