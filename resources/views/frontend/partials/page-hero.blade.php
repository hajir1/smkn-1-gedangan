{{-- $title, $eyebrow, $lead, $crumbs = [[label, url?], ...] --}}
<section class="page-hero">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <nav class="mb-6 flex flex-wrap items-center gap-1.5 text-xs font-medium text-white/90" aria-label="Breadcrumb">
            <a href="{{ route('welcome') }}" class="inline-flex items-center gap-1 hover:text-white"><x-icon name="home" class="h-3.5 w-3.5" />Beranda</a>
            @foreach ($crumbs ?? [] as $crumb)
                <x-icon name="chevron-right" class="h-3 w-3 text-white/60" />
                @if (! empty($crumb[1]))
                    <a href="{{ $crumb[1] }}" class="hover:text-white">{{ $crumb[0] }}</a>
                @else
                    <span class="{{ $loop->last ? 'font-bold' : '' }}">{{ $crumb[0] }}</span>
                @endif
            @endforeach
        </nav>
        @if (! empty($eyebrow))
            <p class="eyebrow !text-white before:!bg-white" data-aos="fade-up">{{ $eyebrow }}</p>
        @endif
        <h1 class="mt-3 max-w-4xl font-display text-2xl font-semibold leading-[1.15] tracking-tight !text-white md:text-3xl" data-aos="fade-up" data-aos-delay="50">{{ $title }}</h1>
        @if (! empty($lead))
            <p class="mt-4 max-w-2xl text-base leading-relaxed text-white" data-aos="fade-up" data-aos-delay="100">{{ $lead }}</p>
        @endif
    </div>
</section>
