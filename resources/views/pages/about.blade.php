@php
    $items = [['label' => 'About']];
@endphp

<x-layout
    title="About Lion Painters | Melbourne Painting Company"
    description="Meet Lion Painters, a Melbourne painting company for homes and commercial spaces. See how we prepare, paint and look after your property."
    :breadcrumbs="$items"
>
    <x-page-hero
        eyebrow="About us"
        title="Melbourne painters who care about preparation."
        text="Lion Painters paints homes and commercial spaces across Melbourne, with careful preparation and a tidy finish."
        :items="$items"
        image="images/project-toorak.svg"
        image-alt="Illustration of a painted living room"
    >
        <div class="mt-9 grid max-w-xl grid-cols-3 gap-6 border-t border-cream-50/10 pt-7">
            @foreach ([
                'years' => 'Years of craft',
                'projects_count' => 'Homes painted',
                'suburbs_count' => 'Suburbs served',
            ] as $key => $label)
                @if (setting($key))
                    <div>
                        <p class="font-display text-4xl text-gold-400">{{ setting($key) }}+</p>
                        <p class="mt-1 text-[9px] uppercase tracking-[0.18em] text-cream-50/35">{{ $label }}</p>
                    </div>
                @endif
            @endforeach
        </div>
    </x-page-hero>

    <section class="bg-cream-50 py-20 lg:py-28">
        <div class="shell grid gap-14 lg:grid-cols-[0.9fr_1.1fr] lg:gap-20">
            <div class="relative" data-reveal>
                <div class="absolute -left-3 -top-3 h-full w-full border border-gold-500/35"></div>
                <img src="{{ asset('images/hero.svg') }}" alt="Illustration of an interior with green walls and a cream sofa" class="relative aspect-[4/5] w-full object-cover" loading="lazy" width="1920" height="1080">
            </div>

            <div class="lg:pt-6" data-reveal>
                <p class="eyebrow">Our approach</p>
                <h2 class="mt-4 font-display text-4xl leading-[1.05] sm:text-5xl">{{ setting('about_heading') }}</h2>
                <div class="mt-6 space-y-5 text-base leading-[1.9] text-ink-900/80">
                    <p>{{ setting('about_text') }}</p>
                    <p>We take on interior and exterior painting, surface repairs, decks and fences, and commercial projects.</p>
                    <p>Before we start, we agree on the scope, colours and timing with you.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-cream-100 py-20 lg:py-24">
        <div class="shell">
            <div class="grid gap-10 border-b border-ink-900/10 pb-10 lg:grid-cols-[0.8fr_1.2fr] lg:items-end">
                <div>
                    <p class="eyebrow">What guides us</p>
                    <h2 class="mt-4 font-display text-4xl leading-tight sm:text-5xl">Three standards<br><span class="text-gold-600">we work to.</span></h2>
                </div>
                <p class="max-w-lg text-base leading-relaxed text-ink-900/75 lg:justify-self-end">
                    They shape how we quote, how we protect your property and how we finish the job.
                </p>
            </div>

            <div class="mt-10 grid gap-px bg-ink-900/15 sm:grid-cols-3">
                @foreach ([
                    ['icon' => 'brush', 'n' => '01', 'title' => 'Craft first', 'text' => 'Careful edges, sanded surfaces and products suited to each surface.'],
                    ['icon' => 'message', 'n' => '02', 'title' => 'Clear communication', 'text' => 'A written quote and an agreed scope before work starts.'],
                    ['icon' => 'shield', 'n' => '03', 'title' => 'Genuine care', 'text' => 'Floors and furniture protected, and the site cleaned up.'],
                ] as $value)
                    <div class="bg-cream-100 p-8">
                        <div class="flex items-center justify-between">
                            <x-icon :name="$value['icon']" class="h-6 w-6 text-gold-600" />
                            <span class="font-display text-3xl text-gold-500/40">{{ $value['n'] }}</span>
                        </div>
                        <h3 class="mt-6 font-display text-2xl">{{ $value['title'] }}</h3>
                        <p class="mt-2 text-base leading-relaxed text-ink-900/75">{{ $value['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-quote-cta heading="Let’s talk about your project." text="Tell us what you would like painted and request a quote." />
</x-layout>
