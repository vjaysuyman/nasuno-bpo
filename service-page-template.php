<?php
get_header();

$service_slug = get_post_field('post_name', get_queried_object_id());
$service_catalog = [
    'customer-service' => [
        'number' => '01',
        'category' => 'Customer experience',
        'title' => 'Customer Service',
        'headline' => 'Care that earns trust.',
        'intro' => 'Give your customers helpful, timely support through the channels and workflows your business uses. Our professionals can assist with inquiries, routine requests, and issue resolution—helping you deliver a consistent experience while your team focuses on other priorities.',
        'audience' => 'Teams handling recurring customer questions, routine requests, or service follow-ups.',
        'image' => 'customer-service.png',
        'alt' => 'Customer service professional providing attentive support',
        'capabilities' => [
            ['Customer inquiries', 'Respond to common questions across the channels you choose, using your approved guidance.'],
            ['Routine requests', 'Help customers with everyday requests and clear next steps.'],
            ['Issue routing', 'Recognize exceptions and send sensitive or complex issues to the right contact.'],
            ['Follow-up & notes', 'Record interaction outcomes and follow up on open requests according to your process.'],
        ],
        'steps' => ['Align on your channels, knowledge base, and escalation paths.', 'Set up clear workflows, response guidance, and handoffs.', 'Support customer interactions and adjust with your feedback.'],
    ],
    'sales-representatives' => [
        'number' => '02',
        'category' => 'Sales support',
        'title' => 'Sales Representatives',
        'headline' => 'Build better conversations.',
        'intro' => 'Extend your sales capacity with support for inbound inquiries and outbound outreach. Our representatives can help engage prospects, follow up on opportunities, and support your sales process—giving your team more time for qualified conversations.',
        'audience' => 'Businesses that want help responding to inquiries, following up with prospects, or keeping sales activity organized.',
        'image' => 'sales-representatives.png',
        'alt' => 'Business professionals building a client relationship',
        'capabilities' => [
            ['Inbound inquiries', 'Respond to new interest and help prospects understand the next step.'],
            ['Approved outreach', 'Conduct outbound outreach using the lists, messaging, and guidelines you provide.'],
            ['Opportunity follow-up', 'Keep conversations moving with follow-up that fits your cadence and process.'],
            ['Sales records', 'Update CRM notes and activity details so your team has useful context.'],
        ],
        'steps' => ['Define your audience, messaging, qualification criteria, and CRM workflow.', 'Align on outreach cadence, handoffs, and the information to capture.', 'Support prospect conversations and share activity for your team to review.'],
    ],
    'data-entry' => [
        'number' => '03',
        'category' => 'Business operations',
        'title' => 'Data Entry',
        'headline' => 'Reliable records, clearer work.',
        'intro' => 'Keep business records organized and current with careful data entry support. From updating databases to processing routine information, our team helps reduce administrative workload and gives your staff more time for specialized work.',
        'audience' => 'Teams with recurring record updates, document processing, or administrative data backlogs.',
        'image' => 'data-entry.png',
        'alt' => 'Business data organized in a spreadsheet',
        'capabilities' => [
            ['Record updates', 'Enter or update information in spreadsheets, CRMs, and other agreed systems.'],
            ['Document processing', 'Transfer information from approved documents into structured records.'],
            ['Consistency checks', 'Flag missing fields or possible duplicates using your defined rules.'],
            ['Organized data', 'Apply categories and formatting consistently to make records easier to use.'],
        ],
        'steps' => ['Agree on the source materials, fields, formats, and quality checks.', 'Set up a repeatable process and clarify how exceptions should be flagged.', 'Process recurring work and share completed records for review.'],
    ],
    'lead-generation' => [
        'number' => '04',
        'category' => 'Pipeline development',
        'title' => 'Lead Generation',
        'headline' => 'A stronger start for sales.',
        'intro' => 'Support your sales pipeline with research and lead generation assistance. Our specialists can help identify potential prospects, organize lead information, and prepare lists for follow-up—so your sales team can focus on building relationships.',
        'audience' => 'Sales teams that need structured research and organized prospect information for follow-up.',
        'image' => 'lead-generation.png',
        'alt' => 'Lead generation planning and prospect development illustration',
        'capabilities' => [
            ['Prospect research', 'Research organizations and prospects against your agreed target profile.'],
            ['Relevant details', 'Collect business information from sources approved for your workflow.'],
            ['Qualification support', 'Apply your criteria and capture useful notes for your team to review.'],
            ['Ready-to-use lists', 'Organize and standardize prospect records for the next outreach step.'],
        ],
        'steps' => ['Define your target customer profile, qualification criteria, and approved sources.', 'Research prospects and organize findings in your preferred format.', 'Share reviewed lists with source notes so your sales team can follow up.'],
    ],
];

