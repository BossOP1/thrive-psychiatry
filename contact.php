<?php
/**
 * Contact page. Served at /contact. Uses the same consultation form as the homepage.
 */

require __DIR__ . '/inc/site.php';
require __DIR__ . '/inc/services.php';

$page_slug = 'contact';
$page_title = 'Contact Us | Thrive Psychiatry & Wellness';
$page_description = 'Contact Thrive Psychiatry & Wellness in Mesa, AZ and Vancouver, WA. Call or text (480) 849-9201, or request a consultation online.';

require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/page-header.php';
?>

<main id="main">

    <!-- Hero + form -->
    <section class="relative overflow-hidden bg-grape-900 py-16 lg:py-24">
        <div class="sunburst pointer-events-none absolute -bottom-10 left-1/2 h-72 w-[56rem] -translate-x-1/2 opacity-[0.12]"></div>
        <div class="relative mx-auto grid max-w-7xl gap-14 px-4 sm:px-6 lg:grid-cols-12 lg:gap-20">
            <div class="text-white lg:col-span-5">
                <p class="font-bold uppercase tracking-widest text-sun-300">Contact Us</p>
                <h1 class="mt-4 font-display text-5xl font-semibold leading-[1.05] tracking-tight sm:text-6xl">We're here <span class="text-sun-300">to help.</span></h1>
                <p class="mt-6 max-w-md text-lg leading-relaxed text-white/70">Share a few details, and we'll contact you using your preferred method. It only takes about a minute.</p>

                <ul class="mt-10 space-y-5">
                    <li class="flex items-start gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-sun-300"><?= icon('message', 'h-5 w-5') ?></span>
                        <span>
                            <span class="block text-xs font-bold uppercase tracking-widest text-white/50">Call or Text</span>
                            <a href="tel:<?= $practice['phone_raw'] ?>" class="mt-1 block text-lg font-bold hover:text-sun-300"><?= e($practice['phone']) ?></a>
                        </span>
                    </li>
                    <li class="flex items-start gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-sun-300"><?= icon('pin', 'h-5 w-5') ?></span>
                        <span>
                            <span class="block text-xs font-bold uppercase tracking-widest text-white/50">Mesa Office</span>
                            <a href="<?= e($practice['maps']) ?>" target="_blank" rel="noopener" class="mt-1 block text-lg font-bold hover:text-sun-300"><?= e($practice['mesa_addr']) ?>, <?= e($practice['mesa_city']) ?></a>
                        </span>
                    </li>
                    <li class="flex items-start gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-sun-300"><?= icon('video', 'h-5 w-5') ?></span>
                        <span>
                            <span class="block text-xs font-bold uppercase tracking-widest text-white/50">Vancouver, WA</span>
                            <span class="mt-1 block text-lg font-bold">In-Person &amp; Telehealth</span>
                        </span>
                    </li>
                    <li class="flex items-start gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-sun-300"><?= icon('arrow', 'h-5 w-5') ?></span>
                        <span>
                            <span class="block text-xs font-bold uppercase tracking-widest text-white/50">Existing Patients</span>
                            <a href="<?= e($practice['portal']) ?>" target="_blank" rel="noopener" class="mt-1 block text-lg font-bold hover:text-sun-300">Patient Portal</a>
                        </span>
                    </li>
                </ul>
            </div>

            <div class="lg:col-span-7">
<?php $form_class = ''; require __DIR__ . '/inc/contact-form.php'; ?>
            </div>
        </div>
    </section>

    <!-- Locations & hours -->
    <section class="bg-white py-16 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <p class="font-bold uppercase tracking-widest text-sunrise-600">Locations &amp; Hours</p>
            <h2 class="mt-3 font-display text-4xl font-semibold tracking-tight text-grape-900 sm:text-5xl">Visit us in Arizona or Washington</h2>
<?php require __DIR__ . '/inc/location-cards.php'; ?>
        </div>
    </section>

    <!-- Not a crisis service -->
    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-col gap-4 rounded-[2rem] bg-grape-50 p-7 sm:flex-row sm:items-center sm:justify-between sm:p-9">
                <div>
                    <p class="font-display text-2xl font-semibold text-grape-900">Need help right now?</p>
                    <p class="mt-2 max-w-2xl text-lg text-ink/70">Our office can't respond to emergencies. Call or text 988, or call 911 if you or someone else is in danger.</p>
                </div>
                <a href="/crisis" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-grape-900 px-7 py-3.5 font-bold text-white hover:bg-grape-700">Crisis Resources <?= icon('arrow', 'h-5 w-5') ?></a>
            </div>
        </div>
    </section>

</main>

<script>
(() => {
    // Prefill from links like /contact?service=...&location=...
    const q = new URLSearchParams(location.search);
    [['f-service', 'service'], ['f-location', 'location']].forEach(([id, key]) => {
        const sel = document.getElementById(id), val = q.get(key);
        if (sel && val && [...sel.options].some(o => o.value === val)) sel.value = val;
    });
    // Location card button on this page: pick Vancouver and jump to the form
    document.querySelectorAll('[data-location]').forEach(el => el.addEventListener('click', (ev) => {
        ev.preventDefault();
        document.getElementById('f-location').value = el.dataset.location;
        document.getElementById('contact-form').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }));
})();
</script>

<?php require __DIR__ . '/inc/page-footer.php'; ?>
