@extends('layouts.back-end.app')

@section('title', $product->name . ' ' . translate('barcode') . ' ' . date('Y/m/d'))

@push('css_or_js')
    <style>
        @page {
            size: A4;
            margin: 0;
        }
    </style>
@endpush

@section('content')
    <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-300">
                    <img src="{{ asset('assets/back-end/img/inhouse-product-list.png') }}" width="22" alt="">
                </span>
                <div>
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ translate('product') }}</p>
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                        {{ translate('generate_Barcode') }}
                    </h1>
                </div>
            </div>
        </div>

        <section class="mb-6 overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.03] dark:border-slate-700/70 dark:bg-[#121d30] dark:shadow-black/10">
            <div class="border-b border-slate-100 bg-slate-50/70 px-5 py-5 dark:border-slate-700/70 dark:bg-slate-900/40 sm:px-7">
                <div class="flex items-start gap-3">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">
                        <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true">
                            <path d="M4 5v14m3-14v14m3-14v14m5-14v14m2-14v14m3-14v14" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-base font-semibold text-slate-900 dark:text-slate-100">
                            {{ translate('generate_barcode') }}
                        </h2>
                        <p class="mt-1 text-sm leading-6 text-slate-500 dark:text-slate-400">
                            {{ Str::limit($product->name, 20) }}
                        </p>
                    </div>
                </div>
            </div>

            <form action="{{ url()->current() }}" method="GET" class="p-5 sm:p-7">
                <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1.4fr)] lg:items-end">
                    <div class="min-w-0">
                        <label for="product-code" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            {{ translate('code') }}
                        </label>
                        <div class="flex min-h-11 items-center rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 text-sm text-slate-700 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-200">
                            @if ($product->code)
                                <span id="product-code" class="break-all font-mono">{{ $product->code }}</span>
                            @else
                                <a
                                    id="product-code"
                                    href="{{ route('admin.products.edit', [$product['id']]) }}"
                                    class="font-medium text-blue-600 underline decoration-blue-200 underline-offset-4 hover:text-blue-700 dark:text-blue-300 dark:decoration-blue-500/40 dark:hover:text-blue-200"
                                >
                                    {{ translate('update_your_product_code') }}
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="min-w-0">
                        <div class="flex items-center gap-2 mb-2">
                            <label for="limit" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                                {{ translate('quantity') }}
                            </label>
                            <p class="text-xs leading-5 text-rose-600 dark:text-rose-400">
                                ({{ translate('maximum_quantity_270') }})
                            </p>
                        </div>
                        <input
                            id="limit"
                            class="min-h-11 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-blue-400 dark:focus:ring-blue-400/10"
                            type="number"
                            name="limit"
                            min="1"
                            value="{{ request('limit') ?? 4 }}"
                        >
                    </div>

                    <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap lg:justify-end">
                        <button
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20"
                            type="submit"
                        >
                            <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                <path d="M4 5v14m3-14v14m3-14v14m5-14v14m2-14v14m3-14v14" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                            </svg>
                            {{ translate('generate_barcode') }}
                        </button>
                        <a
                            href="{{ route('admin.products.barcode', [$product['id']]) }}"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-200 dark:hover:bg-slate-800"
                        >
                            <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                <path d="M4 7v5h5M5.5 16a8 8 0 1 0-.8-7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            {{ translate('reset') }}
                        </a>
                        <button
                            type="button"
                            id="print_bar"
                            data-value="print-area"
                            class="action-print-invoice inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-100 focus:outline-none focus:ring-4 focus:ring-blue-500/10 dark:border-blue-400/20 dark:bg-blue-500/10 dark:text-blue-300 dark:hover:bg-blue-500/20"
                        >
                            <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                <path d="M7 8V4h10v4M7 17H5a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2m-10-4h10v7H7v-7Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M17 11h.01" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                            </svg>
                            {{ translate('print') }}
                        </button>
                    </div>
                </div>
            </form>
        </section>

        <div class="mb-5 flex gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-900 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-200 min-[800px]:hidden">
            <svg viewBox="0 0 24 24" fill="none" class="mt-0.5 size-5 shrink-0 text-amber-600 dark:text-amber-300" aria-hidden="true">
                <path d="M12 8v4m0 4h.01M10.3 4.9 2.9 18a2 2 0 0 0 1.7 3h14.8a2 2 0 0 0 1.7-3L13.7 4.9a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <p class="text-sm leading-6">
                {{ translate('this_page_is_for_A4_size_page_printer_so_it_will_not_be_visible_in_smaller_devices.') }}
            </p>
        </div>

        <div id="print-area" class="hidden space-y-5 pb-8 min-[800px]:block print:block print:space-y-0 print:pb-0">
            @foreach ($barcodes as $key => $array)
                <div class="mx-auto grid w-full max-w-[8.25in] grid-cols-1 gap-2 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm dark:border-slate-700/70 dark:bg-[#121d30] dark:shadow-black/10 sm:grid-cols-2 lg:grid-cols-3 print:flex print:break-after-page print:flex-wrap print:gap-x-[5px] print:gap-y-[8px] print:rounded-none print:border-0 print:p-[0.1in_0_0_0.1in] print:shadow-none">
                    @for ($i = 0; $i < count($array); $i++)
                        <div class="flex min-w-0 flex-col items-center gap-2.5 overflow-hidden rounded-xl border border-dashed border-slate-200 bg-slate-50 p-4 text-center text-xs uppercase text-slate-900 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100 print:ml-[0.079in] print:mb-0 print:h-[1.535in] print:w-[2.48in] print:shrink-0 print:gap-[10px] print:rounded-none print:border-slate-300 print:bg-white print:px-[14px] print:py-[10px] print:text-slate-900">
                            <span class="block text-sm font-bold leading-[14px]">
                                {{ getWebConfig(name: 'company_name') }}
                            </span>
                            <span class="block max-w-full truncate leading-[14px]">
                                {{ Str::limit($product->name, 20) }}
                            </span>
                            <div class="block leading-[14px]">
                                {{ setCurrencySymbol(amount: usdToDefaultCurrency(amount: $product->unit_price), currencyCode: getCurrencyCode()) }}
                            </div>

                            @if ($product->code !== null)
                                <div class="flex w-full justify-center leading-[14px]">
                                    {!! DNS1D::getBarcodeHTML($product->code, 'C128') !!}
                                </div>
                                <div class="block font-bold leading-[14px]">
                                    {{ translate('code') }} : {{ $product->code }}
                                </div>
                            @else
                                <p class="text-rose-600 dark:text-rose-400 print:text-slate-900">
                                    {{ translate('please_update_product_code') }}
                                </p>
                            @endif
                        </div>
                    @endfor
                </div>
            @endforeach
        </div>
    </div>
@endsection
