@extends('layouts.back-end.app')

@section('title', translate('product_Preview'))

@section('content')
    <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-7 flex items-center gap-3">
            <span class="flex size-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-300">
                <img src="{{ asset('assets/back-end/img/inhouse-product-list.png') }}" width="22" alt="">
            </span>
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ translate('product') }}</p>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                    {{ translate('product_details') }}
                </h1>
            </div>
        </div>

        <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.03] dark:border-slate-700/70 dark:bg-[#121d30] dark:shadow-black/10">
            <div class="p-5 sm:p-7">
                <div class="flex flex-col gap-7 xl:flex-row xl:justify-between">
                    <div class="flex min-w-0 flex-col gap-5 sm:flex-row">
                        <a class="group relative block aspect-square w-full shrink-0 overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900/40 sm:size-44"
                           href="{{ productImagePath('thumbnail') }}/{{ $product['thumbnail'] }}"
                           data-lightbox="mygallery">
                            <img class="size-full object-cover transition duration-300 group-hover:scale-105"
                                 src="{{ getValidImage(path: 'storage/app/public/product/thumbnail/'.$product['thumbnail'], type: 'backend-product') }}"
                                 alt="{{ $product['name'] }}">
                        </a>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap gap-2">
                                @if ($product->product_type == 'physical' && $product->color_image)
                                    @foreach (json_decode($product->color_image) as $photo)
                                        <a class="size-12 overflow-hidden rounded-xl border border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900/40"
                                           href="{{ getValidImage(path: 'storage/app/public/product/'.$photo->image_name, type: 'backend-product') }}"
                                           data-lightbox="mygallery">
                                            <img class="size-full object-cover"
                                                 src="{{ getValidImage(path: 'storage/app/public/product/'.$photo->image_name, type: 'backend-product') }}"
                                                 alt="{{ $product['name'] }}">
                                        </a>
                                    @endforeach
                                @else
                                    @foreach (json_decode($product->images) as $photo)
                                        <a class="size-12 overflow-hidden rounded-xl border border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900/40"
                                           href="{{ getValidImage(path: 'storage/app/public/product/'.$photo, type: 'backend-product') }}"
                                           data-lightbox="mygallery">
                                            <img class="size-full object-cover"
                                                 src="{{ getValidImage(path: 'storage/app/public/product/'.$photo, type: 'backend-product') }}"
                                                 alt="{{ $product['name'] }}">
                                        </a>
                                    @endforeach
                                @endif
                            </div>

                            <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-3">
                                        <h2 class="break-words text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-3xl">
                                            {{ $product['name'] }}
                                        </h2>
                                        <a class="inline-flex size-9 items-center justify-center rounded-xl border border-blue-200 text-blue-700 transition hover:bg-blue-50 focus:outline-none focus:ring-4 focus:ring-blue-500/10 dark:border-blue-900/70 dark:text-blue-300 dark:hover:bg-blue-500/10"
                                           href="{{ route('admin.products.update', [$product['id']]) }}"
                                           title="{{ translate('edit') }}"
                                           aria-label="{{ translate('edit') }}">
                                            <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                                <path d="m14 5 5 5M4 20l4.4-.9L19 8.5a2.1 2.1 0 0 0-3-3L5.4 16.1 4 20Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </a>
                                    </div>

                                    <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-slate-600 dark:text-slate-300">
                                        <span class="inline-flex items-center gap-2">
                                            <svg viewBox="0 0 24 24" fill="none" class="size-4 text-slate-400" aria-hidden="true">
                                                <path d="M4 7.5h16v13H4v-13ZM8 7.5V5a4 4 0 0 1 8 0v2.5" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                                            </svg>
                                            {{ count($product->orderDetails) }} {{ translate('orders') }}
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-300">
                                            <svg viewBox="0 0 24 24" fill="currentColor" class="size-4" aria-hidden="true">
                                                <path d="m12 2.8 2.85 5.78 6.38.93-4.62 4.5 1.09 6.36L12 17.36l-5.7 3 1.09-6.35-4.62-4.5 6.38-.93L12 2.8Z"/>
                                            </svg>
                                            {{ count($product->rating) > 0 ? number_format($product->rating[0]->average, 2, '.', ' ') : 0 }}
                                        </span>
                                        <span>{{ $product->reviews_count }} {{ translate('ratings') }}</span>
                                        <span>{{ $product->reviews->whereNotNull('comment')->count() }} {{ translate('reviews') }}</span>
                                    </div>
                                </div>

                                <div class="flex flex-wrap gap-2">
                                    @if ($productActive)
                                        <a href="{{ route('product', $product['slug']) }}"
                                           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-200 dark:hover:bg-slate-800"
                                           target="_blank">
                                            <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                                <path d="M14 4h6v6m-1-5-9 9M18 13v6a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            {{ translate('view_live') }}
                                        </a>
                                    @endif
                                    @if ($product->digital_file_ready && file_exists(base_path('storage/app/public/product/digital-product/'.$product->digital_file_ready)))
                                        <a href="{{ asset('storage/product/digital-product/'.$product->digital_file_ready) }}"
                                           class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20"
                                           title="{{ translate('download') }}"
                                           download>
                                            <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                                <path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            {{ translate('download') }}
                                        </a>
                                    @endif
                                </div>
                            </div>

                            @if ($product->denied_note && $product['request_status'] == 2)
                                <div class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-900/70 dark:bg-rose-500/10 dark:text-rose-200" role="alert">
                                    <strong class="font-semibold">{{ translate('note') }}:</strong>
                                    {{ $product->denied_note }}
                                </div>
                            @endif

                            @if ($product->rating->isNotEmpty())
                                @php($total = $product->reviews->count())
                                <details class="group relative mt-5 w-full max-w-md">
                                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-amber-300 hover:bg-amber-50/60 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-200 dark:hover:border-amber-500/40 dark:hover:bg-amber-500/5">
                                        <span class="inline-flex items-center gap-2">
                                            <svg viewBox="0 0 24 24" fill="currentColor" class="size-4 text-amber-500" aria-hidden="true">
                                                <path d="m12 2.8 2.85 5.78 6.38.93-4.62 4.5 1.09 6.36L12 17.36l-5.7 3 1.09-6.35-4.62-4.5 6.38-.93L12 2.8Z"/>
                                            </svg>
                                            {{ translate('rating') }} {{ translate('details') }}
                                        </span>
                                        <svg viewBox="0 0 24 24" fill="none" class="size-4 text-slate-400 transition group-open:rotate-180" aria-hidden="true">
                                            <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </summary>
                                    <div class="mt-2 rounded-2xl border border-slate-200 bg-white p-4 shadow-lg shadow-slate-900/5 dark:border-slate-700 dark:bg-[#121d30]">
                                        <h3 class="mb-4 text-sm font-semibold text-slate-900 dark:text-slate-100">{{ translate('rating') }} {{ translate('details') }}</h3>
                                        <ul class="space-y-3">
                                            @foreach ([5, 4, 3, 2, 1] as $ratingValue)
                                                @php($ratingCount = getRatingCount($product['id'], $ratingValue))
                                                @php($ratingPercentage = $total == 0 ? 0 : ($ratingCount / $total) * 100)
                                                <li class="grid grid-cols-[3.5rem_minmax(0,1fr)_2rem] items-center gap-3 text-xs text-slate-600 dark:text-slate-300">
                                                    <span>{{ $ratingValue }} {{ translate('star') }}</span>
                                                    <div class="h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-700">
                                                        <div class="h-full rounded-full bg-amber-400" role="progressbar" style="width: {{ $ratingPercentage }}%;" aria-valuenow="{{ $ratingPercentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                    <span class="text-end font-medium">{{ $ratingCount }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </details>
                            @endif
                        </div>
                    </div>

                    @if ($product['added_by'] == 'seller' && ($product['request_status'] == 0 || $product['request_status'] == 1))
                        <div class="flex shrink-0 flex-wrap items-start gap-2 xl:flex-col xl:items-stretch">
                            <button type="button" class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-rose-50 px-5 py-2.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-100 focus:outline-none focus:ring-4 focus:ring-rose-500/10 dark:border-rose-900/70 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20" data-open-reject-dialog>
                                {{ translate('reject') }}
                            </button>
                            @if ($product['request_status'] == 0)
                                <a href="{{ route('admin.products.approve-status', ['id' => $product['id']]) }}"
                                   class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-500/20">
                                    {{ translate('approve') }}
                                </a>
                            @endif
                        </div>
                    @endif
                    @if ($product['added_by'] == 'seller' && $product['request_status'] == 2)
                        <span class="inline-flex h-fit items-center rounded-full bg-rose-50 px-3 py-1.5 text-sm font-semibold text-rose-700 dark:bg-rose-500/10 dark:text-rose-300">
                            {{ translate('rejected') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="grid gap-4 border-t border-slate-100 bg-slate-50/60 p-5 dark:border-slate-700/70 dark:bg-slate-900/20 sm:grid-cols-2 sm:p-7">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-[#121d30]">
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ translate('total_sold') }}</p>
                    <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100">{{ $product['qtySum'] }}</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-[#121d30]">
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ translate('total_sold_amount') }}</p>
                    <p class="mt-2 text-2xl font-bold tracking-tight text-blue-700 dark:text-blue-300">
                        {{ setCurrencySymbol(amount: usdToDefaultCurrency(amount: ($product['priceSum'] * $product['qtySum']) - $product['discountSum'])) }}
                    </p>
                </article>
            </div>

            <div class="grid gap-5 border-t border-slate-100 p-5 dark:border-slate-700/70 sm:p-7 lg:grid-cols-2">
                <section class="rounded-2xl border border-slate-200 p-5 dark:border-slate-700">
                    <h3 class="mb-4 text-base font-semibold text-slate-900 dark:text-slate-100">{{ translate('general_information') }}</h3>
                    <dl class="divide-y divide-slate-100 dark:divide-slate-700/70">
                        <div class="flex items-start justify-between gap-4 py-3 first:pt-0">
                            <dt class="text-sm text-slate-500 dark:text-slate-400">{{ translate('brand') }}</dt>
                            <dd class="text-end text-sm font-medium text-slate-800 dark:text-slate-200">
                                {{ isset($product->brand) ? $product->brand->default_name : translate('brand_not_found') }}
                            </dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 py-3">
                            <dt class="text-sm text-slate-500 dark:text-slate-400">{{ translate('category') }}</dt>
                            <dd class="text-end text-sm font-medium text-slate-800 dark:text-slate-200">
                                {{ isset($product->category) ? $product->category->default_name : translate('category_not_found') }}
                            </dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 py-3">
                            <dt class="text-sm text-slate-500 dark:text-slate-400">{{ translate('product_type') }}</dt>
                            <dd class="text-end text-sm font-medium text-slate-800 dark:text-slate-200">{{ translate($product->product_type) }}</dd>
                        </div>
                        @if ($product->product_type == 'physical')
                            <div class="flex items-start justify-between gap-4 py-3">
                                <dt class="text-sm text-slate-500 dark:text-slate-400">{{ translate('current_Stock') }}</dt>
                                <dd class="text-end text-sm font-medium text-slate-800 dark:text-slate-200">{{ $product->current_stock }}</dd>
                            </div>
                        @endif
                        <div class="flex items-start justify-between gap-4 py-3 last:pb-0">
                            <dt class="text-sm text-slate-500 dark:text-slate-400">{{ translate('SKU') }}</dt>
                            <dd class="break-all text-end text-sm font-medium text-slate-800 dark:text-slate-200">{{ $product->code }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="rounded-2xl border border-slate-200 p-5 dark:border-slate-700">
                    <h3 class="mb-4 text-base font-semibold text-slate-900 dark:text-slate-100">{{ translate('price_information') }}</h3>
                    <dl class="divide-y divide-slate-100 dark:divide-slate-700/70">
                        <div class="flex items-start justify-between gap-4 py-3 first:pt-0">
                            <dt class="text-sm text-slate-500 dark:text-slate-400">{{ translate('purchase_price') }}</dt>
                            <dd class="text-end text-sm font-medium text-slate-800 dark:text-slate-200">
                                {{ setCurrencySymbol(amount: usdToDefaultCurrency(amount: $product->purchase_price), currencyCode: getCurrencyCode()) }}
                            </dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 py-3">
                            <dt class="text-sm text-slate-500 dark:text-slate-400">{{ translate('unit_price') }}</dt>
                            <dd class="text-end text-sm font-medium text-slate-800 dark:text-slate-200">
                                {{ setCurrencySymbol(amount: usdToDefaultCurrency(amount: $product->unit_price), currencyCode: getCurrencyCode()) }}
                            </dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 py-3">
                            <dt class="text-sm text-slate-500 dark:text-slate-400">{{ translate('tax') }}</dt>
                            <dd class="text-end text-sm font-medium text-slate-800 dark:text-slate-200">
                                @if ($product->tax_type == 'percent')
                                    {{ $product->tax }}% ({{ $product->tax_model }})
                                @else
                                    {{ setCurrencySymbol(amount: usdToDefaultCurrency(amount: $product->tax)) }} ({{ $product->tax_model }})
                                @endif
                            </dd>
                        </div>
                        @if ($product->product_type == 'physical')
                            <div class="flex items-start justify-between gap-4 py-3">
                                <dt class="text-sm text-slate-500 dark:text-slate-400">{{ translate('shipping_cost') }}</dt>
                                <dd class="text-end text-sm font-medium text-slate-800 dark:text-slate-200">
                                    {{ setCurrencySymbol(amount: usdToDefaultCurrency(amount: $product->shipping_cost)) }}
                                    @if ($product->multiply_qty == 1)
                                        ({{ translate('multiply_with_quantity') }})
                                    @endif
                                </dd>
                            </div>
                        @endif
                        @if ($product->discount > 0)
                            <div class="flex items-start justify-between gap-4 py-3 last:pb-0">
                                <dt class="text-sm text-slate-500 dark:text-slate-400">{{ translate('discount') }}</dt>
                                <dd class="text-end text-sm font-medium text-slate-800 dark:text-slate-200">
                                    @if ($product->discount_type == 'percent')
                                        {{ $product->discount }}%
                                    @else
                                        {{ setCurrencySymbol(amount: usdToDefaultCurrency(amount: $product->discount), currencyCode: getCurrencyCode()) }}
                                    @endif
                                </dd>
                            </div>
                        @endif
                    </dl>
                </section>

                @if (($product->product_type == 'physical' && count(json_decode($product->choice_options)) > 0) || count(json_decode($product->colors)) > 0)
                    <section class="rounded-2xl border border-slate-200 p-5 dark:border-slate-700 lg:col-span-2">
                        <h3 class="mb-4 text-base font-semibold text-slate-900 dark:text-slate-100">{{ translate('available_variations') }}</h3>
                        <div class="flex flex-wrap gap-3">
                            @if (json_decode($product->choice_options) != null)
                                @foreach (json_decode($product->choice_options) as $value)
                                    @if (array_filter($value->options) != null)
                                        <div class="rounded-xl bg-slate-50 px-4 py-3 dark:bg-slate-900/40">
                                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ translate($value->title) }}</p>
                                            <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200">
                                                {{ implode(', ', $value->options) }}
                                            </p>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                            @if ($productColors != null)
                                <div class="rounded-xl bg-slate-50 px-4 py-3 dark:bg-slate-900/40">
                                    <p class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ translate('color') }}</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200">{{ implode(', ', array_keys($productColors)) }}</p>
                                </div>
                            @endif
                        </div>
                    </section>
                @endif
            </div>
        </section>

        <section class="mt-6 overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.03] dark:border-slate-700/70 dark:bg-[#121d30] dark:shadow-black/10">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-5 py-5 dark:border-slate-700/70 dark:bg-slate-900/40 sm:px-7">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-slate-100">{{ translate('reviews') }}</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $product->reviews->whereNotNull('comment')->count() }} {{ translate('reviews') }}</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-start text-sm dark:divide-slate-700/70">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:bg-slate-900/40 dark:text-slate-400">
                    <tr>
                        <th scope="col" class="whitespace-nowrap px-5 py-4">{{ translate('SL') }}</th>
                        <th scope="col" class="whitespace-nowrap px-5 py-4">{{ translate('reviewer') }}</th>
                        <th scope="col" class="whitespace-nowrap px-5 py-4">{{ translate('rating') }}</th>
                        <th scope="col" class="min-w-64 px-5 py-4">{{ translate('review') }}</th>
                        <th scope="col" class="whitespace-nowrap px-5 py-4">{{ translate('date') }}</th>
                        <th scope="col" class="whitespace-nowrap px-5 py-4">{{ translate('action') }}</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/70">
                    @foreach ($reviews as $key => $review)
                        @if (isset($review->customer))
                            <tr class="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/30">
                                <td class="whitespace-nowrap px-5 py-4 text-slate-500 dark:text-slate-400">{{ $reviews->firstItem() + $key }}</td>
                                <td class="px-5 py-4">
                                    <a class="flex min-w-48 items-center gap-3" href="{{ route('admin.customer.view', [$review['customer_id']]) }}">
                                        <img class="size-10 rounded-full border border-slate-200 object-cover dark:border-slate-700"
                                             src="{{ getValidImage(path: 'storage/app/public/profile/'.$review->customer->image, type: 'backend-basic') }}"
                                             alt="{{ $review->customer['f_name'].' '.$review->customer['l_name'] }}">
                                        <span class="min-w-0">
                                            <span class="flex items-center gap-1.5 font-semibold text-slate-800 dark:text-slate-100">
                                                {{ $review->customer['f_name'].' '.$review->customer['l_name'] }}
                                                <svg viewBox="0 0 24 24" fill="currentColor" class="size-4 shrink-0 text-blue-500" title="Verified Customer" aria-label="Verified Customer">
                                                    <path d="M12 2.5 14.5 4l3-.2 1.1 2.8 2.5 1.6-.7 2.9.7 2.9-2.5 1.6-1.1 2.8-3-.2L12 21.5l-2.5-1.5-3 .2-1.1-2.8-2.5-1.6.7-2.9-.7-2.9 2.5-1.6 1.1-2.8 3 .2L12 2.5Zm-1.1 12.8 5-5-1.4-1.4-3.6 3.6-1.5-1.5L8 12.4l2.9 2.9Z"/>
                                                </svg>
                                            </span>
                                            <span class="mt-0.5 block truncate text-xs text-slate-500 dark:text-slate-400">{{ $review->customer->email ?? '' }}</span>
                                        </span>
                                    </a>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-300">
                                        <svg viewBox="0 0 24 24" fill="currentColor" class="size-4" aria-hidden="true">
                                            <path d="m12 2.8 2.85 5.78 6.38.93-4.62 4.5 1.09 6.36L12 17.36l-5.7 3 1.09-6.35-4.62-4.5 6.38-.93L12 2.8Z"/>
                                        </svg>
                                        {{ $review->rating }}
                                    </span>
                                </td>
                                <td class="max-w-md px-5 py-4 text-slate-700 dark:text-slate-300">
                                    @if ($review['comment'])
                                        <p class="whitespace-pre-line break-words">{{ $review['comment'] }}</p>
                                    @endif
                                    @if (json_decode($review->attachment))
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            @foreach (json_decode($review->attachment) as $img)
                                                <a class="size-14 overflow-hidden rounded-lg border border-slate-200 dark:border-slate-700"
                                                   href="{{ asset('storage/review/'.$img) }}"
                                                   data-lightbox="mygallery">
                                                    <img class="size-full object-cover"
                                                         src="{{ getValidImage(path: 'storage/app/public/review/'.$img, type: 'backend-basic') }}"
                                                         alt="{{ translate('review') }} {{ translate('attachment') }}">
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-500 dark:text-slate-400">
                                    {{ date('d M Y H:i:s', strtotime($review['updated_at'])) }}
                                </td>
                                <td class="px-5 py-4">
                                    <form action="{{ route('admin.reviews.status', [$review['id'], $review->status ? 0 : 1]) }}"
                                          method="get"
                                          id="reviews-status{{ $review['id'] }}-form">
                                        <label class="relative inline-flex cursor-pointer items-center">
                                            <input type="checkbox"
                                                   class="switcher_input toggle-switch-message peer sr-only"
                                                   name="status"
                                                   id="reviews-status{{ $review['id'] }}"
                                                   value="1"
                                                   {{ $review['status'] == 1 ? 'checked' : '' }}
                                                   data-modal-id="toggle-status-modal"
                                                   data-toggle-id="reviews-status{{ $review['id'] }}"
                                                   data-on-image="customer-reviews-on.png"
                                                   data-off-image="customer-reviews-off.png"
                                                   data-on-title="{{ translate('Want_to_Turn_ON_Customer_Reviews') }}"
                                                   data-off-title="{{ translate('Want_to_Turn_OFF_Customer_Reviews') }}"
                                                   data-on-message="<p>{{ translate('if_enabled_anyone_can_see_this_review_on_the_user_website_and_customer_app') }}</p>"
                                                   data-off-message="<p>{{ translate('if_disabled_this_review_will_be_hidden_from_the_user_website_and_customer_app') }}</p>">
                                            <span class="relative h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-blue-600 peer-focus-visible:ring-4 peer-focus-visible:ring-blue-500/20 after:absolute after:left-0.5 after:top-0.5 after:size-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:after:translate-x-5 dark:bg-slate-600 dark:peer-checked:bg-blue-500"></span>
                                        </label>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end border-t border-slate-100 px-5 py-4 dark:border-slate-700/70 sm:px-7">
                {{ $reviews->links() }}
            </div>

            @if (count($reviews) == 0)
                <div class="border-t border-slate-100 px-5 py-10 text-center dark:border-slate-700/70">
                    <img class="mx-auto mb-3 w-40" src="{{ asset('assets/back-end/svg/illustrations/sorry.svg') }}" alt="">
                    <p class="text-sm text-slate-500 dark:text-slate-400">{{ translate('no_data_to_show') }}</p>
                </div>
            @endif
        </section>
    </div>

    @if ($product['added_by'] == 'seller' && ($product['request_status'] == 0 || $product['request_status'] == 1))
        <dialog id="publishNoteModal"
                aria-labelledby="publish-note-title"
                class="m-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-lg border-0 bg-transparent p-0 text-slate-900 shadow-none backdrop:bg-slate-950/60 backdrop:backdrop-blur-sm">
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl shadow-slate-950/20 dark:border-slate-700 dark:bg-[#121d30]">
                <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-6 py-5 dark:border-slate-700">
                    <div>
                        <h2 id="publish-note-title" class="text-lg font-semibold text-slate-900 dark:text-slate-100">{{ translate('denied_note') }}</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ translate('note') }}</p>
                    </div>
                    <button type="button" data-close-reject-dialog class="inline-flex size-9 items-center justify-center rounded-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 focus:outline-none focus:ring-4 focus:ring-slate-500/10 dark:hover:bg-slate-800 dark:hover:text-slate-200" aria-label="{{ translate('close') }}">
                        <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true">
                            <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
                <form action="{{ route('admin.products.deny', ['id' => $product['id']]) }}" method="post">
                    @csrf
                    <div class="p-6">
                        <label for="denied-note" class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">{{ translate('denied_note') }}</label>
                        <textarea id="denied-note"
                                  class="min-h-32 w-full resize-y rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100 dark:placeholder:text-slate-500"
                                  name="denied_note"
                                  rows="4"></textarea>
                    </div>
                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 px-6 py-4 dark:border-slate-700 sm:flex-row sm:justify-end">
                        <button type="button" data-close-reject-dialog class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-500/10 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
                            {{ translate('close') }}
                        </button>
                        <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-700 focus:outline-none focus:ring-4 focus:ring-rose-500/20">
                            {{ translate('save_changes') }}
                        </button>
                    </div>
                </form>
            </div>
        </dialog>
    @endif
@endsection

@push('script')
    <script>
        const publishNoteDialog = document.getElementById('publishNoteModal');

        document.querySelector('[data-open-reject-dialog]')?.addEventListener('click', () => {
            publishNoteDialog?.showModal();
        });

        document.querySelectorAll('[data-close-reject-dialog]').forEach((button) => {
            button.addEventListener('click', () => publishNoteDialog?.close());
        });

        publishNoteDialog?.addEventListener('click', (event) => {
            if (event.target === publishNoteDialog) {
                publishNoteDialog.close();
            }
        });
    </script>
@endpush
