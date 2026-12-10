<?php
get_header();
$contact_url = nasuno_page_url('contact-us');
$theme_uri = get_template_directory_uri();
?>

<main id="main" class="tw-page bg-white text-slate-900">
    <section class="bg-gradient-to-br from-nasuno-soft via-white to-emerald-50">
        <div class="mx-auto max-w-7xl px-6 py-20 sm:py-24 lg:px-10 lg:py-28">
            <p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-800">Visit Nasuno BPO</p>
            <h1 class="mt-5 max-w-4xl text-5xl font-extrabold leading-[1.04] tracking-[-.055em] sm:text-6xl lg:text-7xl">We’re here in<br><span class="text-nasuno-green">Mandaue City.</span></h1>
            <p class="mt-6 max-w-2xl text-base leading-8 text-slate-600 sm:text-lg">Find our office at ADG I.T. Center. We’d be glad to hear about your business and the support you’re looking for.</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-10 px-6 py-16 sm:py-20 lg:grid-cols-[.9fr_1.1fr] lg:items-center lg:px-10">
        <div class="rounded-3xl border border-emerald-100 bg-white p-7 shadow-xl shadow-emerald-950/10 sm:p-9">
            <span class="grid h-14 w-14 place-items-center rounded-2xl bg-emerald-50 text-2xl text-emerald-700" aria-hidden="true">⌖</span>
            <p class="mt-7 text-xs font-bold uppercase tracking-[.2em] text-emerald-700">Our office</p>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">ADG I.T. Center</h2>
            <address class="mt-4 not-italic text-base leading-8 text-slate-600">7th Floor, ADG I.T. Center<br>Lopez Jaena St., Mandaue City<br>Philippines, 6014</address>
            <a class="map-modal-trigger mt-7 inline-flex items-center gap-3 rounded-xl bg-nasuno-green px-5 py-4 text-sm font-bold text-white shadow-lg shadow-emerald-900/15 transition hover:-translate-y-1 hover:bg-emerald-800" href="#office-map-modal" data-map-modal>View map <span aria-hidden="true">↗</span></a>
            <div class="mt-8 border-t border-slate-100 pt-6"><p class="text-xs font-bold uppercase tracking-[.16em] text-slate-500">Email us</p><a class="mt-2 inline-block break-all font-bold text-emerald-800 underline decoration-emerald-300 underline-offset-4 hover:text-emerald-950" href="mailto:mlp@nasunobponbi.com">mlp@nasunobponbi.com</a></div>
        </div>
        <figure class="relative m-0 overflow-hidden rounded-[2rem] border-[8px] border-white bg-slate-100 shadow-2xl shadow-emerald-950/15">
            <img class="h-[330px] w-full object-cover sm:h-[440px]" src="<?php echo esc_url($theme_uri . '/assets/images/about-building.jpg'); ?>" alt="ADG I.T. Center exterior in Mandaue City, Cebu" width="668" height="668" fetchpriority="high">
            <figcaption class="absolute bottom-5 left-5 rounded-xl bg-slate-950/75 px-4 py-3 text-xs font-bold tracking-wide text-white backdrop-blur">ADG I.T. CENTER · MANDAUE CITY</figcaption>
        </figure>
    </section>

    <section class="bg-slate-50">
        <div class="mx-auto grid max-w-7xl gap-8 px-6 py-14 sm:grid-cols-2 sm:py-16 lg:grid-cols-3 lg:px-10">
            <div><p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700">Easy to find</p><h2 class="mt-3 text-2xl font-extrabold">Plan a visit or reach out.</h2></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6"><span class="text-sm font-extrabold text-emerald-700">01 · LOCATION</span><p class="mt-3 text-sm leading-7 text-slate-600">7th Floor, ADG I.T. Center, Lopez Jaena St., Mandaue City, Philippines, 6014.</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6"><span class="text-sm font-extrabold text-emerald-700">02 · CONTACT</span><p class="mt-3 text-sm leading-7 text-slate-600">Email <a class="font-bold text-emerald-800 underline underline-offset-4" href="mailto:mlp@nasunobponbi.com">mlp@nasunobponbi.com</a> and tell us what your team needs.</p></div>
        </div>
    </section>

    <section class="mx-auto flex max-w-7xl flex-col gap-6 px-6 py-16 sm:py-20 md:flex-row md:items-center md:justify-between lg:px-10">
        <div><p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700">We look forward to meeting you</p><h2 class="mt-2 text-3xl font-extrabold tracking-tight">Let’s start with a conversation.</h2></div>
        <a href="<?php echo esc_url($contact_url); ?>" class="inline-flex shrink-0 items-center justify-center gap-3 rounded-xl bg-nasuno-green px-6 py-4 text-sm font-bold text-white shadow-lg shadow-emerald-900/15 transition hover:-translate-y-1 hover:bg-emerald-800">Contact us <span aria-hidden="true">↗</span></a>
    </section>
</main>

<?php get_footer(); ?>
