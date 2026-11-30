<div class="container paywarr-store">
    <div class="paywarr-store-layout">
        <div class="paywarr-store-menu flex flex-col gap-3">
            <div class="paywarr-store-heading">
                <h1 class="text-3xl font-bold">{{ $category->name }}</h1>
                <article class="prose dark:prose-invert">
                    {!! $category->description !!}
                </article>
            </div>
            <div class="paywarr-product flex flex-col gap-2 bg-background-secondary border border-neutral">
                @foreach ($categories as $ccategory)
                <!-- List all categories simple under each other -->
                <a href="{{ route('category.show', ['category' => $ccategory->slug]) }}" wire:navigate
                    @if ($category->id == $ccategory->id) class="font-bold" @endif>
                    {{ $ccategory->name }}
                </a>
                @endforeach
            </div>
        </div>
        <div class="paywarr-store-list flex flex-col gap-6">
            @if (count($childCategories) >= 1)
            <div class="paywarr-store-grid">
                @foreach ($childCategories as $childCategory)
                <div class="paywarr-product flex flex-col gap-2 bg-background-secondary border border-neutral">
                    @if(theme('small_images', false))
                    <div class="flex gap-x-3 items-center">
                        @endif
                        @if ($childCategory->image)
                        <img src="{{ Storage::url($childCategory->image) }}" alt="{{ $childCategory->name }}"
                            class="rounded-md {{ theme('small_images', false) ? 'w-14 h-fit' : 'paywarr-product-cover' }}">
                        @endif
                        <h2 class="text-xl font-bold">{{ $childCategory->name }}</h2>
                        @if(theme('small_images', false))
                    </div>
                    @endif
                    @if(theme('show_category_description', true))
                    <article class="mt-2 prose dark:prose-invert">
                        {!! $childCategory->description !!}
                    </article>
                    @endif
                    <a href="{{ route('category.show', ['category' => $childCategory->slug]) }}" wire:navigate class="mt-2">
                        <x-button.primary>
                            {{ __('common.button.view') }}
                        </x-button.primary>
                    </a>
                </div>
                @endforeach
            </div>
            @endif
            <div class="paywarr-store-grid">
                @foreach ($products as $product)
                <div class="paywarr-product flex flex-col gap-2 bg-background-secondary border border-neutral">
                    @if(theme('small_images', false))
                    <div class="flex gap-x-3 items-center">
                        @endif
                        @if ($product->image)
                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
                            class="rounded-md {{ theme('small_images', false) ? 'w-14 h-fit' : 'paywarr-product-cover' }}">
                        @endif
                        <h2 class="text-xl font-bold">{{ $product->name }}</h2>
                        @if(theme('small_images', false))
                    </div>
                    @endif
                    @if(theme('direct_checkout', false) && $product->description)
                    <article class="prose dark:prose-invert">
                        {!! $product->description !!}
                    </article>
                    @endif
                    <h3 class="text-lg font-semibold mb-2">
                        {{ $product->price()->formatted->price }}
                    </h3>
                    <div class="mt-auto pt-2 flex items-center gap-2">
                        @if($product->stock !== 0 && $product->price()->available && theme('direct_checkout', false))
                        <a href="{{ route('products.checkout', ['category' => $product->category, 'product' => $product->slug]) }}"
                            wire:navigate class="flex-grow">
                            <x-button.primary class="w-full">
                                {{ __('product.add_to_cart') }}
                            </x-button.primary>
                        </a>
                        @else
                        <a href="{{ route('products.show', ['category' => $product->category, 'product' => $product->slug]) }}"
                            wire:navigate class="flex-grow">
                            <x-button.primary class="w-full">
                                {{ __('common.button.view') }}
                            </x-button.primary>
                        </a>
                        @if ($product->stock !== 0 && $product->price()->available)
                        <a href="{{ route('products.checkout', ['category' => $category, 'product' => $product->slug]) }}"
                            wire:navigate>
                            <x-button.secondary>
                                <x-ri-shopping-bag-4-fill class="size-6" />
                            </x-button.secondary>
                        </a>
                        @endif
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>