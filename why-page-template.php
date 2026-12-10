<?php
get_header();

$why_slug = get_post_field('post_name', get_queried_object_id());
$why_pages = [
    'why-nasuno' => [
        'kind' => 'overview', 'kicker' => 'The Nasuno difference', 'line1' => 'Good work starts with', 'line2' => 'people-first support.',
        'intro' => 'The right support should make work feel lighter. We bring practical flexibility, thoughtful communication, and a people-first approach to the essential work behind your business.',
        'card_title' => 'A partner who listens first.', 'card_text' => 'Support shaped around your workflows, goals, and customer expectations.',
        'section_kicker' => 'Why teams choose Nasuno', 'section_title' => 'Thoughtful support for the work that matters.',
        'cards' => [
            ['01', 'Built around your needs', 'We take time to understand your goals and shape support around the work that matters most.'],
            ['02', 'Flexible by design', 'Practical capacity can adapt as your workload and priorities evolve.'],
            ['03', 'People who take ownership', 'Dedicated professionals bring care, accuracy, and dependable follow-through.'],
            ['04', 'A responsive partnership', 'Clear communication keeps your team connected and focused on shared goals.'],
        ],
    ],
    'our-strengths' => [
        'kind' => 'strengths', 'kicker' => 'Our strengths', 'line1' => 'Support that fits', 'line2' => 'the way you work.',
        'intro' => 'A strong outsourcing relationship starts with understanding your business. We bring focus, flexibility, and care to every engagement.',
        'card_title' => 'Practical support. Shared goals.', 'card_text' => 'The right mix of people, communication, and flexibility for your workflow.',
        'section_kicker' => 'The Nasuno advantage', 'section_title' => 'Four strengths that make work easier.',
        'cards' => [
            ['01', 'Cost-conscious support', 'Practical help for essential business tasks, shaped around your scope and priorities.'],
            ['02', 'Flexible capacity', 'Support that can respond as workload changes and new needs emerge.'],
            ['03', 'Dedicated people', 'Professionals focused on accuracy, service, and thoughtful communication.'],
            ['04', 'Reliable partnership', 'A responsive team committed to your processes, goals, and follow-through.'],
        ],
    ],
    'how-it-works' => [
        'kind' => 'process', 'kicker' => 'How it works', 'line1' => 'A clear process', 'line2' => 'from day one.',
        'intro' => 'A practical process keeps expectations clear from the first conversation through ongoing work. We align on what matters before support begins.',
        'card_title' => 'Clear steps. Open communication.', 'card_text' => 'Your goals, workflows, and handoffs guide the way we get started.',
        'section_kicker' => 'A clear start, steady support', 'section_title' => 'Three steps toward a useful partnership.',
        'steps' => [
            ['01', 'Discovery & consultation', 'We learn about your goals, workflows, customer needs, and the tasks you want support with.', '⌕'],
            ['02', 'Thoughtful onboarding', 'We align on responsibilities, tools, communication, and a practical plan for getting started.', '↗'],
            ['03', 'Ongoing support', 'We stay connected, share feedback, and review the support as your priorities change.', '◎'],
        ],
    ],
    'partnership-promise' => [
        'kind' => 'promise', 'kicker' => 'Our partnership promise', 'line1' => 'A partnership', 'line2' => 'built on trust.',
        'intro' => 'Thoughtful support should feel like an extension of your team—clear, dependable, and shaped around what matters to your business.',
        'card_title' => 'A shared focus on progress.', 'card_text' => 'We listen, communicate clearly, and follow through on the work we agree to do.',
        'section_kicker' => 'What you can expect', 'section_title' => 'A steady partner in the everyday work.',
        'cards' => [
            ['01', 'Clarity from the start', 'We align on the scope, responsibilities, priorities, and communication that work for your team.'],
            ['02', 'Care in the details', 'We approach customer and operational tasks with attention and respect for your processes.'],
            ['03', 'Responsive collaboration', 'We keep communication open so questions, changes, and handoffs have a clear path.'],
            ['04', 'Progress together', 'We welcome feedback and work with you to adapt support as needs evolve.'],
        ],
    ],
    'faqs' => [
        'kind' => 'faqs', 'kicker' => 'Frequently asked questions', 'line1' => 'Helpful answers', 'line2' => 'before we begin.',
        'intro' => 'A few quick answers about Nasuno BPO, our services, and what it is like to start a conversation with our team.',
        'card_title' => 'Still have a question?', 'card_text' => 'Tell us what you are looking for and we will help you explore the next step.',
        'section_kicker' => 'Good to know', 'section_title' => 'Common questions about working with Nasuno.',
        'faqs' => [
            ['What services can Nasuno support?', 'Our core areas include customer service, sales representatives, data entry, and lead generation.'],
            ['Can support be tailored to our workflows?', 'Yes. We begin by learning your goals and processes, then discuss a practical scope that fits your business.'],
            ['What happens during onboarding?', 'We align on tasks, responsibilities, communication, tools, and the practical steps needed to begin.'],
            ['Can the support change as our needs evolve?', 'We stay in communication and can review priorities together as your workload and business needs change.'],
            ['How do we get started?', 'Send us an inquiry with a little context about your goals and the support you need. Our team can then discuss a suitable next step.'],
            ['Where is Nasuno BPO based?', 'Our office is at the 7th Floor, ADG I.T. Center, Lopez Jaena St., Mandaue City, Philippines, 6014.'],
        ],
    ],
];

