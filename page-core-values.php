<?php
get_header();
$contact_url = nasuno_page_url('contact-us');
$values = [
    ['01', 'Integrity', 'We act honestly, handle information with care, and follow through on our commitments.', '◇'],
    ['02', 'Excellence', 'We take pride in accurate, thoughtful work and keep looking for ways to improve.', '✦'],
    ['03', 'Partnership', 'We listen closely, communicate clearly, and work toward shared goals.', '↗'],
    ['04', 'Innovation', 'We stay curious and welcome better ways to make business support more useful.', '✳'],
];
?>

<main id="main" class="tw-page bg-white text-slate-900">
    <section class="relative overflow-hidden bg-gradient-to-br from-nasuno-soft via-white to-emerald-50">
        <div class="mx-auto max-w-7xl px-6 py-20 sm:py-24 lg:px-10 lg:py-28">
            <p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-800">What guides us</p>
            <div class="mt-5 grid gap-8 lg:grid-cols-[1.1fr_.9fr] lg:items-end">
                <h1 class="max-w-4xl text-5xl font-extrabold leading-[1.04] tracking-[-.055em] sm:text-6xl lg:text-7xl">Good work, grounded<br><span class="text-nasuno-green">in strong values.</span></h1>
                <p class="max-w-xl text-base leading-8 text-slate-600 sm:text-lg">Our values are the everyday choices behind dependable support: how we communicate, care for details, and build trust with the people we work with.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-16 sm:py-20 lg:px-10">
        <div class="mb-10 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"><div><p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700">The principles we live by</p><h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Four values. One thoughtful standard.</h2></div><p class="max-w-md text-sm leading-7 text-slate-600">These principles shape our client partnerships and the care we bring to every task.</p></div>
        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <?php foreach ($values as $value) : ?>
                <article class="group relative overflow-hidden rounded-3xl border border-emerald-100 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-xl hover:shadow-emerald-950/10 sm:min-h-72">
                    <span class="absolute right-6 top-6 text-xs font-extrabold tracking-[.15em] text-slate-300"><?php echo esc_html($value[0]); ?></span>
                    <span class="grid h-14 w-14 place-items-center rounded-2xl bg-emerald-50 text-2xl text-emerald-700 transition group-hover:bg-emerald-600 group-hover:text-white" aria-hidden="true"><?php echo esc_html($value[3]); ?></span>
                    <h3 class="mt-8 text-xl font-extrabold tracking-tight"><?php echo esc_html($value[1]); ?></h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600"><?php echo esc_html($value[2]); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="bg-slate-50">
        <div class="mx-auto grid max-w-7xl gap-10 px-6 py-16 sm:py-20 lg:grid-cols-[.8fr_1.2fr] lg:items-center lg:px-10">
            <div><p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700">How values show up</p><h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Trust is built in the details.</h2></div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-6"><h3 class="font-bold">Thoughtful communication</h3><p class="mt-2 text-sm leading-7 text-slate-600">We share context, ask useful questions, and keep conversations clear.</p></div>
                <div class="rounded-2xl border border-slate-200 bg-white p-6"><h3 class="font-bold">Care with every task</h3><p class="mt-2 text-sm leading-7 text-slate-600">We pay attention to quality and treat every responsibility seriously.</p></div>
                <div class="rounded-2xl border border-slate-200 bg-white p-6"><h3 class="font-bold">Shared ownership</h3><p class="mt-2 text-sm leading-7 text-slate-600">We work as partners, with follow-through and respect for your goals.</p></div>
                <div class="rounded-2xl border border-slate-200 bg-white p-6"><h3 class="font-bold">Room to improve</h3><p class="mt-2 text-sm leading-7 text-slate-600">We stay open to feedback and better ways of doing the work.</p></div>
            </div>
        </div>
    </section>

    <section class="mx-auto flex max-w-7xl flex-col gap-6 px-6 py-16 sm:py-20 md:flex-row md:items-center md:justify-between lg:px-10">
        <div><p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700">A partner you can count on</p><h2 class="mt-2 text-3xl font-extrabold tracking-tight">Let’s build good work together.</h2></div>
        <a href="<?php echo esc_url($contact_url); ?>" class="inline-flex shrink-0 items-center justify-center gap-3 rounded-xl bg-nasuno-green px-6 py-4 text-sm font-bold text-white shadow-lg shadow-emerald-900/15 transition hover:-translate-y-1 hover:bg-emerald-800">Talk to Our Team <span aria-hidden="true">↗</span></a>
    </section>
</main>

<?php get_footer(); ?>