$service = isset($service_catalog[$service_slug]) ? $service_catalog[$service_slug] : reset($service_catalog);
$contact_url = add_query_arg('service', $service['title'], nasuno_page_url('contact-us'));
$image_url = get_template_directory_uri() . '/assets/images/services/' . $service['image'];
?>

<main id="main" class="tw-page bg-white text-slate-900">
    <section class="relative isolate overflow-hidden bg-gradient-to-br from-nasuno-soft via-white to-emerald-50">
        <div class="pointer-events-none absolute -right-24 -top-28 h-80 w-80 rounded-full bg-emerald-200/40 blur-3xl"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-16 sm:py-20 lg:grid-cols-[1.02fr_.98fr] lg:gap-16 lg:px-10 lg:py-24">
            <div class="relative">
                <a href="<?php echo esc_url(nasuno_page_url('services') . '#service-list'); ?>" class="inline-flex items-center gap-2 text-xs font-bold text-emerald-800 transition hover:text-emerald-950"><span aria-hidden="true">←</span> All services</a>
                <p class="mt-8 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.2em] text-emerald-800"><span class="h-2 w-2 rounded-full bg-emerald-500"></span><?php echo esc_html($service['category']); ?></p>
                <h1 class="mt-4 max-w-3xl text-5xl font-extrabold leading-[1.04] tracking-[-.055em] sm:text-6xl lg:text-7xl"><?php echo esc_html($service['title']); ?><br><span class="text-nasuno-green"><?php echo esc_html($service['headline']); ?></span></h1>
                <p class="mt-6 max-w-2xl text-base leading-8 text-slate-600 sm:text-lg"><?php echo esc_html($service['intro']); ?></p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="<?php echo esc_url($contact_url); ?>" class="inline-flex items-center gap-3 rounded-xl bg-nasuno-green px-6 py-4 text-sm font-bold text-white shadow-lg shadow-emerald-900/15 transition duration-200 hover:-translate-y-1 hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-200">Discuss this service <span aria-hidden="true">↗</span></a>
                    <a href="#service-details" class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-white px-5 py-4 text-sm font-bold text-emerald-900 transition hover:border-emerald-400 hover:bg-emerald-50">See what we can support <span aria-hidden="true">↓</span></a>
                </div>
            </div>
            <figure class="relative m-0 overflow-hidden rounded-[2rem] border-[8px] border-white bg-slate-100 shadow-2xl shadow-emerald-950/15">
                <img class="h-[320px] w-full object-cover sm:h-[410px]" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($service['alt']); ?>" width="900" height="620" fetchpriority="high">
                <figcaption class="absolute bottom-5 left-5 flex items-center gap-3 rounded-xl bg-slate-950/80 px-4 py-3 text-xs font-bold tracking-wide text-white backdrop-blur"><span class="text-emerald-300"><?php echo esc_html($service['number']); ?></span><?php echo esc_html($service['category']); ?></figcaption>
            </figure>
        </div>
    </section>

    <section id="service-details" class="mx-auto max-w-7xl px-6 py-16 sm:py-20 lg:px-10">
        <div class="grid gap-10 lg:grid-cols-[.82fr_1.18fr]">
            <div><p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700">How we can help</p><h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Practical support, shaped around your workflow.</h2><p class="mt-5 text-base leading-8 text-slate-600">We agree on scope, tools, priorities, and handoffs with your team before work begins. Support can be tailored to the tasks that make the biggest difference for your business.</p></div>
            <div class="grid gap-4 sm:grid-cols-2">
                <?php foreach ($service['capabilities'] as $index => $capability) : ?>
                    <article class="group rounded-2xl border border-slate-200 bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-950/10">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-50 text-sm font-extrabold text-emerald-700 transition group-hover:bg-emerald-600 group-hover:text-white"><?php echo esc_html(sprintf('%02d', $index + 1)); ?></span>
                        <h3 class="mt-5 text-lg font-extrabold tracking-tight"><?php echo esc_html($capability[0]); ?></h3>
                        <p class="mt-2 text-sm leading-7 text-slate-600"><?php echo esc_html($capability[1]); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="bg-slate-50">
        <div class="mx-auto max-w-7xl px-6 py-16 sm:py-20 lg:px-10">
            <div class="max-w-2xl"><p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700">A clear way to begin</p><h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Support that starts with understanding.</h2><p class="mt-4 text-base leading-8 text-slate-600">We work with you to define a useful scope and make responsibilities clear from the start.</p></div>
            <div class="relative mt-10 grid gap-4 md:grid-cols-3">
                <?php foreach ($service['steps'] as $index => $step) : ?>
                    <article class="relative rounded-2xl border border-slate-200 bg-white p-6 sm:p-7">
                        <span class="text-xs font-extrabold uppercase tracking-[.18em] text-emerald-700">Step <?php echo esc_html($index + 1); ?></span>
                        <h3 class="mt-4 text-lg font-extrabold"><?php echo esc_html(['Understand the work', 'Agree on the approach', 'Support and improve'][$index]); ?></h3>
                        <p class="mt-2 text-sm leading-7 text-slate-600"><?php echo esc_html($step); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-8 px-6 py-16 sm:py-20 lg:grid-cols-[.7fr_1.3fr] lg:items-center lg:px-10">
        <div><p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700">A fit for your team</p><h2 class="mt-3 text-3xl font-extrabold tracking-tight">Who this service supports</h2></div>
        <div class="flex gap-4 rounded-3xl border border-emerald-100 bg-emerald-50/70 p-6 sm:p-8"><span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-white text-xl text-emerald-700 shadow-sm" aria-hidden="true">✦</span><p class="self-center text-base leading-8 text-slate-700"><?php echo esc_html($service['audience']); ?></p></div>
    </section>

    <section class="bg-emerald-950 text-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-7 px-6 py-14 sm:py-16 md:flex-row md:items-center md:justify-between lg:px-10">
            <div><p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-300">Let’s shape the right scope</p><h2 class="mt-3 max-w-3xl text-3xl font-extrabold tracking-tight sm:text-4xl">Ready to talk about <?php echo esc_html(strtolower($service['title'])); ?> support?</h2><p class="mt-3 max-w-2xl text-sm leading-7 text-emerald-100/80">Tell us about your workflow and goals. We’ll discuss an approach that fits your team.</p></div>
            <a href="<?php echo esc_url($contact_url); ?>" class="inline-flex shrink-0 items-center justify-center gap-3 rounded-xl bg-emerald-400 px-6 py-4 text-sm font-extrabold text-emerald-950 transition duration-200 hover:-translate-y-1 hover:bg-emerald-300 focus:outline-none focus:ring-4 focus:ring-emerald-200">Get a Free Quote <span aria-hidden="true">↗</span></a>
        </div>
    </section>
</main>

<?php get_footer(); ?>
