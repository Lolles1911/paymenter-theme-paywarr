@php
    app('translator')->addNamespace('paywarr', base_path('themes/paywarr/lang'));
    $shopLocked = app()->bound('wizarr.shopLocked') && app('wizarr.shopLocked');
@endphp
<div class="paywarr-home">
    <section class="paywarr-hero" aria-labelledby="paywarr-title">
        <div class="container paywarr-hero-layout">
            <div class="paywarr-hero-copy">
                <div class="paywarr-brand">
                    <span class="paywarr-brand-mark" aria-hidden="true"></span>
                    {{ config('app.name', 'WaffleHub') }}
                </div>
                <h1 id="paywarr-title">
                    {{ __('paywarr::paywarr.title') }}
                    <span>{{ __('paywarr::paywarr.accent') }}</span>
                </h1>
                @if ($intro = theme('home_page_text'))
                    <div class="prose prose-invert paywarr-intro">
                        {!! Str::markdown($intro, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
                    </div>
                @else
                    <p class="paywarr-intro">{{ __('paywarr::paywarr.description') }}</p>
                @endif
                @if ($shopLocked)
                    <a class="paywarr-cta" href="{{ auth()->check() ? route('extensions.wizarr.discord') : route('login') }}" wire:navigate>
                        {{ auth()->check() ? __('paywarr::paywarr.connect') : __('paywarr::paywarr.login') }}
                    </a>
                @elseif ($categories->isNotEmpty())
                    <a class="paywarr-cta" href="#paywarr-services">
                        {{ __('paywarr::paywarr.browse') }}
                        <x-ri-arrow-down-line class="size-5" aria-hidden="true" />
                    </a>
                @endif
            </div>

            <div class="paywarr-art" aria-hidden="true">
                <div class="paywarr-feature-posters">
                    <div class="paywarr-feature paywarr-feature-space"></div>
                    <div class="paywarr-feature paywarr-feature-cinema"></div>
                    <div class="paywarr-feature paywarr-feature-hero"></div>
                </div>
                <div class="paywarr-mascot"></div>
            </div>
        </div>
    </section>

    <div class="container paywarr-catalog">
        @unless ($shopLocked)
            <section id="paywarr-services" class="paywarr-services" aria-labelledby="paywarr-services-title">
                <h2 id="paywarr-services-title" tabindex="-1">{{ __('paywarr::paywarr.catalog') }}</h2>
                <div class="paywarr-grid">
                    @forelse ($categories as $category)
                        <article @class(['paywarr-card', 'paywarr-card-compact' => theme('small_images', false)])>
                            @if ($category->image)
                                <img class="paywarr-cover" src="{{ Storage::url($category->image) }}" alt="" loading="lazy" decoding="async">
                            @else
                                <div @class(['paywarr-cover', 'paywarr-cover-art', 'paywarr-cover-detective' => $loop->even]) aria-hidden="true"></div>
                            @endif
                            <div class="paywarr-card-copy">
                                <h3>{{ $category->name }}</h3>
                                @if (theme('show_category_description', true) && $category->description)
                                    <div class="prose dark:prose-invert text-muted">{!! $category->description !!}</div>
                                @endif
                                <a class="paywarr-card-link"
                                    href="{{ route('category.show', ['category' => $category->slug]) }}" wire:navigate
                                    aria-label="{{ __('common.button.view_all') }} · {{ $category->name }}">
                                    {{ __('common.button.view_all') }}
                                    <x-ri-arrow-right-line class="size-5 rtl:rotate-180" aria-hidden="true" />
                                </a>
                            </div>
                        </article>
                    @empty
                        <p class="text-muted">{{ __('paywarr::paywarr.empty') }}</p>
                    @endforelse
                </div>
            </section>
        @endunless

        {!! hook('pages.home') !!}
    </div>
</div>
