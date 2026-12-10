@extends('layouts.back-end.app')

@section('title', translate('product_Add'))

@push('css_or_js')
    <link href="{{ asset('assets/back-end/css/tags-input.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/select2/css/select2.min.css') }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $inputClass = 'w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-blue-400';
        $labelClass = 'mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300';
        $cardClass = 'overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.03] dark:border-slate-700/70 dark:bg-[#121d30]';
        $cardHeaderClass = 'border-b border-slate-100 bg-slate-50/70 px-5 py-4 dark:border-slate-700/70 dark:bg-slate-900/40 sm:px-7';
        $cardBodyClass = 'p-5 sm:p-7';
    @endphp

    <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="flex size-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-300">
                    <img src="{{ asset('assets/back-end/img/inhouse-product-list.png') }}" width="22" alt="">
                </span>
                <div>
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ translate('product') }}</p>
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                        {{ translate('add_New_Product') }}
                    </h1>
                </div>
            </div>
        </div>

        <form class="product-form text-start" action="{{ route('admin.products.store') }}" method="POST"
              enctype="multipart/form-data" id="product_form">
            @csrf

            <section class="{{ $cardClass }}">
                <div class="border-b border-slate-100 px-5 pt-5 dark:border-slate-700/70 sm:px-7">
                    <nav class="flex w-fit max-w-full gap-1 overflow-x-auto" aria-label="Product language">
                        @foreach ($languages as $lang)
                            <button type="button"
                                    class="form-system-language-tab cursor-pointer whitespace-nowrap border-b-2 px-4 py-3 text-sm font-semibold transition {{ $lang == $defaultLanguage ? 'border-blue-600 text-blue-700 dark:border-blue-400 dark:text-blue-300' : 'border-transparent text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200' }}"
                                    id="{{ $lang }}-link"
                                    aria-selected="{{ $lang == $defaultLanguage ? 'true' : 'false' }}">
                                {{ getLanguageName($lang) . '(' . strtoupper($lang) . ')' }}
                            </button>
                        @endforeach
                    </nav>
                </div>

                <div class="{{ $cardBodyClass }}">
                    @foreach ($languages as $lang)
                        <div class="{{ $lang != $defaultLanguage ? 'hidden' : '' }} form-system-language-form"
                             id="{{ $lang }}-form" {{ $lang != $defaultLanguage ? 'hidden' : '' }}>
                            <div>
                                <label class="{{ $labelClass }}" for="{{ $lang }}_name">
                                    {{ translate('product_name') }} ({{ strtoupper($lang) }})
                                </label>
                                <input type="text" {{ $lang == $defaultLanguage ? 'required' : '' }} name="name[]"
                                       id="{{ $lang }}_name" class="{{ $inputClass }}" placeholder="New Product">
                            </div>
                            <input type="hidden" name="lang[]" value="{{ $lang }}">

                            <div class="mt-5">
                                <label class="{{ $labelClass }}" for="{{ $lang }}_description">
                                    {{ translate('description') }} ({{ strtoupper($lang) }})
                                </label>
                                <textarea name="description[]" id="{{ $lang }}_description"
                                          class="textarea editor-textarea {{ $inputClass }}">{{ old('details') }}</textarea>
                            </div>
                        </div>
                    @endforeach

                    <div class="mt-5">
                        <label for="key_features" class="{{ $labelClass }}">Short Description</label>
                        <textarea name="key_features" id="key_features"
                                  class="textarea editor-textarea {{ $inputClass }}">{{ old('key_features') }}</textarea>
                    </div>
                </div>
            </section>

            <section class="rest-part {{ $cardClass }} mt-6">
                <div class="{{ $cardHeaderClass }}">
                    <h2 class="text-base font-semibold text-slate-900 dark:text-slate-100">{{ translate('general_setup') }}</h2>
                </div>
                <div class="{{ $cardBodyClass }}">
                    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                        <div class="hidden">
                            <label class="{{ $labelClass }}">{{ translate('purchase_price') }} ({{ getCurrencySymbol(currencyCode: getCurrencyCode()) }})</label>
                            <input type="number" min="0" step="0.01" placeholder="{{ translate('purchase_price') }}"
                                   value="{{ old('purchase_price') }}" name="purchase_price" class="{{ $inputClass }}" required>
                        </div>

                        <div>
                            <label for="category_id" class="{{ $labelClass }}">{{ translate('category') }}</label>
                            <select id="category_id" class="js-select2-custom action-get-request-onchange {{ $inputClass }}"
                                    name="category_id"
                                    data-url-prefix="{{ url('/admin/products/get-categories?parent_id=') }}"
                                    data-element-id="sub-category-select"
                                    data-element-type="select" required>
                                <option value="{{ old('category_id') }}" selected disabled>{{ translate('select_category') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category['id'] }}" {{ old('name') == $category['id'] ? 'selected' : '' }}>
                                        {{ $category['defaultName'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="sub-category-select" class="{{ $labelClass }}">{{ translate('sub_Category') }}</label>
                            <select class="js-select2-custom action-get-request-onchange {{ $inputClass }}" name="sub_category_id"
                                    id="sub-category-select"
                                    data-url-prefix="{{ url('/admin/products/get-categories?parent_id=') }}"
                                    data-element-id="sub-sub-category-select"
                                    data-element-type="select">
                                <option value="{{ null }}" selected disabled>{{ translate('select_Sub_Category') }}</option>
                            </select>
                        </div>

                        <div>
                            <label for="sub-sub-category-select" class="{{ $labelClass }}">{{ translate('sub_Sub_Category') }}</label>
                            <select class="js-select2-custom {{ $inputClass }}" name="sub_sub_category_id" id="sub-sub-category-select">
                                <option value="{{ null }}" selected disabled>{{ translate('select_Sub_Sub_Category') }}</option>
                            </select>
                        </div>

                        @if($brandSetting)
                            <div>
                                <label for="brand_id" class="{{ $labelClass }}">{{ translate('brand') }}</label>
                                <select id="brand_id" class="js-select2-custom {{ $inputClass }}" name="brand_id" required>
                                    <option value="{{ null }}" selected disabled>{{ translate('select_Brand') }}</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand['id'] }}">{{ $brand['defaultName'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div>
                            <label for="product_type" class="{{ $labelClass }}">{{ translate('product_type') }}</label>
                            <select name="product_type" id="product_type" class="{{ $inputClass }}" required>
                                <option value="physical" selected>{{ translate('physical') }}</option>
                                @if($digitalProductSetting)
                                    <option value="digital">{{ translate('digital') }}</option>
                                @endif
                            </select>
                        </div>

                        <div id="digital_product_type_show">
                            <label for="digital_product_type" class="{{ $labelClass }}">{{ translate('delivery_type') }}</label>
                            <select name="digital_product_type" id="digital_product_type" class="{{ $inputClass }}" required>
                                <option value="{{ old('category_id') }}" selected disabled>---{{ translate('select') }}---</option>
                                <option value="ready_after_sell">{{ translate('ready_After_Sell') }}</option>
                                <option value="ready_product">{{ translate('ready_Product') }}</option>
                            </select>
                        </div>

                        <div id="digital_file_ready_show">
                            <label for="inputGroupFile01" class="{{ $labelClass }}">{{ translate('upload_file') }}</label>
                            <input type="file" class="{{ $inputClass }}" name="digital_file_ready" id="digital_file_ready"
                                   accept=".jpg,.jpeg,.png,.gif,.zip,.pdf">
                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">{{ translate('file_type') }}: jpg, jpeg, png, gif, zip, pdf</p>
                        </div>

                        <div>
                            <div class="mb-2 flex items-center justify-between gap-2">
                                <label for="generate_number" class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ translate('product_SKU') }}</label>
                                <button type="button" class="action-onclick-generate-number text-sm font-semibold text-blue-600 cursor-pointer dark:text-blue-300" data-input="#generate_number">
                                    {{ translate('generate_code') }}
                                </button>
                            </div>
                            <input type="text" minlength="6" id="generate_number" name="code"
                                   class="{{ $inputClass }}" value="{{ old('code') }}"
                                   placeholder="{{ translate('code') }}" required>
                        </div>

                        <div class="physical_product_show">
                            <label for="unit" class="{{ $labelClass }}">{{ translate('unit') }}</label>
                            <select id="unit" class="js-example-basic-multiple {{ $inputClass }}" name="unit">
                                @foreach (units() as $unit)
                                    <option value="{{ $unit }}" {{ old('unit') == $unit ? 'selected' : '' }}>{{ $unit }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2 xl:col-span-3">
                            <label for="product-tags" class="{{ $labelClass }}">{{ translate('search_tags') }}</label>
                            <input id="product-tags" type="text" class="{{ $inputClass }}" placeholder="{{ translate('enter_tag') }}"
                                   name="tags" data-role="tagsinput">
                        </div>
                    </div>
                </div>
            </section>

            <section class="rest-part {{ $cardClass }} mt-6">
                <div class="{{ $cardHeaderClass }}">
                    <h2 class="text-base font-semibold text-slate-900 dark:text-slate-100">{{ translate('pricing_&_others') }}</h2>
                </div>
                <div class="{{ $cardBodyClass }}">
                    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                        <div>
                            <label for="purchase_price" class="{{ $labelClass }}">{{ translate('purchase_price') }} ({{ getCurrencySymbol(currencyCode: getCurrencyCode()) }})</label>
                            <input id="purchase_price" type="number" min="0" step="0.01"
                                   placeholder="{{ translate('purchase_price') }}" name="purchase_price"
                                   value="{{ old('purchase_price') }}" class="{{ $inputClass }}" required>
                        </div>

                        <div>
                            <label for="unit_price" class="{{ $labelClass }}">{{ translate('unit_price') }} ({{ getCurrencySymbol(currencyCode: getCurrencyCode()) }})</label>
                            <input id="unit_price" type="number" min="0" step="0.01"
                                   placeholder="{{ translate('unit_price') }}" name="unit_price"
                                   value="{{ old('unit_price') }}" class="{{ $inputClass }}" required>
                        </div>

                        <div id="minimum_order_qty">
                            <label for="minimum_order_qty_input" class="{{ $labelClass }}">{{ translate('minimum_order_qty') }}</label>
                            <input id="minimum_order_qty_input" type="number" min="1" value="1" step="1"
                                   placeholder="{{ translate('minimum_order_quantity') }}" name="minimum_order_qty"
                                   class="{{ $inputClass }}" required>
                        </div>

                        <div class="physical_product_show" id="quantity">
                            <label for="current_stock" class="{{ $labelClass }}">{{ translate('current_stock_qty') }}</label>
                            <input type="number" min="0" value="0" step="1"
                                   placeholder="{{ translate('quantity') }}" name="current_stock" id="current_stock"
                                   class="{{ $inputClass }}" required>
                        </div>

                        <div>
                            <label for="discount_type" class="{{ $labelClass }}">{{ translate('discount_Type') }}</label>
                            <select class="{{ $inputClass }}" name="discount_type" id="discount_type">
                                <option value="flat">{{ translate('flat') }}</option>
                                <option value="percent">{{ translate('percent') }}</option>
                            </select>
                        </div>

                        <div>
                            <label for="discount" class="{{ $labelClass }}">{{ translate('discount_amount') }} <span class="discount_amount_symbol">({{ getCurrencySymbol(currencyCode: getCurrencyCode()) }})</span></label>
                            <input type="number" min="0" value="0" step="0.01"
                                   placeholder="{{ translate('ex: 5') }}" name="discount" id="discount"
                                   class="{{ $inputClass }}" required>
                        </div>

                        <div>
                            <label for="tax" class="{{ $labelClass }}">{{ translate('tax_amount') }} (%)</label>
                            <input type="number" min="0" step="0.01"
                                   placeholder="{{ translate('ex: 5') }}" name="tax" id="tax"
                                   value="{{ old('tax') ?? 0 }}" class="{{ $inputClass }}">
                            <input name="tax_type" value="percent" type="hidden">
                        </div>

                        <div>
                            <label for="tax_model" class="{{ $labelClass }}">{{ translate('tax_calculation') }}</label>
                            <select name="tax_model" id="tax_model" class="{{ $inputClass }}" required>
                                <option value="include">{{ translate('include_with_product') }}</option>
                                <option value="exclude">{{ translate('exclude_with_product') }}</option>
                            </select>
                        </div>

                        <div class="physical_product_show" id="shipping_cost">
                            <label for="shipping_cost_input" class="{{ $labelClass }}">{{ translate('shipping_cost') }} ({{ getCurrencySymbol(currencyCode: getCurrencyCode()) }})</label>
                            <input id="shipping_cost_input" type="number" min="0" value="0" step="1"
                                   placeholder="{{ translate('shipping_cost') }}" name="shipping_cost"
                                   class="{{ $inputClass }}" required>
                        </div>

                        <div class="physical_product_show" id="shipping_cost_multy">
                            <label for="multiply_qty" class="{{ $labelClass }}">{{ translate('shipping_cost_multiply_with_quantity') }}</label>
                            <div class="flex h-[42px] items-center rounded-xl border border-slate-200 px-3.5 dark:border-slate-700">
                                <label class="relative inline-flex cursor-pointer items-center">
                                    <input type="checkbox" class="switcher_input peer sr-only" id="multiply_qty" name="multiply_qty">
                                    <span class="relative h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-blue-600 peer-focus-visible:ring-4 peer-focus-visible:ring-blue-500/20 after:absolute after:left-0.5 after:top-0.5 after:size-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:after:translate-x-5 dark:bg-slate-600 dark:peer-checked:bg-blue-500"></span>
                                </label>
                            </div>
                        </div>

                        <div id="loyalty_point">
                            <label for="loyalty_point_input" class="{{ $labelClass }}">loyalty point ({{ getCurrencySymbol(currencyCode: getCurrencyCode()) }})</label>
                            <input id="loyalty_point_input" type="number" min="0" value="0" step="1"
                                   placeholder="{{ translate('loyalty point ') }}" name="loyalty_point"
                                   class="{{ $inputClass }}" required>
                        </div>
                    </div>
                </div>
            </section>

            <section class="rest-part physical_product_show {{ $cardClass }} relative z-20 !overflow-visible mt-3">
                <div id="variation-picker-backdrop" class="fixed inset-0 z-[60] hidden bg-transparent"></div>
                <div class="{{ $cardHeaderClass }}">
                    <div class="flex items-center gap-2.5">
                        <i class="tio-user-big text-lg text-slate-500 dark:text-slate-400" aria-hidden="true"></i>
                        <h2 class="text-base font-semibold text-slate-900 dark:text-slate-100">{{ translate('product_variation_setup') }}</h2>
                    </div>
                </div>
                <div class="{{ $cardBodyClass }}">
                    <div class="grid items-end gap-5 md:grid-cols-2">
                        <div>
                            <div class="mb-3 flex items-center gap-3">
                                <label for="color-picker-trigger" class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                    {{ translate('select_colors') }} :
                                </label>
                                <label class="relative inline-flex cursor-pointer items-center">
                                    <input type="checkbox" class="switcher_input peer sr-only" id="product-color-switcher"
                                           value="{{ old('colors_active') }}" name="colors_active">
                                    <span class="relative h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-blue-600 peer-focus-visible:ring-4 peer-focus-visible:ring-blue-500/20 after:absolute after:left-0.5 after:top-0.5 after:size-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:after:translate-x-5 dark:bg-slate-600 dark:peer-checked:bg-blue-500"></span>
                                </label>
                            </div>
                            <div id="color-picker" class="variation-picker relative z-[70] hidden" data-picker="color">
                                <button type="button" id="color-picker-trigger" role="combobox" disabled
                                        aria-haspopup="listbox" aria-controls="color-picker-options"
                                        aria-expanded="false" aria-label="{{ translate('select_colors') }}"
                                        class="{{ $inputClass }} flex h-12 items-center justify-between gap-3 !py-1.5 text-left">
                                    <span id="color-picker-selected" class="flex min-w-0 flex-1 items-center gap-1.5 overflow-x-auto whitespace-nowrap pr-1">
                                        <span id="color-picker-placeholder" class="text-slate-400 dark:text-slate-500">{{ translate('select_colors') }}</span>
                                        <span id="color-picker-selections" class="flex items-center gap-1.5"></span>
                                    </span>
                                    <svg class="size-4 shrink-0 text-slate-400 transition-transform" id="color-picker-chevron"
                                         viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <div id="color-picker-dropdown"
                                     class="absolute left-0 right-0 top-full z-50 mt-2 hidden overflow-hidden rounded-2xl border border-slate-200 bg-white/95 shadow-2xl shadow-slate-900/15 backdrop-blur-xl dark:border-slate-700 dark:bg-slate-900/95 dark:shadow-black/40">
                                    <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3 dark:border-slate-700">
                                        <span class="text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">{{ translate('select_colors') }}</span>
                                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-500 dark:bg-slate-800 dark:text-slate-400">{{ count($colors) }}</span>
                                    </div>
                                    <div id="color-picker-options" role="listbox" aria-label="{{ translate('select_colors') }}" aria-multiselectable="true"
                                         class="grid max-h-72 grid-cols-2 gap-1.5 overflow-y-auto p-2 sm:grid-cols-3">
                                        @foreach ($colors as $color)
                                            <button type="button" role="option" aria-selected="false"
                                                    data-value="{{ $color->code }}"
                                                    class="variation-picker-option group flex min-w-0 items-center gap-2 rounded-xl border border-transparent px-2.5 py-2 text-left text-xs font-medium text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 dark:text-slate-200 dark:hover:border-blue-400/30 dark:hover:bg-blue-500/10">
                                                <span class="size-4 shrink-0 rounded-full border border-slate-300 shadow-sm dark:border-slate-600"
                                                      style="background-color: {{ $color->code }}"></span>
                                                <span class="min-w-0 flex-1 truncate">{{ $color['name'] }}</span>
                                                <span class="variation-picker-check hidden size-4 shrink-0 items-center justify-center rounded-full bg-blue-600 text-white dark:bg-blue-500">
                                                    <svg class="size-3" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                                        <path d="m3.5 8 3 3 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <select class="hidden" name="colors[]" multiple="multiple" id="colors-selector" disabled>
                                @foreach ($colors as $color)
                                    <option value="{{ $color->code }}">{{ $color['name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="attribute-picker-trigger" class="{{ $labelClass }}">{{ translate('select_attributes') }} :</label>
                            <div id="attribute-picker" class="variation-picker relative z-[70]" data-picker="attribute">
                                <button type="button" id="attribute-picker-trigger" role="combobox"
                                        aria-haspopup="listbox" aria-controls="attribute-picker-options"
                                        aria-expanded="false" aria-label="{{ translate('select_attributes') }}"
                                        class="{{ $inputClass }} flex h-12 items-center justify-between gap-3 !py-1.5 text-left">
                                    <span id="attribute-picker-selected" class="flex min-w-0 flex-1 items-center gap-1.5 overflow-x-auto whitespace-nowrap pr-1">
                                        <span id="attribute-picker-placeholder" class="text-slate-400 dark:text-slate-500">{{ translate('select_attributes') }}</span>
                                        <span id="attribute-picker-selections" class="flex items-center gap-1.5"></span>
                                    </span>
                                    <svg class="size-4 shrink-0 text-slate-400 transition-transform" id="attribute-picker-chevron"
                                         viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <div id="attribute-picker-dropdown"
                                     class="absolute left-0 right-0 top-full z-50 mt-2 hidden overflow-hidden rounded-2xl border border-slate-200 bg-white/95 shadow-2xl shadow-slate-900/15 backdrop-blur-xl dark:border-slate-700 dark:bg-slate-900/95 dark:shadow-black/40">
                                    <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3 dark:border-slate-700">
                                        <span class="text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">{{ translate('select_attributes') }}</span>
                                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-500 dark:bg-slate-800 dark:text-slate-400">{{ count($attributes) }}</span>
                                    </div>
                                    <div id="attribute-picker-options" role="listbox" aria-label="{{ translate('select_attributes') }}" aria-multiselectable="true"
                                         class="grid max-h-72 grid-cols-2 gap-1.5 overflow-y-auto p-2 sm:grid-cols-3">
                                        @foreach ($attributes as $a)
                                            <button type="button" role="option" aria-selected="false"
                                                    data-value="{{ $a['id'] }}"
                                                    class="variation-picker-option group flex min-w-0 items-center gap-2 rounded-xl border border-transparent px-2.5 py-2 text-left text-xs font-medium text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 dark:text-slate-200 dark:hover:border-blue-400/30 dark:hover:bg-blue-500/10">
                                                <span class="min-w-0 flex-1 truncate">{{ $a['name'] }}</span>
                                                <span class="variation-picker-check hidden size-4 shrink-0 items-center justify-center rounded-full bg-blue-600 text-white dark:bg-blue-500">
                                                    <svg class="size-3" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                                        <path d="m3.5 8 3 3 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <select class="hidden" name="choice_attributes[]" id="choice_attributes" multiple="multiple">
                                @foreach ($attributes as $a)
                                    <option value="{{ $a['id'] }}">{{ $a['name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <div class="customer_choice_options mt-2 grid gap-4 md:grid-cols-2" id="customer_choice_options"></div>
                            <div class="sku_combination mt-3" id="sku_combination"></div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="rest-part mt-3 grid gap-2 md:grid-cols-12">
                <section class="{{ $cardClass }} md:col-span-3">
                    <div class="{{ $cardBodyClass }}">
                        <div class="mb-3 flex items-start justify-between gap-2">
                            <div class="flex min-w-0 flex-wrap items-center gap-2">
                                <label for="product_thumbnail_input" class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                    {{ translate('product_thumbnail') }}
                                </label>
                                <span class="rounded-full bg-blue-50 px-2 py-0.5 text-xs font-semibold text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">
                                    {{ THEME_RATIO[theme_root_path()]['Product Image'] }}
                                </span>
                            </div>
                            <img src="{{ asset('assets/back-end/img/info-circle.svg') }}"
                                 class="size-4 shrink-0 dark:invert" alt=""
                                 title="{{ translate('add_your_product’s_thumbnail_in') }} JPG, PNG or JPEG {{ translate('format_within') }} 2MB">
                        </div>

                        <div class="custom_upload_input relative flex aspect-square min-h-52 items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900/40">
                            <input type="file" name="image"
                                   class="custom-upload-input-file action-upload-color-image absolute inset-0 z-20 size-full cursor-pointer opacity-0"
                                   id="product_thumbnail_input" data-imgpreview="pre_img_viewer"
                                   accept=".jpg,.webp,.png,.jpeg,.gif,.bmp,.tif,.tiff,image/*">
                            <span class="delete_file_input absolute right-3 top-3 z-30 hidden rounded-lg bg-rose-600 p-2 text-white">
                                <i class="tio-delete"></i>
                            </span>
                            <img id="pre_img_viewer" class="z-10 hidden size-full object-cover" src="" alt="">
                            <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center gap-3 text-slate-400">
                                <img alt="" class="size-16 opacity-80"
                                     src="{{ asset('assets/back-end/img/icons/product-upload-icon.svg') }}">
                                <span class="text-sm font-semibold">{{ translate('Upload_Image') }}</span>
                            </div>
                        </div>
                        <p class="mt-2 text-xs leading-5 text-slate-500 dark:text-slate-400">
                            {{ translate('image_format') }}: Jpg, png, jpeg, webp<br>
                            {{ translate('image_size') }}: {{ translate('max') }} 2 MB
                        </p>
                    </div>
                </section>

                <section class="color_image_column {{ $cardClass }} hidden md:col-span-9">
                    <div class="{{ $cardBodyClass }}">
                        <div class="mb-2 flex items-start justify-between gap-2">
                            <div class="flex min-w-0 flex-wrap items-center gap-2">
                                <label class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ translate('colour_wise_product_image') }}</label>
                                <span class="rounded-full bg-blue-50 px-2 py-0.5 text-xs font-semibold text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">
                                    {{ THEME_RATIO[theme_root_path()]['Product Image'] }}
                                </span>
                            </div>
                            <img src="{{ asset('assets/back-end/img/info-circle.svg') }}"
                                 class="size-4 shrink-0 dark:invert" alt=""
                                 title="{{ translate('add_color-wise_product_images_here') }}.">
                        </div>
                        <p class="mb-3 text-xs leading-5 text-slate-500 dark:text-slate-400">
                            {{ translate('must_upload_colour_wise_images_first._Colour_is_shown_in_the_image_section_top_right') }}.
                        </p>
                        <div id="color-wise-image-section" class="grid gap-2 sm:grid-cols-2 md:grid-cols-3"></div>
                    </div>
                </section>

                <section class="additional_image_column {{ $cardClass }} md:col-span-9">
                    <div class="{{ $cardBodyClass }}">
                        <div class="mb-2 flex items-start justify-between gap-2">
                            <div class="flex min-w-0 flex-wrap items-center gap-2">
                                <label class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ translate('upload_additional_image') }}</label>
                                <span class="rounded-full bg-blue-50 px-2 py-0.5 text-xs font-semibold text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">
                                    {{ THEME_RATIO[theme_root_path()]['Product Image'] }}
                                </span>
                            </div>
                            <img src="{{ asset('assets/back-end/img/info-circle.svg') }}"
                                 class="size-4 shrink-0 dark:invert" alt=""
                                 title="{{ translate('upload_any_additional_images_for_this_product_from_here') }}.">
                        </div>
                        <p class="mb-3 text-xs leading-5 text-slate-500 dark:text-slate-400">{{ translate('upload_additional_product_images') }}</p>

                        <div id="additional_Image_Section" class="grid gap-2 sm:grid-cols-2 md:grid-cols-3">
                            <div class="custom_upload_input relative flex aspect-square items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900/40">
                                <input type="file" name="images[]" class="custom-upload-input-file action-add-more-image absolute inset-0 z-20 size-full cursor-pointer opacity-0"
                                       data-index="1" data-imgpreview="additional_Image_1"
                                       accept=".jpg,.png,.webp,.jpeg,.gif,.bmp,.tif,.tiff,image/*"
                                       data-target-section="#additional_Image_Section">
                                <span class="delete_file_input absolute right-3 top-3 z-30 hidden rounded-lg bg-rose-600 p-2 text-white">
                                    <i class="tio-delete"></i>
                                </span>
                                <img id="additional_Image_1" class="z-10 hidden size-full object-cover" src="" alt="">
                                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center gap-3 text-slate-400">
                                    <img alt="" class="size-14 opacity-80"
                                         src="{{ asset('assets/back-end/img/icons/product-upload-icon.svg') }}">
                                    <span class="text-sm font-semibold">{{ translate('Upload_Image') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <section class="rest-part {{ $cardClass }} mt-6">
                <div class="{{ $cardHeaderClass }}">
                    <h2 class="text-base font-semibold text-slate-900 dark:text-slate-100">{{ translate('product_video') }}</h2>
                </div>
                <div class="{{ $cardBodyClass }}">
                    <label for="video_link" class="{{ $labelClass }}">
                        {{ translate('youtube_video_link') }}
                        <span class="text-slate-500 dark:text-slate-400">({{ translate('optional_please_provide_embed_link_not_direct_link') }})</span>
                    </label>
                    <input id="video_link" type="text" name="video_link"
                           placeholder="{{ translate('ex') }} : https://www.youtube.com/embed/5R06LRdUCSE"
                           class="{{ $inputClass }}">
                </div>
            </section>

            <section class="rest-part {{ $cardClass }} mt-6">
                <div class="{{ $cardHeaderClass }}">
                    <h2 class="text-base font-semibold text-slate-900 dark:text-slate-100">{{ translate('seo_section') }}</h2>
                </div>
                <div class="{{ $cardBodyClass }}">
                    <div class="grid gap-6 md:grid-cols-12">
                        <div class="md:col-span-8 space-y-5">
                            <div>
                                <label for="meta_title" class="{{ $labelClass }}">{{ translate('meta_Title') }}</label>
                                <input id="meta_title" type="text" name="meta_title"
                                       placeholder="{{ translate('meta_Title') }}" class="{{ $inputClass }}">
                            </div>
                            <div>
                                <label for="meta_description" class="{{ $labelClass }}">{{ translate('meta_Description') }}</label>
                                <textarea id="meta_description" rows="4" name="meta_description"
                                          class="{{ $inputClass }}"></textarea>
                            </div>
                        </div>

                        <div class="md:col-span-4">
                            <label for="meta_image_input" class="{{ $labelClass }}">{{ translate('meta_Image') }}</label>
                            <div class="custom_upload_input relative flex aspect-square min-h-52 items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900/40">
                                <input id="meta_image_input" type="file" name="meta_image"
                                       class="custom-upload-input-file meta-img action-upload-color-image absolute inset-0 z-20 size-full cursor-pointer opacity-0"
                                       data-imgpreview="pre_meta_image_viewer"
                                       accept=".jpg,.webp,.png,.jpeg,.gif,.bmp,.tif,.tiff|image/*">
                                <span class="delete_file_input absolute right-3 top-3 z-30 hidden rounded-lg bg-rose-600 p-2 text-white">
                                    <i class="tio-delete"></i>
                                </span>
                                <img id="pre_meta_image_viewer" class="z-10 hidden size-full object-cover"
                                     alt="" src="">
                                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center gap-3 text-slate-400">
                                    <img alt="" class="size-16 opacity-80"
                                         src="{{ asset('assets/back-end/img/icons/product-upload-icon.svg') }}">
                                    <span class="text-sm font-semibold">{{ translate('Upload_Image') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="mt-6 flex flex-wrap justify-end gap-3">
                <button type="reset"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-200 dark:hover:bg-slate-800">
                    {{ translate('reset') }}
                </button>
                <button type="submit"
                        class="product-add-requirements-check inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20">
                    {{ translate('submit') }}
                </button>
            </div>
        </form>
    </div>

    <span id="route-admin-products-sku-combination" data-url="{{ route('admin.products.sku-combination') }}"></span>
    <span id="image-path-of-product-upload-icon" data-path="{{ asset('assets/back-end/img/icons/product-upload-icon.svg') }}"></span>
    <span id="image-path-of-product-upload-icon-two" data-path="{{ asset('assets/back-end/img/400x400/img2.jpg') }}"></span>
    <span id="message-enter-choice-values" data-text="{{ translate('enter_choice_values') }}"></span>
    <span id="message-upload-image" data-text="{{ translate('upload_Image') }}"></span>
    <span id="message-file-size-too-big" data-text="{{ translate('file_size_too_big') }}"></span>
    <span id="message-are-you-sure" data-text="{{ translate('are_you_sure') }}"></span>
    <span id="message-yes-word" data-text="{{ translate('yes') }}"></span>
    <span id="message-no-word" data-text="{{ translate('no') }}"></span>
    <span id="message-want-to-add-or-update-this-product" data-text="{{ translate('want_to_add_this_product') }}"></span>
    <span id="message-please-only-input-png-or-jpg" data-text="{{ translate('please_only_input_png_or_jpg_type_file') }}"></span>
    <span id="message-product-added-successfully" data-text="{{ translate('product_added_successfully') }}"></span>
    <span id="message-discount-will-not-larger-then-variant-price" data-text="{{ translate('the_discount_price_will_not_larger_then_Variant_Price') }}"></span>
    <span id="message-sku-combination-error" data-text="{{ translate('something_went_wrong') }}"></span>
    <span id="system-currency-code" data-value="{{ getCurrencySymbol(currencyCode: getCurrencyCode()) }}"></span>
    <span id="system-session-direction" data-value="{{ Session::get('direction') }}"></span>
@endsection

@push('script')
    <script src="{{ asset('assets/back-end/js/tags-input.min.js') }}"></script>
    <script src="{{ asset('assets/back-end/js/spartan-multi-image-picker.js') }}"></script>
    <script src="{{ asset('ckeditor/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('ckeditor/ckeditor/adapters/jquery.js') }}"></script>
    <script src="{{ asset('assets/back-end/js/admin/product-add-update.js') }}"></script>
    <script src="{{ asset('assets/back-end/js/admin/product-add-colors-img.js') }}"></script>
@endpush
