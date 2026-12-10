<?php
get_header();
$contact_url = nasuno_page_url('contact-us');
$theme_uri = get_template_directory_uri();
?>

<main id="main" class="tw-page bg-white text-slate-900">
    <section class="overflow-hidden bg-gradient-to-br from-nasuno-soft via-white to-emerald-50">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-16 sm:py-20 lg:grid-cols-[.9fr_1.1fr] lg:gap-16 lg:px-10 lg:py-24">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-800">Where we work · Mandaue City</p>
                <h1 class="mt-5 text-5xl font-extrabold leading-[1.04] tracking-[-.055em] sm:text-6xl">A focused place<br><span class="text-nasuno-green">to do great work.</span></h1>
                <p class="mt-7 max-w-xl text-base leading-8 text-slate-600 sm:text-lg">Our office at ADG I.T. Center brings the team together in a dedicated workspace for collaboration and day-to-day business support.</p>
                <div class="mt-8 flex flex-wrap gap-3"><span class="rounded-full border border-emerald-200 bg-white px-4 py-2 text-xs font-bold text-emerald-800">Mandaue City, Cebu</span><span class="rounded-full border border-emerald-200 bg-white px-4 py-2 text-xs font-bold text-emerald-800">Philippines</span><span class="rounded-full border border-emerald-200 bg-white px-4 py-2 text-xs font-bold text-emerald-800">People-first support</span></div>
            </div>
            <figure class="relative m-0 overflow-hidden rounded-[2rem] border-[8px] border-white bg-slate-100 shadow-2xl shadow-emerald-950/15">
                <img class="h-[340px] w-full object-cover sm:h-[440px]" src="<?php echo esc_url($theme_uri . '/assets/images/about-workspace.jpg'); ?>" alt="Nasuno BPO office workspace at ADG I.T. Center" width="1400" height="1050" fetchpriority="high">
                <figcaption class="absolute bottom-5 left-5 rounded-xl bg-slate-950/75 px-4 py-3 text-xs font-bold tracking-wide text-white backdrop-blur">NASUNO BPO · OUR WORKSPACE</figcaption>
            </figure>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-16 sm:py-20 lg:px-10">
        <div class="grid gap-10 lg:grid-cols-[.8fr_1.2fr] lg:items-start">
            <div><p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700">Built around the work</p><h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">A workspace for focus and teamwork.</h2></div>
            <div class="grid gap-4 sm:grid-cols-3">
                <article class="rounded-2xl border border-slate-200 p-6"><span class="text-2xl text-emerald-700" aria-hidden="true">◎</span><h3 class="mt-4 font-bold">Shared focus</h3><p class="mt-2 text-sm leading-7 text-slate-600">A dedicated place for the team to stay connected to the work and each other.</p></article>
                <article class="rounded-2xl border border-slate-200 p-6"><span class="text-2xl text-emerald-700" aria-hidden="true">↗</span><h3 class="mt-4 font-bold">Close collaboration</h3><p class="mt-2 text-sm leading-7 text-slate-600">An environment that supports day-to-day coordination and thoughtful service.</p></article>
                <article class="rounded-2xl border border-slate-200 p-6"><span class="text-2xl text-emerald-700" aria-hidden="true">✦</span><h3 class="mt-4 font-bold">Local roots</h3><p class="mt-2 text-sm leading-7 text-slate-600">Based in Mandaue City, serving businesses with a global outlook.</p></article>
            </div>
        </div>
    </section>

    <section class="bg-emerald-950 text-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-6 py-12 sm:py-14 md:flex-row md:items-center md:justify-between lg:px-10">
            <div><p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-300">Come say hello</p><h2 class="mt-2 text-2xl font-extrabold sm:text-3xl">Let’s talk about the support you need.</h2></div>
            <a href="<?php echo esc_url($contact_url); ?>" class="inline-flex shrink-0 items-center justify-center gap-3 rounded-xl bg-emerald-400 px-6 py-4 text-sm font-bold text-emerald-950 transition hover:-translate-y-1 hover:bg-emerald-300">Contact our team <span aria-hidden="true">↗</span></a>
        </div>
    </section>
</main>

<?php get_footer(); ?>