$page = isset($why_pages[$why_slug]) ? $why_pages[$why_slug] : $why_pages['why-nasuno'];
$contact_url = nasuno_page_url('contact-us');
$services_url = nasuno_page_url('services');
?>

<main id="main" class="tw-page bg-white text-slate-900">
    <section class="relative isolate overflow-hidden bg-gradient-to-br from-nasuno-soft via-white to-emerald-50">
        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-emerald-200/40 blur-3xl"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-16 sm:py-20 lg:grid-cols-[1.08fr_.92fr] lg:gap-16 lg:px-10 lg:py-24">
            <div class="relative">
                <p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-800"><?php echo esc_html($page['kicker']); ?></p>
                <h1 class="mt-5 max-w-3xl text-5xl font-extrabold leading-[1.04] tracking-[-.055em] sm:text-6xl lg:text-7xl"><?php echo esc_html($page['line1']); ?><br><span class="text-nasuno-green"><?php echo esc_html($page['line2']); ?></span></h1>
                <p class="mt-6 max-w-2xl text-base leading-8 text-slate-600 sm:text-lg"><?php echo esc_html($page['intro']); ?></p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="<?php echo esc_url($contact_url); ?>" class="inline-flex items-center gap-3 rounded-xl bg-nasuno-green px-6 py-4 text-sm font-bold text-white shadow-lg shadow-emerald-900/15 transition duration-200 hover:-translate-y-1 hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-200">Talk to Our Team <span aria-hidden="true">↗</span></a>
                    <a href="<?php echo esc_url($services_url); ?>" class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-white px-5 py-4 text-sm font-bold text-emerald-900 transition hover:border-emerald-400 hover:bg-emerald-50">Explore services <span aria-hidden="true">→</span></a>
                </div>
            </div>
            <div class="relative mx-auto w-full max-w-xl">
                <?php if ($why_slug === 'why-nasuno') : ?>
                    <figure class="relative m-0 flex min-h-[390px] items-end justify-center overflow-hidden rounded-[1.75rem] border border-emerald-100 bg-gradient-to-br from-white via-emerald-50 to-emerald-100 shadow-2xl shadow-emerald-950/15 sm:min-h-[480px]">
                        <div class="absolute bottom-5 left-1/2 h-[76%] w-[78%] -translate-x-1/2 rounded-t-full bg-emerald-200/70"></div>
                        <div class="absolute right-5 top-5 z-20 rounded-full border border-white/80 bg-white/85 px-4 py-2 text-[10px] font-extrabold uppercase tracking-[.18em] text-emerald-800 shadow-sm backdrop-blur">People first</div>
                        <img class="relative z-10 h-[390px] w-full object-contain object-bottom drop-shadow-xl sm:h-[480px]" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/why-choose-team.png'); ?>" alt="Nasuno BPO team member representing our people-first approach" width="948" height="1080" fetchpriority="high">
                        <figcaption class="absolute bottom-5 left-5 z-20 rounded-xl bg-slate-950/80 px-4 py-3 text-xs font-bold text-white shadow-lg backdrop-blur">Thoughtful support, from real people.</figcaption>
                    </figure>
                <?php else : ?>
                    <div class="absolute -inset-4 rotate-2 rounded-[2rem] bg-emerald-100"></div>
                    <div class="relative overflow-hidden rounded-[1.75rem] bg-emerald-950 p-8 text-white shadow-2xl shadow-emerald-950/20 sm:p-10">
                        <div class="flex items-center justify-between"><span class="text-xs font-bold uppercase tracking-[.18em] text-emerald-300">The Nasuno approach</span><span class="grid h-11 w-11 place-items-center rounded-xl bg-white/10 text-xl text-emerald-300" aria-hidden="true">✳</span></div>
                        <h2 class="mt-9 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl"><?php echo esc_html($page['card_title']); ?></h2>
                        <p class="mt-4 text-sm leading-7 text-emerald-50/80"><?php echo esc_html($page['card_text']); ?></p>
                        <div class="mt-8 flex items-center gap-3 border-t border-white/15 pt-6 text-sm text-emerald-100"><span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>People first. Progress together.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-16 sm:py-20 lg:px-10">
        <div class="mb-10 max-w-3xl">
            <p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700"><?php echo esc_html($page['section_kicker']); ?></p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl"><?php echo esc_html($page['section_title']); ?></h2>
        </div>

        <?php if ($page['kind'] === 'process') : ?>
            <div class="relative grid gap-5 md:grid-cols-3">
                <?php foreach ($page['steps'] as $step) : ?>
                    <article class="group rounded-3xl border border-emerald-100 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-emerald-950/10 sm:p-8">
                        <div class="flex items-center justify-between"><span class="text-xs font-extrabold uppercase tracking-[.18em] text-emerald-700">Step <?php echo esc_html($step[0]); ?></span><span class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-50 text-xl text-emerald-700 transition group-hover:bg-emerald-600 group-hover:text-white" aria-hidden="true"><?php echo esc_html($step[3]); ?></span></div>
                        <h3 class="mt-7 text-xl font-extrabold tracking-tight"><?php echo esc_html($step[1]); ?></h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600"><?php echo esc_html($step[2]); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php elseif ($page['kind'] === 'faqs') : ?>
            <div class="divide-y divide-slate-200 border-y border-slate-200">
                <?php foreach ($page['faqs'] as $faq) : ?>
                    <details class="group py-5">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-6 text-base font-bold text-slate-900 marker:hidden [&::-webkit-details-marker]:hidden">
                            <?php echo esc_html($faq[0]); ?>
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-emerald-50 text-lg font-medium text-emerald-700 transition group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <p class="max-w-3xl pr-10 pt-3 text-sm leading-7 text-slate-600"><?php echo esc_html($faq[1]); ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        <?php elseif ($page['kind'] === 'promise') : ?>
            <div class="grid gap-8 lg:grid-cols-[.85fr_1.15fr]">
                <blockquote class="m-0 flex flex-col justify-between rounded-3xl bg-emerald-950 p-8 text-white shadow-xl shadow-emerald-950/15 sm:p-10"><span class="text-6xl font-black leading-none text-emerald-300" aria-hidden="true">“</span><p class="mt-6 text-2xl font-bold leading-relaxed sm:text-3xl">Thoughtful support should feel like an extension of your team—clear, dependable, and shaped around what matters to your business.</p><footer class="mt-7 border-t border-white/15 pt-5 text-sm font-bold text-emerald-200">The Nasuno approach</footer></blockquote>
                <div class="grid gap-4 sm:grid-cols-2">
                    <?php foreach ($page['cards'] as $card) : ?>
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg"><span class="text-xs font-extrabold tracking-[.15em] text-emerald-700"><?php echo esc_html($card[0]); ?></span><h3 class="mt-4 text-lg font-extrabold"><?php echo esc_html($card[1]); ?></h3><p class="mt-2 text-sm leading-7 text-slate-600"><?php echo esc_html($card[2]); ?></p></article>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else : ?>
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                <?php foreach ($page['cards'] as $card) : ?>
                    <article class="group rounded-3xl border border-slate-200 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-950/10">
                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-50 text-sm font-extrabold text-emerald-700 transition group-hover:bg-emerald-600 group-hover:text-white"><?php echo esc_html($card[0]); ?></span>
                        <h3 class="mt-7 text-lg font-extrabold tracking-tight"><?php echo esc_html($card[1]); ?></h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600"><?php echo esc_html($card[2]); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="bg-slate-50">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-6 py-14 sm:py-16 md:flex-row md:items-center md:justify-between lg:px-10">
            <div><p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700">Ready for the next step?</p><h2 class="mt-2 max-w-3xl text-3xl font-extrabold tracking-tight">Let’s find the support that fits your business.</h2></div>
            <a href="<?php echo esc_url($contact_url); ?>" class="inline-flex shrink-0 items-center justify-center gap-3 rounded-xl bg-nasuno-green px-6 py-4 text-sm font-bold text-white shadow-lg shadow-emerald-900/15 transition duration-200 hover:-translate-y-1 hover:bg-emerald-800">Get a Free Quote <span aria-hidden="true">↗</span></a>
        </div>
    </section>
</main>

<?php get_footer(); ?>
